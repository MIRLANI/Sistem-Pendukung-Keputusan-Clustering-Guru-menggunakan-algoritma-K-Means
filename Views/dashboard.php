<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
    <p class="text-gray-600 mt-2">
        Selamat datang, <span class="font-semibold text-primary"><?php echo $_SESSION['username']; ?></span>!
        <span class="badge badge-primary ml-2"><?php echo $data['role_name']; ?></span>
    </p>
</div>

<!-- Info Role -->
<div class="alert alert-info mb-8">
    <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
    </svg>
    <div>
        <h3 class="font-bold">Informasi Peran Anda</h3>
        <div class="text-sm">
            <?php if ($data['is_admin']): ?>
            <p><strong>Admin:</strong> Dapat mengelola data guru, kriteria, dan menjalankan clustering. <strong>Tidak dapat melihat hasil clustering.</strong></p>
            <?php else: ?>
            <p><strong>Kepala Sekolah:</strong> Dapat melihat data, menganalisis, menjalankan clustering, dan melihat hasil clustering lengkap.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="stat-card card bg-base-100 shadow-sm hover:shadow-md transition-shadow">
        <div class="card-body">
            <div class="flex items-center">
                <div class="rounded-lg bg-blue-100 p-3 mr-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-3xl font-bold"><?php echo $data['total_teachers']; ?></h3>
                    <p class="text-gray-600">Total Guru</p>
                </div>
            </div>
            <div class="card-actions mt-4">
                <a href="index.php?page=teachers" class="btn btn-sm btn-outline btn-primary">Lihat Data</a>
                <?php if ($data['is_admin']): ?>
                <a href="index.php?page=teachers&action=create" class="btn btn-sm btn-primary">Tambah Guru</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="stat-card card bg-base-100 shadow-sm hover:shadow-md transition-shadow">
        <div class="card-body">
            <div class="flex items-center">
                <div class="rounded-lg bg-green-100 p-3 mr-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-3xl font-bold"><?php echo $data['total_criteria']; ?></h3>
                    <p class="text-gray-600">Kriteria Penilaian</p>
                </div>
            </div>
            <div class="card-actions mt-4">
                <?php if ($data['is_admin']): ?>
                <a href="index.php?page=criteria" class="btn btn-sm btn-outline btn-success">Kelola Kriteria</a>
                <?php else: ?>
                <button class="btn btn-sm btn-outline btn-success" disabled>Lihat Kriteria</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="stat-card card bg-base-100 shadow-sm hover:shadow-md transition-shadow">
        <div class="card-body">
            <div class="flex items-center">
                <div class="rounded-lg bg-purple-100 p-3 mr-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-3xl font-bold"><?php echo $data['has_results'] ? '3' : '0'; ?></h3>
                    <p class="text-gray-600">Cluster Hasil</p>
                </div>
            </div>
            <div class="card-actions mt-4">
                <?php if ($data['has_results'] && $data['is_kepala_sekolah']): ?>
                    <a href="index.php?page=clustering&action=result" class="btn btn-sm btn-outline btn-primary">Lihat Hasil</a>
                <?php endif; ?>
                <a href="index.php?page=clustering&action=run" class="btn btn-sm btn-primary" 
                   onclick="return confirm('Jalankan proses clustering dengan 3 cluster?')">
                    Jalankan Clustering
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Clustering Action -->
<div class="card bg-base-100 shadow-sm mb-8">
    <div class="card-body">
        <h2 class="card-title text-xl mb-4">Proses Clustering</h2>
        <p class="text-gray-600 mb-6">Jalankan algoritma K-Means++ untuk mengelompokkan guru menjadi 3 cluster berdasarkan 10 kriteria penilaian.</p>
        
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <h3 class="font-semibold text-blue-800 mb-2">Konfigurasi Clustering:</h3>
            <ul class="list-disc pl-5 text-blue-700 space-y-1">
                <li>Jumlah Cluster (K) = 3 (Tetap)</li>
                <li>Algoritma = K-Means++</li>
                <li>Label Cluster: Terbaik, Baik, Perlu Bimbingan</li>
                <li>Metrik Jarak = Euclidean Distance</li>
            </ul>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <h3 class="font-semibold mb-2">Akses Per Role:</h3>
                <ul class="space-y-2">
                    <li class="flex items-center">
                        <div class="badge badge-primary mr-2">Admin</div>
                        <span>Dapat menjalankan clustering</span>
                    </li>
                    <li class="flex items-center">
                        <div class="badge badge-secondary mr-2">Kepala Sekolah</div>
                        <span>Dapat menjalankan dan melihat hasil clustering</span>
                    </li>
                </ul>
            </div>
            
            <div>
                <h3 class="font-semibold mb-2">Status Saat Ini:</h3>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span>Hasil Clustering:</span>
                        <span class="<?php echo $data['has_results'] ? 'text-green-600 font-semibold' : 'text-red-600'; ?>">
                            <?php echo $data['has_results'] ? 'Tersedia' : 'Belum Ada'; ?>
                        </span>
                    </div>
                    <?php if ($data['has_results']): ?>
                    <div class="flex justify-between">
                        <span>Terakhir dijalankan:</span>
                        <span class="font-semibold"><?php echo date('d/m/Y H:i', strtotime($data['last_run'])); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="flex flex-wrap gap-4 justify-center">
            <?php if ($data['is_kepala_sekolah']): ?>
            <a href="index.php?page=clustering&action=analysis" class="btn btn-info">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                Analisis Clustering
            </a>
            <?php endif; ?>
            
            <a href="index.php?page=clustering&action=run" 
               class="btn btn-primary btn-lg px-8"
               onclick="return confirm('Jalankan proses clustering dengan 3 cluster?')">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Jalankan Clustering
            </a>
            
            <?php if ($data['is_kepala_sekolah'] && $data['has_results']): ?>
            <a href="index.php?page=clustering&action=result" class="btn btn-secondary">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
                Lihat Hasil
            </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Last Results Summary (hanya untuk kepala sekolah) -->
