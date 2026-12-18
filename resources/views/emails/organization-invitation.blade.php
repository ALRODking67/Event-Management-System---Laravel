
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Undangan Organisasi EMS</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f4f6fb; padding: 30px;">
    <div style="max-width: 560px; margin: auto; background: white; padding: 30px; border-radius: 12px;">

        <h2 style="color: #2f65f6;">Event Management System</h2>

        <h3>Anda Mendapatkan Undangan!</h3>

        <p>Halo,</p>

        <p>
            Anda diundang untuk bergabung dengan organisasi
            <strong>{{ $organization->name }}</strong>
            sebagai <strong>{{ $invitation->role->role_name }}</strong>.
        </p>

        <p>
            Silakan klik tombol berikut untuk menerima undangan:
        </p>

        <div style="margin: 30px 0;">
            <a href="{{ $acceptUrl }}"
               style="background: #2f65f6; color: white; padding: 13px 24px;
                      text-decoration: none; border-radius: 7px;">
                Terima Undangan
            </a>
        </div>

        <p>
            Undangan berlaku sampai:
            <strong>{{ $invitation->expires_at->format('d-m-Y H:i') }}</strong>
        </p>

        <p>
            Jika tombol tidak berfungsi, salin tautan berikut ke browser:
        </p>

        <p style="word-break: break-all;">
            <a href="{{ $acceptUrl }}">{{ $acceptUrl }}</a>
        </p>

        <hr>

        <p style="font-size: 12px; color: #777;">
            Email ini dikirim secara otomatis oleh Event Management System.
            Jika Anda tidak merasa menerima undangan ini, abaikan email ini.
        </p>
    </div>
</body>
</html>
