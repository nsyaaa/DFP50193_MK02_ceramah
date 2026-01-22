<!-- index.php -->
<?php
// Website Seminar
$title = "Seminar Pembangunan Web Moden 2026";
include 'header.php';
?>

<header class="hero">
    <div class="container">
        <h1>Seminar Pembangunan Web Moden 2026</h1>
        <p>
            Kuasai teknologi terkini dalam pembangunan aplikasi web yang responsif dan dinamik.
            Sertai kami untuk meningkatkan kemahiran koding anda ke tahap profesional.
        </p>
        <br>
        <a href="#register" class="btn-primary">Daftar Sekarang</a>
    </div>
</header>

<main class="container">
    <!-- Speaker Section -->
    <section id="speaker">
        <h2>Penceramah Jemputan</h2>
        <div class="speaker-profile">
            <!-- Placeholder image for speaker -->
            <img src="dr.jpg" alt="Dr. Aminah" class="speaker-img">
            <div>
                <h3>Dr. Aminah Binti Zaki</h3>
                <p><strong>Pensyarah Kanan, Jabatan Teknologi Maklumat</strong></p>
                <p>
                    Beliau mempunyai pengalaman lebih 15 tahun dalam industri pembangunan perisian
                    dan pakar dalam bidang <em>Full Stack Development</em> dan <em>Cloud Computing</em>.
                </p>
            </div>
        </div>
    </section>

    <!-- Synopsis & Logistics -->
    <section>
        <h2>Tentang Seminar</h2>
        <p>Seminar ini direka khas untuk pelajar dan profesional yang ingin mendalami:</p>
        <ul>
            <li>Teknik HTML5 & CSS3 Moden</li>
            <li>Pengenalan kepada JavaScript ES6+</li>
            <li>Integrasi Backend dengan PHP</li>
            <li>Amalan Terbaik Keselamatan Web</li>
        </ul>
        
        <div class="quote" style="margin-top: 20px;">
            <h3>Butiran Program:</h3>
            <p><strong>Tarikh:</strong> 25 Disember 2026</p>
            <p><strong>Masa:</strong> 8:00 Pagi - 5:00 Petang</p>
            <p><strong>Lokasi:</strong> Dewan Kuliah Utama, Politeknik</p>
            <p><strong>Yuran:</strong> RM 50.00 / Peserta</p>
            <p><strong>Hubungi:</strong> seminar@politeknik.edu.my | 03-1234 5678</p>
        </div>
    </section>

    <!-- Registration Form -->
    <section id="register">
        <h2>Pendaftaran Peserta</h2>
        <form action="confirmation.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="fullname">Nama Penuh:</label>
                <input type="text" id="fullname" name="fullname" class="form-control" required placeholder="Masukkan nama penuh anda">
            </div>

            <div class="form-group">
                <label for="email">Alamat Emel:</label>
                <input type="email" id="email" name="email" class="form-control" required placeholder="contoh@email.com">
            </div>

            <div class="form-group">
                <label for="phone">Nombor Telefon:</label>
                <input type="tel" id="phone" name="phone" class="form-control" required placeholder="012-3456789">
            </div>

            <div class="form-group">
                <label for="category">Kategori Peserta:</label>
                <select id="category" name="category" class="form-control" required>
                    <option value="Student">Pelajar</option>
                    <option value="Lecturer">Pensyarah</option>
                    <option value="Public">Orang Awam</option>
                    <option value="Corporate">Korporat</option>
                </select>
            </div>

            <div class="form-group">
                <label for="slots">Bilangan Slot:</label>
                <input type="number" id="slots" name="slots" class="form-control" min="1" value="1" required oninput="calculateTotal()">
                <small style="color: #666;">Harga per slot: RM 50.00</small>
                <p style="margin-top: 10px; font-weight: bold; color: #2c3e50;">Jumlah Perlu Dibayar: RM <span id="total-fee">50.00</span></p>
            </div>

            <div class="form-group">
                <label for="payment_proof">Bukti Pembayaran (Resit):</label>
                <input type="file" id="payment_proof" name="payment_proof" class="form-control" accept="image/*,.pdf" required>
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="agreement" required> 
                    Saya bersetuju dengan terma dan syarat yang ditetapkan.
                </label>
            </div>

            <button type="submit" class="btn-primary">Hantar Pendaftaran</button>
        </form>
    </section>
</main>

<script>
function calculateTotal() {
    var slots = document.getElementById('slots').value;
    var price = 50;
    var total = slots * price;
    document.getElementById('total-fee').innerText = total.toFixed(2);
}
</script>

<?php include 'footer.php'; ?>