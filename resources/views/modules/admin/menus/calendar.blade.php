@php
    $currentTab = $activeTab ?? 'dashboard';
    $isActive = $currentTab === 'calendar';
@endphp

<a
    class="nav-link {{ $isActive ? 'active' : '' }}"
    href="{{ route('admin.calendar') }}"
    @if ($isActive) aria-current="page" @endif
>
    <span class="nav-icon" aria-hidden="true">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
            stroke-linecap="round" stroke-linejoin="round">
            <rect x="3.5" y="4.5" width="17" height="16" rx="2.5" />
            <path d="M8 2.5v4M16 2.5v4M3.5 9.5h17" />
            <path d="M8 13h3m2.5 0H16m-8 3h3m2.5 0H16" />
        </svg>
    </span>
    <span class="nav-label">Calendar</span>
</a>
