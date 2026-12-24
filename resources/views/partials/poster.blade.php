<svg class="art" viewBox="0 0 270 480" aria-hidden="true" preserveAspectRatio="xMidYMid slice">
    @switch($art)
        @case('ring')
            <rect class="f-hot" width="270" height="480"/>
            <circle class="ringlight" cx="135" cy="190" r="86"/>
            <circle class="f-bg" cx="135" cy="180" r="34"/><path class="f-bg" d="M62 330c0-62 30-96 73-96s73 34 73 96v150H62z"/>
            @break
        @case('code')
            <rect class="f-panel2" width="270" height="480"/>
            @foreach ([[0,110],[18,150],[36,96],[36,134],[54,80],[36,60],[18,120],[0,40],[0,140],[18,90]] as $n => [$in, $w])
                <rect class="type {{ $n % 3 ? 'f-ink' : 'f-accent' }}" style="animation-delay: {{ $n * .3 }}s" x="{{ 34 + $in }}" y="{{ 70 + $n * 27 }}" width="{{ $w }}" height="11" rx="5"/>
            @endforeach
            @break
        @case('wave')
            <rect class="f-accent" width="270" height="480"/>
            @foreach ([60,130,90,190,240,150,210,110,70] as $n => $h)
                <rect class="eq f-bg" style="animation-delay: -{{ $n * .37 }}s" x="{{ 32 + $n * 24 }}" y="{{ 200 - $h / 2 }}" width="13" height="{{ $h }}" rx="6"/>
            @endforeach
            @break
        @case('horizon')
            <rect class="f-panel2" width="270" height="480"/>
            <circle class="sun f-accent" cx="135" cy="200" r="78"/>
            <path class="f-hot" d="M0 250l70-52 60 44 66-70 74 62v246H0z"/><path class="f-bg" d="M0 320l90-46 80 40 100-54v220H0z"/>
            @break
        @default
            <rect class="f-hot" width="270" height="480"/>
            <circle class="f-accent" cx="206" cy="92" r="40"/>
            <rect class="f-bg" x="40" y="136" width="190" height="122" rx="10"/><rect class="f-panel2" x="52" y="148" width="166" height="98" rx="4"/>
            <path class="f-ink blink" d="M120 172l42 25-42 25z"/>
            <path class="f-bg" d="M122 258h26v28h-26zM20 286h230v14H20zM40 300h12v180H40zM218 300h12v180h-12z"/>
    @endswitch
</svg>
