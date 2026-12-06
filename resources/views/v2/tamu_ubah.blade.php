@extends('layouts.v2')
@section('title', 'Ubah data tamu')

@php
  $idGereja = trim((string) ($g->id_church ?? ''));
@endphp

@section('content')
  <div class="page-head">
    <div><a class="crumb" href="{{ url('profile-guest/' . $id) }}">@include('v2._ic', ['icn' => 'back', 'isz' => 16])Data tamu</a><h1>Ubah data tamu</h1></div>
  </div>

  <div class="narrow">
    @if ($errors->any())<div class="alert alert-error" role="alert">{{ $errors->first() }}</div>@endif

    <form class="card tu-form" method="POST" action="{{ url('edit-guest/' . $id) }}">
      @csrf
      <div class="field"><label for="tu-nama">Nama tamu</label><div class="control"><input id="tu-nama" name="nameguest" required maxlength="100" value="{{ old('nameguest', $n('nameguest')) }}"></div></div>
      <div class="field"><label for="tu-hp">No. HP <span class="opt">(opsional)</span></label><div class="control"><input id="tu-hp" name="phone" type="tel" inputmode="tel" maxlength="30" value="{{ old('phone', $n('phone')) }}"></div></div>
      <div class="field"><label for="tu-gereja">Asal gereja / organisasi</label><div class="control">
        <select id="tu-gereja" name="id_church" required>
          @if ($idGereja === '' || !isset($gereja[$idGereja]))<option value="{{ $idGereja }}">{{ $n('namechurch') !== '' ? $n('namechurch') : 'Pilih gereja' }}</option>@endif
          @foreach ($gereja as $gv => $gl)<option value="{{ $gv }}" @if ((string) old('id_church', $idGereja) === (string) $gv) selected @endif>{{ $gl }}</option>@endforeach
        </select>
      </div></div>
      <div class="field"><label for="tu-alamat">Alamat <span class="opt">(opsional)</span></label><div class="control"><input id="tu-alamat" name="address" maxlength="200" value="{{ old('address', $n('address')) }}"></div></div>
      <div class="field"><label for="tu-cat">Catatan <span class="opt">(opsional)</span></label><div class="control"><input id="tu-cat" name="noteguest" maxlength="200" value="{{ old('noteguest', $n('noteguest')) }}"></div></div>
      <div class="field"><label for="tu-ket">Keterangan <span class="opt">(opsional)</span></label><div class="control"><textarea id="tu-ket" name="description" rows="3" maxlength="2000">{{ old('description', $desc) }}</textarea></div></div>
      @if ($n('numberguest') !== '')<p class="small muted">No. tamu: {{ $n('numberguest') }}</p>@endif
      <div class="tu-act">
        <a class="btn btn-secondary" href="{{ url('profile-guest/' . $id) }}">Batal</a>
        <button class="btn btn-primary" type="submit">Simpan</button>
      </div>
    </form>

    <form class="card tu-hapus" method="POST" action="{{ url('edit-guest/' . $id . '/hapus') }}" id="tu-hapus">
      @csrf
      <div><b>Hapus data tamu</b><p class="small muted">Data tamu ini akan dihapus dari daftar.</p></div>
      <div class="tu-konf">
        <button type="button" class="btn btn-secondary btn-sm" id="tu-hapus-1">Hapus…</button>
        <span id="tu-hapus-2" hidden><button type="button" class="btn btn-secondary btn-sm" id="tu-hapus-batal">Batal</button> <button type="submit" class="btn btn-sm" style="background:#b42318;color:#fff">Ya, hapus</button></span>
      </div>
    </form>
  </div>

  <style>
    .tu-form { display: flex; flex-direction: column; gap: 14px; }
    .tu-act { display: flex; justify-content: flex-end; gap: 10px; }
    .tu-hapus { display: flex !important; flex-direction: row !important; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; text-align: left; }
    .control select { appearance: auto; }
  </style>
  <script>
    (function () {
      var a = document.getElementById('tu-hapus-1'), b = document.getElementById('tu-hapus-2');
      a.onclick = function () { a.hidden = true; b.hidden = false; };
      document.getElementById('tu-hapus-batal').onclick = function () { b.hidden = true; a.hidden = false; };
    })();
  </script>
@endsection
