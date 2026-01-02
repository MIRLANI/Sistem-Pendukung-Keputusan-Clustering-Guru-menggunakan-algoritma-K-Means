<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> - <?php echo APP_SCHOOL; ?></title>

    <!-- Tailwind CSS + daisyUI CDN -->
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom CSS -->
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: calc(100vh - 70px);
        }

        .stat-card {
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .cluster-terbaik {
            background-color: #dcfce7 !important;
            border-color: #16a34a !important;
        }

        .cluster-baik {
            background-color: #fef9c3 !important;
            border-color: #ca8a04 !important;
        }

        .cluster-bimbingan {
            background-color: #fee2e2 !important;
            border-color: #dc2626 !important;
        }

        .cluster-terbaik {
            background-color: #ecfdf5 !important;
            border-left: 4px solid #10b981 !important;
        }

        .cluster-baik {
            background-color: #f0fdf4 !important;
            border-left: 4px solid #22c55e !important;
        }

        .cluster-cukup {
            background-color: #fefce8 !important;
            border-left: 4px solid #eab308 !important;
        }

        .cluster-perbaikan {
            background-color: #fff7ed !important;
            border-left: 4px solid #f97316 !important;
        }

        .cluster-bimbingan {
            background-color: #fef2f2 !important;
            border-left: 4px solid #ef4444 !important;
        }

        .metric-card {
            transition: all 0.3s ease;
        }

        .metric-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .chart-container {
            position: relative;
            height: 400px;
            width: 100%;
        }

        /* Animation for metric cards */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }

        /* Progress bar colors */
        .progress-success::-webkit-progress-value {
            background-color: #10b981;
        }

        .progress-warning::-webkit-progress-value {
            background-color: #f59e0b;
        }

        .progress-error::-webkit-progress-value {
            background-color: #ef4444;
        }

        /* Badge colors */
        .badge-emerald {
            background-color: #ecfdf5;
            color: #047857;
            border-color: #a7f3d0;
        }

        .badge-green {
            background-color: #f0fdf4;
            color: #15803d;
            border-color: #bbf7d0;
        }

        .badge-yellow {
            background-color: #fefce8;
            color: #a16207;
            border-color: #fef08a;
        }

        .badge-orange {
            background-color: #fff7ed;
            color: #c2410c;
            border-color: #fed7aa;
        }

        .badge-red {
            background-color: #fef2f2;
            color: #b91c1c;
            border-color: #fecaca;
        }
    </style>
</head>

<body class="bg-gray-50">
    <?php if (isset($_SESSION['user_id'])): ?>
        <div class="drawer lg:drawer-open">
            <input id="my-drawer-2" type="checkbox" class="drawer-toggle" />

            <div class="drawer-content flex flex-col">
                <!-- Navbar -->
                <div class="navbar bg-base-100 shadow-sm border-b">
                    <div class="flex-none lg:hidden">
                        <label for="my-drawer-2" aria-label="open sidebar" class="btn btn-square btn-ghost">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block w-6 h-6 stroke-current">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </label>
                    </div>
                    <div class="flex-1 px-4">
                        <a href="index.php?page=dashboard" class="text-xl font-bold text-primary">
                            <?php echo APP_NAME; ?>
                        </a>
                        <span class="text-sm text-gray-500 ml-2">| <?php echo APP_SCHOOL; ?></span>
                    </div>
                    <div class="flex-none gap-2">
                        <div class="dropdown dropdown-end">
                            <div tabindex="0" role="button" class="btn btn-ghost btn-circle avatar">
                                <div class="w-10 rounded-full bg-primary text-white flex items-center justify-center">
                                    <span class="font-bold"><?php echo substr($_SESSION['username'], 0, 1); ?></span>
                                </div>
                            </div>
                            <ul tabindex="0" class="mt-3 z-[1] p-2 shadow menu menu-sm dropdown-content bg-base-100 rounded-box w-52">
                                <li><span class="font-semibold"><?php echo $_SESSION['username']; ?></span></li>
                                <li><a href="index.php?page=logout">Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <main class="flex-1 p-6">
                    <!-- Alert Messages -->
                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span><?php echo $_SESSION['success'];
                                    unset($_SESSION['success']); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-error mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span><?php echo $_SESSION['error'];
                                    unset($_SESSION['error']); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($error) && $error): ?>
                        <div class="alert alert-error mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span><?php echo $error; ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($success) && $success): ?>
                        <div class="alert alert-success mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span><?php echo $success; ?></span>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>