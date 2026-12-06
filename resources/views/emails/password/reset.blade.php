<!DOCTYPE html>
<html lang="id">
<body style="margin:0;padding:24px;background:#f4f6f9;font-family:Arial,Helvetica,sans-serif;color:#1b1c1c">
  <div style="max-width:560px;margin:0 auto;background:#fff;border-radius:12px;padding:28px">
    <p style="margin:0 0 18px;font-size:20px;color:#001f3d"><b>in</b>Church</p>
    <h2 style="margin:0 0 12px;color:#001f3d">Atur ulang kata sandi</h2>
    <p style="font-size:15px;line-height:1.6;margin:0 0 14px">Halo{{ $nama !== '' ? ' ' . $nama : '' }},</p>
    <p style="font-size:15px;line-height:1.6;margin:0 0 20px">Kami menerima permintaan untuk membuat kata sandi baru akun inChurch Anda. Klik tombol di bawah untuk melanjutkan.</p>
    <p style="margin:0 0 20px">
      <a href="{{ $url }}" style="display:inline-block;background:#001f3d;color:#fff;text-decoration:none;font-weight:bold;padding:14px 22px;border-radius:10px">Buat kata sandi baru</a>
    </p>
    <p style="font-size:13px;line-height:1.6;color:#6b7280;margin:0 0 6px">Link berlaku {{ $menit }} menit dan hanya bisa dipakai sekali. Bila tombol tidak bisa diklik, salin alamat ini ke browser:</p>
    <p style="font-size:12px;word-break:break-all;color:#14629b;margin:0 0 16px">{{ $url }}</p>
    <p style="font-size:13px;color:#6b7280;margin:18px 0 0">Bila Anda tidak meminta ini, abaikan email ini. Kata sandi Anda tidak berubah.</p>
  </div>
</body>
</html>
