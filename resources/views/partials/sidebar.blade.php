<div class="sidebar" id="sidebar">
    <div class="toggle-sidebar" id="toggleSidebar">
        <i class="fas fa-chevron-left"></i>
    </div>
    
    <div class="sidebar-header">
        <a href="{{ route('dashboard') }}" class="brand-logo">
            <div class="logo-icon">
                <i class="fas fa-car"></i>
            </div>
            <div class="logo-text">UMI<span>Park</span></div>
        </a>
    </div>
    
    <div class="user-profile">
        <div class="avatar">
            <i class="fas fa-user"></i>
        </div>
        <div class="user-info">
            <div class="user-name">Admin Parkir</div>
            <div class="user-role">Administrator</div>
        </div>
    </div>
    
    <div class="sidebar-nav">
        <div class="nav-section">
            <div class="nav-title">MAIN MENU</div>
            <ul class="nav-items">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" 
                       class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt nav-icon"></i>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('parkir.index') }}" 
                       class="nav-link {{ request()->routeIs('parkir.index') ? 'active' : '' }}">
                        <i class="fas fa-car nav-icon"></i>
                        <span class="nav-text">Data Parkir</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-users nav-icon"></i>
                        <span class="nav-text">Customer</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-calendar-check nav-icon"></i>
                        <span class="nav-text">Transaksi</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-history nav-icon"></i>
                        <span class="nav-text">Riwayat</span>
                    </a>
                </li>
            </ul>
        </div>
        
        <div class="nav-section">
            <div class="nav-title">SETTINGS</div>
            <ul class="nav-items">
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-user-circle nav-icon"></i>
                        <span class="nav-text">Profil</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link" id="logoutBtn">
                        <i class="fas fa-sign-out-alt nav-icon"></i>
                        <span class="nav-text">Logout</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>