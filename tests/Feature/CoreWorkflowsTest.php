<?php

namespace Tests\Feature;

use App\Models\Krida;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CoreWorkflowsTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_registration_and_participant_actions_work(): void
    {
        $krida = $this->createKrida();
        $skkId = DB::table('krida_skks')->insertGetId([
            'krida_id' => $krida->id,
            'title' => 'Membaca peta medan',
            'sort_order' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->post(route('public.register'), [
            'name' => 'Calon Anggota',
            'school' => 'SMA Nusantara',
            'golongan' => 'Penegak',
            'krida_id' => $krida->id,
            'whatsapp' => '081234567890',
        ])->assertRedirect();
        $this->assertDatabaseHas('applicants', ['name' => 'Calon Anggota', 'status' => 'pending']);

        $staff = $this->createUser('super_admin', $krida);
        $activityId = DB::table('activities')->insertGetId([
            'type' => 'krida',
            'krida_id' => $krida->id,
            'title' => 'Latihan Peta',
            'activity_date' => now()->addDays(2)->toDateString(),
            'description' => 'Latihan dasar navigasi.',
            'is_schedule' => true,
            'posted_by' => $staff->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $participant = $this->createUser('peserta', $krida);
        $this->actingAs($participant)->post(route('peserta.izin.submit', $activityId), [
            'izin_category' => 'Keluarga',
            'izin_note' => 'Ada keperluan keluarga.',
        ])->assertRedirect();
        $this->actingAs($participant)->post(route('peserta.izin.submit', 999999), [
            'izin_category' => 'Keluarga',
            'izin_note' => 'Kegiatan yang sudah dihapus.',
        ])->assertNotFound();

        $this->actingAs($participant)->post(route('peserta.skk.submit', $skkId))->assertRedirect();
        $this->assertDatabaseHas('member_skk_submissions', [
            'user_id' => $participant->id,
            'krida_skk_id' => $skkId,
            'status' => 'pending',
        ]);

        $this->actingAs($participant)->post(route('peserta.kas.store'), [
            'period_month' => now()->format('Y-m'),
            'weeks' => ['W1', 'W2'],
            'method' => 'Tunai ke Bendahara',
        ])->assertRedirect();
        $this->assertDatabaseHas('kas_payments', [
            'user_id' => $participant->id,
            'amount' => 10000,
            'status' => 'pending',
        ]);

        $meetingId = DB::table('meetings')->insertGetId([
            'angkatan' => $participant->angkatan,
            'meeting_number' => 1,
            'title' => 'Dasar Navigasi',
            'points_json' => json_encode(['Peta dan kompas']),
            'unlock_materi' => true,
            'unlock_file' => true,
            'unlock_kuis' => true,
            'unlock_forum' => false,
            'created_by' => $staff->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $questionId = DB::table('meeting_questions')->insertGetId([
            'meeting_id' => $meetingId,
            'question' => 'Apa alat penunjuk arah?',
            'options_json' => json_encode(['Penggaris', 'Kompas']),
            'correct_index' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($participant)->post(route('peserta.lms.quiz.submit', $meetingId), [
            'answers' => [$questionId => 1],
        ])->assertRedirect();
        $this->assertDatabaseHas('quiz_attempts', [
            'user_id' => $participant->id,
            'meeting_id' => $meetingId,
            'score' => 100,
        ]);
    }

    public function test_staff_operational_actions_work(): void
    {
        $krida = $this->createKrida();
        $admin = $this->createUser('super_admin', $krida);
        $participant = $this->createUser('peserta', $krida);
        $this->actingAs($admin);

        $applicantId = DB::table('applicants')->insertGetId([
            'name' => 'Anggota Baru',
            'school' => 'SMA Nusantara',
            'golongan' => 'Penegak',
            'krida_id' => $krida->id,
            'whatsapp' => '081234567890',
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->post(route('admin.applicants.accept', $applicantId))->assertRedirect();
        $this->assertDatabaseHas('applicants', ['id' => $applicantId, 'status' => 'accepted']);

        $this->post(route('admin.activities.store'), [
            'type' => 'krida',
            'krida_id' => $krida->id,
            'title' => 'Latihan Peta',
            'activity_date' => now()->addDays(7)->toDateString(),
            'time_range' => '07.00 - 10.00',
            'location' => 'Lapangan Saka',
            'description' => 'Latihan dasar navigasi darat.',
        ])->assertRedirect();
        $activityId = DB::table('activities')->where('title', 'Latihan Peta')->value('id');
        $this->assertNotNull($activityId);

        $this->post(route('admin.presensi.record', [$activityId, $participant->id]), [
            'status' => 'hadir',
        ])->assertRedirect();
        $this->assertDatabaseHas('attendances', [
            'activity_id' => $activityId,
            'user_id' => $participant->id,
            'status' => 'hadir',
        ]);

        $paymentId = DB::table('kas_payments')->insertGetId([
            'user_id' => $participant->id,
            'period_month' => now()->format('Y-m'),
            'weeks_json' => json_encode(['W1']),
            'amount' => 5000,
            'method' => 'Tunai ke Bendahara',
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->patch(route('admin.kas.verify', $paymentId), ['decision' => 'paid'])->assertRedirect();
        $this->assertDatabaseHas('kas_payments', ['id' => $paymentId, 'status' => 'paid']);

        $this->post(route('admin.kas.expense'), [
            'expense_date' => now()->toDateString(),
            'description' => 'Perlengkapan latihan',
            'category' => 'Operasional',
            'amount' => 25000,
        ])->assertRedirect();
        $this->assertDatabaseHas('kas_expenses', ['description' => 'Perlengkapan latihan', 'amount' => 25000]);

        $this->patch(route('admin.krida.toggle', [$krida->id, 'unlock_pdf']))->assertRedirect();
        $this->assertDatabaseHas('kridas', ['id' => $krida->id, 'unlock_pdf' => false]);

        $skkId = DB::table('krida_skks')->insertGetId([
            'krida_id' => $krida->id,
            'title' => 'Membaca peta medan',
            'sort_order' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $submissionId = DB::table('member_skk_submissions')->insertGetId([
            'user_id' => $participant->id,
            'krida_skk_id' => $skkId,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->patch(route('admin.skk.verify', $submissionId), ['decision' => 'approved'])->assertRedirect();
        $this->assertDatabaseHas('member_skk_submissions', ['id' => $submissionId, 'status' => 'approved']);

        $meetingId = DB::table('meetings')->insertGetId([
            'angkatan' => $admin->angkatan,
            'meeting_number' => 1,
            'title' => 'Materi Navigasi',
            'points_json' => json_encode([]),
            'unlock_kuis' => false,
            'created_by' => $admin->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->patch(route('admin.lms.toggle', [$meetingId, 'unlock_kuis']))->assertRedirect();
        $this->assertDatabaseHas('meetings', ['id' => $meetingId, 'unlock_kuis' => true]);

        $this->post(route('admin.accounts.store'), [
            'name' => 'Admin Uji',
            'username' => 'admin.uji',
            'password' => 'secure-temp-pass',
            'role' => 'sekretaris',
        ])->assertRedirect();
        $account = User::where('username', 'admin.uji')->firstOrFail();
        $this->patch(route('admin.accounts.reset', $account->id))->assertRedirect();
        $this->assertTrue($account->fresh()->must_change_password);
        $this->delete(route('admin.accounts.destroy', $account->id))->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $account->id]);
    }

    private function createKrida(): Krida
    {
        return Krida::create([
            'slug' => 'navrat',
            'name' => 'Navigasi Darat',
            'overview' => 'Materi navigasi darat.',
            'sections_json' => [],
        ]);
    }

    private function createUser(string $role, Krida $krida): User
    {
        return User::create([
            'name' => ucfirst(str_replace('_', ' ', $role)),
            'username' => $role . '.test',
            'password' => Hash::make('temporary-password'),
            'role' => $role,
            'krida_id' => in_array($role, ['pj_krida', 'peserta'], true) ? $krida->id : null,
            'angkatan' => '2026/2027',
            'status' => 'Aktif',
            'must_change_password' => false,
        ]);
    }
}
