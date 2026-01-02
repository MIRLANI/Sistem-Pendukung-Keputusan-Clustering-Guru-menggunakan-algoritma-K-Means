<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo APP_NAME; ?></title>
    
    <!-- Tailwind CSS + daisyUI CDN -->
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .login-card {
            animation: fadeIn 0.5s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="container mx-auto px-4">
        <div class="max-w-md w-full mx-auto">
            <!-- Logo Sekolah -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-white shadow-lg mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path d="M12 14l9-5-9-5-9 5 9 5z" />
                        <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-white"><?php echo APP_SCHOOL; ?></h1>
                <p class="text-blue-100 mt-2">Sistem Pendukung Keputusan Clustering Guru</p>
            </div>
            
            <!-- Login Card -->
            <div class="card bg-base-100 shadow-2xl login-card">
                <div class="card-body">
                    <h2 class="card-title text-2xl justify-center mb-6">Login Sistem</h2>
                    
                    <?php if (isset($error) && $error): ?>
                        <div class="alert alert-error mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <span><?php echo $error; ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="form-control mb-4">
                            <label class="label">
                                <span class="label-text font-semibold">Username</span>
                            </label>
                            <input type="text" name="username" placeholder="Masukkan username" 
                                   class="input input-bordered w-full" required 
                                   value="<?php echo $_POST['username'] ?? ''; ?>">
                        </div>
                        
                        <div class="form-control mb-6">
                            <label class="label">
                                <span class="label-text font-semibold">Password</span>
                            </label>
                            <input type="password" name="password" placeholder="Masukkan password" 
                                   class="input input-bordered w-full" required>
                        </div>
                        
                        <div class="form-control">
                            <button type="submit" class="btn btn-primary w-full">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                </svg>
                                Masuk ke Sistem
                            </button>
                        </div>
                    </form>
                    
                    <div class="divider my-6">Informasi Login</div>
                    
                    <div class="text-center text-sm text-gray-600">
                        <p class="mb-2">Gunakan kredensial berikut untuk login:</p>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-blue-50 p-3 rounded-lg">
                                <p class="font-bold text-blue-700">Admin</p>
                                <p class="font-mono">username: <span class="font-bold">admin</span></p>
                                <p class="font-mono">password: <span class="font-bold">password</span></p>
                            </div>
                            <div class="bg-green-50 p-3 rounded-lg">
                                <p class="font-bold text-green-700">Kepala Sekolah</p>
                                <p class="font-mono">username: <span class="font-bold">kepala</span></p>
                                <p class="font-mono">password: <span class="font-bold">password</span></p>
                            </div>
                        </div>
                        <p class="mt-4 text-gray-500">*Ubah password setelah login pertama</p>
                    </div>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="text-center mt-8 text-white text-sm">
                <p>&copy; <?php echo date('Y'); ?> <?php echo APP_SCHOOL; ?>. Hak Cipta Dilindungi.</p>
                <p class="mt-1 text-blue-100">Sistem Pendukung Keputusan Clustering Guru v2.0</p>
            </div>
        </div>
    </div>
</body>
</html>