<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
    <p class="text-gray-600 mt-2">Selamat datang, <span class="font-semibold text-primary"><?php echo $_SESSION['username']; ?></span>!</p>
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
                <a href="index.php?page=teachers&action=create" class="btn btn-sm btn-primary">Tambah Guru</a>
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
                <a href="index.php?page=criteria" class="btn btn-sm btn-outline btn-success">Kelola Kriteria</a>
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
                    <h3 class="text-3xl font-bold"><?php echo $data['has_results'] ? count($data['cluster_summary']) : '0'; ?></h3>
                    <p class="text-gray-600">Cluster Hasil</p>
                </div>
            </div>
            <div class="card-actions mt-4">
                <?php if ($data['has_results']): ?>
                    <a href="index.php?page=clustering&action=result" class="btn btn-sm btn-outline btn-primary">Lihat Hasil</a>
                <?php endif; ?>
                <a href="index.php?page=clustering&action=run" class="btn btn-sm btn-primary" 
                   onclick="return confirm('Jalankan proses clustering? Pastikan semua guru telah memiliki nilai untuk semua kriteria.')">
                    Jalankan Clustering
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Clustering Action dengan Pilihan Algoritma -->
<div class="card bg-base-100 shadow-sm mb-8">
    <div class="card-body">
        <h2 class="card-title text-xl mb-4">Proses Clustering Canggih</h2>
        <p class="text-gray-600 mb-6">Jalankan algoritma K-Means++ yang ditingkatkan dengan berbagai fitur analisis.</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h3 class="font-semibold text-blue-800 mb-2">Fitur Algoritma Baru:</h3>
                <ul class="list-disc pl-5 text-blue-700 space-y-1 text-sm">
                    <li>K-Means++ Initialization</li>
                    <li>Multiple Distance Metrics</li>
                    <li>Elbow Method Analysis</li>
                    <li>Silhouette Score Evaluation</li>
                    <li>Auto K Determination</li>
                    <li>Empty Cluster Handling</li>
                </ul>
            </div>
            
            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                <h3 class="font-semibold text-green-800 mb-2">Metrik Kualitas:</h3>
                <ul class="list-disc pl-5 text-green-700 space-y-1 text-sm">
                    <li>Within-Cluster Sum of Squares</li>
                    <li>Silhouette Score (-1 to 1)</li>
                    <li>Davies-Bouldin Index</li>
                    <li>Cluster Separation</li>
                    <li>Convergence Monitoring</li>
                </ul>
            </div>
        </div>
        
        <div class="flex flex-wrap gap-4 justify-center">
            <a href="index.php?page=clustering&action=analysis" class="btn btn-info">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                Analisis K Optimal
            </a>
            
            <a href="index.php?page=clustering&action=run" 
               class="btn btn-primary btn-lg px-8"
               onclick="return confirm('Jalankan proses clustering dengan K=3? Pastikan semua guru telah memiliki nilai untuk semua kriteria.')">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Jalankan Clustering (K=3)
            </a>
            
            <a href="index.php?page=clustering&action=run_optimized" 
               class="btn btn-secondary"
               onclick="return confirm('Jalankan proses clustering dengan K optimal? Proses ini akan menganalisis data terlebih dahulu.')">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                Clustering Otomatis
            </a>
        </div>
        
        <div class="divider my-6">Informasi Teknis</div>
        
        <div class="alert alert-info">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 h-6 w-6"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <div>
                <h3 class="font-bold">Algoritma K-Means++ yang Ditingkatkan</h3>
                <div class="text-sm">
                    <p>Algoritma baru menggunakan K-Means++ untuk inisialisasi centroid yang lebih baik, 
                    multiple runs untuk menghindari local minima, dan berbagai metrik evaluasi kualitas clustering.</p>
                    <p class="mt-2"><strong>Rekomendasi:</strong> Gunakan "Analisis K Optimal" terlebih dahulu untuk menentukan jumlah cluster terbaik untuk data Anda.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Last Results Summary -->
<?php if ($data['has_results']): ?>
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
                <div class="stat-title">Inertia (WCSS)</div>
                <div class="stat-value text-accent">
                    <?php echo number_format($metrics['inertia'] ?? 0, 0); ?>
                </div>
                <div class="stat-desc">Within-Cluster Sum of Squares</div>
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
                        <th>Std Dev</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data['cluster_summary'] as $cluster): 
                        $label = '';
                        $colorClass = '';
                        $bgColor = '';
                        if ($cluster['rata_rata_skor'] >= 80) {
                            $label = 'Sangat Baik';
                            $colorClass = 'text-emerald-800';
                            $bgColor = 'bg-emerald-100';
                        } elseif ($cluster['rata_rata_skor'] >= 70) {
                            $label = 'Baik';
                            $colorClass = 'text-green-800';
                            $bgColor = 'bg-green-100';
                        } elseif ($cluster['rata_rata_skor'] >= 60) {
                            $label = 'Cukup';
                            $colorClass = 'text-yellow-800';
                            $bgColor = 'bg-yellow-100';
                        } elseif ($cluster['rata_rata_skor'] >= 50) {
                            $label = 'Perlu Perbaikan';
                            $colorClass = 'text-orange-800';
                            $bgColor = 'bg-orange-100';
                        } else {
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
                        <td class="text-sm">
                            <?php echo number_format($cluster['standar_deviasi'] ?? 0, 2); ?>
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
<?php else: ?>
<div class="alert alert-info">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 h-6 w-6"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
    <span>Belum ada hasil clustering. Gunakan tombol "Analisis K Optimal" terlebih dahulu untuk menentukan jumlah cluster terbaik, lalu jalankan clustering.</span>
</div>
<?php endif; ?>