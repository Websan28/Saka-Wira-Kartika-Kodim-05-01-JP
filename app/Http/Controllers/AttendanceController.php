<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    /**
     * Peserta mengajukan Izin H-1 dan/atau mengunggah Foto Bukti Wajib Hari-H.
     * Peserta TIDAK dapat mencatat status "hadir" sendiri.
     */
    public function submitIzin(Request $request, int $activityId): RedirectResponse
    {
        abort_unless(DB::table('activities')->where('id', $activityId)->exists(), 404);

        $data = $request->validate([
            'izin_category' => ['required', 'string', 'max:100'],
            'izin_note' => ['required', 'string', 'max:500'],
            'proof_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $path = $request->hasFile('proof_photo')
            ? $request->file('proof_photo')->store('izin_proofs', 'public')
            : null;

        DB::table('attendances')->updateOrInsert(
            ['activity_id' => $activityId, 'user_id' => $request->user()->id],
            array_filter([
                'status' => 'izin',
                'izin_category' => $data['izin_category'],
                'izin_note' => $data['izin_note'],
                'izin_submitted_at' => now(),
                'proof_photo_path' => $path,
                'updated_at' => now(),
                'created_at' => now(),
            ], fn ($v) => $v !== null)
        );

        return back()->with('success', $path ? 'Izin dan foto bukti Hari-H terkirim.' : 'Izin H-1 tersimpan. Wajib unggah foto bukti pada Hari-H.');
    }

    /**
     * Admin / Sekretaris / PJ Krida mencatat status absen resmi: hadir, izin, atau alpha.
     */
    public function recordByAdmin(Request $request, int $activityId, int $userId): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:hadir,izin,alpha']]);

        $activity = DB::table('activities')->where('id', $activityId)->firstOrFail();
        if ($request->user()->role === 'pj_krida'
            && (int) $activity->krida_id !== (int) $request->user()->krida_id) {
            abort(403, 'PJ Krida hanya dapat mencatat presensi kegiatan kridanya sendiri.');
        }
        abort_unless(DB::table('users')->where('id', $userId)->where('role', 'peserta')->exists(), 404);

        DB::table('attendances')->updateOrInsert(
            ['activity_id' => $activityId, 'user_id' => $userId],
            [
                'status' => $data['status'],
                'recorded_by' => $request->user()->id,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        AuditLog::record(
            $request->user()->id,
            'Presensi',
            "Mencatat status presensi user #{$userId} pada kegiatan #{$activityId}: {$data['status']}.",
            $request->ip()
        );

        return back()->with('success', 'Absensi peserta berhasil dicatat.');
    }
}
