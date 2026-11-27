<?php

namespace Database\Seeders;

use App\Models\Krida;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SwkLmsSeeder extends Seeder
{
    public function run(): void
    {
        $videos = [
            'navrat' => ['Navigasi Darat — Peta & Koordinat Geografis', 'https://www.youtube.com/watch?v=a7cOCs4nfEA'],
            'pioneering' => ['Simpul & Ikatan Pioneering Saka Wira Kartika', 'https://www.youtube.com/watch?v=n9j73BUM_wU'],
            'mountaineering' => ['Giat Rappelling (Turun Tebing) Saka Wira Kartika', 'https://www.youtube.com/watch?v=6EFa4BRHIX4'],
            'survival' => ['Krida Survival — Materi Pembahasan SWK', 'https://www.youtube.com/watch?v=yxGz0oFFHN4'],
            'bencana' => ['Pendalaman Krida Penanggulangan Bencana SWK', 'https://www.youtube.com/watch?v=fkR7DeWn80A'],
        ];

        foreach ($videos as $slug => [$title, $url]) {
            Krida::where('slug', $slug)->update(['video_title' => $title, 'video_url' => $url]);
        }

        $creatorId = User::where('role', 'super_admin')->value('id');
        if (! $creatorId) {
            throw new \RuntimeException('Jalankan SwkStarterSeeder sebelum SwkLmsSeeder.');
        }

        $meetings = [
            [
                'number' => 1,
                'title' => 'Kode Kehormatan, Lambang & Struktur Pramuka',
                'date' => '2026-11-07',
                'summary' => 'Memahami Tri Satya, Dasa Darma, makna Tunas Kelapa, dan golongan Penegak/Pandega.',
                'points' => [
                    'Tri Satya adalah janji kehormatan Pramuka Penegak dan Pandega.',
                    'Dasa Darma Pramuka berisi 10 ketentuan moral anggota Gerakan Pramuka.',
                    'Lambang Tunas Kelapa diciptakan oleh Soenardjo Atmodipoerwo.',
                ],
                'quiz' => true,
                'forum' => true,
            ],
            [
                'number' => 2,
                'title' => 'Keterampilan Lapangan: Tali-Temali, Kompas & PPGD',
                'date' => '2026-11-14',
                'summary' => 'Penguasaan simpul pangkal, sudut kompas azimuth, dan prinsip 3A PPGD.',
                'points' => [
                    'Simpul pangkal dipakai untuk memulai dan mengakhiri ikatan pada tongkat.',
                    'Arah Selatan pada kompas bidik berada pada sudut 180 derajat.',
                    'Prinsip 3A PPGD: Aman Diri, Aman Lingkungan, Aman Korban.',
                ],
                'quiz' => false,
                'forum' => false,
            ],
        ];

        foreach ($meetings as $meeting) {
            $key = ['angkatan' => '2026/2027', 'meeting_number' => $meeting['number']];
            DB::table('meetings')->updateOrInsert($key, [
                'title' => $meeting['title'],
                'meeting_date' => $meeting['date'],
                'summary' => $meeting['summary'],
                'points_json' => json_encode($meeting['points']),
                'unlock_materi' => true,
                'unlock_file' => true,
                'unlock_kuis' => $meeting['quiz'],
                'unlock_forum' => $meeting['forum'],
                'created_by' => $creatorId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $meetingId = DB::table('meetings')->where('angkatan', '2026/2027')->where('meeting_number', 1)->value('id');
        $questions = [
            ['Janji kehormatan bagi Pramuka Penegak dan Pandega disebut...', ['Dwi Satya', 'Tri Satya', 'Dasa Darma', 'Dwi Darma'], 1, 'Penegak dan Pandega menggunakan Tri Satya.'],
            ['Rentang usia resmi golongan Pramuka Penegak adalah...', ['11–15 tahun', '16–20 tahun', '21–25 tahun', '7–10 tahun'], 1, 'Penegak berusia 16–20 tahun.'],
        ];

        foreach ($questions as [$question, $options, $answer, $explanation]) {
            DB::table('meeting_questions')->updateOrInsert(
                ['meeting_id' => $meetingId, 'question' => $question],
                ['options_json' => json_encode($options), 'correct_index' => $answer, 'explanation' => $explanation, 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
