<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= $title ?? 'Dashboard' ?></title>
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
            rel="stylesheet">
        <link
            rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <style>
            :root {
                --navy: #0f172a;
                --navy-soft: #1e293b;
                --navy-light: #334155;
                --gold: #f59e0b;
                --gold-soft: #fbbf24;
                --slate: #64748b;
                --bg: #f1f5f9;
                --white: #ffffff;
            }

            * {
                font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            }

            body {
                background-color: var(--bg);
                color: var(--navy);
                overflow-x: hidden;
            }

            /* ============ SIDEBAR ============ */
            .sidebar {
                width: 260px;
                height: 100vh;
                background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
                color: white;
                position: fixed;
                top: 0;
                left: 0;
                padding: 0;
                display: flex;
                flex-direction: column;
                box-shadow: 4px 0 24px rgba(15, 23, 42, 0.15);
                z-index: 1000;
                overflow-y: auto;
                scrollbar-width: thin;
                scrollbar-color: var(--navy-light) transparent;
            }

            .sidebar::-webkit-scrollbar {
                width: 6px;
            }
            .sidebar::-webkit-scrollbar-thumb {
                background: var(--navy-light);
                border-radius: 10px;
            }

            .sidebar-brand {
                padding: 1.75rem 1.5rem 1.5rem;
                border-bottom: 1px solid rgba(255, 255, 255, 0.08);
                position: relative;
                overflow: hidden;
            }

            .sidebar-brand::after {
                content: "";
                position: absolute;
                top: -40%;
                right: -30%;
                width: 180px;
                height: 180px;
                background: radial-gradient(circle, rgba(245, 158, 11, 0.25), transparent 70%);
                border-radius: 50%;
            }

            .brand-logo {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                position: relative;
                z-index: 1;
            }

            .brand-icon {
                width: 44px;
                height: 44px;
                background: linear-gradient(135deg, var(--gold), var(--gold-soft));
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.25rem;
                color: var(--navy);
                box-shadow: 0 6px 16px rgba(245, 158, 11, 0.35);
                flex-shrink: 0;
            }

            .brand-text h5 {
                margin: 0;
                font-weight: 800;
                font-size: 1.05rem;
                letter-spacing: -0.3px;
                color: #ffffff;
            }

            .brand-text p {
                margin: 0;
                font-size: 0.75rem;
                color: #94a3b8;
                letter-spacing: 0.5px;
                text-transform: uppercase;
                font-weight: 500;
            }

            .sidebar-menu {
                padding: 1rem 0.75rem;
                flex: 1;
            }

            .menu-label {
                font-size: 0.7rem;
                font-weight: 700;
                color: #64748b;
                text-transform: uppercase;
                letter-spacing: 1.2px;
                padding: 1rem 0.75rem 0.5rem;
            }

            .sidebar a {
                color: #cbd5e1;
                text-decoration: none;
                display: flex;
                align-items: center;
                gap: 0.85rem;
                padding: 0.7rem 0.9rem;
                margin-bottom: 4px;
                border-radius: 10px;
                font-size: 0.9rem;
                font-weight: 500;
                transition: all 0.25s ease;
                position: relative;
            }

            .sidebar a i {
                width: 20px;
                text-align: center;
                font-size: 0.95rem;
                color: #94a3b8;
                transition: all 0.25s ease;
            }

            .sidebar a:hover {
                background: rgba(245, 158, 11, 0.12);
                color: #ffffff;
            }

            .sidebar a:hover i {
                color: var(--gold-soft);
            }

            .sidebar a.active {
                background: linear-gradient(90deg, var(--gold), var(--gold-soft));
                color: var(--navy);
                font-weight: 700;
                box-shadow: 0 6px 16px rgba(245, 158, 11, 0.3);
            }

            .sidebar a.active i {
                color: var(--navy);
            }

            .sidebar-footer {
                padding: 1rem 1.25rem 1.5rem;
                border-top: 1px solid rgba(255, 255, 255, 0.08);
            }

            .sidebar-footer a {
                background: rgba(239, 68, 68, 0.12);
                color: #fca5a5;
                justify-content: flex-start;
            }

            .sidebar-footer a i {
                color: #fca5a5;
            }

            .sidebar-footer a:hover {
                background: rgba(239, 68, 68, 0.25);
                color: #ffffff;
            }

            .sidebar-footer a:hover i {
                color: #ffffff;
            }

            /* ============ CONTENT ============ */
            .content {
                margin-left: 260px;
                padding: 2rem;
                min-height: 100vh;
                transition: margin-left 0.3s ease;
            }

            /* ============ TOPBAR (MOBILE) ============ */
            .topbar {
                display: none;
                background: linear-gradient(90deg, var(--navy), var(--navy-soft));
                color: #fff;
                padding: 1rem 1.25rem;
                position: sticky;
                top: 0;
                z-index: 999;
                box-shadow: 0 4px 16px rgba(15, 23, 42, 0.15);
            }

            .topbar-brand {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                font-weight: 700;
            }

            .topbar-brand .brand-icon {
                width: 36px;
                height: 36px;
                font-size: 1rem;
            }

            .btn-toggle {
                background: rgba(255, 255, 255, 0.1);
                border: none;
                color: #fff;
                width: 40px;
                height: 40px;
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.25s ease;
            }

            .btn-toggle:hover {
                background: rgba(245, 158, 11, 0.3);
            }

            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(15, 23, 42, 0.5);
                backdrop-filter: blur(2px);
                z-index: 999;
            }

            /* ============ RESPONSIVE ============ */
            @media (max-width: 991.98px) {
                .sidebar {
                    transform: translateX(-100%);
                    transition: transform 0.3s ease;
                    width: 280px;
                }

                .sidebar.show {
                    transform: translateX(0);
                }

                .content {
                    margin-left: 0;
                    padding: 1.25rem;
                }

                .topbar {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                }

                .sidebar-overlay.show {
                    display: block;
                }
            }

            /* ============ SCROLLBAR GLOBAL ============ */
            ::-webkit-scrollbar {
                width: 8px;
                height: 8px;
            }
            ::-webkit-scrollbar-track {
                background: transparent;
            }
            ::-webkit-scrollbar-thumb {
                background: #cbd5e1;
                border-radius: 10px;
            }
            ::-webkit-scrollbar-thumb:hover {
                background: #94a3b8;
            }
        </style>
    </head>
    <body>

        <!-- Topbar (Mobile) -->
        <div class="topbar">
            <div class="topbar-brand">
                <div class="brand-icon">
                    <i class="fas fa-users-rectangle"></i>
                </div>
                <span>UKM DNBS</span>
            </div>
            <button class="btn-toggle" type="button" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <!-- Overlay (Mobile) -->
        <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <div class="brand-logo">
                    <div class="brand-icon">
                        <i class="fas fa-users-rectangle"></i>
                    </div>
                    <div class="brand-text">
                        <h5>UKM DNBS</h5>
                        <p>Dashboard</p>
                    </div>
                </div>
            </div>

            <nav class="sidebar-menu">
                <div class="menu-label">Menu Utama</div>

                <a href="<?= base_url('/dashboard') ?>" class="<?= (current_url() == base_url('/dashboard')) ? 'active' : '' ?>">
                    <i class="fa-solid fa-house"></i>
                    Beranda
                </a>
                <a href="<?= base_url('/ukm') ?>" class="<?= (current_url() == base_url('/ukm')) ? 'active' : '' ?>">
                    <i class="fa-solid fa-layer-group"></i>
                    Daftar UKM
                </a>
                <a href="<?= base_url('/jadwal') ?>" class="<?= (current_url() == base_url('/jadwal')) ? 'active' : '' ?>">
                    <i class="fa-solid fa-calendar-days"></i>
                    Jadwal UKM
                </a>
                <a href="<?= base_url('/pendaftaran') ?>" class="<?= (current_url() == base_url('/pendaftaran')) ? 'active' : '' ?>">
                    <i class="fa-solid fa-file-signature"></i>
                    Pendaftaran
                </a>

                <div class="menu-label">Data & Manajemen</div>

                <a href="<?= base_url('/anggota') ?>" class="<?= (current_url() == base_url('/anggota')) ? 'active' : '' ?>">
                    <i class="fa-solid fa-users"></i>
                    Anggota
                </a>
                <a href="<?= base_url('/mahasiswa') ?>" class="<?= (current_url() == base_url('/mahasiswa')) ? 'active' : '' ?>">
                    <i class="fa-solid fa-user-graduate"></i>
                    Mahasiswa
                </a>
                <a href="<?= base_url('/kegiatan') ?>" class="<?= (current_url() == base_url('/kegiatan')) ? 'active' : '' ?>">
                    <i class="fa-solid fa-bullhorn"></i>
                    Kegiatan UKM
                </a>
                <a href="<?= base_url('/kehadiran') ?>" class="<?= (current_url() == base_url('/kehadiran')) ? 'active' : '' ?>">
                    <i class="fa-solid fa-clipboard-check"></i>
                    Kehadiran
                </a>
            </nav>

            <div class="sidebar-footer">
                <a href="<?= base_url('/') ?>">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Logout
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="content">
            <?= $this->renderSection('content') ?>
        </main>

        <script>
            function toggleSidebar() {
                document.getElementById('sidebar').classList.toggle('show');
                document.getElementById('sidebarOverlay').classList.toggle('show');
            }

            // Auto-close sidebar on mobile when a link is clicked
            document.querySelectorAll('.sidebar a').forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 992) {
                        toggleSidebar();
                    }
                });
            });
        </script>

    </body>
</html>