<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Analisis Clustering Optimal</h1>
    <p class="text-gray-600 mt-2">Analisis jumlah cluster (K) optimal menggunakan metode Elbow dan Silhouette</p>
</div>

<?php if (empty($optimalKResult)): ?>
<div class="alert alert-warning">
    <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.698-.833-2.464 0L4.346 16.5c-.77.833.192 2.5 1.732 2.5z" /></svg>
    <span>Data tidak cukup untuk analisis. Minimal diperlukan 3 guru dengan nilai lengkap.</span>
</div>
<?php else: ?>
<div class="card bg-base-100 shadow-sm mb-8">
    <div class="card-body">
        <h2 class="card-title text-xl mb-4">Hasil Analisis K Optimal</h2>
        
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="stat bg-base-100 border rounded-lg p-4">
                <div class="stat-title">K Optimal (Elbow Method)</div>
                <div class="stat-value text-primary text-3xl"><?php echo $optimalKResult['optimal_k']; ?></div>
                <div class="stat-desc text-sm mt-2">Jumlah cluster yang direkomendasikan</div>
            </div>
            
            <div class="stat bg-base-100 border rounded-lg p-4">
                <div class="stat-title">K Terbaik (Silhouette)</div>
                <div class="stat-value text-secondary text-3xl">
                    <?php echo $optimalKResult['best_silhouette_k'] ?? 'N/A'; ?>
                </div>
                <div class="stat-desc text-sm mt-2">Berdasarkan skor Silhouette tertinggi</div>
            </div>
            
            <div class="stat bg-base-100 border rounded-lg p-4">
                <div class="stat-title">Range Analisis</div>
                <div class="stat-value text-accent text-3xl">
                    <?php echo min(array_keys($optimalKResult['inertias'])); ?>-<?php echo max(array_keys($optimalKResult['inertias'])); ?>
                </div>
                <div class="stat-desc text-sm mt-2">Rentang K yang dianalisis</div>
            </div>
        </div>
        
        <!-- Elbow Method Chart -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold mb-3">Grafik Elbow Method</h3>
            <div class="bg-gray-50 p-4 rounded-lg">
                <canvas id="elbowChart" class="w-full h-64"></canvas>
            </div>
            <p class="text-sm text-gray-600 mt-2">
                <strong>Interpretasi:</strong> Cari "siku" (elbow) di grafik dimana penurunan inertia mulai melambat.
                Pada K=<?php echo $optimalKResult['elbow_point']['k']; ?>, inertia sebesar <?php echo number_format($optimalKResult['elbow_point']['inertia'], 2); ?>.
            </p>
        </div>
        
        <!-- Silhouette Score Chart -->
        <?php if (!empty($optimalKResult['silhouette_scores'])): ?>
        <div class="mb-8">
            <h3 class="text-lg font-semibold mb-3">Grafik Silhouette Score</h3>
            <div class="bg-gray-50 p-4 rounded-lg">
                <canvas id="silhouetteChart" class="w-full h-64"></canvas>
            </div>
            <p class="text-sm text-gray-600 mt-2">
                <strong>Interpretasi:</strong> Nilai mendekati 1 menunjukkan cluster yang terpisah dengan baik.
                Skor tertinggi pada K=<?php echo $optimalKResult['best_silhouette_k']; ?> dengan nilai <?php echo number_format($optimalKResult['silhouette_scores'][$optimalKResult['best_silhouette_k']], 3); ?>.
            </p>
        </div>
        <?php endif; ?>
        
        <!-- Detailed Results Table -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold mb-3">Tabel Hasil Analisis</h3>
            <div class="overflow-x-auto">
                <table class="table table-zebra">
                    <thead>
                        <tr>
                            <th class="text-center">K</th>
                            <th>Inertia (WCSS)</th>
                            <th>Silhouette Score</th>
                            <th>Penurunan Inertia</th>
                            <th>Rekomendasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $prevInertia = null;
                        foreach ($optimalKResult['inertias'] as $k => $inertia): 
                            $decrease = $prevInertia ? (($prevInertia - $inertia) / $prevInertia * 100) : 0;
                            $prevInertia = $inertia;
                        ?>
                        <tr class="<?php echo $k == $optimalKResult['optimal_k'] ? 'bg-primary/10' : ''; ?>
                                   <?php echo $k == $optimalKResult['best_silhouette_k'] ? 'bg-secondary/10' : ''; ?>">
                            <td class="text-center font-bold text-lg"><?php echo $k; ?></td>
                            <td>
                                <div class="font-mono"><?php echo number_format($inertia, 2); ?></div>
                                <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                                    <?php
                                    $maxInertia = max($optimalKResult['inertias']);
                                    $minInertia = min($optimalKResult['inertias']);
                                    $range = $maxInertia - $minInertia;
                                    $percentage = $range > 0 ? (($maxInertia - $inertia) / $range * 100) : 0;
                                    ?>
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: <?php echo $percentage; ?>%"></div>
                                </div>
                            </td>
                            <td>
                                <?php if (isset($optimalKResult['silhouette_scores'][$k])): ?>
                                    <div class="flex items-center">
                                        <div class="w-24 bg-gray-200 rounded-full h-2.5 mr-3">
                                            <?php 
                                            $score = $optimalKResult['silhouette_scores'][$k];
                                            $width = ($score + 1) * 50; // Convert dari range [-1,1] ke [0,100]
                                            $color = $score >= 0.7 ? 'bg-emerald-600' : ($score >= 0.5 ? 'bg-green-600' : ($score >= 0.25 ? 'bg-yellow-600' : 'bg-red-600'));
                                            ?>
                                            <div class="<?php echo $color; ?> h-2.5 rounded-full" style="width: <?php echo $width; ?>%"></div>
                                        </div>
                                        <span class="font-mono"><?php echo number_format($score, 3); ?></span>
                                    </div>
                                <?php else: ?>
                                    <span class="text-gray-400">N/A</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($k > min(array_keys($optimalKResult['inertias']))): ?>
                                    <span class="<?php echo $decrease > 20 ? 'text-green-600' : ($decrease > 10 ? 'text-yellow-600' : 'text-red-600'); ?>">
                                        ↓ <?php echo number_format($decrease, 1); ?>%
                                    </span>
                                <?php else: ?>
                                    <span class="text-gray-400">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($k == $optimalKResult['optimal_k']): ?>
                                    <span class="badge badge-primary">Elbow Point</span>
                                <?php endif; ?>
                                <?php if ($k == $optimalKResult['best_silhouette_k']): ?>
                                    <span class="badge badge-secondary ml-2">Silhouette Terbaik</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Recommendations -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
            <h3 class="font-bold text-blue-800 text-lg mb-3">Rekomendasi Berdasarkan Analisis</h3>
            <div class="space-y-3">
                <?php if ($optimalKResult['optimal_k'] == $optimalKResult['best_silhouette_k']): ?>
                <p class="text-blue-700">
                    ✅ <strong>Konsistensi Tinggi:</strong> Kedua metode merekomendasikan K=<?php echo $optimalKResult['optimal_k']; ?>.
                    Ini adalah pilihan yang sangat kuat untuk clustering data Anda.
                </p>
                <?php else: ?>
                <p class="text-blue-700">
                    ⚠ <strong>Perbedaan Rekomendasi:</strong> Elbow Method merekomendasikan K=<?php echo $optimalKResult['optimal_k']; ?>, 
                    sedangkan Silhouette Score merekomendasikan K=<?php echo $optimalKResult['best_silhouette_k']; ?>.
                </p>
                <p class="text-blue-700">
                    <strong>Saran:</strong> Untuk tujuan interpretasi yang mudah, pilih K yang lebih kecil. 
                    Untuk akurasi clustering, pilih K dengan Silhouette Score tertinggi.
                </p>
                <?php endif; ?>
                
                <div class="mt-4 pt-4 border-t border-blue-200">
                    <h4 class="font-semibold text-blue-800 mb-2">Panduan Pemilihan K:</h4>
                    <ul class="list-disc pl-5 text-blue-700 text-sm space-y-1">
                        <li><strong>K=3:</strong> Baik untuk interpretasi sederhana (Terbaik/Baik/Perlu Bimbingan)</li>
                        <li><strong>K=4-5:</strong> Memberikan gradasi yang lebih halus untuk analisis mendalam</li>
                        <li><strong>K=6+:</strong> Hanya untuk data yang sangat besar dengan pola kompleks</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="card-actions justify-end">
            <a href="index.php?page=dashboard" class="btn btn-outline btn-gray">Kembali ke Dashboard</a>
            <a href="index.php?page=clustering&action=result" class="btn btn-outline btn-info">Lihat Hasil Sebelumnya</a>
            <a href="index.php?page=clustering&action=run&k=<?php echo $optimalKResult['optimal_k']; ?>" 
               class="btn btn-primary"
               onclick="return confirm('Jalankan clustering dengan K=<?php echo $optimalKResult['optimal_k']; ?>?')">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Jalankan Clustering dengan K=<?php echo $optimalKResult['optimal_k']; ?>
            </a>
        </div>
    </div>
