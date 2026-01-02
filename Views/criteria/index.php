<div class="mb-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Kriteria Penilaian</h1>
            <p class="text-gray-600 mt-2">Kelola 10 kriteria penilaian guru yang tetap</p>
        </div>
        <div class="badge badge-lg badge-primary">Tetap (10 Kriteria)</div>
    </div>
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
                            <th>Deskripsi</th>
                            <th class="w-64">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $descriptions = [
                            'Absensi' => 'Kehadiran dan ketepatan waktu guru dalam kegiatan sekolah',
                            'Kerapihan' => 'Penampilan dan kerapihan guru dalam berpakaian dan bekerja',
                            'Inisiatif' => 'Kemampuan guru dalam mengambil inisiatif dan solusi',
                            'Kerjasama' => 'Kemampuan guru bekerja sama dalam tim dan dengan pihak lain',
                            'Kualitas Kerja' => 'Tingkat kualitas dan ketuntasan dalam menyelesaikan tugas',
                            'Penyesuaian Diri' => 'Kemampuan adaptasi guru terhadap perubahan dan lingkungan',
                            'Pemahaman Terhadap Tugas' => 'Pemahaman mendalam terhadap job desk dan tanggung jawab',
                            'Motivasi' => 'Tingkat semangat dan motivasi kerja yang dimiliki guru',
                            'Tanggung Jawab' => 'Rasa tanggung jawab terhadap tugas dan kewajiban',
                            'Komunikasi' => 'Kemampuan berkomunikasi dengan siswa, orang tua, dan rekan'
                        ];
                        
                        foreach ($criteria as $index => $criterion): 
                        ?>
                        <tr>
                            <td class="font-bold"><?php echo $index + 1; ?></td>
                            <td>
                                <input type="text" 
                                       name="nama_<?php echo $criterion['id']; ?>" 
                                       class="input input-bordered w-full" 
                                       value="<?php echo htmlspecialchars($criterion['nama']); ?>"
                                       required>
                            </td>
                            <td>
                                <div class="text-sm text-gray-600">
                                    <?php echo $descriptions[$criterion['nama']] ?? 'Kriteria penilaian performa guru'; ?>
                                </div>
                            </td>
                            <td>
                                <div class="badge badge-lg badge-outline mr-2">Wajib</div>
                                <div class="badge badge-lg badge-info">Skala: 0-100</div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="divider my-8">Informasi</div>
            
            <div class="alert alert-info">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 h-6 w-6">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <h3 class="font-bold">Kriteria Tetap</h3>
                    <div class="text-xs">10 kriteria ini tetap dan wajib digunakan dalam penilaian. Hanya nama kriteria yang dapat disesuaikan, jumlah kriteria tidak dapat ditambah atau dikurangi.</div>
                </div>
            </div>
            
            <div class="flex justify-end space-x-4 mt-8">
                <a href="index.php?page=dashboard" class="btn btn-outline btn-gray">Kembali</a>
                <button type="submit" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>