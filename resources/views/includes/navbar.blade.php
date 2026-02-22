<!-- HEADER -->
<header class="header">
    <nav class="navbar">

        <div class="navbar-left">
            <button class="navbar-toggle" type="button">
                <i data-lucide="menu"></i>
            </button>

            <div class="navbar-brand">
                Admin Panel
            </div>
        </div>

        <div class="navbar-right">

            <div class="navbar-item navbar-notifications">
                <button type="button" class="icon-btn">
                    <i data-lucide="bell"></i>
                </button>
            </div>

            <div class="navbar-item navbar-user">
                <div class="user-info">
                    <span class="user-name">Admin</span>
                    <span class="user-role">Administrator</span>
                </div>

                <button class="user-avatar" type="button" id="userMenuToggle">
                    <i data-lucide="user"></i>
                </button>

                <div class="user-dropdown" id="userDropdown">
                    <a href="{{ route('profile') }}">Profil</a>
                    <a href="{{ route('logout') }}">Çıxış</a>
                </div>
            </div>

        </div>

    </nav>
</header>
