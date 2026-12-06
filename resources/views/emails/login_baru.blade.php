<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Pemberitahuan Login Baru</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333; line-height: 1.6; padding: 20px;">
    <h3>Halo, {{ $user->name }}!</h3>
    <p>Akun Anda (<b>{{ $user->email }}</b>) baru saja login ke <b>{{ config('app.name') }}</b>:</p>
    <ul>
        <li><b>Waktu Login:</b> {{ $waktuLogin }}</li>
        <li><b>Alamat IP:</b> {{ $ipAddress ?? '-' }}</li>
    </ul>
    <p>Jika aktivitas ini bukan Anda, segera hubungi administrator.</p>
    <br>
    <p>Salam,<br><b>Tim {{ config('app.name') }}</b></p>
</body>
</html>
