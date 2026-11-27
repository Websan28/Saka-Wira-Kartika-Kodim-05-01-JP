<?php

namespace Tests\Feature;

use App\Models\Krida;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PortalPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render(): void
    {
        $krida = Krida::create([
            'slug' => 'navrat',
            'name' => 'Navigasi Darat',
            'overview' => 'Materi navigasi darat.',
            'sections_json' => [['title' => 'Peta', 'text' => 'Membaca peta medan.']],
            'video_url' => 'https://youtu.be/abcdefghijk',
        ]);

        $this->get(route('home'))->assertOk()->assertSee('Lima krida resmi');
        $this->get(route('login'))->assertOk()->assertSee('Masuk ke portal');
        $this->get(route('public.krida', $krida->slug))->assertOk()->assertSee('Navigasi Darat');
    }

    public function test_participant_pages_render(): void
    {
        $krida = $this->createKrida();
        $participant = $this->createUser('peserta', $krida);

        $this->actingAs($participant)
            ->get(route('peserta.dashboard'))
            ->assertOk()
            ->assertSee('Pembayaran uang kas');

        $this->actingAs($participant)
            ->get(route('peserta.lms'))
            ->assertOk()
            ->assertSee('Materi &amp; Kuis Mingguan', false);
    }

    public function test_first_login_password_change_and_logout_flow_works(): void
    {
        $krida = $this->createKrida();
        $staff = $this->createUser('super_admin', $krida);
        $staff->update(['must_change_password' => true]);

        $this->post(route('login.post'), [
            'identifier' => $staff->username,
            'password' => 'temporary-password',
        ])->assertRedirect(route('password.change'));

        $this->get(route('password.change'))->assertOk()->assertSee('Buat password baru');
        $this->put(route('password.change.update'), [
            'current_password' => 'temporary-password',
            'password' => 'new-secure-password',
            'password_confirmation' => 'new-secure-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->post(route('login.post'), [
            'identifier' => $staff->username,
            'password' => 'new-secure-password',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_each_staff_role_can_open_the_role_aware_dashboard(): void
    {
        $krida = $this->createKrida();

        foreach (['super_admin', 'ketua', 'bendahara', 'sekretaris', 'pj_krida'] as $role) {
            $staff = $this->createUser($role, $krida);

            $this->actingAs($staff)
                ->get(route('admin.dashboard'))
                ->assertOk()
                ->assertSee('Ruang kendali pengurus');
        }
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
