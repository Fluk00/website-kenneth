<!DOCTYPE html>
<html lang="id">
<body style="margin:0;padding:24px;background:#f4f1ee;font-family:Arial,Helvetica,sans-serif;color:#1b1c1c">
  <div style="max-width:560px;margin:0 auto;background:#fff;border-radius:12px;padding:28px">
    <p style="margin:0 0 18px;font-size:20px;color:#001f3d"><b>in</b>Church</p>
    <h2 style="margin:0 0 12px;color:#001f3d">Pendaftaran Anda kami terima</h2>
    <p style="font-size:15px;line-height:1.6;margin:0 0 14px">Halo {{ $d['nama'] }},</p>
    <p style="font-size:15px;line-height:1.6;margin:0 0 14px">
      Terima kasih telah mendaftarkan <b>{{ $d['gereja'] }}</b> untuk masa bebas pakai 60 hari inChurch.
      Data gereja Anda sedang kami verifikasi. Setelah akun gereja aktif, kami akan mengirim informasi masuk ke email ini.
    </p>
    <table style="width:100%;border-collapse:collapse;font-size:14px;margin:0 0 16px">
      <tr><td style="padding:6px 0;color:#6b7280;width:150px">Kode pendaftaran</td><td style="padding:6px 0"><b>{{ $d['church_code'] }}</b></td></tr>
      <tr><td style="padding:6px 0;color:#6b7280">Paket setelah 60 hari</td><td style="padding:6px 0">{{ ucfirst($d['paket']) }}</td></tr>
    </table>
    <p style="font-size:14px;line-height:1.6;margin:0 0 8px">Pakai dulu, bayar belakangan: tidak perlu kartu kredit atau pembayaran di awal.</p>
    <p style="font-size:13px;color:#6b7280;margin:18px 0 0">Bila Anda tidak merasa mendaftar, abaikan email ini.</p>
  </div>
</body>
</html>
