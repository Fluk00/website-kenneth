@extends('layouts.app')

@section('content')
<main class="h-100 has-header">
    <header class="header position-fixed">
        <div class="row">
            <div class="col-auto">
                <a href="javascript:void(0)" target="_self" class="btn btn-light btn-44 menu-btn"><i class="bi bi-list"></i></a>
            </div>
            <div class="col align-self-center text-center"><h5>Langganan & Tagihan</h5></div>
            <div class="col-auto"></div>
        </div>
    </header>
    <div class="main-container container">

        @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

        @if (!$sub)
            <div class="alert alert-info">Gereja ini belum terdaftar di sistem langganan. Hubungi pengelola inChurch.</div>
        @else
            @php
                $label = ['trial' => 'Masa percobaan', 'active' => 'Aktif', 'invoiced' => 'Menunggu pembayaran', 'readonly' => 'Hanya-baca', 'cancelled' => 'Berhenti'];
                $badge = ['trial' => 'info', 'active' => 'success', 'invoiced' => 'warning', 'readonly' => 'danger', 'cancelled' => 'secondary'];
                $rp = function ($n) { return 'Rp' . number_format($n, 0, ',', '.'); };
            @endphp

            @if ($sub->status === 'readonly')
                <div class="alert alert-danger">Akun dalam mode hanya-baca karena tagihan belum terverifikasi. Bayar invoice di bawah untuk membuka kembali. Data Anda aman dan bisa diekspor.</div>
            @endif

            <div class="card mb-3"><div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary mb-0 small">Paket</p>
                        <h4 class="mb-0">{{ $plan ? $plan->name : $sub->plan_code }}</h4>
                    </div>
                    <span class="badge bg-{{ $badge[$sub->status] ?? 'secondary' }}">{{ $label[$sub->status] ?? $sub->status }}</span>
                </div>
                @if ($sub->status === 'trial')
                    <p class="mt-3 mb-0">Sisa masa percobaan: <b>{{ $trial_left }} hari</b> (sampai {{ \Carbon\Carbon::parse($sub->trial_ends_at)->format('d M Y') }}). Selama trial semua fitur Pro terbuka dan tidak ada biaya.</p>
                @elseif ($sub->period_end)
                    <p class="mt-3 mb-0">Periode berjalan berakhir {{ \Carbon\Carbon::parse($sub->period_end)->format('d M Y') }}. Tagihan terbit di akhir periode.</p>
                @endif
            </div></div>

            <div class="card mb-3"><div class="card-body">
                <h6>Estimasi tagihan periode ini</h6>
                <table class="table table-sm mb-0">
                    <tr><td>Harga paket {{ $plan ? $plan->name : '' }}</td><td class="text-end">{{ $rp($estimate['base']) }}</td></tr>
                    <tr><td>Jemaat aktif {{ $estimate['members'] }} (kuota {{ $plan ? $plan->quota_members : '-' }}), kelebihan {{ $estimate['extra'] }}</td><td class="text-end">{{ $rp($estimate['overage']) }}</td></tr>
                    <tr class="fw-bold"><td>Perkiraan total (belum PPN)</td><td class="text-end">{{ $rp($estimate['base'] + $estimate['overage']) }}</td></tr>
                </table>
                <p class="small text-secondary mb-0 mt-2">Angka ini estimasi. Tagihan resmi dihitung saat invoice terbit.</p>
            </div></div>

            @if (isset($open_invoice) && $open_invoice)
                <div class="card mb-3 border-warning"><div class="card-body">
                    <h6>Invoice menunggu pembayaran</h6>
                    <p class="mb-2">{{ $open_invoice->number }} &middot; <b>{{ $rp($open_invoice->total) }}</b></p>
                    <button class="btn btn-warning" id="pay-btn">Bayar sekarang</button>
                </div></div>
            @endif

            <div class="card mb-3"><div class="card-body">
                <h6>Ganti paket</h6>
                <p class="small text-secondary">Perubahan berlaku mulai tagihan berikutnya.</p>
                <form method="POST" action="{{ url('/billing/plan') }}">
                    {{ csrf_field() }}
                    <div class="input-group">
                        <select name="plan" class="form-select">
                            @foreach ($plans as $p)
                                <option value="{{ $p->code }}" {{ $p->code === $sub->plan_code ? 'selected' : '' }}>{{ $p->name }} - {{ $rp($p->price) }}/bln, kuota {{ $p->quota_members }} jemaat</option>
                            @endforeach
                        </select>
                        <button class="btn btn-primary" type="submit">Simpan</button>
                    </div>
                </form>
            </div></div>

            <div class="card mb-3"><div class="card-body">
                <h6>Riwayat invoice</h6>
                @if (count($invoices) === 0)
                    <p class="text-secondary mb-0">Belum ada invoice.</p>
                @else
                    <div class="table-responsive"><table class="table table-sm mb-0">
                        <thead><tr><th>No.</th><th>Terbit</th><th class="text-end">Total</th><th>Status</th></tr></thead>
                        @foreach ($invoices as $inv)
                            <tr>
                                <td>{{ $inv->number }}</td>
                                <td>{{ \Carbon\Carbon::parse($inv->issued_at)->format('d M Y') }}</td>
                                <td class="text-end">{{ $rp($inv->total) }}</td>
                                <td>{{ $inv->status === 'paid' ? 'Lunas' : 'Belum bayar' }}</td>
                            </tr>
                        @endforeach
                    </table></div>
                @endif
            </div></div>

            <div class="card mb-5"><div class="card-body">
                <h6>Ekspor data</h6>
                <p class="small text-secondary">Unduh data jemaat (CSV). Tetap bisa dipakai saat mode hanya-baca. Data disimpan 6 bulan setelah langganan berhenti.</p>
                <a class="btn btn-outline-primary" href="{{ url('/export/members') }}">Unduh data jemaat</a>
            </div></div>
        @endif

    </div>
</main>
@endsection

@section('script')
@if (isset($open_invoice) && $open_invoice && $open_invoice->snap_token)
<script src="{{ $snap_js }}" data-client-key="{{ $client_key }}"></script>
<script>
    document.getElementById('pay-btn').addEventListener('click', function () {
        // Status lunas hanya ditentukan webhook di server. Callback ini cuma menyegarkan halaman.
        snap.pay({!! json_encode($open_invoice->snap_token) !!}, {
            onSuccess: function () { location.reload(); },
            onPending: function () { location.reload(); },
            onError: function () { alert('Pembayaran gagal. Coba lagi.'); }
        });
    });
</script>
@endif
@endsection
