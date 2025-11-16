@php
    $role = auth()->user()->role ?? null;

    // 🔹 Daftar menu per role
    $menus = [
        'obn' => [
            ['title' => 'Dashboard', 'route' => 'obn.dashboard', 'icon' => 'fa-solid fa-home'],
            ['title' => 'Pending Distribute', 'route' => 'obn.pending', 'icon' => 'fa-solid fa-clipboard'],
            ['title' => 'Lead Generator', 'route' => 'obn.lead', 'icon' => 'fa-solid fa-pen-to-square'],
            ['title' => 'Tracker', 'route' => 'obn.tracker', 'icon' => 'fa-solid fa-clipboard'],
        ],
        'bu' => [
            ['title' => 'Dashboard', 'route' => 'bu.dashboard', 'icon' => 'fa-solid fa-home'],
            ['title' => 'Pending Distribute', 'route' => 'bu.pending', 'icon' => 'fa-solid fa-clipboard'],
            ['title' => 'Tracker', 'route' => 'bu.tracker', 'icon' => 'fa-solid fa-clipboard'],
        ],
        'tsc' => [
            ['title' => 'Dashboard', 'route' => 'tsc.dashboard', 'icon' => 'fa-solid fa-home'],
            ['title' => 'Tracker', 'route' => 'tsc.tracker', 'icon' => 'fa-solid fa-clipboard'],
        ],
        'kln-bd' => [
            ['title' => 'Dashboard', 'route' => 'kln-bd.dashboard', 'icon' => 'fa-solid fa-home'],
            ['title' => 'Tracker', 'route' => 'kln-bd.tracker', 'icon' => 'fa-solid fa-clipboard'],
        ],
        'kln-tm' => [
            ['title' => 'Dashboard', 'route' => 'kln-tm.dashboard', 'icon' => 'fa-solid fa-home'],
            ['title' => 'Tracker', 'route' => 'kln-tm.tracker', 'icon' => 'fa-solid fa-clipboard'],
        ],
    ];

    // 🔹 Ambil menu sesuai role
    $currentMenus = $menus[$role] ?? [];
@endphp

<aside class="sidebar" id="sidebar">
    <div class="sidebar-content-wrapper">
        <div class="sidebar-logo-container">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" class="img-fluid">

            {{-- 🔹 Tombol toggle --}}
            <button class="sidebar-toggle" id="sidebarToggle" type="button" aria-label="Toggle sidebar">
                <i class="bi bi-box-arrow-in-right"></i>
            </button>
        </div>
        
        {{-- 🔹 Menu Dinamis --}}
        <ul class="sidebar-menu" id="sidebar-menu">
            @foreach ($currentMenus as $item)
                <li>
                    <a 
                        href="{{ route($item['route']) }}" 
                        class="menu {{ request()->routeIs($item['route']) ? 'active' : '' }}"
                    >
                        <span class="menu-title">
                            <i class="{{ $item['icon'] }}"></i>
                            <span>{{ $item['title'] }}</span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</aside>