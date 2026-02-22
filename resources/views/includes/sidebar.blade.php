<!-- SIDEBAR -->
<aside class="sidebar">
    <nav class="sidebar-nav">

        <div class="sidebar-header">
            <span class="sidebar-title">Menu</span>
        </div>

        <ul class="sidebar-menu">
            @can('Dashboard')
                <li class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }} ">
                    <a href="{{ route('dashboard') }}" class="sidebar-link">
                        <i data-lucide="layout-dashboard"></i>
                        <span class="sidebar-text">Dashboard</span>
                    </a>
                </li>
            @endcan

            @canany(['User.List', 'Role.List', 'Permission.List'])
                <li
                    class="sidebar-item has-dropdown {{ request()->routeIs('users.*', 'roles.*', 'permissions.*') ? 'open active' : '' }} ">
                    <a href="#" class="sidebar-link sidebar-dropdown-toggle">
                        <i data-lucide="users"></i>
                        <span class="sidebar-text">İstifadəçi idarəetməsi</span>
                        <i data-lucide="chevron-down" class="dropdown-icon"></i>
                    </a>

                    <ul class="sidebar-submenu">
                        <li class="active">
                            <a href="{{ route('users.index') }}" class="sidebar-sublink">İstifadəçilər</a>
                        </li>
                        <li>
                            <a href="{{ route('roles.index') }}" class="sidebar-sublink">Rollar</a>
                        </li>
                        <li>
                            <a href="{{ route('permissions.index') }}" class="sidebar-sublink">İcazələr</a>
                        </li>
                    </ul>
                </li>
            @endcanany


            <li class="sidebar-divider"></li>

            <li class="sidebar-item">
                <a href="profile.html" class="sidebar-link">
                    <i data-lucide="settings"></i>
                    <span class="sidebar-text">Ayarlar</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="{{ route('logout') }}" class="sidebar-link">
                    <i data-lucide="log-out"></i>
                    <span class="sidebar-text">Çıxış</span>
                </a>
            </li>

        </ul>

    </nav>
</aside>
