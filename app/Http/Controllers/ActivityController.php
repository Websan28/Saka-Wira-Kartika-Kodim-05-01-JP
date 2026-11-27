<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActivityController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'type' => ['required', 'in:formal,krida'],
            'krida_id' => ['nullable', 'exists:kridas,id'],
            'title' => ['required', 'string', 'max:200'],
            'activity_date' => ['required', 'date'],
            'time_range' => ['nullable', 'string', 'max:60'],
            'location' => ['nullable', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:1500'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Kunci otomatis untuk PJ Krida: hanya boleh posting untuk kridanya sendiri
        if ($user->role === 'pj_krida') {
            abort_unless($user->krida_id, 403, 'Akun PJ Krida harus ditetapkan ke satu krida.');
            $data['type'] = 'krida';
            $data['krida_id'] = $user->krida_id;
        }

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('activities', 'public')
            : null;

        DB::table('activities')->insert([
            'type' => $data['type'],
            'krida_id' => $data['type'] === 'formal' ? null : $data['krida_id'],
            'title' => $data['title'],
            'activity_date' => $data['activity_date'],
            'time_range' => $data['time_range'] ?? '07.30 - 11.30 WIB',
            'location' => $data['location'] ?? 'Lapangan Makodim',
            'description' => $data['description'],
            'photo_path' => $photoPath,
            'is_schedule' => true,
            'posted_by' => $user->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        AuditLog::record($user->id, 'Kegiatan', "Mempublikasikan kegiatan: {$data['title']}.", $request->ip());

        return back()->with('success', 'Kegiatan beserta deskripsi & foto berhasil dipublikasikan ke Halaman Umum dan Portal Peserta.');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $user = $request->user();
        $act = DB::table('activities')->where('id', $id)->firstOrFail();

        if ($user->role === 'pj_krida'
            && (! $user->krida_id || (int) $act->krida_id !== (int) $user->krida_id)) {
            abort(403, 'PJ Krida hanya dapat menghapus kegiatan kridanya sendiri.');
        }

        DB::table('activities')->where('id', $id)->delete();
        AuditLog::record($user->id, 'Kegiatan', "Menghapus kegiatan: {$act->title}.", $request->ip());

        return back()->with('success', 'Kegiatan berhasil dihapus.');
    }
}
