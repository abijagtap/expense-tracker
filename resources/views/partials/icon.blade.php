@php $class = $class ?? 'w-5 h-5'; @endphp
<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="{{ $class }}">
@if($name === 'grid')<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75h6.5v6.5h-6.5zM13.75 3.75h6.5v6.5h-6.5zM3.75 13.75h6.5v6.5h-6.5zM13.75 13.75h6.5v6.5h-6.5z"/>
@elseif($name === 'income')<path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m-5-5 5 5 5-5M4 15v5h16v-5"/>
@elseif($name === 'balance')<path stroke-linejoin="round" d="M3 7V5l15-2v4M3 7h18v14H3zM21 12h-6v4h6"/>
@elseif($name === 'receipt')<path stroke-linecap="round" stroke-linejoin="round" d="M5.25 3.75h13.5v16.5l-2.7-1.5-2.7 1.5-2.7-1.5-2.7 1.5-2.7-1.5V3.75Z"/><path stroke-linecap="round" d="M8.5 8h7M8.5 11.5h7M8.5 15h4"/>
@elseif($name === 'plus')<path stroke-linecap="round" d="M12 5v14M5 12h14"/>
@elseif($name === 'user')<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 7.5a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0"/>
@elseif($name === 'check')<path stroke-linecap="round" stroke-linejoin="round" d="m5 12.5 4.5 4.5L19 7.5"/>
@elseif($name === 'calendar')<rect x="3.75" y="5.25" width="16.5" height="15" rx="2"/><path stroke-linecap="round" d="M7.5 3.75v3M16.5 3.75v3M3.75 9.25h16.5"/>
@elseif($name === 'search')<circle cx="10.75" cy="10.75" r="6.5"/><path stroke-linecap="round" d="m16 16 4.25 4.25"/>
@elseif($name === 'trash')<path stroke-linecap="round" d="M4.5 7h15M9 11v5M15 11v5M8 7l.75-2.25h6.5L16 7m-9.75 0 .75 13.25h10L17.75 7"/>
@elseif($name === 'edit')<path stroke-linecap="round" stroke-linejoin="round" d="m15.75 5.25 3 3M5 19l.75-4.25L16.5 4a2.12 2.12 0 0 1 3 3L8.75 18.75 5 19Z"/>
@elseif($name === 'arrow')<path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
@elseif($name === 'lock')<rect x="5" y="10" width="14" height="10" rx="2"/><path stroke-linecap="round" d="M8 10V7a4 4 0 0 1 8 0v3"/>
@elseif($name === 'mail')<rect x="3.75" y="5.5" width="16.5" height="13" rx="2"/><path stroke-linecap="round" d="m5 7 7 5 7-5"/>
@endif
</svg>
