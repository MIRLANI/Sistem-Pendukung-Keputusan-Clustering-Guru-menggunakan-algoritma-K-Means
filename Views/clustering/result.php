<div class="mb-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Hasil Clustering Guru</h1>
            <p class="text-gray-600 mt-2">Pengelompokan guru menjadi 3 kategori: Terbaik, Baik, Perlu Bimbingan</p>
        </div>
        <?php if ($lastRun): ?>
        <div class="badge badge-lg badge-primary">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <?php echo date('d/m/Y H:i', strtotime($lastRun)); ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php if (empty($results)): ?>
    <div class="alert alert-info">
        <p>No clustering results available.</p>
    </div>
<?php endif; ?>