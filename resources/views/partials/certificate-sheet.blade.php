@php
    $w = $preview['width'];
    $h = $preview['height'];
    $theme = $preview['theme'];
@endphp

<div class="sc-cert-sheet"
     style="aspect-ratio: {{ $w }} / {{ $h }}; background: {{ $theme['background'] }}; color: {{ $theme['text'] }};">
    @if (! empty($preview['background']))
        <img src="{{ $preview['background'] }}" alt="" class="sc-cert-bg">
    @endif

    @if ($preview['showFrame'])
        <div class="sc-cert-frame" aria-hidden="true">
            @if ($theme['legacy'])
                <div class="sc-cert-frame-part"
                     style="left: {{ 8 / $w * 100 }}%; top: {{ 8 / $h * 100 }}%; width: {{ ($w - 16) / $w * 100 }}%; height: {{ ($h - 16) / $h * 100 }}%; border: 1px solid {{ $theme['frame'] }};"></div>
            @else
                @foreach ($preview['frameLines'] as [$fx, $fy, $fw, $fh, $tone])
                    <div class="sc-cert-frame-part"
                         style="left: {{ $fx / $w * 100 }}%; top: {{ $fy / $h * 100 }}%; width: {{ $fw / $w * 100 }}%; height: {{ $fh / $h * 100 }}%; background: {{ $theme[$tone] }};"></div>
                @endforeach
            @endif
        </div>
    @endif

    <div class="sc-cert-nodes">
        @foreach ($preview['elements'] as $el)
            @if ($el['type'] === 'qr')
                <div class="sc-cert-node is-qr"
                     style="left: {{ $el['left'] }}%; top: {{ $el['top'] }}%; width: {{ $el['width'] }}%; height: {{ $el['height'] }}%;">
                    <img src="{{ $el['src'] }}" alt="QR Verifikasi" style="border: {{ $el['border'] }}; background: #ffffff;">
                </div>
            @elseif ($el['type'] === 'image')
                <div class="sc-cert-node is-img"
                     style="left: {{ $el['left'] }}%; top: {{ $el['top'] }}%; width: {{ $el['width'] }}%; height: {{ $el['height'] }}%;">
                    <img src="{{ $el['src'] }}" alt="{{ $el['label'] }}">
                </div>
            @else
                <div class="sc-cert-node"
                     style="left: {{ $el['left'] }}%; top: {{ $el['top'] }}%; width: {{ $el['width'] }}%; height: {{ $el['height'] }}%; font-family: {{ $el['fontFamily'] }}; font-size: {{ $el['fontSizeCqw'] }}cqw; text-align: {{ $el['align'] }}; color: {{ $el['color'] }};">
                    <span>{!! nl2br(e($el['text']), false) !!}</span>
                </div>
            @endif
        @endforeach
    </div>

    @if (! empty($revoked))
        <div class="sc-cert-watermark" aria-hidden="true">
            <span>DICABUT</span>
        </div>
    @endif
</div>
