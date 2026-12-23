@php($v = (int) $v % 6)
@php($female = in_array($v, [2, 4]))
@php($shirt = ['#25304f', '#1f6f86', '#2b2f45', '#2e7d5b', '#3a3f63', '#8a3d52'][$v])
<svg viewBox="0 0 64 64" aria-hidden="true">
    @if($female)<path d="M17 46V24C17 5 47 5 47 24v22Z" fill="#1f2440"/>@endif
    <circle cx="32" cy="25" r="12" fill="#f4c29b"/>
    <path d="{{ $female ? 'M20 24c0-17 24-17 24 0-8 0-12-4-13-7-2 5-6 7-11 7Z' : 'M20 22c-1-17 25-18 24 0-4-1-5-5-6-7-4 4-10 5-18 7Z' }}" fill="#1f2440"/>
    @if(in_array($v, [1, 4]))<g fill="none" stroke="#1f2440" stroke-width="1.4"><circle cx="27" cy="26" r="4"/><circle cx="37" cy="26" r="4"/><path d="M31 26h2"/></g>@endif
    @if($v === 0)<path d="M22 29c2 12 18 12 20 0-4 6-16 6-20 0Z" fill="#1f2440"/>@endif
    <path d="M9 64c0-33 46-33 46 0Z" fill="{{ $shirt }}"/><path d="m26 40 6 7 6-7-3 24h-6Z" fill="#fff"/>
    @unless($female)<path d="m30 46 2-2 2 2 2 18h-8Z" fill="#12a594"/>@endunless
</svg>
