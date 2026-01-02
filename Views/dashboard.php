 views/dashboard.php
<?php include 'includes/header.php'; ?>
<div class="p-4">
    <h1 class="text-2xl font-bold">Dashboard</h1>
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>
    <div class="stats shadow">
        <div class="stat">
            <div class="stat-title">Jumlah Guru</div>
            <div class="stat-value"><?php echo $numTeachers; ?></div>
        </div>
        <div class="stat">
            <div class="stat-title">Jumlah Kriteria</div>
            <div class="stat-value"><?php echo $numCriteria; ?></div>
        </div>
    </div>
    <a href="index.php?page=clustering/run" class="btn btn-primary mt-4">Jalankan Clustering</a>
    <?php if ($summary): ?>
        <h2 class="text-xl mt-4">Ringkasan Hasil Clustering Terakhir (<?php echo $lastRun; ?>)</h2>
        <ul>
            <li>Cluster 1 (Terbaik): <?php echo $summary[1] ?? 0; ?></li>
            <li>Cluster 2 (Baik): <?php echo $summary[2] ?? 0; ?></li>
            <li>Cluster 3 (Perlu Bimbingan): <?php echo $summary[3] ?? 0; ?></li>
        </ul>
    <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>