<?php if ($data['is_kepala_sekolah'] && $data['has_results']): ?>
<div class="card bg-base-100 shadow-sm">
    <div class="card-body">
        <div class="flex justify-between items-center mb-6">
            <h2 class="card-title text-xl">Ringkasan Hasil Clustering Terakhir</h2>
            <span class="badge badge-primary"><?php echo date('d/m/Y H:i', strtotime($data['last_run'])); ?></span>
        </div>
        
        <!-- Metrics Summary -->
        <?php 
        $metrics = $data['cluster_summary'][0]['metrics'] ?? null;
        if ($metrics): 
            $metrics = json_decode($metrics, true);
        ?>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="stat">
                <div class="stat-title">Silhouette Score</div>
                <div class="stat-value text-primary">
                    <?php echo number_format($metrics['silhouette_score'] ?? 0, 3); ?>
                </div>
                <div class="stat-desc">
                    <?php 
                    $score = $metrics['silhouette_score'] ?? 0;
                    if ($score >= 0.7) echo "Cluster kuat";
                    elseif ($score >= 0.5) echo "Cluster cukup";
                    elseif ($score >= 0.25) echo "Cluster lemah";
                    else echo "Tidak terstruktur";
                    ?>
                </div>
            </div>
            
            <div class="stat">
                <div class="stat-title">Davies-Bouldin</div>
                <div class="stat-value text-secondary">
                    <?php echo number_format($metrics['davies_bouldin_index'] ?? 0, 2); ?>
                </div>
                <div class="stat-desc">
                    <?php 
                    $dbi = $metrics['davies_bouldin_index'] ?? 0;
                    if ($dbi <= 0.5) echo "Terpisah baik";
                    elseif ($dbi <= 1.0) echo "Cukup terpisah";
                    else echo "Tumpang tindih";
                    ?>
                </div>
            </div>
            
            <div class="stat">
                <div class="stat-title">Iterasi</div>
                <div class="stat-value text-accent">
                    <?php echo $metrics['iterations'] ?? 0; ?>
                </div>
                <div class="stat-desc">Jumlah iterasi konvergen</div>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="overflow-x-auto">
            <table class="table table-zebra">
                <thead>
                    <tr>
                        <th>Cluster</th>
                        <th>Label</th>
                        <th>Jumlah Guru</th>
                        <th>Rata-rata Skor</th>
                        <th>Min - Max</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data['cluster_summary'] as $cluster): 
                        if ($cluster['cluster'] > 3) continue;
                        
                        $label = '';
                        $colorClass = '';
                        $bgColor = '';
                        if ($cluster['cluster'] == 1) {
                            $label = 'Terbaik';
                            $colorClass = 'text-emerald-800';
                            $bgColor = 'bg-emerald-100';
                        } elseif ($cluster['cluster'] == 2) {
                            $label = 'Baik';
                            $colorClass = 'text-green-800';
                            $bgColor = 'bg-green-100';
                        } elseif ($cluster['cluster'] == 3) {
                            $label = 'Perlu Bimbingan';
                            $colorClass = 'text-red-800';
                            $bgColor = 'bg-red-100';
                        }
                    ?>
                    <tr>
                        <td class="font-bold">Cluster <?php echo $cluster['cluster']; ?></td>
                        <td>
                            <span class="badge badge-lg <?php echo $bgColor; ?> <?php echo $colorClass; ?> border-0">
                                <?php echo $cluster['label'] ?? $label; ?>
                            </span>
                        </td>
                        <td class="font-semibold"><?php echo $cluster['jumlah_guru']; ?> Guru</td>
                        <td class="font-semibold"><?php echo number_format($cluster['rata_rata_skor'], 2); ?></td>
                        <td class="text-sm">
                            <?php echo number_format($cluster['skor_terendah'] ?? 0, 1); ?> - 
                            <?php echo number_format($cluster['skor_tertinggi'] ?? 0, 1); ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="card-actions justify-end mt-6">
            <a href="index.php?page=clustering&action=result" class="btn btn-primary">
                Lihat Detail Hasil Clustering
            </a>
        </div>
    </div>
</div>
<?php elseif ($data['is_kepala_sekolah'] && !$data['has_results']): ?>
<div class="alert alert-warning">
    <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.698-.833-2.464 0L4.346 16.5c-.77.833.192 2.5 1.732 2.5z" />
    </svg>
    <span>Belum ada hasil clustering. Jalankan clustering terlebih dahulu untuk melihat hasil.</span>
</div>
<?php endif; ?>