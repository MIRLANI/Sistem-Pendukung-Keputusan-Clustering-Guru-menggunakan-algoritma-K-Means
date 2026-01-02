 views/criteria/edit.php
<?php include '../includes/header.php'; ?>
<div class="p-4">
    <h1 class="text-2xl font-bold">Edit Kriteria</h1>
    <form action="index.php?page=criteria/update&id=<?php echo $criterion['id']; ?>" method="POST">
        <div class="form-control">
            <label class="label">Nama Kriteria</label>
            <input type="text" name="nama" value="<?php echo $criterion['nama']; ?>" class="input input-bordered" required>
        </div>
        <button type="submit" class="btn btn-primary mt-4">Update</button>
    </form>
</div>
<?php include '../includes/footer.php'; ?>