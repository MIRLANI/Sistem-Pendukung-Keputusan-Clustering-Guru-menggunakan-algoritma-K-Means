<div class="mb-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Hasil Clustering Guru</h1>
            <p class="text-gray-600 mt-2">Pengelompokan guru berdasarkan 10 kriteria penilaian menggunakan algoritma K-Means</p>
        </div>
        <?php if ($lastRun): ?>
        <div class="badge badge-lg badge-primary">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <?php echo date('d/m/Y H:i', strtotime($lastRun)); ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php if (empty($results)): ?>
<div class="card bg-base-100 shadow-sm">
    <div class="card-body">
        <div class="text-center py-12">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-400 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <h3 class="text-lg font-semibold text-gray-700 mb-2">Belum ada hasil clustering</h3>
            <p class="text-gray-500 mb-6">Jalankan proses clustering terlebih dahulu</p>
            <a href="index.php?page=clustering&action=run" class="btn btn-primary">Jalankan Clustering</a>
        </div>
    </div>
</div>
<?php else: ?>
<!-- Summary -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <?php 
    $clusterData = [];
    foreach ($summary as $cluster) {
        $clusterData[$cluster['cluster']] = $cluster;
    }
    
    // Urutkan cluster berdasarkan rata-rata skor
    $sortedClusters = [];
    foreach ($clusterData as $cluster) {
        $sortedClusters[] = $cluster;
    }
    usort($sortedClusters, function($a, $b) {
        return $b['rata_rata_skor'] <=> $a['rata_rata_skor'];
    });
    
    // Beri label berdasarkan urutan
    $clusterLabels = [
        1 => ['label' => 'Terbaik', 'color' => 'bg-green-100', 'textColor' => 'text-green-800', 'border' => 'border-green-300'],
        2 => ['label' => 'Baik', 'color' => 'bg-yellow-100', 'textColor' => 'text-yellow-800', 'border' => 'border-yellow-300'],
        3 => ['label' => 'Perlu Bimbingan', 'color' => 'bg-red-100', 'textColor' => 'text-red-800', 'border' => 'border-red-300']
    ];
    
    // Update label berdasarkan ranking
    $rank = 1;
    foreach ($sortedClusters as $cluster) {
        $clusterLabels[$cluster['cluster']]['rank'] = $rank;
        $rank++;
    }
    
    foreach ($clusterLabels as $clusterNum => $labelInfo): 
        $cluster = $clusterData[$clusterNum] ?? ['jumlah_guru' => 0, 'rata_rata_skor' => 0];
    ?>
    <div class="card shadow-sm border-2 <?php echo $labelInfo['border']; ?>">
        <div class="card-body">
            <div class="flex items-center mb-4">
                <div class="rounded-lg <?php echo $labelInfo['color']; ?> p-3 mr-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 <?php echo $labelInfo['textColor']; ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <?php if ($labelInfo['rank'] == 1): ?>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                        <?php elseif ($labelInfo['rank'] == 2): ?>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        <?php else: ?>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.698-.833-2.464 0L4.346 16.5c-.77.833.192 2.5 1.732 2.5z" />
                        <?php endif; ?>
                    </svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold <?php echo $labelInfo['textColor']; ?>"><?php echo $labelInfo['label']; ?></h3>
                    <p class="text-gray-600">Cluster <?php echo $clusterNum; ?></p>
                </div>
            </div>
            
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-600">Jumlah Guru:</span>
                    <span class="font-semibold"><?php echo $cluster['jumlah_guru']; ?> orang</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Rata-rata Skor:</span>
                    <span class="font-semibold"><?php echo number_format($cluster['rata_rata_skor'], 2); ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Ranking:</span>
                    <span class="font-bold text-lg">#<?php echo $labelInfo['rank']; ?></span>
                </div>
            </div>
            
            <div class="mt-4 pt-4 border-t">
                <div class="text-sm text-gray-500">
                    <?php if ($labelInfo['rank'] == 1): ?>
                    <p>Guru dengan performa terbaik, layak mendapat apresiasi.</p>
                    <?php elseif ($labelInfo['rank'] == 2): ?>
                    <p>Guru dengan performa baik, tetap perlu pengembangan.</p>
                    <?php else: ?>
                    <p>Guru yang memerlukan bimbingan dan pelatihan khusus.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Detailed Results -->
