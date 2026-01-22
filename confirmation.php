<?php
$title = "Pengesahan Pendaftaran";
include 'header.php';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capture Data
    $fullname = htmlspecialchars($_POST['fullname']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $category = htmlspecialchars($_POST['category']);
    $slots = intval($_POST['slots']);
    
    // Fee Calculation
    $unit_price = 50.00;
    $total_fee = $unit_price * $slots;

    // Handle File Upload (Display name only for this exercise)
    $filename = "Tiada fail dimuat naik";
    if (isset($_FILES['payment_proof']) && $_FILES['payment_proof']['error'] == 0) {
        $filename = $_FILES['payment_proof']['name'];
    }
} else {
    // Redirect if accessed directly without form submission
    header("Location: index.php");
    exit();
}
?>

<header class="hero" style="padding: 40px 20px; margin-bottom: 20px;">
    <div class="container">
        <h1>Terima Kasih!</h1>
        <p>Pendaftaran anda telah berjaya diterima.</p>
    </div>
</header>

<main class="container">
    <section class="confirmation-card">
        <h2 style="border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px;">Butiran Pendaftaran</h2>
        
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="padding: 10px; font-weight: bold; width: 40%;">Nama Penuh:</td>
                <td style="padding: 10px;"><?php echo $fullname; ?></td>
            </tr>
            <tr>
                <td style="padding: 10px; font-weight: bold;">Emel:</td>
                <td style="padding: 10px;"><?php echo $email; ?></td>
            </tr>
            <tr>
                <td style="padding: 10px; font-weight: bold;">No. Telefon:</td>
                <td style="padding: 10px;"><?php echo $phone; ?></td>
            </tr>
            <tr>
                <td style="padding: 10px; font-weight: bold;">Kategori:</td>
                <td style="padding: 10px;"><?php echo $category; ?></td>
            </tr>
            <tr>
                <td style="padding: 10px; font-weight: bold;">Bilangan Slot:</td>
                <td style="padding: 10px;"><?php echo $slots; ?></td>
            </tr>
            <tr>
                <td style="padding: 10px; font-weight: bold;">Bukti Pembayaran:</td>
                <td style="padding: 10px; color: green;">[<?php echo $filename; ?>] Berjaya Diterima</td>
            </tr>
            <tr style="background-color: #f9f9f9; border-top: 2px solid #2c3e50;">
                <td style="padding: 15px; font-weight: bold; font-size: 1.2rem;">Jumlah Bayaran:</td>
                <td style="padding: 15px; font-weight: bold; font-size: 1.2rem; color: #2c3e50;">
                    RM <?php echo number_format($total_fee, 2); ?>
                </td>
            </tr>
        </table>

        <div style="margin-top: 30px; text-align: center;">
            <a href="index.php" class="btn-primary" style="text-decoration: none;">Kembali ke Laman Utama</a>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>