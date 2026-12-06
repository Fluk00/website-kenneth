@extends('layouts.v2')
@section('title', 'Bantuan')

@php
  $faq = [
    ['Akun', [
      ['Bagaimana cara masuk?', 'Masuk memakai email yang didaftarkan dan kata sandi yang Anda buat dari link aktivasi.'],
      ['Saya lupa kata sandi.', 'Hubungi admin gereja Anda untuk mengatur ulang kata sandi, atau kirim email ke cc@integrated.church.'],
      ['Bagaimana mengganti foto, nomor HP, atau email?', 'Buka Profil, lalu pilih Ubah profil. Perubahan tersimpan langsung.'],
    ]],
    ['Renungan dan acara', [
      ['Di mana renungan hari ini?', 'Buka menu Renungan. Pakai tombol tanggal untuk membaca renungan hari sebelumnya.'],
      ['Saya tidak mau menerima pemberitahuan renungan.', 'Buka Pengaturan, lalu matikan Pemberitahuan renungan.'],
      ['Acara gereja dilihat di mana?', 'Menu Acara menampilkan semua acara mendatang beserta tanggal dan tempatnya.'],
    ]],
    ['Jemaat dan privasi', [
      ['Siapa yang bisa melihat profil saya?', 'Admin gereja selalu bisa. Jemaat lain hanya bisa bila Profil publik di Pengaturan menyala.'],
      ['Data saya salah, bagaimana memperbaikinya?', 'Ubah sendiri di Ubah profil. Untuk data keluarga, pelayanan, atau komisi, minta admin gereja memperbaikinya.'],
    ]],
    ['Tagihan gereja', [
      ['Kenapa muncul pesan "Layanan gereja dijeda"?', 'Tagihan langganan gereja belum dibayar. Siapa pun di gereja bisa membayar lewat tombol Bayar sekarang, dan akses langsung terbuka setelah pembayaran diterima.'],
      ['Apa yang terjadi bila tagihan tidak dibayar?', 'Setelah 2 bulan menunggak, akun gereja dinonaktifkan. Email peringatan dikirim 7 hari dan 2 hari sebelumnya. Data gereja tidak dihapus.'],
    ]],
  ];
@endphp

@section('content')
  <div class="page-head"><div><h1>Bantuan</h1><p>Pertanyaan yang sering ditanyakan</p></div></div>
  <div class="narrow">
    @foreach ($faq as $grup)
      <section class="card">
        <h2 class="card-title">{{ $grup[0] }}</h2>
        <div class="faq">
          @foreach ($grup[1] as $qa)
            <details><summary>{{ $qa[0] }}</summary><p>{{ $qa[1] }}</p></details>
          @endforeach
        </div>
      </section>
    @endforeach
    <section class="card tone-soft"><b>Masih butuh bantuan?</b><p class="muted">Hubungi admin gereja Anda atau buka halaman <a class="link" href="{{ url('contact') }}">Kontak</a>.</p></section>
  </div>
@endsection
