<x-mail::message>
# Selamat Datang, {{ $user->name }}!

Terima kasih telah bergabung di **{{ config('app.name') }}** menggunakan akun Google Anda ({{ $user->email }}).

Mulai sekarang Anda dapat login langsung menggunakan tombol **Login dengan Google** tanpa perlu mengingat kata sandi.

<x-mail::button :url="url('/rents')">
Buka Dashboard Rental
</x-mail::button>

Salam hangat,<br>
**Tim {{ config('app.name') }}**
</x-mail::message>
