<!-- meta tags and other links -->
<!DOCTYPE html>
<html lang="en" data-theme="light">
    <x-head />
<body>
    <x-sidebar />

    <main class="dashboard-main">

        {{-- 🧩 Header dinamis --}}
        @hasSection('header')
            @yield('header')
        @else
            <x-header title="Dashboard" />
        @endif

        <div class="dashboard-main-body">
            @yield('content')
        </div>

        <x-footer />
    </main>

    <x-script />
</body>
</html>
