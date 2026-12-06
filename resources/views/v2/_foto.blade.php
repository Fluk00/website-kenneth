@php
  $__src = trim((string) ($src ?? ''));
  if ($__src !== '' && !preg_match('#^(https?:)?//#', $__src) && strpos($__src, 'data:') !== 0) { $__src = url(ltrim(preg_replace('#^(\.\./)+#', '', $__src), '/')); }
  $__nm = trim((string) ($nama ?? ''));
  $__ini = collect(preg_split('/\s+/', $__nm))->filter()->take(2)->map(function ($w) { return mb_strtoupper(mb_substr($w, 0, 1)); })->implode('') ?: '?';
@endphp
<span class="avatar {{ $ukuran ?? '' }}" style="position:relative;overflow:hidden">{{ $__ini }}@if ($__src !== '')<img src="{{ $__src }}" alt="" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover" onerror="this.remove()">@endif</span>
