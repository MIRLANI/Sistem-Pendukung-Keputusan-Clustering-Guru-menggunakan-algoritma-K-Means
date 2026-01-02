<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Edit Data Guru</h1>
    <p class="text-gray-600 mt-2">Perbarui data guru: <?php echo htmlspecialchars($teacher['nama']); ?></p>
</div>

<div class="card bg-base-100 shadow-sm">
    <div class="card-body">
        <form method="POST" action="">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-semibold">Nama Lengkap <span class="text-error">*</span></span>
                    </label>
                    <input type="text" name="nama" placeholder="Contoh: Budi Santoso" 
                           class="input input-bordered w-full" required
                           value="<?php echo htmlspecialchars($_POST['nama'] ?? $teacher['nama']); ?>">
                    <label class="label">
                        <span class="label-text-alt text-gray-500">Masukkan nama lengkap guru</span>
                    </label>
                </div>
                
                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-semibold">NIP <span class="text-error">*</span></span>
                    </label>
                    <input type="text" name="nip" placeholder="Contoh: 198003122005011001" 
                           class="input input-bordered w-full" required
                           value="<?php echo htmlspecialchars($_POST['nip'] ?? $teacher['nip']); ?>">
                    <label class="label">
                        <span class="label-text-alt text-gray-500">Nomor Induk Pegawai (unik)</span>
                    </label>
                </div>
                
                <div class="form-control md:col-span-2">
                    <label class="label">
                        <span class="label-text font-semibold">Jabatan <span class="text-error">*</span></span>
                    </label>
                    <select name="jabatan" class="select select-bordered w-full" required>
                        <option value="">Pilih Jabatan</option>
                        <option value="Guru Mata Pelajaran" <?php echo ($_POST['jabatan'] ?? $teacher['jabatan']) == 'Guru Mata Pelajaran' ? 'selected' : ''; ?>>Guru Mata Pelajaran</option>
                        <option value="Guru Kelas" <?php echo ($_POST['jabatan'] ?? $teacher['jabatan']) == 'Guru Kelas' ? 'selected' : ''; ?>>Guru Kelas</option>
                        <option value="Guru Produktif" <?php echo ($_POST['jabatan'] ?? $teacher['jabatan']) == 'Guru Produktif' ? 'selected' : ''; ?>>Guru Produktif</option>
                        <option value="Guru Bimbingan Konseling" <?php echo ($_POST['jabatan'] ?? $teacher['jabatan']) == 'Guru Bimbingan Konseling' ? 'selected' : ''; ?>>Guru Bimbingan Konseling</option>
                        <option value="Kepala Program" <?php echo ($_POST['jabatan'] ?? $teacher['jabatan']) == 'Kepala Program' ? 'selected' : ''; ?>>Kepala Program</option>
                        <option value="Wakil Kepala Sekolah" <?php echo ($_POST['jabatan'] ?? $teacher['jabatan']) == 'Wakil Kepala Sekolah' ? 'selected' : ''; ?>>Wakil Kepala Sekolah</option>
                    </select>
                    <label class="label">
                        <span class="label-text-alt text-gray-500">Pilih jabatan guru</span>
                    </label>
                </div>
            </div>
            
            <div class="divider my-8">Informasi Nilai</div>
            
            <div class="alert alert-warning">
                <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.698-.833-2.464 0L4.346 16.5c-.77.833.192 2.5 1.732 2.5z" />
                </svg>
                <span>Perubahan data guru tidak mempengaruhi nilai yang sudah diinput. Untuk mengubah nilai, gunakan menu "Input Nilai".</span>
            </div>
            
            <div class="flex justify-end space-x-4 mt-8">
                <a href="index.php?page=teachers" class="btn btn-outline btn-gray">Batal</a>
                <a href="index.php?page=teachers&action=score&id=<?php echo $teacher['id']; ?>" 
                   class="btn btn-outline btn-info">
                    Input Nilai
                </a>
                <button type="submit" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Perbarui Data
                </button>
            </div>
        </form>
    </div>
</div>