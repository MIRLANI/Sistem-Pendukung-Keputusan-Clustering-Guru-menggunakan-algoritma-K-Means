 views/login.php
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Pendukung Keputusan Clustering Guru</title>
    <script src="https:cdn.tailwindcss.com"></script>
    <link href="https:cdn.jsdelivr.net/npm/daisyui@latest/dist/full.css" rel="stylesheet" type="text/css" />
</head>
<body class="bg-gray-100">
    <div class="flex items-center justify-center min-h-screen">
        <div class="card w-96 bg-base-100 shadow-xl">
            <div class="card-body">
                <h2 class="card-title">Login</h2>
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
                <?php endif; ?>
                <form action="index.php?page=auth/login" method="POST">
                    <div class="form-control">
                        <label class="label">Username</label>
                        <input type="text" name="username" class="input input-bordered" required>
                    </div>
                    <div class="form-control">
                        <label class="label">Password</label>
                        <input type="password" name="password" class="input input-bordered" required>
                    </div>
                    <div class="card-actions justify-end mt-4">
                        <button type="submit" class="btn btn-primary">Login</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>