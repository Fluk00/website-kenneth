@extends('layouts.app')

@section('content')
<main class="h-100 has-header">
    <header class="header position-fixed">
        <div class="row">
            <div class="col-auto">
                <a href="javascript:void(0)" target="_self" class="btn btn-light btn-44 menu-btn"><i class="bi bi-list"></i></a>
            </div>
            <div class="col align-self-center text-center"><h5>Panel Pemilik</h5></div>
            <div class="col-auto"></div>
        </div>
    </header>
    <div class="main-container container">

        @php $rp = function ($n) { return 'Rp' . number_format($n, 0, ',', '.'); }; @endphp

        <div class="row mb-3">
            <div class="col-6 col-md-3 mb-2"><div class="card"><div class="card-body"><p class="small text-secondary mb-0">Pendapatan bulanan berulang</p><h5 class="mb-0">{{ $rp($mrr) }}</h5></div></div></div>
            <div class="col-6 col-md-3 mb-2"><div class="card"><div class="card-body"><p class="small text-secondary mb-0">Gereja trial</p><h5 class="mb-0">{{ $counts['trial'] }}</h5></div></div></div>
            <div class="col-6 col-md-3 mb-2"><div class="card"><div class="card-body"><p class="small text-secondary mb-0">Gereja berbayar</p><h5 class="mb-0">{{ $counts['active'] + $counts['invoiced'] }}</h5></div></div></div>
            <div class="col-6 col-md-3 mb-2"><div class="card"><div class="card-body"><p class="small text-secondary mb-0">Tagihan belum dibayar</p><h5 class="mb-0">{{ $rp($unpaid) }}</h5></div></div></div>
        </div>

        <div class="card mb-3"><div class="card-body">
            <h6>Daftar gereja</h6>
            <div class="table-responsive"><table class="table table-sm mb-0">
                <thead><tr><th>ID</th><th>Paket</th><th>Status</th><th>Trial/Periode berakhir</th><th>Email tagihan</th></tr></thead>
                @foreach ($rows as $r)
                    <tr>
                        <td>{{ $r->id_church }}</td>
                        <td>{{ $r->plan_name }}</td>
                        <td>{{ $r->status }}</td>
                        <td>{{ $r->status === 'trial' ? $r->trial_ends_at : $r->period_end }}</td>
                        <td>{{ $r->billing_email }}</td>
                    </tr>
                @endforeach
            </table></div>
        </div></div>

        <div class="card mb-5"><div class="card-body">
            <h6>Pendapatan per bulan (lunas)</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Bulan</th><th>Invoice</th><th class="text-end">Jumlah</th></tr></thead>
                @forelse ($revenue as $v)
                    <tr><td>{{ $v->bulan }}</td><td>{{ $v->n }}</td><td class="text-end">{{ $rp($v->jumlah) }}</td></tr>
                @empty
                    <tr><td colspan="3" class="text-secondary">Belum ada pembayaran.</td></tr>
                @endforelse
            </table>
        </div></div>
    </div>
</main>
@endsection
