<div class="d-flex flex-column p-3 text-white bg-dark" style="width: 280px; min-height: 100vh;">
    <a href="/smk_parkir/dashboard" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <i class="fas fa-parking fa-2x me-2 text-warning"></i>
        <span class="fs-4 fw-bold">E-Parkir SMK</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <!-- 1. MENU UMUM (Semua User) -->
        <li class="nav-item">
            <a href="/smk_parkir/dashboard" class="nav-link text-white <?= ($_SERVER['REQUEST_URI'] == '/smk_parkir/dashboard') ? 'active bg-primary' : '' ?>">
                <i class="fas fa-home me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="/smk_parkir/profile" class="nav-link text-white <?= (strpos($_SERVER['REQUEST_URI'], '/profile') !== false) ? 'active bg-primary' : '' ?>">
                <i class="fas fa-user-cog me-2"></i> Profil & Pengaturan
            </a>
        </li>
        
        <!-- 2. MENU ADMIN KHUSUS -->
        <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
            <li class="nav-item mt-4 text-uppercase text-muted small fw-bold px-3 mb-2">Operasional</li>
            
            <li>
                <a href="/smk_parkir/admin/entry" class="nav-link text-white <?= (strpos($_SERVER['REQUEST_URI'], '/admin/entry') !== false) ? 'active bg-success' : '' ?>">
                    <i class="fas fa-sign-in-alt me-2"></i> Parkir Masuk
                </a>
            </li>
            
            <li>
                <a href="/smk_parkir/admin/exit" class="nav-link text-white <?= (strpos($_SERVER['REQUEST_URI'], '/admin/exit') !== false) ? 'active bg-danger' : '' ?>">
                    <i class="fas fa-sign-out-alt me-2"></i> Parkir Keluar
                </a>
            </li>

            <li class="nav-item mt-3 text-uppercase text-muted small fw-bold px-3 mb-2">Pengaturan Admin</li>
            
            <li>
                <!-- Menu Baru: Data Seluruh Kendaraan -->
                <a href="/smk_parkir/admin/kendaraan" class="nav-link text-white <?= (strpos($_SERVER['REQUEST_URI'], '/admin/kendaraan') !== false) ? 'active bg-warning text-dark' : '' ?>">
                    <i class="fas fa-car-side me-2"></i> Data Kendaraan
                </a>
            </li>

            <li>
                <a href="/smk_parkir/admin/laporan" class="nav-link text-white <?= (strpos($_SERVER['REQUEST_URI'], '/admin/laporan') !== false) ? 'active bg-info' : '' ?>">
                    <i class="fas fa-file-alt me-2"></i> Laporan
                </a>
            </li>
        <?php endif; ?>
    </ul>
    <hr>
    
    <!-- Profil Singkat di Bawah -->
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                <i class="fas fa-user small"></i>
            </div>
            <strong><?= substr($_SESSION['nama'] ?? 'User', 0, 15) ?></strong>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
            <li><a class="dropdown-item" href="/smk_parkir/profile">Profil Saya</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="/smk_parkir/logout">Sign out</a></li>
        </ul>
    </div>
    
    <div class="text-center mt-3">
        <small class="text-muted" style="font-size: 0.7rem;">v1.1.0 SMK Muh 1 Muntilan</small>
    </div>
</div>