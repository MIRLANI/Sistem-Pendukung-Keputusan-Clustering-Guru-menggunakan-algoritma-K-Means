 views/teachers/index.php
<?php include '../includes/header.php'; ?>
<div class="p-4">
    <h1 class="text-2xl font-bold">Manajemen Data Guru</h1>
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>
    <a href="index.php?page=teachers/create" class="btn btn-primary">Tambah Guru</a>
    <table class="table w-full mt-4">
        <thead>
            <tr>
                <th>Nama</th>
                <th>NIP</th>
                <th>Jabatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($teachers as $teacher): ?>
                <tr>
                    <td><?php echo $teacher['nama']; ?></td>
                    <td><?php echo $teacher['nip']; ?></td>
                    <td><?php echo $teacher['jabatan']; ?></td>
                    <td>
                        <a href="index.php?page=teachers/edit&id=<?php echo $teacher['id']; ?>" class="btn btn-sm btn-info">Edit</a>
                        <a href="index.php?page=teachers/delete&id=<?php echo $teacher['id']; ?>" class="btn btn-sm btn-error" onclick="return confirm('Yakin hapus?');">Hapus</a>
                        <a href="index.php?page=teachers/score&id=<?php echo $teacher['id']; ?>" class="btn btn-sm btn-warning">Input Skor</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include '../includes/footer.php'; ?>