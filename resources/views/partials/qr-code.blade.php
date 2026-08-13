@php
    $size = $size ?? 240;
    $class = $class ?? 'block h-auto w-full';
    $svg = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
        ->size($size)
        ->margin(1)
        ->errorCorrection('M')
        ->generate($person->qr_code);
@endphp
<img src="data:image/svg+xml;base64,{{ base64_encode($svg) }}"
    alt="QR code for {{ $person->full_name }}"
    width="{{ $size }}"
    height="{{ $size }}"
    class="{{ $class }}">