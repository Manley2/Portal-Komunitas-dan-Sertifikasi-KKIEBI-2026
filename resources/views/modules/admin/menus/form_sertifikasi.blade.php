@php
    $currentTab = $activeTab ?? 'lomba';
    $isActive = $currentTab === 'form_sertifikasi';
    $navigationMode = $navigationMode ?? 'links';
@endphp

@if ($navigationMode === 'links')
    <a
        class="nav-link {{ $isActive ? 'active' : '' }}"
        href="{{ route('admin.form_sertifikasi') }}"
        @if ($isActive) aria-current="page" @endif
    >
        <span class="nav-icon" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
                <line x1="16" y1="13" x2="8" y2="13"></line>
                <line x1="16" y1="17" x2="8" y2="17"></line>
                <polyline points="10 9 9 9 8 9"></polyline>
            </svg>
        </span>
        <span class="nav-label">Kelola Form Sertifikasi</span>
    </a>
@else
    <button
        type="button"
        class="nav-link {{ $isActive ? 'active' : '' }}"
        data-tab="form_sertifikasi"
        id="tab-form-sertifikasi"
        role="tab"
        aria-controls="panel-form-sertifikasi"
        aria-selected="{{ $isActive ? 'true' : 'false' }}"
    >
        Kelola Form Sertifikasi
    </button>
@endif
