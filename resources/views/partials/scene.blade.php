{{-- Ilustrasi pengganti foto destinasi. Param: $scene (bali, yogyakarta, makassar, labuan, banyuwangi, atau kosong) --}}
<svg class="scene" viewBox="0 0 400 300" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">
@if ($scene === 'bali')
    <circle cx="162" cy="168" r="34" fill="#ffe9a8"/>
    <rect y="236" width="400" height="64" fill="#2e2440"/>
    <g fill="#2e2440">
        <rect x="100" y="150" width="36" height="90"/><rect x="95" y="140" width="46" height="12"/><rect x="103" y="124" width="30" height="16"/><path d="M103 124 L118 98 L133 124Z"/>
        <rect x="188" y="150" width="36" height="90"/><rect x="183" y="140" width="46" height="12"/><rect x="191" y="124" width="30" height="16"/><path d="M191 124 L206 98 L221 124Z"/>
    </g>
    <g fill="none" stroke="#2e2440" stroke-width="5" stroke-linecap="round">
        <path d="M318 238 Q332 176 306 122"/>
        <path d="M306 122 Q276 104 252 126"/><path d="M306 122 Q336 100 360 124"/><path d="M306 122 Q290 90 264 88"/><path d="M306 122 Q324 90 350 92"/>
    </g>
@elseif ($scene === 'yogyakarta')
    <circle cx="200" cy="104" r="42" fill="#fff2c4"/>
    <g fill="#3a2650">
        <path d="M50 252 H350 L328 222 H72Z"/><path d="M84 222 H316 L300 196 H100Z"/><path d="M112 196 H288 L274 172 H126Z"/><path d="M140 172 H260 L250 152 H150Z"/>
        <path d="M168 152 Q200 96 232 152Z"/>
        <path d="M120 172 Q130 152 140 172Z"/><path d="M150 172 Q160 152 170 172Z"/><path d="M230 172 Q240 152 250 172Z"/><path d="M260 172 Q270 152 280 172Z"/>
    </g>
    <rect y="252" width="400" height="48" fill="#24163a"/>
@elseif ($scene === 'makassar')
    <circle cx="272" cy="126" r="38" fill="#fff0b8"/>
    <g fill="#fff0b8" opacity=".55"><rect x="236" y="140" width="72" height="3" rx="1.5"/><rect x="246" y="150" width="52" height="3" rx="1.5"/><rect x="254" y="160" width="36" height="3" rx="1.5"/></g>
    <path d="M88 196 H196 L182 216 H102Z" fill="#2a1a1a"/>
    <rect x="128" y="124" width="3" height="72" fill="#2a1a1a"/>
    <path d="M132 192 V128 L172 192Z" fill="#fff4dc"/><path d="M126 192 V146 L98 192Z" fill="#ffe0a0"/>
    <g fill="none" stroke="#bfe3f6" stroke-width="3" stroke-linecap="round" opacity=".5"><path d="M20 238 q10 -6 20 0 t20 0 t20 0"/><path d="M230 262 q10 -6 20 0 t20 0 t20 0 t20 0"/><path d="M110 276 q10 -6 20 0 t20 0 t20 0"/></g>
@elseif ($scene === 'labuan')
    <circle cx="62" cy="62" r="24" fill="#fff6c8"/>
    <path d="M0 122 Q40 70 96 112 Q136 82 190 122Z" fill="#2f7d4f"/>
    <path d="M170 122 Q232 56 304 108 Q350 84 400 122Z" fill="#3d9660"/>
    <path d="M110 122 Q150 96 200 122Z" fill="#256a43"/>
    <path d="M230 214 H330 L318 232 H242Z" fill="#fff7e6"/><rect x="278" y="164" width="3" height="50" fill="#fff7e6"/><path d="M282 210 V168 L316 210Z" fill="#ffd60a"/>
    <g fill="none" stroke="#e8fbff" stroke-width="3" stroke-linecap="round" opacity=".6"><path d="M30 190 q10 -6 20 0 t20 0 t20 0"/><path d="M120 250 q10 -6 20 0 t20 0 t20 0 t20 0"/><path d="M300 266 q10 -6 20 0 t20 0 t20 0"/></g>
@elseif ($scene === 'banyuwangi')
    <g fill="#fff" opacity=".85"><circle cx="48" cy="40" r="1.6"/><circle cx="110" cy="70" r="1.2"/><circle cx="326" cy="46" r="1.8"/><circle cx="360" cy="96" r="1.2"/><circle cx="262" cy="28" r="1.3"/><circle cx="170" cy="30" r="1.5"/><circle cx="84" cy="108" r="1.1"/></g>
    <circle cx="200" cy="116" r="38" fill="#6df5ff" opacity=".22"/>
    <path d="M30 262 L148 124 Q200 104 252 126 L372 262Z" fill="#1b2a3a"/>
    <ellipse cx="200" cy="120" rx="38" ry="8" fill="#5ef0ff" opacity=".9"/>
    <path d="M190 120 Q195 98 200 84 Q205 98 210 120Z" fill="#9bf9ff"/>
    <path d="M0 300 V248 Q80 226 160 252 T400 242 V300Z" fill="#0a1420"/>
@else
    <circle cx="300" cy="92" r="30" fill="#fff" opacity=".85"/>
    <path d="M0 214 Q92 140 190 208 T400 196 V300 H0Z" fill="#000" opacity=".2"/>
    <path d="M0 256 Q110 196 220 252 T400 240 V300 H0Z" fill="#000" opacity=".28"/>
@endif
</svg>