<div class="card bg-base-100 shadow-sm mb-8">
    <div class="card-body">
        <h2 class="card-title text-xl mb-6">Detail Hasil Clustering per Guru</h2>
        
        <div class="tabs tabs-boxed mb-6">
            <a class="tab <?php echo !isset($_GET['cluster']) ? 'tab-active' : ''; ?>" 
               href="index.php?page=clustering&action=result">Semua Cluster</a>
            <?php foreach ($clusterLabels as $clusterNum => $labelInfo): ?>
            <a class="tab <?php echo ($_GET['cluster'] ?? '') == $clusterNum ? 'tab-active' : ''; ?>" 
               href="index.php?page=clustering&action=result&cluster=<?php echo $clusterNum; ?>">
                Cluster <?php echo $clusterNum; ?> (<?php echo $labelInfo['label']; ?>)
            </a>
            <?php endforeach; ?>
        </div>
        
        <?php 
        // Filter results jika ada parameter cluster
        $filteredResults = $results;
        if (isset($_GET['cluster']) && is_numeric($_GET['cluster'])) {
            $filteredResults = array_filter($results, function($result) {
                return $result['cluster'] == $_GET['cluster'];
            });
        }
        ?>
        
        <div class="overflow-x-auto">
            <table class="table table-zebra">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Guru</th>
                        <th>NIP</th>
                        <th>Jabatan</th>
                        <th>Cluster</th>
                        <th>Label</th>
                        <th>Rekomendasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($filteredResults as $index => $result): 
                        $clusterInfo = $clusterLabels[$result['cluster']];
                    ?>
                    <tr class="<?php echo $result['cluster'] == 1 ? 'cluster-terbaik' : ''; ?>
                               <?php echo $result['cluster'] == 2 ? 'cluster-baik' : ''; ?>
                               <?php echo $result['cluster'] == 3 ? 'cluster-bimbingan' : ''; ?>">
                        <td class="font-medium"><?php echo $index + 1; ?></td>
                        <td>
                            <div class="flex items-center">
                                <div class="avatar placeholder mr-3">
                                    <div class="<?php echo $clusterInfo['color']; ?> text-gray-800 rounded-full w-10">
                                        <span class="font-semibold"><?php echo substr($result['nama'], 0, 1); ?></span>
                                    </div>
                                </div>
                                <div>
                                    <div class="font-semibold"><?php echo $result['nama']; ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="font-mono"><?php echo $result['nip']; ?></td>
                        <td><?php echo $result['jabatan']; ?></td>
                        <td>
                            <div class="flex items-center">
                                <div class="w-6 h-6 rounded-full mr-2 
                                    <?php echo $result['cluster'] == 1 ? 'bg-green-500' : ''; ?>
                                    <?php echo $result['cluster'] == 2 ? 'bg-yellow-500' : ''; ?>
                                    <?php echo $result['cluster'] == 3 ? 'bg-red-500' : ''; ?>">
                                </div>
                                <span class="font-bold">Cluster <?php echo $result['cluster']; ?></span>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-lg <?php echo $clusterInfo['color']; ?> <?php echo $clusterInfo['textColor']; ?> border-0">
                                <?php echo $clusterInfo['label']; ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($result['cluster'] == 1): ?>
                            <span class="text-sm text-green-700">Apresiasi & Pengembangan lanjutan</span>
                            <?php elseif ($result['cluster'] == 2): ?>
                            <span class="text-sm text-yellow-700">Pelatihan & Pendampingan</span>
                            <?php else: ?>
                            <span class="text-sm text-red-700">Bimbingan intensif & Evaluasi</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="flex justify-between items-center mt-6">
            <div class="text-sm text-gray-600">
                Total: <span class="font-semibold"><?php echo count($filteredResults); ?></span> guru
                <?php if (isset($_GET['cluster'])): ?>
                    di Cluster <?php echo $_GET['cluster']; ?>
                <?php endif; ?>
            </div>
            <div class="flex space-x-4">
                <a href="index.php?page=dashboard" class="btn btn-outline btn-gray">Kembali</a>
                <a href="index.php?page=clustering&action=run" class="btn btn-primary"
                   onclick="return confirm('Jalankan kembali proses clustering? Data hasil sebelumnya akan diganti.')">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Jalankan Ulang Clustering
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Information -->
<div class="alert alert-info">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 h-6 w-6"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
    <div>
        <h3 class="font-bold">Informasi Hasil Clustering</h3>
        <div class="text-sm">
            <p>Clustering dilakukan menggunakan algoritma K-Means dengan K=3 dan Euclidean Distance. Hasil ini dapat digunakan sebagai bahan pertimbangan untuk:</p>
            <ul class="list-disc pl-5 mt-2">
                <li>Penilaian kinerja guru</li>
                <li>Penentuan program pengembangan guru</li>
                <li>Pemberian apresiasi dan reward</li>
                <li>Perencanaan pelatihan dan bimbingan</li>
            </ul>
        </div>
    </div>
</div>
<?php endif; ?>