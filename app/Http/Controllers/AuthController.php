<?php
namespace App\Http\Controllers;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller {
    public function show() { return view('login'); }
    public function login(Request $r) {
        $c = $r->validate(['username' => 'required|string', 'password' => 'required|string']);
        if (! Auth::attempt($c)) return back()->withErrors(['username' => 'Nama pengguna atau kata sandi salah.'])->onlyInput('username');
        $r->session()->regenerate(); AuditLog::record('Masuk');
        return redirect()->intended(route('dash'));
    }
    public function logout(Request $r) {
        AuditLog::record('Keluar'); Auth::logout();
        $r->session()->invalidate(); $r->session()->regenerateToken();
        return redirect()->route('login');
    }
}
