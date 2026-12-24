@if ($project['image'] ?? null)
    <img src="{{ asset($project['image']) }}" alt="Screenshot of {{ $project['title'] }}">
@else
<svg class="art" viewBox="0 0 640 440" role="img" aria-label="Illustration of {{ $project['title'] }}" preserveAspectRatio="xMidYMid slice">
    <rect class="f-hot" width="640" height="440"/>
    @switch($project['art'])
        @case('shop')
            <g class="float">
                <rect class="f-bg" x="60" y="54" width="520" height="420" rx="14"/>
                <rect class="f-ink" x="84" y="78" width="90" height="14" rx="7"/>
                <rect class="f-panel" x="300" y="74" width="170" height="22" rx="11"/>
                <circle class="f-accent" cx="540" cy="85" r="12"/>
                @foreach ([[84,120],[248,120],[412,120],[84,296],[248,296],[412,296]] as $n => [$x, $y])
                    <g class="pop" style="animation-delay: {{ $n * .45 }}s">
                        <rect class="f-panel" x="{{ $x }}" y="{{ $y }}" width="144" height="156" rx="10"/>
                        @if ($n % 3 === 0)<circle class="f-accent" cx="{{ $x + 72 }}" cy="{{ $y + 52 }}" r="32"/>
                        @elseif ($n % 3 === 1)<rect class="f-ink" x="{{ $x + 44 }}" y="{{ $y + 22 }}" width="56" height="60" rx="8"/>
                        @else<path class="f-hot" d="M{{ $x + 72 }} {{ $y + 18 }}l38 64h-76z"/>@endif
                        <rect class="f-ink" x="{{ $x + 16 }}" y="{{ $y + 106 }}" width="74" height="9" rx="4"/>
                        <rect class="f-dim" x="{{ $x + 16 }}" y="{{ $y + 126 }}" width="42" height="9" rx="4"/>
                    </g>
                @endforeach
            </g>
            @break
        @case('schedule')
            <rect class="f-bg" x="60" y="54" width="520" height="420" rx="14"/>
            @for ($d = 0; $d < 5; $d++)
                <rect class="{{ $d === 2 ? 'f-accent' : 'f-dim' }}" x="{{ 146 + $d * 84 }}" y="80" width="40" height="10" rx="5"/>
                <path class="s-line" d="M{{ 124 + $d * 84 }} 110V440"/>
            @endfor
            @for ($h = 0; $h < 5; $h++)
                <rect class="f-dim" x="80" y="{{ 124 + $h * 66 }}" width="26" height="8" rx="4"/>
                <path class="s-line" d="M124 {{ 110 + $h * 66 }}H560"/>
            @endfor
            @foreach ([[0,118,90,'f-hot'],[1,180,56,'f-panel2'],[1,316,96,'f-accent'],[2,140,120,'f-ink'],[3,206,70,'f-hot'],[3,320,60,'f-panel2'],[4,118,56,'f-accent'],[4,250,110,'f-panel2'],[0,290,80,'f-panel2']] as $n => [$d, $y, $h, $c])
                <rect class="grow {{ $c }}" style="animation-delay: {{ $n * .18 }}s" x="{{ 130 + $d * 84 }}" y="{{ $y }}" width="72" height="{{ $h }}" rx="8"/>
            @endforeach
            <g class="scan"><path class="s-ink" d="M124 0H560"/><circle class="f-ink" cx="124" cy="0" r="6"/></g>
            @break
        @case('route')
            <g class="streets"><path d="M-20 120L660 40M-20 260L660 180M-20 400L660 320M120 -20L190 460M300 -20L370 460M480 -20L550 460"/></g>
            <path class="route-bg" d="M150 372L325 353L306 220L510 197L490 62"/>
            <path class="route" pathLength="1" d="M150 372L325 353L306 220L510 197L490 62"/>
            <circle class="f-ink" cx="150" cy="372" r="13"/><circle class="f-hot" cx="150" cy="372" r="5"/>
            <circle class="ping" cx="490" cy="62" r="16"/><circle class="f-accent" cx="490" cy="62" r="13"/>
            <circle class="rider" r="15"/>
            <g class="float"><rect class="f-bg" x="50" y="60" width="200" height="92" rx="14"/><circle class="f-accent" cx="86" cy="106" r="18"/><rect class="f-ink" x="118" y="90" width="104" height="11" rx="5"/><rect class="f-dim" x="118" y="112" width="68" height="10" rx="5"/></g>
            @break
        @case('pay')
            <rect class="f-panel2" x="70" y="250" width="500" height="260" rx="20"/>
            @foreach ([276, 326, 376] as $n => $y)
                <circle class="f-accent" cx="112" cy="{{ $y + 14 }}" r="12"/><rect class="f-ink" x="138" y="{{ $y + 9 }}" width="{{ 150 - $n * 24 }}" height="10" rx="5"/>
                <rect class="type f-ink" style="animation-delay: {{ $n * .6 }}s" x="450" y="{{ $y + 9 }}" width="80" height="10" rx="5"/>
            @endforeach
            <g class="float"><rect class="f-bg" x="130" y="54" width="320" height="190" rx="20"/><rect class="f-accent" x="158" y="86" width="50" height="38" rx="8"/><rect class="f-dim" x="158" y="160" width="200" height="12" rx="6"/><rect class="f-ink" x="158" y="190" width="110" height="12" rx="6"/></g>
            <circle class="ping" cx="456" cy="226" r="40"/><circle class="f-ink" cx="456" cy="226" r="40"/><path class="tick" pathLength="1" d="M437 227l13 13 25-27"/>
            @break
        @default
            <rect class="f-bg" x="60" y="54" width="520" height="420" rx="14"/>
            <rect class="f-ink" x="88" y="82" width="120" height="14" rx="7"/><rect class="f-dim" x="88" y="106" width="74" height="9" rx="4"/>
            @foreach ([70,110,92,150,124,186,160,214] as $n => $h)
                <rect class="grow {{ $n === 7 ? 'f-accent' : 'f-panel2' }}" style="animation-delay: {{ $n * .12 }}s" x="{{ 90 + $n * 58 }}" y="{{ 400 - $h }}" width="38" height="{{ $h + 60 }}" rx="8"/>
            @endforeach
            <path class="route trend" pathLength="1" d="M109 300L167 262L225 276L283 220L341 240L399 180L457 200L515 146"/>
            <circle class="f-ink" cx="515" cy="146" r="9"/>
    @endswitch
</svg>
@endif
