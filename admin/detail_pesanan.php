<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("location: login.php");
    exit;
}

// Include database connection
require_once '../koneksi.php';

// Check if order ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("location: pesanan.php");
    exit;
}

$pesanan_id = $_GET['id'];

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $new_status = $_POST['status'];
    $update_query = "UPDATE pesanan SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("si", $new_status, $pesanan_id);
    $stmt->execute();
    header("location: detail_pesanan.php?id=" . $pesanan_id);
    exit;
}

// Fetch order details
$query_pesanan = "SELECT * FROM pesanan WHERE id = ?";
$stmt_pesanan = $conn->prepare($query_pesanan);
$stmt_pesanan->bind_param("i", $pesanan_id);
$stmt_pesanan->execute();
$result_pesanan = $stmt_pesanan->get_result();
$pesanan = $result_pesanan->fetch_assoc();

if (!$pesanan) {
    echo "<div class='alert alert-danger'>Pesanan tidak ditemukan.</div>";
    exit;
}

// Fetch order items
$query_items = "SELECT dp.*, p.nama_produk, p.harga FROM detail_pesanan dp JOIN produk p ON dp.produk_id = p.id WHERE dp.pesanan_id = ?";
$stmt_items = $conn->prepare($query_items);
$stmt_items->bind_param("i", $pesanan_id);
$stmt_items->execute();
$result_items = $stmt_items->get_result();

$admin_nama = $_SESSION['admin_nama'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan #<?php echo $pesanan_id; ?> - Admin Panel</title>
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
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link active" href="pesanan.php">Pesanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="produk.php">Produk</a></li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="navbar-text me-3">Halo, <?php echo htmlspecialchars($admin_nama); ?></span>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4 admin-dashboard">
        <a href="pesanan.php" class="btn btn-secondary mb-3">&laquo; Kembali ke Daftar Pesanan</a>
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Detail Pesanan #<?php echo $pesanan_id; ?></h2>
            <span class="badge bg-<?php 
                switch($pesanan['status']) {
                    case 'pending': echo 'warning text-dark'; break;
                    case 'diproses': echo 'info text-dark'; break;
                    case 'dikirim': echo 'primary'; break;
                    case 'selesai': echo 'success'; break;
                    default: echo 'secondary';
                }
            ?>"><?php echo ucfirst($pesanan['status']); ?></span>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">Produk Dipesan</div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga Satuan</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $total_items = 0;
                                while ($item = $result_items->fetch_assoc()) : 
                                    $total_items += $item['jumlah'];
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['nama_produk']); ?></td>
                                    <td>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                                    <td><?php echo $item['jumlah']; ?></td>
                                    <td>Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="2"><strong>Total Item</strong></td>
                                    <td><strong><?php echo $total_items; ?></strong></td>
                                    <td><strong>Rp <?php echo number_format($pesanan['total_harga'], 0, ',', '.'); ?></strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">Informasi Pemesan</div>
                    <div class="card-body">
                        <p><strong>Nama:</strong> <?php echo htmlspecialchars($pesanan['nama_pemesan']); ?></p>
                        <p><strong>Alamat:</strong><br><?php echo nl2br(htmlspecialchars($pesanan['alamat'])); ?></p>
                        <p><strong>No. HP:</strong> <?php echo htmlspecialchars($pesanan['no_hp']); ?></p>
                        <p><strong>Tanggal Pesan:</strong> <?php echo date('d M Y, H:i', strtotime($pesanan['tanggal_pesan'])); ?></p>
                        <hr>
                        <h5 class="text-center">Total Harga:</h5>
                        <h3 class="text-center text-success mb-3">Rp <?php echo number_format($pesanan['total_harga'], 0, ',', '.'); ?></h3>
                        <hr>
                        
                        <form method="POST" action="" class="mt-4">
                            <div class="mb-3">
                                <label for="status" class="form-label"><strong>Ubah Status Pesanan</strong></label>
                                <select name="status" id="status" class="form-select">
                                    <option value="pending" <?php echo ($pesanan['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                    <option value="diproses" <?php echo ($pesanan['status'] == 'diproses') ? 'selected' : ''; ?>>Diproses</option>
                                    <option value="dikirim" <?php echo ($pesanan['status'] == 'dikirim') ? 'selected' : ''; ?>>Dikirim</option>
                                    <option value="selesai" <?php echo ($pesanan['status'] == 'selesai') ? 'selected' : ''; ?>>Selesai</option>
                                </select>
                            </div>
                            <button type="submit" name="update_status" class="btn btn-success w-100">Update Status</button>
                        </form>
                        
                        <div class="mt-4">
                            <h6>Catatan:</h6>
                            <ul class="small">
                                <li>Gunakan status <strong>Pending</strong> untuk pesanan baru</li>
                                <li>Gunakan status <strong>Diproses</strong> saat pesanan sedang diproses</li>
                                <li>Gunakan status <strong>Dikirim</strong> saat pesanan sedang dalam pengiriman</li>
                                <li>Gunakan status <strong>Selesai</strong> saat pesanan telah diterima pelanggan</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
