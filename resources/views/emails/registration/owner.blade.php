<!DOCTYPE html>
<html lang="id">
<body style="margin:0;padding:24px;background:#f4f1ee;font-family:Arial,Helvetica,sans-serif;color:#1b1c1c">
  <div style="max-width:560px;margin:0 auto;background:#fff;border-radius:12px;padding:28px">
    <p style="margin:0 0 6px;font-size:12px;font-weight:bold;letter-spacing:.08em;color:#c62828">PENDAFTARAN BARU</p>
    <h2 style="margin:0 0 16px;color:#001f3d">{{ $d['gereja'] }}</h2>
    <table style="width:100%;border-collapse:collapse;font-size:14px">
      <tr><td style="padding:6px 0;color:#6b7280;width:150px">Church Code</td><td style="padding:6px 0"><b>{{ $d['church_code'] }}</b></td></tr>
      <tr><td style="padding:6px 0;color:#6b7280">Alamat gereja</td><td style="padding:6px 0">{{ $d['alamat'] }}</td></tr>
      <tr><td style="padding:6px 0;color:#6b7280">Nama PIC</td><td style="padding:6px 0">{{ $d['nama'] }}</td></tr>
      <tr><td style="padding:6px 0;color:#6b7280">Email</td><td style="padding:6px 0">{{ $d['email'] }}</td></tr>
      <tr><td style="padding:6px 0;color:#6b7280">No. WhatsApp</td><td style="padding:6px 0">{{ $d['wa'] }}</td></tr>
      <tr><td style="padding:6px 0;color:#6b7280">Paket</td><td style="padding:6px 0">{{ strtoupper($d['paket']) }}</td></tr>
      @if(!empty($d['jemaat']))
      <tr><td style="padding:6px 0;color:#6b7280">Perkiraan jemaat</td><td style="padding:6px 0">{{ $d['jemaat'] }}</td></tr>
      @endif
      <tr><td style="padding:6px 0;color:#6b7280">Waktu</td><td style="padding:6px 0">{{ $d['waktu'] }}</td></tr>
    </table>
    <p style="margin:18px 0 0;font-size:13px;color:#6b7280">Status permintaan: <b>pending</b> (tabel reg_church_requests, id {{ $d['id'] }}).</p>
  </div>
</body>
</html>
