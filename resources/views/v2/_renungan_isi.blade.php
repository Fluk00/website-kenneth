{{-- Isi satu renungan (dipakai /renungan dan halaman renungan untuk tamu). Butuh $d. --}}
@php
  $bersih = function ($html) {
    $t = preg_replace('#<(script|style|iframe)\b[^>]*>.*?</\1>#is', '', html_entity_decode((string) $html));
    $t = strip_tags($t, '<p><br><b><strong><i><em><u><ul><ol><li><blockquote>');
    $t = preg_replace('/\s(on\w+|style)\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $t);
    return trim($t);
  };
  $paragraf = function ($html) use ($bersih) {
    $t = $bersih($html);
    if ($t === '') return '';
    return preg_match('/<(p|ul|ol|blockquote)\b/i', $t) ? $t : '<p>' . nl2br($t) . '</p>';
  };
@endphp
    @if ($d && trim((string) ($d->namedevotional ?? '')) !== '' && ($d->id_devotional ?? '') !== '')
      @if (!empty($d->picturelink))
        <img src="{{ $d->picturelink }}" alt="" style="width:100%;max-height:320px;object-fit:cover;border-radius:18px" onerror="this.remove()">
      @endif
      <h1>{{ $d->namedevotional }}</h1>
      @if (!empty($d->verse) || !empty($d->versecontent))
        <div class="verse">
          @if (!empty($d->versecontent))<p style="font-weight:500;margin-bottom:6px">{!! $bersih($d->versecontent) !!}</p>@endif
          @if (!empty($d->verse))<span>{{ $d->verse }}</span>@endif
        </div>
      @endif
      <div class="body">
        {!! $paragraf($d->description ?? '') !!}
        {!! $paragraf($d->descriptionend1 ?? '') !!}
        {!! $paragraf($d->descriptionend2 ?? '') !!}
        {!! $paragraf($d->descriptionend ?? '') !!}
      </div>
      @if (trim(strip_tags((string) ($d->pray ?? ''))) !== '')
        <div class="verse"><p style="font-weight:600;margin-bottom:6px">Doa</p>{!! $paragraf($d->pray) !!}</div>
      @endif
      @if (!empty($d->author))
        <div class="person">
          @if (!empty($d->authorpicture))<img class="avatar sm" src="{{ $d->authorpicture }}" alt="" style="object-fit:cover" onerror="this.style.visibility='hidden'">@else<span class="avatar sm">{{ mb_strtoupper(mb_substr($d->author, 0, 1)) }}</span>@endif
          <div class="grow"><b>{{ $d->author }}</b><span>Penulis renungan</span></div>
        </div>
      @endif
    @else
      <div class="card"><div class="empty"><span class="ib">@include('v2._ic', ['icn' => 'book'])</span><p>Belum ada renungan untuk tanggal ini.</p></div></div>
    @endif

