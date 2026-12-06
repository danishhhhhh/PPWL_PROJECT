<?php

namespace Tests\Feature;

use App\Jobs\KirimEmailSelamatDatang;
use App\Mail\LoginBaruMail;
use App\Mail\SelamatDatangMail;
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

    public function test_redirect_google_menyertakan_parameter_domain_ugm(): void
    {
        $response = $this->get('/auth/google');

        $response->assertRedirect();
        $targetUrl = $response->headers->get('Location');
        $this->assertStringContainsString('accounts.google.com', $targetUrl);
        $this->assertStringContainsString('hd=mail.ugm.ac.id', $targetUrl);
    }

    public function test_user_baru_ugm_bisa_login_dengan_google(): void
    {
        Queue::fake();
        Notification::fake();
        Mail::fake();

        $admin = User::factory()->create(['level' => 'admin']);

        Socialite::fake('google', (new SocialiteUser)->map([
            'id'     => '1234567890',
            'name'   => 'Mahasiswa UGM',
            'email'  => 'mahasiswa@mail.ugm.ac.id',
            'avatar' => 'https://example.com/a.png',
        ]));

        $this->get('/auth/google/callback')->assertRedirect('/rents');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email'     => 'mahasiswa@mail.ugm.ac.id',
            'google_id' => '1234567890',
            'avatar'    => 'https://example.com/a.png',
            'level'     => 'user',
        ]);

        Queue::assertPushed(KirimEmailSelamatDatang::class);
        Notification::assertSentTo($admin, UserBaruNotification::class);
        Mail::assertQueued(LoginBaruMail::class, function (LoginBaruMail $mail) {
            return $mail->hasTo('mahasiswa@mail.ugm.ac.id');
        });
    }

    public function test_user_non_ugm_ditolak_saat_callback_google(): void
    {
        Queue::fake();
        Notification::fake();
        Mail::fake();

        Socialite::fake('google', (new SocialiteUser)->map([
            'id'     => '999999',
            'name'   => 'User Luar',
            'email'  => 'userluar@gmail.com',
            'avatar' => 'https://example.com/b.png',
        ]));

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect('/login');
        $response->assertSessionHas('error');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'userluar@gmail.com']);
        Queue::assertNothingPushed();
        Notification::assertNothingSent();
        Mail::assertNothingQueued();
    }

    public function test_user_lama_ugm_login_mengirim_email_login_baru_tanpa_email_selamat_datang(): void
    {
        Queue::fake();
        Notification::fake();
        Mail::fake();

        $admin = User::factory()->create(['level' => 'admin']);
        $user = User::factory()->create([
            'name'      => 'Mahasiswa Lama',
            'email'     => 'lama@mail.ugm.ac.id',
            'google_id' => '111222333',
            'avatar'    => 'https://example.com/old.png',
            'level'     => 'user',
        ]);

        Socialite::fake('google', (new SocialiteUser)->map([
            'id'     => '111222333',
            'name'   => 'Mahasiswa Lama',
            'email'  => 'lama@mail.ugm.ac.id',
            'avatar' => 'https://example.com/new.png',
        ]));

        $this->get('/auth/google/callback')->assertRedirect('/rents');

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('users', [
            'id'     => $user->id,
            'avatar' => 'https://example.com/new.png',
        ]);

        Queue::assertNotPushed(KirimEmailSelamatDatang::class);
        Notification::assertNotSentTo($admin, UserBaruNotification::class);
        Mail::assertQueued(LoginBaruMail::class, function (LoginBaruMail $mail) {
            return $mail->hasTo('lama@mail.ugm.ac.id');
        });
    }

    public function test_admin_melihat_badge_notifikasi_dan_dapat_menandai_semua_dibaca(): void
    {
        $admin = User::factory()->create(['level' => 'admin']);
        $userBaru = User::factory()->create([
            'name'  => 'Pendaftar Baru',
            'email' => 'pendaftar@mail.ugm.ac.id',
            'level' => 'user',
        ]);

        $admin->notifyNow(new UserBaruNotification($userBaru));

        $this->assertEquals(1, $admin->fresh()->unreadNotifications()->count());

        $response = $this->actingAs($admin)->get('/rents');
        $response->assertStatus(200);
        $response->assertSee('Tandai semua dibaca');
        $response->assertSee('Notifikasi (1 belum dibaca)');
        $response->assertSee('Pengguna baru mendaftar via Google: Pendaftar Baru');

        $markResponse = $this->actingAs($admin)->post('/notifikasi/baca-semua');
        $markResponse->assertRedirect();
        $markResponse->assertSessionHas('pesan');

        $this->assertEquals(0, $admin->fresh()->unreadNotifications()->count());
    }

    public function test_mailable_markdown_selamat_datang_dan_login_baru_dapat_dirender(): void
    {
        $user = User::factory()->create([
            'name'  => 'Budi Santoso',
            'email' => 'budi@mail.ugm.ac.id',
            'level' => 'user',
        ]);

        $welcomeMail = new SelamatDatangMail($user);
        $welcomeMail->assertSeeInHtml('Selamat Datang, Budi Santoso!');
        $welcomeMail->assertSeeInHtml('budi@mail.ugm.ac.id');
        $welcomeMail->assertSeeInHtml('Buka Dashboard Rental');

        $loginMail = new LoginBaruMail($user, '2026-12-06 10:30:00', '127.0.0.1');
        $loginMail->assertSeeInHtml('Budi Santoso');
        $loginMail->assertSeeInHtml('2026-12-06 10:30:00');
        $loginMail->assertSeeInHtml('127.0.0.1');
    }

    public function test_halaman_rents_wajib_login(): void
    {
        $this->get('/rents')->assertRedirect('/login');
    }
}
