<nav class="sidebar">
    <div class="sidebar-header d-flex justify-content-between align-items-center">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand fs-6">
            M&S<span>Solutions</span>
        </a>
        <div class="sidebar-toggler" onclick="document.body.classList.toggle('sidebar-collapsed')">
            <span></span><span></span><span></span>
        </div>
    </div>

    <div class="sidebar-body">
        <ul class="nav flex-column">

            {{-- Dashboard --}}
            <li class="nav-item nav-category">Dashboard Management</li>
            <li class="nav-item">
                <a href="{{ route('dashboardd') }}" 
                   class="nav-link {{ request()->routeIs('dashboardd') ? 'active' : '' }}"><i data-feather="bar-chart-2" style="margin-right: 5px;"></i>
                  <b>Dashboard</b> 
                </a>
            </li>

            {{-- Career Management --}}
            <li class="nav-item nav-category">Career Management</li>
            <li class="nav-item">
                <a href="{{ route('career.index') }}" 
                   class="nav-link {{ request()->routeIs('career.index') ? 'active' : '' }}"><i data-feather="briefcase" style="margin-right: 5px;"></i>

                  <b> All Careers</b>
                </a>
            </li>

            {{-- User Management --}}
            <li class="nav-item nav-category">
                User Management</li>
            <li class="nav-item">
                <a href="{{ route('user.index') }}" 
                   class="nav-link {{ request()->routeIs('user.index') ? 'active' : '' }}"><i data-feather="users" style="margin-right: 5px;"></i>

                   <b>Users</b>
                </a>
            </li>

             

        </ul>
    </div>
</nav>
