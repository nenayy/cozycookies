<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to login page if not logged in
    header("location: login.php");
    exit;
}

include '../koneksi.php';

// If product ID is not set, redirect to menu
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: menu.php');
    exit;
}

$produk_id = $_GET['id'];

// Fetch product details
$sql = "SELECT * FROM produk WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $produk_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $produk = $result->fetch_assoc();
} else {
    // If product not found, redirect to menu
    header('Location: menu.php');
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Produk - CozyCookies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="../index.php">CozyCookies</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="menu.php">Menu Produk</a>
                    </li>
                    <?php if (isset($_SESSION['user_id'])):
                    ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Halo, <?php echo htmlspecialchars($_SESSION['user_nama']); ?>
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php
                    else:
                    ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                    <?php
                    endif;
                    ?>
                     <li class="nav-item">
                        <a class="nav-link" href="../admin/login.php">Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Order Form -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-4">Formulir Pemesanan</h2>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <!-- NOTE: Image will be broken if file is not in assets/img/ -->
                                <img src="../assets/img/<?php echo htmlspecialchars($produk['gambar']); ?>" class="img-fluid rounded-start" alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <h3 class="card-title"><?php echo htmlspecialchars($produk['nama_produk']); ?></h3>
                                    <p class="card-text fs-5">Harga: Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></p>
                                    <hr>
                                    <form action="cart_action.php" method="POST">
                                        <input type="hidden" name="produk_id" value="<?php echo $produk['id']; ?>">
                                        <input type="hidden" name="harga" value="<?php echo $produk['harga']; ?>">
                                        
                                        <div class="mb-3">
                                            <label for="nama" class="form-label">Nama Lengkap</label>
                                            <input type="text" class="form-control" id="nama" name="nama_pemesan" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="alamat" class="form-label">Alamat Lengkap</label>
                                            <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label for="no_hp" class="form-label">Nomor HP</label>
                                            <input type="tel" class="form-control" id="no_hp" name="no_hp" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="jumlah" class="form-label">Jumlah</label>
                                            <input type="number" class="form-control" id="jumlah" name="jumlah" value="1" min="1" required>
                                        </div>
                                        <button type="submit" name="add_to_cart" class="btn btn-primary w-100">Konfirmasi Pesanan</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-3">
                        <a href="menu.php">&laquo; Kembali ke Menu</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
