<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class PortalFlowController extends Controller
{
    public function loading(): View
    {
        return view('components.loading');
    }

    public function guide(): View
    {
        return view('portal.guide');
    }

    public function showEntry(): View
    {
        return view('portal.entry');
    }

    public function enterAsParticipant(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return back()->withInput()->withErrors([
                'email' => 'Email atau sandi tidak sesuai.',
            ]);
        }

        if ($user->role === User::ROLE_ADMIN) {
            return redirect()->route('admin.reauth')
                ->with('success', 'Akun admin terdeteksi. Silakan masukkan kredensial khusus Admin.');
        }

        $request->session()->put([
            'active_role' => 'pkl',
            'active_user_id' => $user->id,
        ]);

        return redirect()->route('pkl.dashboard')
            ->with('success', 'Berhasil masuk sebagai Peserta PKL.');
    }

    public function showRegister(): View
    {
        return view('portal.register');
    }

    public function registerParticipant(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'username' => ['required', 'string', 'max:100'],
            'role' => ['required', 'in:siswa,admin'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $user = User::create([
            'name' => $data['username'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'is_active' => true,
        ]);

        if ($data['role'] === 'admin') {
            return redirect()->route('admin.reauth')
                ->with('success', 'Akun terdaftar. Silakan login ulang dengan kredensial khusus Admin.');
        }

        $request->session()->put([
            'active_role' => 'pkl',
            'active_user_id' => $user->id,
        ]);

        return redirect()->route('pkl.dashboard')
            ->with('success', 'Pendaftaran akun berhasil.');
    }

    public function switchToPkl(Request $request): RedirectResponse
    {
        $request->session()->put('active_role', 'pkl');

        return redirect()->route('pkl.dashboard');
    }
}