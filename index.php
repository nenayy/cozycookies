<?php session_start(); ?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SweetBite Bakery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="index.php">CozyCookies</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="user/menu.php">Menu Produk</a>
                    </li>
                    <?php if (isset($_SESSION['user_id'])):
                    ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Halo, <?php echo htmlspecialchars($_SESSION['user_nama']); ?>
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="user/logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php
                    else:
                    ?>
                        <li class="nav-item">
                            <a class="nav-link" href="user/login.php">Login</a>
                        </li>
                    <?php
                    endif;
                    ?>
                     <li class="nav-item">
                        <a class="nav-link" href="admin/login.php">Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-section text-center text-white">
        <div class="container">
            <h1 class="display-4">CozyCookies – Fresh Baked, Sweetly Made!</h1>
            <p class="lead">Nikmati aneka cookies dan roti lezat yang dibuat dengan bahan-bahan pilihan.</p>
            <a href="user/menu.php" class="btn btn-primary btn-lg">Pesan Sekarang</a>
        </div>
    </header>

    <!-- Product Highlight -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Produk Unggulan Kami</h2>
            <div class="row g-4">
                <?php
                include 'koneksi.php';
                $sql = "SELECT * FROM produk LIMIT 4";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo '<div class="col-lg-3 col-md-6">';
                        echo '  <div class="card h-100 product-card">';
                        echo '    <img src="assets/img/' . $row["gambar"] . '" class="card-img-top" alt="' . $row["nama_produk"] . '">';
                        echo '    <div class="card-body d-flex flex-column">';
                        echo '      <h5 class="card-title">' . $row["nama_produk"] . '</h5>';
                        echo '      <p class="card-text flex-grow-1">Rp ' . number_format($row["harga"], 0, ',', '.') . '</p>';
                        echo '      <a href="user/order.php?id=' . $row["id"] . '" class="btn btn-primary mt-auto">Pesan</a>';
                        echo '    </div>';
                        echo '  </div>';
                        echo '</div>';
                    }
                } else {
                    echo "<p class='text-center'>Produk tidak tersedia.</p>";
                }
                $conn->close();
                ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3">
        <div class="container">
            <p>&copy; 2025 CozyCookies. All Rights Reserved.</p>
            <p>Kontak: (021) 123-456 | Alamat: Jl. Kenangan No. 1, Jakarta</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>