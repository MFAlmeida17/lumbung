<?php
namespace App\Http\Controllers;
use App\Models\{AuditLog, StockMovement, Supplier};
use App\Support\Tgl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Gate, Hash};
class ExtraController extends Controller {
    public function suppliers() { Gate::authorize('prod'); return view('suppliers', ['rows' => Supplier::withCount('movements')->orderBy('name')->get()]); }
    public function storeSupplier(Request $r) {
        Gate::authorize('prod');
        $d = $r->validate(['name' => 'required|max:120', 'phone' => 'nullable|max:40', 'address' => 'nullable|max:255']);
        Supplier::create($d); AuditLog::record('Menambah pemasok ' . $d['name']);
        return back()->with('ok', 'Pemasok ditambahkan.');
    }
    public function destroySupplier(Supplier $supplier) {
        Gate::authorize('del'); $supplier->delete(); AuditLog::record('Menghapus pemasok ' . $supplier->name);
        return back()->with('ok', 'Pemasok dihapus.');
    }
    public function report(Request $r) {
        Gate::authorize('exp');
        $from = $r->date('from') ?? today()->startOfMonth(); $to = $r->date('to') ?? today();
        if ($from->gt($to)) [$from, $to] = [$to, $from];
        $ms = StockMovement::with(['product', 'supplier', 'user'])->whereBetween('moved_at', [$from->toDateString(), $to->toDateString()])->orderBy('moved_at')->orderBy('id')->get();
        $sum = $ms->groupBy('product_id')->map(function ($g) {
            $p = $g->first()->product; $in = $g->where('qty', '>', 0)->sum('qty'); $out = -$g->where('qty', '<', 0)->sum('qty');
            return ['p' => $p, 'in' => $in, 'out' => $out, 'net' => $in - $out, 'vin' => $in * $p->buy_price, 'vout' => $out * $p->sell_price];
        })->sortBy(fn ($x) => $x['p']->name);
        if ($r->boolean('export')) {
            AuditLog::record('Ekspor laporan ' . $from->toDateString() . ' s/d ' . $to->toDateString());
            return response()->streamDownload(function () use ($ms) {
                $o = fopen('php://output', 'w'); fwrite($o, "\xEF\xBB\xBF");
                fputcsv($o, ['tanggal_masehi', 'tanggal_hijriyah', 'sku', 'barang', 'jenis', 'jumlah', 'satuan', 'no_dokumen', 'pemasok_atau_penerima', 'petugas', 'catatan']);
                foreach ($ms as $m) fputcsv($o, [$m->moved_at->toDateString(), Tgl::h($m->moved_at), $m->product->sku, $m->product->name, $m->type, $m->qty, $m->product->unit, $m->doc_no, $m->supplier?->name ?? $m->recipient, $m->user?->username, $m->note]);
                fclose($o);
            }, 'laporan-' . $from->toDateString() . '_' . $to->toDateString() . '.csv', ['Content-Type' => 'text/csv']);
        }
        return view('report', compact('from', 'to', 'ms', 'sum'));
    }
    public function account() { return view('account'); }
    public function password(Request $r) {
        $d = $r->validate(['current_password' => 'required|current_password', 'password' => 'required|min:8|confirmed']);
        $r->user()->forceFill(['password' => Hash::make($d['password'])])->save();
        AuditLog::record('Mengganti kata sandi');
        return back()->with('ok', 'Kata sandi diganti.');
    }
}
