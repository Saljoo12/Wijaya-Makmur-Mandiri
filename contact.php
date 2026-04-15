<?php include 'includes/header.php'; ?>

<!-- Contact Hero Section -->
<section class="relative bg-green-900 text-white py-20">
    <div class="absolute inset-0">
    </div>
    <div class="container mx-auto px-4 relative z-10 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Hubungi Kami</h1>
        <p class="text-xl max-w-2xl mx-auto">Kami siap membantu Anda dengan kebutuhan stainless steel Anda.</p>
    </div>
</section>

<!-- Contact Section -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row gap-12">
            <div class="md:w-1/2">
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Kirim Pesan</h2>
                <form id="contact-form" class="space-y-6">
                    <div>
                        <label for="name" class="block text-gray-700 font-medium mb-2">Nama Lengkap</label>
                        <input type="text" id="name" name="name" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-transparent" required>
                    </div>
                    <div>
                        <label for="email" class="block text-gray-700 font-medium mb-2">Email</label>
                        <input type="email" id="email" name="email" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-transparent" required>
                    </div>
                    <div>
                        <label for="phone" class="block text-gray-700 font-medium mb-2">Nomor Telepon</label>
                        <input type="tel" id="phone" name="phone" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-transparent">
                    </div>
                    <div>
                        <label for="subject" class="block text-gray-700 font-medium mb-2">Subjek</label>
                        <select id="subject" name="subject" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-transparent">
                            <option value="question">Pertanyaan</option>
                            <option value="quotation">Permintaan Penawaran</option>
                            <option value="complaint">Keluhan</option>
                            <option value="other">Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label for="message" class="block text-gray-700 font-medium mb-2">Pesan</label>
                        <textarea id="message" name="message" rows="5" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-transparent" required></textarea>
                    </div>
                    <div>
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-md font-medium w-full">Kirim Pesan</button>
                    </div>
                </form>
            </div>
            <div class="md:w-1/2">
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Informasi Kontak</h2>
                <div class="space-y-6">
                    <div class="flex items-start">
                        <div class="bg-green-100 p-3 rounded-full mr-4">
                            <i class="fas fa-map-marker-alt text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-1">Alamat</h3>
                            <p class="text-gray-600">Jl. Industri Tengah, Kp. Tangkolo Rt 03/08<br>Ds. Tarikolot Kec. Citeureup<br>Kabupaten Bogor, Jawa Barat 16810, Indonesia</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="bg-green-100 p-3 rounded-full mr-4">
                            <i class="fas fa-phone-alt text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-1">Telepon</h3>
                            <p class="text-gray-600">0813 84286407</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="bg-green-100 p-3 rounded-full mr-4">
                            <i class="fas fa-envelope text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-1">Email</h3>
                            <p class="text-gray-600">wijaya.kusuma8918@gmail.com</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="bg-green-100 p-3 rounded-full mr-4">
                            <i class="fab fa-whatsapp text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-1">WhatsApp</h3>
                            <p class="text-gray-600">0813 84286407</p>
                        </div>
                    </div>
                </div>
                
                <div class="mt-8">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Jam Operasional</h3>
                    <ul class="space-y-2 text-gray-600">
                        <li class="flex justify-between">
                            <span>Senin - Jumat</span>
                            <span>08:00 - 17:00</span>
                        </li>
                        <li class="flex justify-between">
                            <span>Sabtu</span>
                            <span>08:00 - 15:00</span>
                        </li>
                        <li class="flex justify-between">
                            <span>Minggu & Hari Libur</span>
                            <span>Tutup</span>
                        </li>
                    </ul>
                </div>
                
                <div class="mt-8">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Media Sosial</h3>
                    <div class="flex space-x-4">
                        <a href="#" class="bg-blue-600 text-white p-3 rounded-full hover:bg-blue-700">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="bg-pink-600 text-white p-3 rounded-full hover:bg-pink-700">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="bg-blue-400 text-white p-3 rounded-full hover:bg-blue-500">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="bg-red-600 text-white p-3 rounded-full hover:bg-red-700">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-0">
    <div class="container mx-auto px-0">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.123456789012!2d106.12345678901234!3d-6.123456789012345!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMDcnMjQuNCJTIDEwNsKwMDcnMjQuNCJF!5e0!3m2!1sen!2sid!4v1234567890123!5m2!1sen!2sid" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" class="w-full"></iframe>
    </div>
</section>

<?php include 'includes/footer.php'; ?>