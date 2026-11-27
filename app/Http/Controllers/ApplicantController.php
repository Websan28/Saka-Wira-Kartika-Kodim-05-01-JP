<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ApplicantController extends Controller
{
    /**
     * Tahap 1: Calon anggota mendaftar di Halaman Umum -> masuk antrean Sekretaris.
     */
    public function storePublic(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'school' => ['required', 'string', 'max:120'],
            'golongan' => ['required', 'in:Penegak,Pandega'],
            'krida_id' => ['required', 'exists:kridas,id'],
            'whatsapp' => ['required', 'string', 'max:30'],
        ]);

        DB::table('applicants')->insert([
            ...$data,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Pendaftaran terkirim ke Sekretaris / Administrasi.');
    }

    /**
     * Tahap 2 & 3: Sekretaris klik "Terima Anggota" -> otomatis buat akun Peserta
     * dengan password terenkripsi (bcrypt) dan dicatat di Audit Log Super Admin.
     */
    public function accept(Request $request, int $applicantId): RedirectResponse
    {
        $applicant = DB::table('applicants')->where('id', $applicantId)->where('status', 'pending')->firstOrFail();

        $nextSeq = str_pad((string) (User::where('role', 'peserta')->count() + 1), 3, '0', STR_PAD_LEFT);
        $firstWord = Str::slug(explode(' ', trim($applicant->name))[0]) ?: 'peserta';
        $username = "{$firstWord}.{$nextSeq}";
        $tempPassword = 'swk' . random_int(1000, 9999);
        $nta = 'SWK-' . now()->format('Y') . '-' . $nextSeq;

        DB::transaction(function () use ($applicant, $request, $username, $tempPassword, $nta) {
            User::create([
                'nta' => $nta,
                'name' => $applicant->name,
                'username' => $username,
                'password' => Hash::make($tempPassword),
                'role' => 'peserta',
                'krida_id' => $applicant->krida_id,
                'school' => $applicant->school,
                'golongan' => $applicant->golongan,
                'whatsapp' => $applicant->whatsapp,
                'angkatan' => now()->format('Y') . '/' . (now()->year + 1),
                'status' => 'Aktif',
                'must_change_password' => true,
            ]);

            DB::table('applicants')->where('id', $applicant->id)->update([
                'status' => 'accepted',
                'reviewed_by' => $request->user()->id,
                'updated_at' => now(),
            ]);

            AuditLog::record(
                $request->user()->id,
                'Akun',
                "Menerima {$applicant->name} & menerbitkan akun otomatis ({$username} / {$nta}).",
                $request->ip()
            );
        });

        return back()->with('success', "Peserta diterima! Username: {$username} | Password sementara: {$tempPassword} (wajib diganti saat login pertama).");
    }
}

