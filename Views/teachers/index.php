<div class="mb-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Data Guru</h1>
            <p class="text-gray-600 mt-2">
                <?php if ($isAdmin): ?>
                    Kelola data guru dan nilai penilaian
                <?php else: ?>
                    Lihat data guru
                <?php endif; ?>
            </p>
        </div>
        <?php if ($isAdmin): ?>
        <a href="index.php?page=teachers&action=create" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Guru
        </a>
        <?php endif; ?>
    </div>
</div>

<div class="card bg-base-100 shadow-sm">
    <div class="card-body">
        <?php if (empty($teachers)): ?>
            <div class="text-center py-12">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-400 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Belum ada data guru</h3>
                <p class="text-gray-500 mb-6">Mulai dengan menambahkan data guru pertama Anda</p>
                <?php if ($isAdmin): ?>
                <a href="index.php?page=teachers&action=create" class="btn btn-primary">Tambah Guru Pertama</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="table table-zebra">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>NIP</th>
                            <th>Jabatan</th>
                            <th>Rata-rata Nilai</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($teachers as $index => $teacher): ?>
                        <tr>
                            <td class="font-medium"><?php echo $index + 1; ?></td>
                            <td>
                                <div class="flex items-center">
                                    <div class="avatar placeholder mr-3">
                                        <div class="bg-blue-100 text-blue-800 rounded-full w-10">
                                            <span class="font-semibold"><?php echo substr($teacher['nama'], 0, 1); ?></span>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="font-semibold"><?php echo $teacher['nama']; ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="font-mono"><?php echo $teacher['nip']; ?></td>
                            <td><?php echo $teacher['jabatan']; ?></td>
                            <td>
                                <div class="flex items-center">
                                    <div class="radial-progress text-primary mr-3" 
                                         style="--value:<?php echo $teacher['average_score'] ?? 0; ?>; --size:3rem;">
                                        <?php echo number_format($teacher['average_score'] ?? 0, 0); ?>%
                                    </div>
                                    <span class="text-gray-600"><?php echo number_format($teacher['average_score'] ?? 0, 1); ?></span>
                                </div>
                            </td>
                            <td>
                                <div class="flex space-x-2">
                                    <?php if ($isAdmin): ?>
                                    <a href="index.php?page=teachers&action=score&id=<?php echo $teacher['id']; ?>" 
                                       class="btn btn-sm btn-outline btn-info" title="Input Nilai">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        Nilai
                                    </a>
                                    <a href="index.php?page=teachers&action=edit&id=<?php echo $teacher['id']; ?>" 
                                       class="btn btn-sm btn-outline btn-warning" title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        Edit
                                    </a>
                                    <a href="index.php?page=teachers&action=delete&id=<?php echo $teacher['id']; ?>" 
                                       class="btn btn-sm btn-outline btn-error" 
                                       onclick="return confirm('Hapus data guru <?php echo addslashes($teacher['nama']); ?>?')" title="Hapus">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        Hapus
                                    </a>
                                    <?php else: ?>
                                    <button class="btn btn-sm btn-outline" disabled title="Hanya Admin">
                                        Lihat Detail
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="flex justify-between items-center mt-6">
                <div class="text-sm text-gray-600">
                    Total: <span class="font-semibold"><?php echo count($teachers); ?></span> guru
                </div>
                <?php if ($isAdmin): ?>
                <div class="text-sm text-gray-600">
                    <a href="index.php?page=clustering&action=run" class="link link-primary">
                        Lanjut ke Clustering →
                    </a>
                </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>