 views/teachers/edit.php
<?php include '../includes/header.php'; ?>
<div class="p-4">
    <h1 class="text-2xl font-bold">Edit Guru</h1>
    <form action="index.php?page=teachers/update&id=<?php echo $teacher['id']; ?>" method="POST">
        <div class="form-control">
            <label class="label">Nama</label>
            <input type="text" name="nama" value="<?php echo $teacher['nama']; ?>" class="input input-bordered" required>
        </div>
        <div class="form-control">
            <label class="label">NIP</label>
            <input type="text" name="nip" value="<?php echo $teacher['nip']; ?>" class="input input-bordered" required>
        </div>
        <div class="form-control">
            <label class="label">Jabatan</label>
            <input type="text" name="jabatan" value="<?php echo $teacher['jabatan']; ?>" class="input input-bordered" required>
        </div>
        <button type="submit" class="btn btn-primary mt-4">Update</button>
    </form>
</div>
<?php include '../includes/footer.php'; ?>