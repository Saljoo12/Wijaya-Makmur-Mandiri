<?php include 'includes/header.php'; ?>

<!-- Portfolio Hero Section -->
<section class="relative bg-green-900 text-white py-20">
    <div class="absolute inset-0">
    </div>
    <div class="container mx-auto px-4 relative z-10 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Portfolio Kami</h1>
        <p class="text-xl max-w-2xl mx-auto">Beberapa proyek yang telah kami selesaikan untuk klien-klien kami.</p>
    </div>
</section>

<!-- Portfolio Filter -->
<section class="py-12 bg-gray-100">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap justify-center gap-3">
            <button class="px-4 py-2 bg-blue-600 text-white rounded-md font-medium filter-btn active" data-filter="all">Semua</button>
            <button class="px-4 py-2 bg-white text-gray-700 rounded-md font-medium hover:bg-gray-200 filter-btn" data-filter="food">Makanan & Minuman</button>
            <button class="px-4 py-2 bg-white text-gray-700 rounded-md font-medium hover:bg-gray-200 filter-btn" data-filter="pharmacy">Farmasi</button>
            <button class="px-4 py-2 bg-white text-gray-700 rounded-md font-medium hover:bg-gray-200 filter-btn" data-filter="chemical">Kimia</button>
            <button class="px-4 py-2 bg-white text-gray-700 rounded-md font-medium hover:bg-gray-200 filter-btn" data-filter="construction">Konstruksi</button>
        </div>
    </div>
</section>

