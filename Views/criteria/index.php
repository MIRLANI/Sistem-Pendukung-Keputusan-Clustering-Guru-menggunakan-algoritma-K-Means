 views/criteria/index.php
<?php include '../includes/header.php'; ?>
<div class="p-4">
    <h1 class="text-2xl font-bold">Manajemen Data Kriteria</h1>
    <table class="table w-full mt-4">
        <thead>
            <tr>
                <th>Nama Kriteria</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($criteria as $crit): ?>
                <tr>
                    <td><?php echo $crit['nama']; ?></td>
                    <td>
                        <a href="index.php?page=criteria/edit&id=<?php echo $crit['id']; ?>" class="btn btn-sm btn-info">Edit</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include '../includes/footer.php'; ?>