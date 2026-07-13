<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ url('/') }}" class="app-brand-link">
            <span class="app-brand-logo demo">
                <svg viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg" width="25" height="25">
                    <path d="M13.75 2C7.258 2 2 7.258 2 13.75S7.258 25.5 13.75 25.5 25.5 20.242 25.5 13.75 20.242 2 13.75 2zM13.75 23C8.664 23 4.5 18.836 4.5 13.75S8.664 4.5 13.75 4.5 23 8.664 23 13.75 18.836 23 13.75 23z" fill="currentColor"/>
                    <path d="M13.75 7C10.258 7 7.5 9.758 7.5 13.25S10.258 19.5 13.75 19.5 20 16.742 20 13.25 17.242 7 13.75 8.5 18 10.364 18 12.75 16.136 17 13.75 17z" fill="currentColor"/>
                </svg>
            </span>
            <span class="app-brand-text demo menu-text fw-bold ms-2">AssetHub</span>
        </a>
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left icon-sm d-flex align-items-center justify-content-center"></i>
        </a>
    </div>
    <div class="menu-divider mt-0"></div>
    <div class="menu-inner-shadow"></div>
    <ul class="menu-inner py-1">
        <li class="menu-item {{ request()->is('/') ? 'active' : '' }}">
            <a href="{{ url('/') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div>Chi nhánh</div>
            </a>
        </li>
        <li class="menu-item {{ request()->is('facilities*') ? 'active' : '' }}">
            <a href="{{ route('facility.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-building"></i>
                <div>Cơ sở</div>
            </a>
        </li>
        <li class="menu-item {{ request()->is('devices*') ? 'active' : '' }}">
            <a href="{{ route('devices.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-desktop"></i>
                <div>Thiết bị</div>
            </a>
        </li>
        <li class="menu-item {{ request()->is('settings*') ? 'active' : '' }}">
            <a href="{{ route('settings') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-cog"></i>
                <div>Hệ thống</div>
            </a>
        </li>
    </ul>
</aside>