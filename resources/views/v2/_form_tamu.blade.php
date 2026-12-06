{{-- Isi formulir tamu (dipakai /guest-form publik dan /guest-entry). Nama kolom sama dengan GuestController. --}}
@if (session('success'))
  <div class="alert alert-ok" role="status">@include('v2._ic', ['icn' => 'check', 'isz' => 18])Terima kasih, data Anda sudah kami terima. Selamat beribadah!</div>
@endif
@if ($errors->any())
  <div class="alert alert-error" role="alert">{{ $errors->first() }}</div>
@endif
<form method="POST" action="{{ $aksiForm }}" enctype="multipart/form-data" class="gf-form" id="gf-form">
  @csrf
  @if (isset($ts))<input type="hidden" name="ts" value="{{ $ts }}">@endif
  {{-- jebakan bot: harus kosong --}}
  <div aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

  <div class="field"><label for="gf-nama">Nama lengkap</label><div class="control"><input id="gf-nama" name="guestname" required maxlength="100" autocomplete="name" value="{{ old('guestname') }}"></div></div>
  <div class="field"><label for="gf-hp">No. HP / WhatsApp</label><div class="control"><input id="gf-hp" name="mobile" type="tel" inputmode="tel" required maxlength="30" autocomplete="tel" placeholder="08xx xxxx xxxx" value="{{ old('mobile') }}"></div></div>
  <div class="field"><label for="gf-org">Asal gereja / organisasi</label><div class="control"><select id="gf-org" name="id_organization">
    <option value="1">Tidak ada / umum</option>
    @php $orgPilih = (string) old('id_organization', request('org')); @endphp
    @foreach ($organizations as $o)
      @php $oid = $o->id_church ?? $o->id_organization ?? $o->id ?? ''; $onm = $o->namechurch ?? $o->name ?? $o->organization ?? ''; @endphp
      @if ((string) $oid !== '' && (string) $oid !== '1')<option value="{{ $oid }}" @if ($orgPilih === (string) $oid) selected @endif>{{ $onm }}</option>@endif
    @endforeach
  </select></div></div>
  <div class="field"><label for="gf-alamat">Alamat <span class="opt">(opsional)</span></label><div class="control"><input id="gf-alamat" name="address" maxlength="255" autocomplete="street-address" value="{{ old('address') }}"></div></div>
  <div class="field"><label for="gf-cat">Catatan <span class="opt">(opsional)</span></label><div class="control"><input id="gf-cat" name="remark" maxlength="255" placeholder="Misalnya: pertama kali datang, diajak keluarga" value="{{ old('remark') }}"></div></div>
  <div class="field">
    <label>Foto <span class="opt">(opsional)</span></label>
    <label class="gf-foto"><input type="file" name="photo" accept="image/*" id="gf-file" hidden><span id="gf-foto-teks">Pilih foto atau ambil dari kamera</span></label>
    <span class="hint">JPG/PNG, maksimal 5 MB.</span>
  </div>
  <button class="btn btn-primary btn-lg btn-block" type="submit" id="gf-kirim">Kirim</button>
</form>
<style>
  .gf-form { display: flex; flex-direction: column; gap: 14px; position: relative; }
  .gf-foto { display: flex; align-items: center; justify-content: center; min-height: 52px; border: 1.5px dashed var(--line, #d6dce5); border-radius: 12px; padding: 12px; cursor: pointer; color: var(--ink-soft); font-size: 14px; text-align: center; }
  .gf-foto:hover { border-color: var(--navy-700, #1e4f86); }
  .control select { -webkit-appearance: none; appearance: none; display: block; width: 100%; height: auto; border: 0; border-radius: 0; outline: none; padding: 12px 28px 12px 0; font: inherit; font-size: 14.5px; line-height: 1.5; color: inherit; cursor: pointer; background: transparent url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1.5l5 5 5-5' fill='none' stroke='%2364748b' stroke-width='1.6' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E") no-repeat right 4px center; }
  @media (max-width: 760px) { .control input, .control select { font-size: 16px; } }
</style>
<script>
  (function () {
    var f = document.getElementById('gf-file'), t = document.getElementById('gf-foto-teks');
    f.addEventListener('change', function () {
      if (!f.files[0]) { t.textContent = 'Pilih foto atau ambil dari kamera'; return; }
      if (f.files[0].size > 5 * 1024 * 1024) { t.textContent = 'Foto terlalu besar (maks. 5 MB). Pilih foto lain.'; f.value = ''; return; }
      t.textContent = f.files[0].name;
    });
    document.getElementById('gf-form').addEventListener('submit', function () { var b = document.getElementById('gf-kirim'); b.disabled = true; b.textContent = 'Mengirim…'; });
  })();
</script>
