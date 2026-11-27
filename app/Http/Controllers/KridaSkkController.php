<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Krida;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KridaSkkController extends Controller
{
    /**
     * Admin / PJ Krida membuka atau mengunci akses Materi, PDF, Video, atau Kuis SKK.
     */
    public function toggleAccess(Request $request, int $kridaId, string $field): RedirectResponse
    {
        if (! in_array($field, ['unlock_materi', 'unlock_pdf', 'unlock_video', 'unlock_kuis'], true)) {
            abort(400);
        }

        $user = $request->user();
        if (! $user->canManageKrida($kridaId)) {
            abort(403, 'PJ Krida hanya dapat mengatur buka/kunci kridanya sendiri.');
        }

        $krida = Krida::findOrFail($kridaId);
        $krida->update([$field => ! $krida->{$field}]);

        AuditLog::record($user->id, 'Kurikulum', "Mengubah status {$field} pada Krida {$krida->name}.", $request->ip());

        return back()->with('success', "Status akses {$field} untuk Krida {$krida->name} diperbarui.");
    }

    /**
     * Peserta mengajukan siap uji SKK -> diverifikasi PJ Krida.
     */
    public function submitSkk(Request $request, int $skkId): RedirectResponse
    {
        $skk = DB::table('krida_skks')->where('id', $skkId)->firstOrFail();
        if ((int) $request->user()->krida_id !== (int) $skk->krida_id) {
            abort(403, 'Pengajuan SKK hanya tersedia untuk krida yang Anda ikuti.');
        }

        DB::table('member_skk_submissions')->updateOrInsert(
            ['user_id' => $request->user()->id, 'krida_skk_id' => $skkId],
            ['status' => 'pending', 'updated_at' => now(), 'created_at' => now()]
        );

        return back()->with('success', 'Pengajuan Uji SKK terkirim ke PJ Krida.');
    }

    /**
     * PJ Krida / Ketua / Super Admin mengesahkan kelulusan SKK peserta.
     */
    public function verifySkk(Request $request, int $submissionId): RedirectResponse
    {
        $request->validate(['decision' => ['required', 'in:approved,rejected']]);

        $submission = DB::table('member_skk_submissions')
            ->join('krida_skks', 'member_skk_submissions.krida_skk_id', '=', 'krida_skks.id')
            ->where('member_skk_submissions.id', $submissionId)
            ->select('member_skk_submissions.*', 'krida_skks.krida_id')
            ->first();
        abort_unless($submission, 404);
        if (! $request->user()->canManageKrida((int) $submission->krida_id)) {
            abort(403, 'Anda tidak memiliki akses untuk mengesahkan SKK krida ini.');
        }

        DB::table('member_skk_submissions')->where('id', $submissionId)->update([
            'status' => $request->input('decision'),
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
            'updated_at' => now(),
        ]);

        AuditLog::record($request->user()->id, 'SKK', "Memverifikasi pengajuan SKK #{$submissionId}: {$request->input('decision')}.", $request->ip());

        return back()->with('success', 'Status pengesahan SKK berhasil disimpan.');
    }
}
