<?php

namespace App\Http\Controllers;

use App\Jobs\KirimEmailSelamatDatang;
use App\Mail\LoginBaruMail;
use App\Models\User;
use App\Notifications\UserBaruNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')
            ->with(['hd' => 'mail.ugm.ac.id'])
            ->redirect();
    }

    public function callback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')
                ->with('error', 'Login dengan Google gagal atau dibatalkan. Silakan coba lagi.');
        }

        $email = strtolower((string) $googleUser->getEmail());

        if (! str_ends_with($email, '@mail.ugm.ac.id')) {
            return redirect()->route('login')
                ->with('error', 'Akses ditolak! Hanya akun resmi @mail.ugm.ac.id yang diizinkan masuk.');
        }

        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $email)
            ->first();

        $userBaru = false;

        if (! $user) {
            $user = User::create([
                'name'              => $googleUser->getName(),
                'email'             => $email,
                'google_id'         => $googleUser->getId(),
                'avatar'            => $googleUser->getAvatar(),
                'level'             => 'user',
                'email_verified_at' => now(),
            ]);
            $userBaru = true;
        } else {
            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar'    => $googleUser->getAvatar(),
            ]);
        }

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        if ($userBaru) {
            KirimEmailSelamatDatang::dispatch($user);

            User::where('level', 'admin')->get()->each(function (User $admin) use ($user) {
                $admin->notify(new UserBaruNotification($user));
            });
        }

        Mail::to($user->email)->queue(
            new LoginBaruMail($user, now()->format('d/m/Y H:i:s'), $request->ip())
        );

        return redirect()->intended('/rents')
            ->with('pesan', 'Selamat datang, ' . $user->name . '!');
    }
}
