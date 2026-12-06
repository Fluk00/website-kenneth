@php
  $__bl = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
  $__tgl = trim((string) ($ev->p3 ?? ''));
  $__d = null; $__m = null; $__y = null;
  if (preg_match('/^(\d{4})-(\d{2})-(\d{2})/', $__tgl, $__x)) { $__y = $__x[1]; $__m = $__bl[(int) $__x[2] - 1] ?? ''; $__d = (int) $__x[3]; }
  $__desk = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) ($ev->p2 ?? ''))))), 160);
@endphp
<div class="ev">
  <div class="date">@if ($__d)<small>{{ $__m }}</small><b>{{ $__d }}</b><small style="font-weight:600;letter-spacing:0;color:var(--ink-muted)">{{ $__y }}</small>@else<b style="font-size:14px;text-align:center;line-height:1.2">{{ $__tgl }}</b>@endif</div>
  <div class="grow"><b>{{ $ev->p1 ?? '' }}</b><div class="meta">
    @if (!empty($ev->p4))<span>@include('v2._ic', ['icn' => 'pin', 'isz' => 14]){{ $ev->p4 }}</span>@endif
  </div>
  @if ($__desk !== '')<p class="small muted" style="margin-top:4px">{{ $__desk }}</p>@endif
  </div>
</div>
