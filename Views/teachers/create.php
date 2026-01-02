 views/teachers/create.php
<?php include '../includes/header.php'; ?>
<div class="p-4">
    <h1 class="text-2xl font-bold">Tambah Guru</h1>
    <form action="index.php?page=teachers/store" method="POST">
        <div class="form-control">
            <label class="label">Nama</label>
            <input type="text" name="nama" class="input input-bordered" required>
        </div>
        <div class="form-control">
            <label class="label">NIP</label>
            <input type="text" name="nip" class="input input-bordered" required>
        </div>
        <div class="form-control">
            <label class="label">Jabatan</label>
            <input type="text" name="jabatan" class="input input-bordered" required>
        </div>
        <button type="submit" class="btn btn-primary mt-4">Simpan</button>
    </form>
</div>
<?php include '../includes/footer.php'; ?>