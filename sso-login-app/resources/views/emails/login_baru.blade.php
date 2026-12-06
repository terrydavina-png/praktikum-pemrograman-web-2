<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Login Baru</title></head>
<body style="font-family: Arial, sans-serif; color: #333;">
    <h2>Halo {{ $user->name }},</h2>
    <p>Akun Anda baru saja digunakan untuk login.</p>
    <ul>
        <li>Waktu : <b>{{ $waktu }}</b></li>
        <li>Alamat IP : <b>{{ $ip }}</b></li>
    </ul>
    <p>Jika ini bukan Anda, segera amankan akun Google Anda.</p>
</body>
</html>