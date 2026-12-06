<?php

namespace Tests\Feature;

use App\Jobs\KirimEmailSelamatDatang;
use App\Mail\LoginBaruMail;
use App\Models\User;
use App\Notifications\UserBaruNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\TestCase;

class GoogleLoginTest extends TestCase
{
    use RefreshDatabase;

    private function fakeGoogle(string $email): void
    {
        Socialite::fake('google', (new SocialiteUser)->map([
            'id'     => '1234567890',
            'name'   => 'Mahasiswa Uji',
            'email'  => $email,
            'avatar' => 'https://example.com/a.png',
        ]));
    }

    public function test_user_baru_bisa_login_dengan_google(): void
    {
        config(['services.google.allowed_domain' => 'mail.ugm.ac.id']);
        Queue::fake();
        Notification::fake();
        Mail::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->fakeGoogle('mahasiswa@mail.ugm.ac.id');

        $this->get('/auth/google/callback')->assertRedirect('/dashboard');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'mahasiswa@mail.ugm.ac.id', 'google_id' => '1234567890']);
        Queue::assertPushed(KirimEmailSelamatDatang::class);
        Notification::assertSentTo($admin, UserBaruNotification::class);
        Mail::assertQueued(LoginBaruMail::class);   // Tugas 3
    }

    public function test_email_di_luar_domain_kampus_ditolak(): void   // Tugas 2
    {
        config(['services.google.allowed_domain' => 'mail.ugm.ac.id']);
        Mail::fake();
        $this->fakeGoogle('mahasiswa@gmail.com');

        $this->get('/auth/google/callback')->assertRedirect('/login');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'mahasiswa@gmail.com']);
        Mail::assertNothingQueued();
    }

    public function test_halaman_dashboard_wajib_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }
}
