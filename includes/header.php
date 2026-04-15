<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wijaya Kusuma Mandiri - Spesialis Stainless Steel</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="font-sans bg-gray-50">
    <header class="bg-white shadow-md">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <div class="flex items-center">
                <img src="assets/images/makmur.jpg" alt="Wijaya Makmur Mandiri Logo" class="h-20 mr-3">
                <h1 class="text-xl font-bold text-gray-800">Wijaya Makmur Mandiri</h1>
            </div>
            <nav class="hidden md:flex space-x-8">
                <a href="index.php" class="text-gray-700 hover:text-green-600 font-medium">Beranda</a>
                <a href="about.php" class="text-gray-700 hover:text-green-600 font-medium">Tentang Kami</a>
                <a href="services.php" class="text-gray-700 hover:text-green-600 font-medium">Layanan</a>
                <a href="portfolio.php" class="text-gray-700 hover:text-green-600 font-medium">Portfolio</a>
                <a href="certifications.php" class="text-gray-700 hover:text-green-600 font-medium">Sertifikasi</a>
                <a href="contact.php" class="text-gray-700 hover:text-green-600 font-medium">Kontak</a>
            </nav>
            <button class="md:hidden text-gray-700" id="mobile-menu-button">
                <i class="fas fa-bars text-2xl"></i>
            </button>
        </div>
        <!-- Mobile Menu -->
        <div class="md:hidden hidden bg-white py-2 px-4 shadow-lg" id="mobile-menu">
            <a href="index.php" class="block py-2 text-gray-700 hover:text-green-600">Beranda</a>
            <a href="about.php" class="block py-2 text-gray-700 hover:text-green-600">Tentang Kami</a>
            <a href="services.php" class="block py-2 text-gray-700 hover:text-green-600">Layanan</a>
            <a href="portfolio.php" class="block py-2 text-gray-700 hover:text-green-600">Portfolio</a>
            <a href="certifications.php" class="block py-2 text-gray-700 hover:text-green-600">Sertifikasi</a>
            <a href="contact.php" class="block py-2 text-gray-700 hover:text-green-600">Kontak</a>
        </div>
    </header>