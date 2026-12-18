{{-- Ikon garis sederhana (SVG inline, tanpa dependensi). Pakai: @include('partials.icon', ['name' => 'shield']) --}}
@php $size = $size ?? 18; @endphp
<svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name ?? 'doc')
        @case('plus')<path d="M12 5v14M5 12h14"/>@break
        @case('grid')<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>@break
        @case('user')<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6.5 8-6.5s8 2.5 8 6.5"/>@break
        @case('shield')<path d="M12 3l7 3v5c0 4.5-3 8.5-7 10-4-1.5-7-5.5-7-10V6l7-3z"/><path d="M9 12l2 2 4-4"/>@break
        @case('list')<path d="M8 6h13M8 12h13M8 18h13"/><path d="M3.5 6h.01M3.5 12h.01M3.5 18h.01"/>@break
        @case('doc')<path d="M6 2h8l4 4v16H6z"/><path d="M14 2v4h4"/><path d="M9 13h6M9 17h6"/>@break
        @case('flask')<path d="M10 2v6L4.5 19a2 2 0 0 0 1.8 3h11.4a2 2 0 0 0 1.8-3L14 8V2"/><path d="M8.5 2h7"/><path d="M7 15h10"/>@break
        @case('spark')<path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3z"/><path d="M19 15l.8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8L19 15z"/>@break
        @case('check')<path d="M4 12.5l5 5L20 6.5"/>@break
        @case('clock')<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/>@break
        @case('logout')<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/>@break
        @case('mail')<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>@break
        @case('lock')<rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>@break
        @case('building')<rect x="5" y="3" width="14" height="18" rx="1"/><path d="M12 8v6M9 11h6"/><path d="M3 21h18"/>@break
        @case('book')<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V2H6.5A2.5 2.5 0 0 0 4 4.5v15z"/><path d="M4 19.5A2.5 2.5 0 0 0 6.5 22H20v-5"/>@break
        @case('code')<path d="M8 6l-6 6 6 6M16 6l6 6-6 6"/>@break
        @case('pin')<path d="M12 21s-7-5.5-7-11a7 7 0 0 1 14 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.6"/>@break
        @case('arrow')<path d="M4 12h16M14 6l6 6-6 6"/>@break
        @default<path d="M6 2h8l4 4v16H6z"/><path d="M14 2v4h4"/>
    @endswitch
</svg>
