<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SuperAdminAccountController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->merge(['username' => strtolower(trim((string) $request->input('username', '')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'min:3', 'max:60', 'regex:/^[a-z0-9._-]+$/', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:ketua,bendahara,sekretaris,pj_krida,peserta'],
            'krida_id' => ['required_if:role,pj_krida', 'nullable', 'exists:kridas,id'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'angkatan' => ['nullable', 'string', 'max:20'],
        ]);

        User::create([
            'name' => $data['name'],
            'username' => strtolower(trim($data['username'])),
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'krida_id' => $data['krida_id'] ?? null,
            'whatsapp' => $data['whatsapp'] ?? null,
            'angkatan' => $data['angkatan'] ?? '2026/2027',
            'status' => 'Aktif',
            'must_change_password' => true,
        ]);

        AuditLog::record($request->user()->id, 'Akun', "Membuat akun baru: {$data['username']} ({$data['role']}).", $request->ip());

        return back()->with('success', "Akun {$data['username']} berhasil dibuat!");
    }

    public function updateRole(Request $request, int $userId): RedirectResponse
    {
        $target = User::findOrFail($userId);
        if ($target->role === 'super_admin') {
            return back()->withErrors(['role' => 'Peran Super Admin utama tidak dapat diubah dari pengelolaan akun.']);
        }

        $data = $request->validate([
            'role' => ['required', 'in:ketua,bendahara,sekretaris,pj_krida,peserta'],
            'angkatan' => ['required', 'string', 'max:20'],
            'krida_id' => ['required_if:role,pj_krida', 'nullable', 'exists:kridas,id'],
        ]);

        $previousRole = $target->role;
        $previousCohort = $target->angkatan;
        $target->update([
            'role' => $data['role'],
            'angkatan' => trim($data['angkatan']),
            'krida_id' => $data['krida_id'] ?? null,
        ]);

        $roleLabels = [
            'ketua' => 'Ketua Dewan Saka',
            'bendahara' => 'Bendahara',
            'sekretaris' => 'Sekretaris / Piket',
            'pj_krida' => 'PJ Krida',
            'peserta' => 'Peserta',
        ];
        AuditLog::record(
            $request->user()->id,
            'Akun',
            "Mengubah akses {$target->username}: {$previousRole} ({$previousCohort}) menjadi {$data['role']} ({$target->angkatan}).",
            $request->ip(),
        );

        return back()->with('success', "Akses {$target->name} diperbarui menjadi {$roleLabels[$data['role']]} - Angkatan {$target->angkatan}. Minta pengguna keluar lalu masuk kembali agar menu sesuai dengan peran barunya.");
    }

    public function resetPassword(Request $request, int $userId): RedirectResponse
    {
        $target = User::findOrFail($userId);
        $tempPw = 'swk' . random_int(1000, 9999);

        $target->update([
            'password' => Hash::make($tempPw),
            'must_change_password' => true,
        ]);

        AuditLog::record($request->user()->id, 'Keamanan', "Mereset password akun {$target->username}.", $request->ip());

        return back()->with('success', "Password sementara baru untuk {$target->name} ({$target->username}): {$tempPw}");
    }

    public function destroy(Request $request, int $userId): RedirectResponse
    {
        $target = User::findOrFail($userId);
        if ($target->role === 'super_admin') {
            return back()->with('success', 'Akun Super Admin utama tidak dapat dihapus.');
        }

        $uname = $target->username;
        $target->delete();
        AuditLog::record($request->user()->id, 'Akun', "Menghapus akun: {$uname}.", $request->ip());

        return back()->with('success', "Akun {$uname} berhasil dihapus.");
    }
}
