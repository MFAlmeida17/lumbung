<?php
namespace App\Http\Controllers;
use App\Models\{AuditLog, Product, StockMovement, Supplier};
use App\Support\Tgl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Gate};
use Illuminate\Validation\ValidationException;
class InventoryController extends Controller {
    private const COLS = ['sku', 'nama', 'kategori', 'satuan', 'harga_beli', 'harga_jual', 'stok_min', 'stok'];

    public function dashboard() {
        $ps = Product::withStock()->get();
        $rows = StockMovement::where('moved_at', '>=', today()->subDays(13))->get(['moved_at', 'qty']);
        $chart = collect(range(13, 0))->map(fn ($i) => today()->subDays($i))->map(fn ($d) => [
            'd' => $d,
            'in' => $rows->filter(fn ($m) => $m->moved_at->isSameDay($d) && $m->qty > 0)->sum('qty'),
            'out' => -$rows->filter(fn ($m) => $m->moved_at->isSameDay($d) && $m->qty < 0)->sum('qty'),
        ]);
        return view('dashboard', [
            'count' => $ps->count(),
            'value' => $ps->sum(fn ($p) => max(0, (int) $p->stock) * $p->buy_price),
            'low' => $ps->filter(fn ($p) => (int) $p->stock <= $p->min_stock),
            'today' => StockMovement::whereDate('moved_at', today())->count(),
            'pending' => StockMovement::with('product')->where('type', 'OUT')->whereNull('prepared_at')->latest()->get(),
            'chart' => $chart,
            'top' => StockMovement::selectRaw('product_id, -SUM(qty) as total')->where('type', 'OUT')->where('moved_at', '>=', today()->subDays(30))->groupBy('product_id')->orderByDesc('total')->limit(5)->with('product')->get(),
            'cats' => $ps->groupBy('category')->map(fn ($g) => $g->sum(fn ($p) => max(0, (int) $p->stock) * $p->buy_price))->sortDesc(),
            'recent' => AuditLog::with('user')->latest()->limit(6)->get(),
        ]);
    }
    public function products(Request $r) {
        $q = trim((string) $r->query('q')); $like = '%' . mb_strtolower($q) . '%';
        $ps = Product::withStock()->when($q, fn ($x) => $x->where(fn ($w) => $w->whereRaw('LOWER(name) LIKE ?', [$like])->orWhereRaw('LOWER(sku) LIKE ?', [$like])->orWhereRaw('LOWER(category) LIKE ?', [$like])))->orderBy('name')->limit(300)->get();
        return view('products', compact('ps', 'q'));
    }
    public function form(?Product $product = null) { Gate::authorize('prod'); return view('product_form', ['p' => $product]); }
    public function save(Request $r, ?Product $product = null) {
        Gate::authorize('prod');
        $d = $r->validate(['sku' => 'required|max:50|unique:products,sku,' . ($product?->id ?? 'NULL'), 'name' => 'required|max:150',
            'category' => 'required|max:80', 'unit' => 'required|max:20', 'buy_price' => 'required|integer|min:0',
            'sell_price' => 'required|integer|min:0', 'min_stock' => 'required|integer|min:0']);
        $product ? $product->update($d) : $product = Product::create($d);
        AuditLog::record('Menyimpan barang ' . $product->sku);
        return redirect()->route('products')->with('ok', 'Barang disimpan.');
    }
    public function destroy(Product $product) {
        Gate::authorize('del'); $product->delete(); AuditLog::record('Menghapus barang ' . $product->sku);
        return back()->with('ok', 'Barang dihapus.');
    }
    public function kartu(Product $product) {
        $run = 0;
        $rows = $product->movements()->orderBy('moved_at')->orderBy('id')->get()->each(fn ($m) => $m->saldo = $run += $m->qty);
        return view('kartu', ['p' => $product, 'rows' => $rows]);
    }
    public function moves() {
        return view('moves', ['suppliers' => Supplier::orderBy('name')->get(), 'ps' => Product::withStock()->orderBy('name')->get(),
            'ms' => StockMovement::with(['product', 'user'])->orderByDesc('moved_at')->orderByDesc('id')->limit(150)->get()]);
    }
    public function storeMove(Request $r) {
        $d = $r->validate(['product_id' => 'required|exists:products,id', 'type' => 'required|in:IN,OUT,ADJUST',
            'qty' => 'required|integer|not_in:0', 'moved_at' => 'required|date', 'note' => 'nullable|max:255', 'doc_no' => 'nullable|max:60', 'supplier_id' => 'nullable|exists:suppliers,id', 'recipient' => 'nullable|max:120']);
        Gate::authorize(['IN' => 'in', 'OUT' => 'out', 'ADJUST' => 'adj'][$d['type']]);
        $qty = match ($d['type']) { 'IN' => abs($d['qty']), 'OUT' => -abs($d['qty']), default => (int) $d['qty'] };
        // Kunci baris barang agar dua perangkat tidak bisa membuat stok minus bersamaan.
        $m = DB::transaction(function () use ($d, $qty) {
            $p = Product::lockForUpdate()->findOrFail($d['product_id']);
            $stock = (int) $p->movements()->sum('qty');
            if ($stock + $qty < 0) throw ValidationException::withMessages(['qty' => "Stok tidak cukup. Tersedia $stock."]);
            $m = $p->movements()->create(['type' => $d['type'], 'qty' => $qty, 'moved_at' => $d['moved_at'], 'note' => $d['note'] ?? null, 'doc_no' => $d['doc_no'] ?? null, 'supplier_id' => $d['type'] === 'IN' ? ($d['supplier_id'] ?? null) : null, 'recipient' => $d['type'] === 'OUT' ? ($d['recipient'] ?? null) : null, 'user_id' => auth()->id()]);
            AuditLog::record("Mutasi {$d['type']} $qty {$p->sku}");
            return $m;
        });
        return $d['type'] === 'OUT' ? redirect()->route('slip', $m) : back()->with('ok', 'Mutasi tercatat.');
    }
    public function slip(StockMovement $movement) { abort_unless($movement->type === 'OUT', 404); return view('slip', ['m' => $movement->load('product', 'user')]); }
    public function prepare(Request $r, StockMovement $movement) {
        Gate::authorize('out');
        $movement->update(['prepared_at' => $r->boolean('ready') ? now() : null]);
        AuditLog::record(($r->boolean('ready') ? 'Menyiapkan' : 'Membatalkan siap') . " mutasi #{$movement->id}");
        return back()->with('ok', 'Status penyiapan diperbarui.');
    }
    private function csv(string $name, array $head, iterable $rows) {
        return response()->streamDownload(function () use ($head, $rows) {
            $o = fopen('php://output', 'w'); fwrite($o, "\xEF\xBB\xBF"); fputcsv($o, $head);
            foreach ($rows as $row) fputcsv($o, $row); fclose($o);
        }, $name, ['Content-Type' => 'text/csv']);
    }
    public function exportProducts() {
        Gate::authorize('exp'); AuditLog::record('Ekspor barang');
        return $this->csv('barang-' . today()->toDateString() . '.csv', self::COLS,
            Product::withStock()->orderBy('sku')->get()->map(fn ($p) => [$p->sku, $p->name, $p->category, $p->unit, $p->buy_price, $p->sell_price, $p->min_stock, (int) $p->stock]));
    }
    public function exportMoves() {
        Gate::authorize('exp'); AuditLog::record('Ekspor mutasi');
        return $this->csv('mutasi-' . today()->toDateString() . '.csv', ['tanggal_masehi', 'tanggal_hijriyah', 'sku', 'barang', 'jenis', 'jumlah', 'petugas', 'catatan'],
            StockMovement::with(['product', 'user'])->orderBy('moved_at')->orderBy('id')->cursor()->map(fn ($m) => [$m->moved_at->toDateString(), Tgl::h($m->moved_at), $m->product?->sku, $m->product?->name, $m->type, $m->qty, $m->user?->username, $m->note]));
    }
    public function template() { return $this->csv('templat-barang.csv', self::COLS, [['CTH-01', 'Contoh barang', 'Umum', 'pcs', 10000, 12500, 5, 20]]); }
    public function import(Request $r) {
        Gate::authorize('imp'); $r->validate(['file' => 'required|file|mimes:csv,txt|max:5120']);
        $raw = preg_replace('/^\xEF\xBB\xBF/', '', file_get_contents($r->file('file')->getRealPath()));
        $first = strtok($raw, "\n"); $delim = substr_count($first, ';') > substr_count($first, ',') ? ';' : ',';
        $rows = array_map(fn ($l) => str_getcsv($l, $delim), preg_split('/\r\n|\n|\r/', trim($raw)));
        $head = array_map(fn ($h) => strtolower(trim($h)), array_shift($rows));
        if ($miss = array_diff(self::COLS, $head)) return back()->withErrors(['file' => 'Kolom belum ada: ' . implode(', ', $miss)]);
        [$add, $upd, $bad] = [0, 0, 0];
        DB::transaction(function () use ($rows, $head, &$add, &$upd, &$bad) {
            foreach ($rows as $row) {
                $o = array_combine($head, array_pad(array_map('trim', array_slice($row, 0, count($head))), count($head), ''));
                if ($o['sku'] === '' || $o['nama'] === '' || ! is_numeric($o['harga_beli']) || ! is_numeric($o['harga_jual'])) { $bad++; continue; }
                $p = Product::firstOrNew(['sku' => $o['sku']]); $p->exists ? $upd++ : $add++;
                $p->fill(['name' => $o['nama'], 'category' => $o['kategori'] ?: 'Umum', 'unit' => $o['satuan'] ?: 'pcs', 'buy_price' => (int) $o['harga_beli'], 'sell_price' => (int) $o['harga_jual'], 'min_stock' => (int) $o['stok_min']])->save();
                $diff = (int) $o['stok'] - (int) $p->movements()->sum('qty');
                if ($diff) $p->movements()->create(['type' => $diff > 0 ? 'IN' : 'ADJUST', 'qty' => $diff, 'moved_at' => today(), 'note' => 'Impor CSV', 'user_id' => auth()->id()]);
            }
        });
        AuditLog::record("Impor CSV: $add baru, $upd diperbarui, $bad dilewati");
        return back()->with('ok', "Impor selesai: $add baru, $upd diperbarui, $bad baris dilewati.");
    }
}
