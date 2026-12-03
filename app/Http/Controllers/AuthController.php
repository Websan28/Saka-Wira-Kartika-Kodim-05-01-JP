<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use App\Models\AuditLog;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'identifier' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $idText = strtolower(trim($credentials['identifier']));

        $user = User::whereRaw('LOWER(username) = ?', [$idText])
            ->orWhereRaw('LOWER(nta) = ?', [$idText])
            ->first();

        if (! $user) {
            $pendingApplicant = DB::table('applicants')
                ->whereRaw('LOWER(TRIM(name)) = ?', [$idText])
                ->where('status', 'pending')
                ->latest('id')
                ->first();

            if ($pendingApplicant) {
                return back()->with('login_notice', [
                    'type' => 'pending',
                    'message' => 'Pendaftaran atas nama '.$pendingApplicant->name.' sedang menunggu verifikasi admin. Mohon tunggu jawaban maksimal 1x24 jam. Setelah disetujui, Anda dapat masuk kembali menggunakan username dan password dari admin.',
                ])->onlyInput('identifier');
            }

            $acceptedApplicant = DB::table('applicants')
                ->whereRaw('LOWER(TRIM(name)) = ?', [$idText])
                ->where('status', 'accepted')
                ->latest('id')
                ->first();

            if ($acceptedApplicant) {
                return back()->with('login_notice', [
                    'type' => 'approved',
                    'message' => 'Pendaftaran Anda sudah disetujui. Silakan masuk menggunakan username atau NTA dan password sementara yang diberikan admin.',
                ])->onlyInput('identifier');
            }

            return back()->withErrors([
                'identifier' => 'Nama tersebut belum terdaftar. Periksa kembali nama lengkap, username, atau NTA yang Anda masukkan.',
            ])->onlyInput('identifier');
        }

        if (! Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors([
                'identifier' => 'Username/NTA atau password salah.',
            ])->onlyInput('identifier');
        }

        Auth::login($user);
        $request->session()->regenerate();

        if ($user->must_change_password) {
            return redirect()->route('password.change');
        }

        return $user->role === 'peserta'
            ? redirect()->route('peserta.dashboard')
            : redirect()->route('admin.dashboard');
    }

    public function showUsernameChange(): View
    {
        return view('auth.change-username');
    }

    public function updateUsername(Request $request): RedirectResponse
    {
        $user = $request->user();
        $request->merge([
            'username' => strtolower(trim((string) $request->input('username', ''))),
        ]);

        $data = $request->validate([
            'username' => [
                'required', 'string', 'min:3', 'max:60',
                'regex:/^[a-z0-9._-]+$/',
                Rule::unique('users', 'username')->ignore($user->getKey()),
            ],
            'current_password' => ['required', 'current_password'],
        ], [
            'username.regex' => 'Username hanya boleh menggunakan huruf kecil, angka, titik, garis bawah, dan tanda hubung.',
        ]);

        $previousUsername = $user->username;
        $user->update(['username' => $data['username']]);

        AuditLog::record(
            $user->id,
            'Keamanan',
            "Mengubah username dari {$previousUsername} menjadi {$data['username']}.",
            $request->ip(),
        );

        return redirect()->route('account.username')->with('success', 'Username berhasil diperbarui. Gunakan username baru pada login berikutnya.');
    }
    public function showPasswordChange(): View
    {
        return view('auth.change-password');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:10', 'confirmed', 'different:current_password'],
        ]);

        $request->user()->update([
            'password' => Hash::make($data['password']),
            'must_change_password' => false,
        ]);

        AuditLog::record($request->user()->id, 'Akun', 'Mengganti password awal.', $request->ip());

        return $request->user()->role === 'peserta'
            ? redirect()->route('peserta.dashboard')->with('success', 'Password berhasil diperbarui.')
            : redirect()->route('admin.dashboard')->with('success', 'Password berhasil diperbarui.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
