<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard - Sistem Parkir')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1E5F8E;
            --primary-light: #2C7CBE;
            --primary-lighter: #E6F3FF;
            --secondary: #F4A261;
            --text-dark: #2D3748;
            --text-light: #718096;
            --bg-light: #F7FAFC;
            --border: #E2E8F0;
            --white: #FFFFFF;
            --sidebar-width: 260px;
            --header-height: 70px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }

        body { background-color: var(--bg-light); display: flex; min-height: 100vh; }

        /* --- SIDEBAR STYLES (Perbaikan Utama) --- */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--white);
            border-right: 1px solid var(--border);
            height: 100vh;
            position: fixed;
            left: 0; top: 0; z-index: 100;
            display: flex;
            flex-direction: column;
            transition: var(--transition);
        }

        .sidebar-header {
            padding: 20px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid var(--border);
        }

        .brand-logo { 
            display: flex; 
            align-items: center; 
            text-decoration: none; 
            gap: 12px;
        }

        .logo-icon {
            background: var(--primary);
            color: white;
            width: 35px; height: 35px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 8px;
        }

        .logo-text { font-size: 20px; font-weight: 700; color: var(--primary); }
        .logo-text span { color: var(--secondary); }

        /* User Profile di Sidebar */
        .user-profile {
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--bg-light);
            margin: 15px;
            border-radius: 12px;
        }

        .avatar {
            width: 40px; height: 40px;
            background: var(--border);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: var(--text-light);
        }

        .user-name { font-size: 14px; font-weight: 600; color: var(--text-dark); }
        .user-role { font-size: 12px; color: var(--text-light); }

        /* Navigasi */
        .sidebar-nav { flex: 1; padding: 10px 15px; overflow-y: auto; }
        .nav-section { margin-bottom: 20px; }
        .nav-title { 
            font-size: 11px; font-weight: 700; color: var(--text-lighter);
            margin-bottom: 10px; padding-left: 10px; letter-spacing: 1px;
        }

        .nav-items { list-style: none; }
        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            text-decoration: none;
            color: var(--text-light);
            border-radius: 10px;
            margin-bottom: 4px;
            transition: var(--transition);
        }

        .nav-link:hover, .nav-link.active {
            background: var(--primary-lighter);
            color: var(--primary);
        }

        .nav-icon { width: 24px; font-size: 18px; margin-right: 12px; }
        .nav-text { font-size: 14px; font-weight: 500; }

        /* --- MAIN CONTENT --- */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .main-header {
            height: var(--header-height);
            background: var(--white);
            border-bottom: 1px solid var(--border);
            padding: 0 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky; top: 0; z-index: 90;
        }

        .page-title { font-weight: 600; font-size: 18px; color: var(--text-dark); }
        .content-wrapper { padding: 30px; }

        /* Tombol Toggle (Opsional jika ingin pakai JS nanti) */
        .toggle-sidebar {
            position: absolute; right: -15px; top: 25px;
            background: var(--primary); color: white;
            width: 30px; height: 30px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; border: 3px solid var(--bg-light);
        }
        /* Ganti stats-grid dan stat-card lama dengan ini */
.stats-grid {
    display: grid !important;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    margin-bottom: 30px;
}

.stat-card {
    background: var(--white);
    border-radius: 16px;
    padding: 24px;
    border: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    position: relative;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer; /* Memberi indikasi bisa diklik */
}

/* Efek Ngambang/Floating saat kursor di atas card */
.stat-card:hover {
    transform: translateY(-12px);
    border-color: var(--primary-light);
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    margin-bottom: 16px;
    transition: var(--transition);
}

/* Animasi Ikon saat hover */
.stat-card:hover .stat-icon {
    transform: scale(1.15) rotate(-5deg);
}

.stat-value {
    font-size: 30px;
    font-weight: 800;
    color: var(--text-dark);
    margin-bottom: 5px;
}

.stat-label {
    color: var(--text-light);
    font-size: 13px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.8px;
}

/* Responsivitas agar tetap rapi di layar kecil */
@media (max-width: 1200px) {
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 600px) {
    .stats-grid { grid-template-columns: 1fr; }
}


/* Styling Tabel agar rapi */
.rental-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: white;
}

.rental-table th {
    background-color: var(--bg-light);
    color: var(--text-light);
    text-align: left;
    padding: 15px;
    font-size: 13px;
    font-weight: 600;
    text-transform: uppercase;
}

.rental-table td {
    padding: 15px;
    border-bottom: 1px solid var(--border);
    font-size: 14px;
    color: var(--text-dark);
}

/* Badge Status */
.status-badge {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}
.status-active { background: #E6FFFA; color: #38A169; }
.status-completed { background: #EDF2F7; color: #718096; }

/* Button Style */
.modal-btn {
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    transition: var(--transition);
}
.modal-btn-confirm { background: var(--primary); color: white; }
    </style>
</head>
<body>

    @include('partials.sidebar')
    
    <main class="main-content">
        <header class="main-header">
            <div class="page-title">@yield('page-title', 'Dashboard Utama')</div>
            <div class="header-actions">
                <div class="search-box" style="position: relative;">
                    <i class="fas fa-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-light);"></i>
                    <input type="text" placeholder="Cari..." style="padding: 10px 16px 10px 40px; border: 1px solid var(--border); border-radius: 10px; width: 250px; background: var(--bg-light); outline: none;">
                </div>
            </div>
        </header>
        
        <div class="content-wrapper">
            @yield('content')
        </div>
    </main>

    @stack('scripts')
</body>
</html>