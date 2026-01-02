<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Tambah Data Guru Baru</h1>
    <p class="text-gray-600 mt-2">Isi form berikut untuk menambahkan data guru baru</p>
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
                           value="<?php echo $_POST['nama'] ?? ''; ?>">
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
                           value="<?php echo $_POST['nip'] ?? ''; ?>">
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
                        <option value="Guru Mata Pelajaran" <?php echo ($_POST['jabatan'] ?? '') == 'Guru Mata Pelajaran' ? 'selected' : ''; ?>>Guru Mata Pelajaran</option>
                        <option value="Guru Kelas" <?php echo ($_POST['jabatan'] ?? '') == 'Guru Kelas' ? 'selected' : ''; ?>>Guru Kelas</option>
                        <option value="Guru Produktif" <?php echo ($_POST['jabatan'] ?? '') == 'Guru Produktif' ? 'selected' : ''; ?>>Guru Produktif</option>
                        <option value="Guru Bimbingan Konseling" <?php echo ($_POST['jabatan'] ?? '') == 'Guru Bimbingan Konseling' ? 'selected' : ''; ?>>Guru Bimbingan Konseling</option>
                        <option value="Kepala Program" <?php echo ($_POST['jabatan'] ?? '') == 'Kepala Program' ? 'selected' : ''; ?>>Kepala Program</option>
                        <option value="Wakil Kepala Sekolah" <?php echo ($_POST['jabatan'] ?? '') == 'Wakil Kepala Sekolah' ? 'selected' : ''; ?>>Wakil Kepala Sekolah</option>
                    </select>
                    <label class="label">
                        <span class="label-text-alt text-gray-500">Pilih jabatan guru</span>
                    </label>
                </div>
            </div>
            
            <div class="divider my-8">Informasi Tambahan</div>
            
            <div class="alert alert-info">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 h-6 w-6"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>Setelah menambahkan data guru, Anda dapat menginput nilai untuk 10 kriteria penilaian pada menu "Input Nilai".</span>
            </div>
            
            <div class="flex justify-end space-x-4 mt-8">
                <a href="index.php?page=teachers" class="btn btn-outline btn-gray">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Simpan Data Guru
                </button>
            </div>
        </form>
    </div>
</div>