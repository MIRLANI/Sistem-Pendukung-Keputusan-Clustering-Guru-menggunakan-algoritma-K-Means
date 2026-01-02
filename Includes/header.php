 includes/header.php
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Sistem Pendukung Keputusan Clustering Guru</title>
    <script src="https:cdn.tailwindcss.com"></script>
    <link href="https:cdn.jsdelivr.net/npm/daisyui@latest/dist/full.css" rel="stylesheet" type="text/css" />
</head>
<body class="bg-gray-100">
    <div class="navbar bg-primary text-primary-content">
        <div class="flex-1">
            <a class="btn btn-ghost normal-case text-xl">SPK Clustering Guru SMKN 8 Buton</a>
        </div>
        <div class="flex-none">
            <ul class="menu menu-horizontal px-1">
                <li><a href="index.php?page=dashboard">Dashboard</a></li>
                <li><a href="index.php?page=teachers">Data Guru</a></li>
                <li><a href="index.php?page=criteria">Data Kriteria</a></li>
                <li><a href="index.php?page=clustering/result">Hasil Clustering</a></li>
                <li><a href="index.php?page=logout">Logout</a></li>
            </ul>
        </div>
    </div>