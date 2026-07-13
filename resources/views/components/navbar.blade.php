<nav class="navbar navbar-detached bg-navbar-primary">
    <div class="container-xxl d-flex justify-content-between align-items-center">
        <h4 class="mb-0 fw-semibold" style="font-size: 1rem;">@yield('title')</h4>
        @hasSection('navbar-actions')
            <div>@yield('navbar-actions')</div>
        @endif
    </div>
</nav>