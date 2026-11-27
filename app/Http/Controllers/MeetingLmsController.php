<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Krida;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MeetingLmsController extends Controller
{
    /**
     * Halaman Detail Khusus 1 Krida (Umum) — tanpa menampilkan krida lain.
     */
    public function showPublicKrida(string $slug): View
    {
        $krida = Krida::with('skks')->where('slug', $slug)->firstOrFail();

        // Ekstrak ID YouTube dari video_url
        $youtubeId = '';
        if ($krida->video_url && preg_match('/(?:watch\?v=|youtu\.be\/|embed\/)([A-Za-z0-9_-]{11})/', $krida->video_url, $m)) {
            $youtubeId = $m[1];
        }

        return view('public.krida_detail', compact('krida', 'youtubeId'));
    }

    /**
     * Halaman LMS Materi & Kuis per Pekan (Portal Peserta).
     */
    public function indexPeserta(Request $request): View
    {
        $meetings = DB::table('meetings')
            ->where('angkatan', $request->user()->angkatan)
            ->orderBy('meeting_number')->get();
        $activeId = (int) ($request->query('pekan') ?: ($meetings->first()->id ?? 0));
        $activeType = in_array($request->query('tab'), ['materi', 'kuis'], true) ? $request->query('tab') : 'materi';

        $activeMeeting = $meetings->firstWhere('id', $activeId) ?? $meetings->first();
        $questions = $activeMeeting
            ? DB::table('meeting_questions')->where('meeting_id', $activeMeeting->id)->get()
            : collect();

        $myAttempts = DB::table('quiz_attempts')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('id')
            ->get()
            ->groupBy('meeting_id')
            ->map(fn ($grp) => $grp->first());

        return view('peserta.lms', compact('meetings', 'activeMeeting', 'activeType', 'questions', 'myAttempts'));
    }

    /**
     * Peserta mengirim jawaban kuis pekanan -> hitung skor & simpan ke MySQL.
     */
    public function submitQuiz(Request $request, int $meetingId): RedirectResponse
    {
        $meeting = DB::table('meetings')->where('id', $meetingId)->firstOrFail();
        abort_unless($meeting->angkatan === $request->user()->angkatan, 404);
        if (! $meeting->unlock_kuis) {
            abort(403, 'Kuis pekan ini masih dikunci oleh Admin / Kakak Tingkat.');
        }

        $questions = DB::table('meeting_questions')->where('meeting_id', $meetingId)->get();
        if ($questions->isEmpty()) {
            return back()->withErrors(['quiz' => 'Kuis ini belum memiliki soal.']);
        }
        $answers = $request->input('answers', []);
        $correct = 0;

        foreach ($questions as $q) {
            if (isset($answers[$q->id]) && (int) $answers[$q->id] === (int) $q->correct_index) {
                $correct++;
            }
        }

        $total = max(1, $questions->count());
        $score = (int) round(($correct / $total) * 100);
        $prevCount = DB::table('quiz_attempts')
            ->where('user_id', $request->user()->id)
            ->where('meeting_id', $meetingId)
            ->count();

        DB::table('quiz_attempts')->insert([
            'user_id' => $request->user()->id,
            'meeting_id' => $meetingId,
            'krida_id' => null,
            'score' => $score,
            'correct_count' => $correct,
            'total_questions' => $questions->count(),
            'attempt_no' => $prevCount + 1,
            'submitted_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', "Kuis Pekan {$meeting->meeting_number} selesai! Skor kamu: {$score}/100 ({$correct}/{$questions->count()} benar).");
    }

    /**
     * Admin / PJ Krida membuka atau mengunci akses materi / kuis per pekan.
     */
    public function toggleMeetingLock(Request $request, int $meetingId, string $field): RedirectResponse
    {
        if (! in_array($field, ['unlock_materi', 'unlock_file', 'unlock_kuis', 'unlock_forum'], true)) {
            abort(400);
        }

        $mt = DB::table('meetings')->where('id', $meetingId)->firstOrFail();
        $newVal = ! (bool) $mt->{$field};
        DB::table('meetings')->where('id', $meetingId)->update([
            $field => $newVal,
            'updated_at' => now(),
        ]);

        AuditLog::record($request->user()->id, 'LMS', "Mengubah {$field} Pekan {$mt->meeting_number} menjadi " . ($newVal ? 'TERBUKA' : 'TERKUNCI') . '.', $request->ip());

        return back()->with('success', "Status {$field} Pekan {$mt->meeting_number} berhasil diperbarui.");
    }
}
