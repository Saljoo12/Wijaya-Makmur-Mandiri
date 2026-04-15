<?php include 'includes/header.php'; ?>

<!-- Certifications Hero Section -->
<section class="relative bg-green-900 text-white py-20">
    <div class="absolute inset-0">
    </div>
    <div class="container mx-auto px-4 relative z-10 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Sertifikasi Kami</h1>
        <p class="text-xl max-w-2xl mx-auto">Bukti komitmen kami terhadap kualitas dan standar industri. Klik pada gambar untuk melihat lebih detail.</p>
    </div>
</section>

<!-- Certifications List -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Certification 1 -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                <div class="h-64 bg-gray-100 flex items-center justify-center p-6 cursor-pointer" onclick="openModal('sertifikat jepang.jpg', 'Sertifikasi Stainless Steel 304 Japan')">
                    <img src="assets/images/certifications/sertifikat jepang.jpg" alt="Sertifikasi Stainless Steel 304 Japan" class="max-h-full max-w-full object-contain">
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Sertifikasi Stainless Steel 304 Japan</h3>
                    <p class="text-gray-600 mb-4">Sertifikasi kualitas material stainless steel 304 dari Jepang yang menjamin ketahanan terhadap korosi dan kualitas material.</p>
                    <div class="flex items-center text-gray-500">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        <span>Diperoleh: 15 Maret 2017</span>
                    </div>
                </div>
            </div>
            
            <!-- Certification 2 -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                <div class="h-64 bg-gray-100 flex items-center justify-center p-6 cursor-pointer" onclick="openModal('sertifikat.jpg', 'Sertifikasi Stainless 304')">
                    <img src="assets/images/certifications/sertifikat.jpg" alt="Sertifikasi Stainless 304" class="max-h-full max-w-full object-contain">
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Sertifikasi Stainless 304</h3>
                    <p class="text-gray-600 mb-4">Sertifikasi sistem manajemen mutu internasional yang menjamin konsistensi kualitas produk dan layanan kami.</p>
                    <div class="flex items-center text-gray-500">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        <span>Diperoleh: 10 Oktober 2019</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Image Modal -->
<div id="certificateModal" class="fixed inset-0 z-50 hidden overflow-auto bg-black bg-opacity-75">
    <div class="relative w-full h-full flex items-center justify-center p-4">
        <button onclick="closeModal()" class="absolute top-4 right-4 text-white text-3xl hover:text-gray-300">
            &times;
        </button>
        <div class="bg-white rounded-lg max-w-4xl w-full max-h-screen overflow-auto">
            <div class="p-4 border-b">
                <h3 id="modalTitle" class="text-xl font-bold text-gray-800"></h3>
            </div>
            <div class="p-4 flex justify-center">
                <img id="modalImage" src="" alt="" class="max-w-full max-h-[80vh] object-contain">
            </div>
            <div class="p-4 border-t text-right">
                <button onclick="closeModal()" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Modal functions
function openModal(imageSrc, title) {
    const modal = document.getElementById('certificateModal');
    const modalImg = document.getElementById('modalImage');
    const modalTitle = document.getElementById('modalTitle');
    
    modalImg.src = 'assets/images/certifications/' + imageSrc;
    modalTitle.textContent = title;
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('certificateModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Close modal when clicking outside the content
document.getElementById('certificateModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});

// Close modal with ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeModal();
    }
});
</script>

<!-- Quality Commitment Section -->
<section class="py-16 bg-gray-100">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Komitmen Kami Terhadap Kualitas</h2>
            <p class="text-gray-600 max-w-3xl mx-auto">Sertifikasi-sertifikasi ini adalah bukti nyata komitmen kami dalam menyediakan produk dan layanan berkualitas tinggi kepada pelanggan.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-lg shadow-md text-center">
                <div class="text-green-600 mb-4">
                    <i class="fas fa-award text-5xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-3">Standar Internasional</h3>
                <p class="text-gray-600">Produk kami memenuhi standar kualitas internasional yang ketat.</p>
            </div>
            <div class="bg-white p-8 rounded-lg shadow-md text-center">
                <div class="text-green-600 mb-4">
                    <i class="fas fa-check-circle text-5xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-3">Material Berkualitas</h3>
                <p class="text-gray-600">Hanya menggunakan material terbaik dengan sertifikasi asli.</p>
            </div>
            <div class="bg-white p-8 rounded-lg shadow-md text-center">
                <div class="text-green-600 mb-4">
                    <i class="fas fa-user-tie text-5xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-3">Tenaga Ahli Bersertifikat</h3>
                <p class="text-gray-600">Tim teknis kami memiliki sertifikasi kompetensi di bidangnya.</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>