<!-- Portfolio Grid -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Project 1 -->
            <div class="portfolio-item bg-white rounded-lg overflow-hidden shadow-md hover:shadow-lg transition-shadow" data-category="food">
                <div class="h-64 overflow-hidden">
                    <img src="../assets/images/portfolio/food-1.jpg" alt="Food Industry Project" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                </div>
                <div class="p-6">
                    <span class="inline-block px-3 py-1 bg-blue-100 text-blue-600 rounded-full text-sm font-medium mb-2">Makanan & Minuman</span>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Tangki Penyimpanan Susu</h3>
                    <p class="text-gray-600 mb-4">Tangki stainless steel kapasitas besar untuk industri pengolahan susu dengan sistem pendingin terintegrasi.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">PT. Sari Susu Mandiri</span>
                        <a href="#" class="text-blue-600 hover:text-blue-800 font-medium">Lihat Detail</a>
                    </div>
                </div>
            </div>
            
            <!-- Project 2 -->
            <div class="portfolio-item bg-white rounded-lg overflow-hidden shadow-md hover:shadow-lg transition-shadow" data-category="pharmacy">
                <div class="h-64 overflow-hidden">
                    <img src="../assets/images/portfolio/pharma-1.jpg" alt="Pharmacy Project" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                </div>
                <div class="p-6">
                    <span class="inline-block px-3 py-1 bg-green-100 text-green-600 rounded-full text-sm font-medium mb-2">Farmasi</span>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Clean Room Equipment</h3>
                    <p class="text-gray-600 mb-4">Perlengkapan ruang bersih untuk produksi obat dengan standar GMP dan material stainless steel 316L.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">PT. Global Farma</span>
                        <a href="#" class="text-blue-600 hover:text-blue-800 font-medium">Lihat Detail</a>
                    </div>
                </div>
            </div>
            
            <!-- Project 3 -->
            <div class="portfolio-item bg-white rounded-lg overflow-hidden shadow-md hover:shadow-lg transition-shadow" data-category="chemical">
                <div class="h-64 overflow-hidden">
                    <img src="../assets/images/portfolio/chemical-1.jpg" alt="Chemical Project" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                </div>
                <div class="p-6">
                    <span class="inline-block px-3 py-1 bg-yellow-100 text-yellow-600 rounded-full text-sm font-medium mb-2">Kimia</span>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Reaktor Kimia</h3>
                    <p class="text-gray-600 mb-4">Reaktor stainless steel tahan korosi untuk proses kimia dengan sistem pengaduk dan kontrol suhu.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">PT. Kimia Sejahtera</span>
                        <a href="#" class="text-blue-600 hover:text-blue-800 font-medium">Lihat Detail</a>
                    </div>
                </div>
            </div>
            
            <!-- Project 4 -->
            <div class="portfolio-item bg-white rounded-lg overflow-hidden shadow-md hover:shadow-lg transition-shadow" data-category="construction">
                <div class="h-64 overflow-hidden">
                    <img src="../assets/images/portfolio/construction-1.jpg" alt="Construction Project" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                </div>
                <div class="p-6">
                    <span class="inline-block px-3 py-1 bg-purple-100 text-purple-600 rounded-full text-sm font-medium mb-2">Konstruksi</span>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Kanopi Stainless Steel</h3>
                    <p class="text-gray-600 mb-4">Kanopi stainless steel untuk area entrance hotel dengan desain modern dan tahan cuaca.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">Hotel Grand Majestic</span>
                        <a href="#" class="text-blue-600 hover:text-blue-800 font-medium">Lihat Detail</a>
                    </div>
                </div>
            </div>
            
            <!-- Project 5 -->
            <div class="portfolio-item bg-white rounded-lg overflow-hidden shadow-md hover:shadow-lg transition-shadow" data-category="food">
                <div class="h-64 overflow-hidden">
                    <img src="../assets/images/portfolio/food-2.jpg" alt="Food Industry Project" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                </div>
                <div class="p-6">
                    <span class="inline-block px-3 py-1 bg-blue-100 text-blue-600 rounded-full text-sm font-medium mb-2">Makanan & Minuman</span>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Conveyor Processing</h3>
                    <p class="text-gray-600 mb-4">Sistem conveyor stainless steel untuk proses produksi makanan dengan kemiringan adjustable.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">PT. Makanan Sehat</span>
                        <a href="#" class="text-blue-600 hover:text-blue-800 font-medium">Lihat Detail</a>
                    </div>
                </div>
            </div>
            
            <!-- Project 6 -->
            <div class="portfolio-item bg-white rounded-lg overflow-hidden shadow-md hover:shadow-lg transition-shadow" data-category="pharmacy">
                <div class="h-64 overflow-hidden">
                    <img src="../assets/images/portfolio/pharma-2.jpg" alt="Pharmacy Project" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                </div>
                <div class="p-6">
                    <span class="inline-block px-3 py-1 bg-green-100 text-green-600 rounded-full text-sm font-medium mb-2">Farmasi</span>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Storage System</h3>
                    <p class="text-gray-600 mb-4">Rak penyimpanan stainless steel untuk bahan baku farmasi dengan sistem FIFO dan kontrol suhu.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">PT. Sehat Sentosa</span>
                        <a href="#" class="text-blue-600 hover:text-blue-800 font-medium">Lihat Detail</a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Pagination -->
        <div class="mt-12 flex justify-center">
            <nav class="flex items-center space-x-2">
                <a href="#" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 bg-white hover:bg-gray-50">&laquo;</a>
                <a href="#" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 bg-white hover:bg-gray-50">1</a>
                <a href="#" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 bg-white hover:bg-gray-50">2</a>
                <a href="#" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 bg-white hover:bg-gray-50">3</a>
                <a href="#" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 bg-white hover:bg-gray-50">&raquo;</a>
            </nav>
        </div>
    </div>
</section>

<!-- Portfolio JS -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const portfolioItems = document.querySelectorAll('.portfolio-item');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active', 'bg-blue-600', 'text-white'));
            filterButtons.forEach(btn => btn.classList.add('bg-white', 'text-gray-700', 'hover:bg-gray-200'));
            
            // Add active class to clicked button
            this.classList.add('active', 'bg-blue-600', 'text-white');
            this.classList.remove('bg-white', 'text-gray-700', 'hover:bg-gray-200');
            
            const filterValue = this.getAttribute('data-filter');
            
            portfolioItems.forEach(item => {
                if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>