<!-- Sidebar Component -->
<div class="col-auto min-vh-100 sidebar p-4 bg-black text-light" style="position: sticky; top: 0; height: 100vh;">
    <h4 class="mb-4">Quản lí thiết bị</h4>
    <ul class="nav flex-column">
        <li class="nav-item mb-2"><a href="{{ url('/') }}" class="nav-link text-light {{ request()->is('/') ? 'active' : '' }}">Chi nhánh</a></li>
        <li class="nav-item mb-2"><a href="{{ route('facility.index') }}" class="nav-link text-light {{ request()->routeIs('facility.index') ? 'active' : '' }}">Cơ sở</a></li>
        <li class="nav-item mb-2"><a href="{{ route('devices.index') }}" class="nav-link text-light {{ request()->routeIs('devices.index') ? 'active' : '' }}">Thiết bị</a></li>
        <li class="nav-item mb-2"><a href="{{ route('categories.index') }}" class="nav-link text-light {{ request()->routeIs('categories.index') ? 'active' : '' }}"><i class="bi bi-tags"></i> Phân loại TB</a></li>
        <li class="nav-item"><a href="{{ route('devices.statusList') }}" class="nav-link text-light {{ request()->routeIs('devices.statusList') ? 'active' : '' }}"><i class="bi bi-clipboard-check"></i> Tình trạng TB</a></li>
    </ul>
</div>