</div>

<!-- Load Chart.js from CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Data from PHP
    const elbowData = {
        k: <?php echo json_encode(array_keys($optimalKResult['inertias'])); ?>,
        inertia: <?php echo json_encode(array_values($optimalKResult['inertias'])); ?>,
        optimalK: <?php echo $optimalKResult['optimal_k']; ?>
    };
    
    const silhouetteData = {
        k: <?php echo json_encode(array_keys($optimalKResult['silhouette_scores'])); ?>,
        scores: <?php echo json_encode(array_values($optimalKResult['silhouette_scores'])); ?>,
        bestK: <?php echo $optimalKResult['best_silhouette_k'] ? $optimalKResult['best_silhouette_k'] : 'null'; ?>
    };
    
    // Elbow Chart
    const elbowCtx = document.getElementById('elbowChart').getContext('2d');
    new Chart(elbowCtx, {
        type: 'line',
        data: {
            labels: elbowData.k,
            datasets: [{
                label: 'Within-Cluster Sum of Squares (WCSS)',
                data: elbowData.inertia,
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: elbowData.k.map(k => k == elbowData.optimalK ? 'rgb(239, 68, 68)' : 'rgb(59, 130, 246)'),
                pointBorderColor: elbowData.k.map(k => k == elbowData.optimalK ? 'rgb(239, 68, 68)' : 'rgb(59, 130, 246)'),
                pointRadius: elbowData.k.map(k => k == elbowData.optimalK ? 6 : 4),
                pointHoverRadius: elbowData.k.map(k => k == elbowData.optimalK ? 8 : 6)
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `K=${context.label}: ${context.parsed.y.toFixed(2)}`;
                        },
                        afterLabel: function(context) {
                            if (context.dataIndex > 0) {
                                const prevValue = elbowData.inertia[context.dataIndex - 1];
                                const currValue = context.parsed.y;
                                const decrease = ((prevValue - currValue) / prevValue * 100).toFixed(1);
                                return `Penurunan: ${decrease}% dari K=${elbowData.k[context.dataIndex - 1]}`;
                            }
                            return '';
                        }
                    }
                },
                annotation: {
                    annotations: elbowData.k.map((k, index) => {
                        if (k == elbowData.optimalK) {
                            return {
                                type: 'label',
                                xValue: k,
                                yValue: elbowData.inertia[index],
                                backgroundColor: 'rgba(239, 68, 68, 0.8)',
                                content: ['Elbow Point', `K=${k}`],
                                font: {
                                    size: 12,
                                    weight: 'bold'
                                },
                                color: '#fff',
                                padding: 6,
                                textAlign: 'center'
                            };
                        }
                        return null;
                    }).filter(ann => ann !== null)
                }
            },
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Jumlah Cluster (K)',
                        font: {
                            weight: 'bold'
                        }
                    },
                    grid: {
                        display: false
                    }
                },
                y: {
                    title: {
                        display: true,
                        text: 'Inertia (WCSS)',
                        font: {
                            weight: 'bold'
                        }
                    },
                    beginAtZero: false
                }
            }
        }
    });
    
    // Silhouette Chart
    if (silhouetteData.k.length > 0) {
        const silhouetteCtx = document.getElementById('silhouetteChart').getContext('2d');
        new Chart(silhouetteCtx, {
            type: 'bar',
            data: {
                labels: silhouetteData.k,
                datasets: [{
                    label: 'Silhouette Score',
                    data: silhouetteData.scores,
                    backgroundColor: silhouetteData.scores.map((score, index) => {
                        const k = silhouetteData.k[index];
                        if (k == silhouetteData.bestK) return 'rgba(34, 197, 94, 0.8)';
                        if (score >= 0.7) return 'rgba(34, 197, 94, 0.6)';
                        if (score >= 0.5) return 'rgba(250, 204, 21, 0.6)';
                        if (score >= 0.25) return 'rgba(249, 115, 22, 0.6)';
                        return 'rgba(239, 68, 68, 0.6)';
                    }),
                    borderColor: silhouetteData.scores.map((score, index) => {
                        const k = silhouetteData.k[index];
                        if (k == silhouetteData.bestK) return 'rgb(34, 197, 94)';
                        if (score >= 0.7) return 'rgb(34, 197, 94)';
                        if (score >= 0.5) return 'rgb(250, 204, 21)';
                        if (score >= 0.25) return 'rgb(249, 115, 22)';
                        return 'rgb(239, 68, 68)';
                    }),
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const score = context.parsed.y;
                                let quality = '';
                                if (score >= 0.7) quality = '(Struktur kuat)';
                                else if (score >= 0.5) quality = '(Struktur cukup)';
                                else if (score >= 0.25) quality = '(Struktur lemah)';
                                else quality = '(Tidak terstruktur)';
                                return `K=${context.label}: ${score.toFixed(3)} ${quality}`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Jumlah Cluster (K)',
                            font: {
                                weight: 'bold'
                            }
                        },
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Silhouette Score',
                            font: {
                                weight: 'bold'
                            }
                        },
                        min: -1,
                        max: 1,
                        ticks: {
                            callback: function(value) {
                                if (value === 1) return '1.0';
                                if (value === 0.5) return '0.5';
                                if (value === 0) return '0';
                                if (value === -0.5) return '-0.5';
                                if (value === -1) return '-1.0';
                                return '';
                            }
                        }
                    }
                }
            }
        });
    }
    
    // Add download functionality
    document.getElementById('downloadData').addEventListener('click', function() {
        const data = {
            elbow_method: elbowData,
            silhouette_scores: silhouetteData,
            recommendations: {
                optimal_k: <?php echo $optimalKResult['optimal_k']; ?>,
                best_silhouette_k: <?php echo $optimalKResult['best_silhouette_k'] ? $optimalKResult['best_silhouette_k'] : 'null'; ?>
            }
        };
        
        const blob = new Blob([JSON.stringify(data, null, 2)], { type: 'application/json' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'clustering-analysis-<?php echo date('Y-m-d'); ?>.json';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    });
});
</script>
<?php endif; ?>