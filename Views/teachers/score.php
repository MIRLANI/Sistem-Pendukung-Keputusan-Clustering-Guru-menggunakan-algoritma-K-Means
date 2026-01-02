<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Input Nilai Penilaian</h1>
    <p class="text-gray-600 mt-2">Input nilai untuk: <?php echo htmlspecialchars($teacher['nama']); ?> (NIP: <?php echo $teacher['nip']; ?>)</p>
</div>

<div class="card bg-base-100 shadow-sm">
    <div class="card-body">
        <form method="POST" action="">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="w-12">No</th>
                            <th>Kriteria Penilaian</th>
                            <th class="w-48">Nilai (0-100)</th>
                            <th class="w-48">Progress</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $evaluationMap = [];
                        foreach ($evaluations as $eval) {
                            $evaluationMap[$eval['criteria_id']] = $eval['score'];
                        }
                        
                        foreach ($criteria as $index => $criterion): 
                            $score = $evaluationMap[$criterion['id']] ?? 0;
                            $progressColor = $score >= 80 ? 'progress-success' : ($score >= 60 ? 'progress-warning' : 'progress-error');
                        ?>
                        <tr>
                            <td class="font-bold"><?php echo $index + 1; ?></td>
                            <td>
                                <div class="font-semibold"><?php echo $criterion['nama']; ?></div>
                                <div class="text-sm text-gray-500 mt-1">
                                    <?php 
                                    $descriptions = [
                                        'Absensi' => 'Kehadiran dan ketepatan waktu',
                                        'Kerapihan' => 'Penampilan dan kerapihan dalam bekerja',
                                        'Inisiatif' => 'Kemampuan mengambil inisiatif',
                                        'Kerjasama' => 'Kemampuan bekerja dalam tim',
                                        'Kualitas Kerja' => 'Hasil dan kualitas pekerjaan',
                                        'Penyesuaian Diri' => 'Adaptasi terhadap perubahan',
                                        'Pemahaman Terhadap Tugas' => 'Pemahaman terhadap job desk',
                                        'Motivasi' => 'Semangat dan motivasi kerja',
                                        'Tanggung Jawab' => 'Tanggung jawab terhadap tugas',
                                        'Komunikasi' => 'Kemampuan berkomunikasi'
                                    ];
                                    echo $descriptions[$criterion['nama']] ?? 'Kriteria penilaian guru';
                                    ?>
                                </div>
                            </td>
                            <td>
                                <input type="number" 
                                       name="score_<?php echo $criterion['id']; ?>" 
                                       min="0" max="100" step="0.01"
                                       class="input input-bordered w-full" 
                                       value="<?php echo $score; ?>"
                                       required>
                                <div class="text-xs text-gray-500 mt-1">Skala: 0 (terendah) - 100 (tertinggi)</div>
                            </td>
                            <td>
                                <div class="flex items-center">
                                    <progress class="progress <?php echo $progressColor; ?> w-32 mr-3" 
                                              value="<?php echo $score; ?>" max="100"></progress>
                                    <span class="font-semibold"><?php echo number_format($score, 1); ?></span>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="divider my-8">Pedoman Penilaian</div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <h3 class="font-semibold text-red-700 mb-2">0 - 59</h3>
                    <p class="text-red-600 text-sm">Perlu peningkatan signifikan dan bimbingan intensif</p>
                </div>
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <h3 class="font-semibold text-yellow-700 mb-2">60 - 79</h3>
                    <p class="text-yellow-600 text-sm">Cukup baik, masih perlu beberapa perbaikan</p>
                </div>
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <h3 class="font-semibold text-green-700 mb-2">80 - 100</h3>
                    <p class="text-green-600 text-sm">Sangat baik, memenuhi atau melampaui harapan</p>
                </div>
            </div>
            
            <div class="flex justify-end space-x-4 mt-8">
                <a href="index.php?page=teachers" class="btn btn-outline btn-gray">Kembali</a>
                <a href="index.php?page=teachers&action=edit&id=<?php echo $teacher['id']; ?>" 
                   class="btn btn-outline btn-warning">Edit Data Guru</a>
                <button type="submit" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Semua Nilai
                </button>
            </div>
        </form>
    </div>
</div>