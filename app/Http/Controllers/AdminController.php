<?php
namespace App\Http\Controllers;
use App\Models\{AuditLog, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Gate, Hash};
class AdminController extends Controller {
    public function users() { Gate::authorize('usr'); return view('users', ['users' => User::orderBy('name')->get()]); }
    public function storeUser(Request $r) {
        Gate::authorize('usr');
        $d = $r->validate(['name' => 'required|max:100', 'username' => 'required|alpha_dash|unique:users,username',
            'password' => 'required|min:8', 'role' => 'required|in:admin,gudang,kasir']);
        User::forceCreate(['name' => $d['name'], 'username' => $d['username'], 'email' => $d['username'] . '@lumbung.local',
            'password' => Hash::make($d['password']), 'role' => $d['role']]);
        AuditLog::record('Menambah pengguna ' . $d['username']);
        return back()->with('ok', 'Pengguna ditambahkan.');
    }
    public function destroyUser(User $user) {
        Gate::authorize('usr');
        abort_if($user->id === auth()->id(), 422, 'Tidak bisa menghapus akun sendiri.');
        $user->delete(); AuditLog::record('Menghapus pengguna ' . $user->username);
        return back()->with('ok', 'Pengguna dihapus.');
    }
    public function logs() { Gate::authorize('log'); return view('logs', ['logs' => AuditLog::with('user')->latest()->limit(200)->get()]); }
}
