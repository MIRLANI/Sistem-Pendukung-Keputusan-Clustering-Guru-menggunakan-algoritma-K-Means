    <?php if (isset($_SESSION['user_id'])): ?>
            </main>
        </div>
        
        <!-- Sidebar -->
        <div class="drawer-side">
            <label for="my-drawer-2" aria-label="close sidebar" class="drawer-overlay"></label>
            <div class="menu p-4 w-64 min-h-full bg-base-200 text-base-content">
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-center text-primary"><?php echo APP_SCHOOL; ?></h2>
                    <p class="text-sm text-center text-gray-500 mt-1">Sistem Clustering Guru</p>
                    <div class="badge badge-primary mt-2"><?php echo $_SESSION['role_name']; ?></div>
                </div>
                
                <ul class="space-y-2">
                    <li>
                        <a href="index.php?page=dashboard" class="<?php echo ($_GET['page'] ?? '') == 'dashboard' ? 'active' : ''; ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                            Dashboard
                        </a>
                    </li>
                    
                    <!-- Menu Data Guru -->
                    <li>
                        <a href="index.php?page=teachers" class="<?php echo ($_GET['page'] ?? '') == 'teachers' ? 'active' : ''; ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                            Data Guru
                        </a>
                    </li>
                    
                    <!-- Menu Kriteria (hanya admin) -->
                    <?php if ($_SESSION['role'] == 'admin'): ?>
                    <li>
                        <a href="index.php?page=criteria" class="<?php echo ($_GET['page'] ?? '') == 'criteria' ? 'active' : ''; ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                            Kriteria Penilaian
                        </a>
                    </li>
                    <?php endif; ?>
                    
                    <!-- Menu Clustering (kepala sekolah bisa semua, admin hanya run) -->
                    <li class="menu-title">Clustering</li>
                    
                    <?php if ($_SESSION['role'] == 'kepala_sekolah'): ?>
                    <li>
                        <a href="index.php?page=clustering&action=analysis" class="<?php echo ($_GET['page'] ?? '') == 'clustering' && ($_GET['action'] ?? '') == 'analysis' ? 'active' : ''; ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                            Analisis Clustering
                        </a>
                    </li>
                    <?php endif; ?>
                    
                    <li>
                        <a href="index.php?page=clustering&action=run" 
                           onclick="return confirm('Jalankan proses clustering dengan 3 cluster?')">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            Jalankan Clustering
                        </a>
                    </li>
                    
                    <?php if ($_SESSION['role'] == 'kepala_sekolah'): ?>
                    <li>
                        <a href="index.php?page=clustering&action=result" class="<?php echo ($_GET['page'] ?? '') == 'clustering' && ($_GET['action'] ?? '') == 'result' ? 'active' : ''; ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                            Hasil Clustering
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
                
                <div class="mt-auto pt-6 border-t">
                    <div class="text-center text-sm text-gray-500">
                        <p>Versi 2.0 - Role Based</p>
                        <p>&copy; <?php echo date('Y'); ?> <?php echo APP_SCHOOL; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</body>
</html>