 views/clustering/result.php
<?php include '../includes/header.php'; ?>
<div class="p-4">
    <h1 class="text-2xl font-bold">Hasil Clustering</h1>
    <p>Clustering terakhir dijalankan pada: <?php echo $lastRun; ?></p>
    <div class="tabs">
        <div class="tab tab-bordered">Cluster 1 (Terbaik)</div>
        <div class="tab tab-bordered">Cluster 2 (Baik)</div>
        <div class="tab tab-bordered">Cluster 3 (Perlu Bimbingan)</div>
    </div>
    <div class="bg-green-100 p-2 mt-2">
        <h2>Cluster 1 (Terbaik)</h2>
        <ul>
            <?php foreach ($grouped[1] as $teacher): ?>
                <li><?php echo $teacher['nama']; ?> (NIP: <?php echo $teacher['nip']; ?>)</li>
            <?php endforeach; ?>
        </ul>
    </div>
    <div class="bg-yellow-100 p-2 mt-2">
        <h2>Cluster 2 (Baik)</h2>
        <ul>
            <?php foreach ($grouped[2] as $teacher): ?>
                <li><?php echo $teacher['nama']; ?> (NIP: <?php echo $teacher['nip']; ?>)</li>
            <?php endforeach; ?>
        </ul>
    </div>
    <div class="bg-red-100 p-2 mt-2">
        <h2>Cluster 3 (Perlu Bimbingan)</h2>
        <ul>
            <?php foreach ($grouped[3] as $teacher): ?>
                <li><?php echo $teacher['nama']; ?> (NIP: <?php echo $teacher['nip']; ?>)</li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>
<?php include '../includes/footer.php'; ?>