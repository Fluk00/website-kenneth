<!DOCTYPE html>
<html lang="id">
<body style="margin:0;padding:24px;background:#f4f6f9;font-family:Arial,Helvetica,sans-serif;color:#1b1c1c">
  <div style="max-width:560px;margin:0 auto;background:#fff;border-radius:12px;padding:28px">
    <p style="margin:0 0 18px;font-size:20px;color:#001f3d"><b>in</b>Church</p>
    <h2 style="margin:0 0 12px;color:#001f3d">Aktifkan akun Anda</h2>
    <p style="font-size:15px;line-height:1.6;margin:0 0 14px">Halo {{ $d['nama'] }},</p>
    <p style="font-size:15px;line-height:1.6;margin:0 0 14px">
      Terima kasih telah mendaftarkan <b>{{ $d['gereja'] }}</b> di inChurch.
      Klik tombol di bawah untuk mengaktifkan akun dan membuat kata sandi Anda.
    </p>
    <table style="width:100%;border-collapse:collapse;font-size:14px;margin:0 0 20px">
      <tr><td style="padding:6px 0;color:#6b7280;width:150px">Email untuk masuk</td><td style="padding:6px 0"><b>{{ $d['email'] }}</b></td></tr>
      @if (!empty($d['church_code']))
      <tr><td style="padding:6px 0;color:#6b7280">Kode pendaftaran</td><td style="padding:6px 0">{{ $d['church_code'] }}</td></tr>
      @endif
      <tr><td style="padding:6px 0;color:#6b7280">Paket setelah 60 hari</td><td style="padding:6px 0">{{ ucfirst($d['paket']) }}</td></tr>
    </table>
    <p style="margin:0 0 20px">
      <a href="{{ $d['activation_url'] }}" style="display:inline-block;background:#001f3d;color:#fff;text-decoration:none;font-weight:bold;padding:14px 22px;border-radius:10px">Aktifkan akun &amp; buat kata sandi</a>
    </p>
    <p style="font-size:13px;line-height:1.6;color:#6b7280;margin:0 0 6px">Link berlaku {{ $d['activation_hours'] }} jam dan hanya bisa dipakai sekali. Bila tombol tidak bisa diklik, salin alamat ini ke browser:</p>
    <p style="font-size:12px;word-break:break-all;color:#14629b;margin:0 0 16px">{{ $d['activation_url'] }}</p>
    <p style="font-size:14px;line-height:1.6;margin:0 0 8px">Pakai dulu, bayar belakangan: masa bebas pakai 60 hari dimulai setelah akun aktif.</p>
    <p style="font-size:13px;color:#6b7280;margin:18px 0 0">Bila Anda tidak merasa mendaftar, abaikan email ini. Akun tidak akan aktif tanpa link di atas.</p>
  </div>
</body>
</html>
