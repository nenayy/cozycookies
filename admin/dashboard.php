<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("location: login.php");
    exit;
}

include '../koneksi.php';
$admin_nama = $_SESSION['admin_nama'];

// Get statistics
$stats = [];

// Total orders
$order_query = "SELECT COUNT(*) as total_orders FROM pesanan";
$order_result = $conn->query($order_query);
if($order_result) {
    $stats['total_orders'] = $order_result->fetch_assoc()['total_orders'];
} else {
    $stats['total_orders'] = 0;
}

// Pending orders
$pending_query = "SELECT COUNT(*) as pending_orders FROM pesanan WHERE status = 'pending'";
$pending_result = $conn->query($pending_query);
if($pending_result) {
    $stats['pending_orders'] = $pending_result->fetch_assoc()['pending_orders'];
} else {
    $stats['pending_orders'] = 0;
}

// Total products
$product_query = "SELECT COUNT(*) as total_products FROM produk";
$product_result = $conn->query($product_query);
if($product_result) {
    $stats['total_products'] = $product_result->fetch_assoc()['total_products'];
} else {
    $stats['total_products'] = 0;
}

// Total revenue
$revenue_query = "SELECT SUM(total_harga) as total_revenue FROM pesanan";
$revenue_result = $conn->query($revenue_query);
if($revenue_result) {
    $stats['total_revenue'] = $revenue_result->fetch_assoc()['total_revenue'];
} else {
    $stats['total_revenue'] = 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CozyCookies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="admin-bg">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">Admin Panel - CozyCookies</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pesanan.php">Pesanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="produk.php">Produk</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="navbar-text me-3">Halo, <?php echo htmlspecialchars($admin_nama); ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4 admin-dashboard">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Selamat Datang, <?php echo htmlspecialchars($admin_nama); ?>!</h1>
        </div>
        
        <p class="mb-4">Ini adalah panel admin. Anda dapat mengelola produk, pesanan, dan statistik toko di sini.</p>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card bg-primary text-white stat-card">
                    <div class="card-body">
                        <h5 class="card-title">Total Pesanan</h5>
                        <h2><?php echo $stats['total_orders']; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-warning text-dark stat-card">
                    <div class="card-body">
                        <h5 class="card-title">Pesanan Pending</h5>
                        <h2><?php echo $stats['pending_orders']; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-success text-white stat-card">
                    <div class="card-body">
                        <h5 class="card-title">Produk Tersedia</h5>
                        <h2><?php echo $stats['total_products']; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-info text-white stat-card">
                    <div class="card-body">
                        <h5 class="card-title">Total Pendapatan</h5>
                        <h2>Rp <?php echo number_format($stats['total_revenue'], 0, ',', '.'); ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">Aksi Cepat</div>
                    <div class="card-body">
                        <a href="produk.php" class="btn btn-primary w-100 mb-2">Kelola Produk</a>
                        <a href="pesanan.php" class="btn btn-success w-100">Lihat Pesanan</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-8 mb-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">Pesanan Terbaru</div>
                    <div class="card-body p-0">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Pelanggan</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $recent_orders_query = "SELECT * FROM pesanan ORDER BY tanggal_pesan DESC LIMIT 5";
                                $recent_orders_result = $conn->query($recent_orders_query);
                                if ($recent_orders_result->num_rows > 0) {
                                    while($order = $recent_orders_result->fetch_assoc()) {
                                        echo "<tr>";
                                        echo "<td>" . $order['id'] . "</td>";
                                        echo "<td>" . htmlspecialchars($order['nama_pemesan']) . "</td>";
                                        echo "<td>Rp " . number_format($order['total_harga'], 0, ',', '.') . "</td>";
                                        $status_class = '';
                                        switch($order['status']) {
                                            case 'pending': $status_class = 'bg-warning text-dark'; break;
                                            case 'diproses': $status_class = 'bg-info text-dark'; break;
                                            case 'dikirim': $status_class = 'bg-primary'; break;
                                            case 'selesai': $status_class = 'bg-success'; break;
                                            default: $status_class = 'bg-secondary';
                                        }
                                        echo "<td><span class='badge " . $status_class . "'>" . ucfirst($order['status']) . "</span></td>";
                                        echo "<td>" . date('d M Y', strtotime($order['tanggal_pesan'])) . "</td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='5' class='text-center'>Tidak ada pesanan</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>