 views/teachers/score.php
<?php include '../includes/header.php'; ?>
<div class="p-4">
    <h1 class="text-2xl font-bold">Input Skor untuk <?php echo $teacher['nama']; ?></h1>
    <form action="index.php?page=teachers/update_scores&id=<?php echo $teacher['id']; ?>" method="POST">
        <?php foreach ($criteria as $crit): ?>
            <div class="form-control">
                <label class="label"><?php echo $crit['nama']; ?></label>
                <input type="number" name="scores[<?php echo $crit['id']; ?>]" value="<?php echo $scores[$crit['id']] ?? 0; ?>" class="input input-bordered" min="0" max="100" required>
            </div>
        <?php endforeach; ?>
        <button type="submit" class="btn btn-primary mt-4">Simpan Skor</button>
    </form>
</div>
<?php include '../includes/footer.php'; ?>