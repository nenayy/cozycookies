<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("location: login.php");
    exit;
}

include '../koneksi.php';
$admin_nama = $_SESSION['admin_nama'];

$message = '';
$error = '';

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'add') {
            $nama_produk = $_POST['nama_produk'];
            $harga = $_POST['harga'];
            
            // Handle image upload
            if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
                $target_dir = "../assets/img/";
                $imageFileType = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
                $target_file = $target_dir . basename($_FILES['gambar']['name']);
                $uploadOk = 1;

                // Check if image file is an actual image
                $check = getimagesize($_FILES['gambar']['tmp_name']);
                if($check === false) {
                    $error = "File bukan gambar.";
                    $uploadOk = 0;
                }

                // Check file size (max 5MB)
                if ($_FILES['gambar']['size'] > 5000000) {
                    $error = "File gambar terlalu besar.";
                    $uploadOk = 0;
                }

                // Allow certain file formats
                if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
                    $error = "Hanya file JPG, JPEG, PNG & GIF yang diperbolehkan.";
                    $uploadOk = 0;
                }

                // If all checks pass, try to upload
                if ($uploadOk == 1) {
                    if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
                        // Insert product into database
                        $sql = "INSERT INTO produk (nama_produk, harga, gambar) VALUES (?, ?, ?)";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("sis", $nama_produk, $harga, $_FILES['gambar']['name']);

                        if ($stmt->execute()) {
                            $message = "Produk berhasil ditambahkan!";
                        } else {
                            $error = "Gagal menambahkan produk.";
                        }
                        $stmt->close();
                    } else {
                        $error = "Gagal mengupload gambar.";
                    }
                }
            } else {
                $error = "Silakan pilih gambar untuk produk.";
            }
        } 
        elseif ($_POST['action'] == 'update') {
            $produk_id = $_POST['produk_id'];
            $nama_produk = $_POST['nama_produk'];
            $harga = $_POST['harga'];
            
            // Handle image upload
            if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
                $target_dir = "../assets/img/";
                $imageFileType = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
                $target_file = $target_dir . basename($_FILES['gambar']['name']);
                $uploadOk = 1;
                
                // Check if image file is an actual image
                $check = getimagesize($_FILES['gambar']['tmp_name']);
                if($check === false) {
                    $error = "File bukan gambar.";
                    $uploadOk = 0;
                }
                
                // Check file size (max 5MB)
                if ($_FILES['gambar']['size'] > 5000000) {
                    $error = "File gambar terlalu besar.";
                    $uploadOk = 0;
                }

                // Allow certain file formats
                if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
                    $error = "Hanya file JPG, JPEG, PNG & GIF yang diperbolehkan.";
                    $uploadOk = 0;
                }
                
                // If all checks pass, try to upload
                if ($uploadOk == 1) {
                    if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
                        // Update product in database with new image
                        $sql = "UPDATE produk SET nama_produk=?, harga=?, gambar=? WHERE id=?";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("sisi", $nama_produk, $harga, $_FILES['gambar']['name'], $produk_id);
                    } else {
                        $error = "Gagal mengupload gambar.";
                    }
                }
            } else {
                // Update product without changing image
                $sql = "UPDATE produk SET nama_produk=?, harga=? WHERE id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sii", $nama_produk, $harga, $produk_id);
            }
            
            if (!isset($error) && $stmt->execute()) {
                $message = "Produk berhasil diperbarui!";
            } elseif (!isset($error)) {
                $error = "Gagal memperbarui produk.";
            }
            $stmt->close();
        }
        elseif ($_POST['action'] == 'delete') {
            $produk_id = $_POST['produk_id'];
            // First get the image name to delete the file
            $sql = "SELECT gambar FROM produk WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $produk_id);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                $produk = $result->fetch_assoc();
                $gambar_nama = $produk['gambar'];
                
                // Delete the product
                $sql = "DELETE FROM produk WHERE id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $produk_id);
                
                if ($stmt->execute()) {
                    // Delete the image file
                    $gambar_path = "../assets/img/" . $gambar_nama;
                    if (file_exists($gambar_path)) {
                        unlink($gambar_path);
                    }
                    $message = "Produk berhasil dihapus!";
                } else {
                    $error = "Gagal menghapus produk.";
                }
            }
            $stmt->close();
        }
    }
}

// Fetch all products
$produk_result = $conn->query("SELECT * FROM produk ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk - Admin Panel</title>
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
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pesanan.php">Pesanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="produk.php">Produk</a>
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
        <?php if($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Manajemen Produk</h1>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
                Tambah Produk
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th class="text-center">ID</th>
                        <th>Nama Produk</th>
                        <th class="text-end">Harga</th>
                        <th class="text-center">Gambar</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($produk_result->num_rows > 0): ?>
                        <?php while($produk = $produk_result->fetch_assoc()): ?>
                        <tr>
                            <td class="text-center"><?php echo $produk['id']; ?></td>
                            <td><?php echo htmlspecialchars($produk['nama_produk']); ?></td>
                            <td class="text-end">Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></td>
                            <td class="text-center">
                                <?php if($produk['gambar']): ?>
                                    <img src="../assets/img/<?php echo $produk['gambar']; ?>" alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>" class="rounded" width="50" height="50" style="object-fit: cover;">
                                <?php else: ?>
                                    <span class="text-muted">No Image</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <button class="btn btn-sm btn-warning" onclick="fillUpdateForm(<?php echo $produk['id']; ?>, '<?php echo addslashes($produk['nama_produk']); ?>', <?php echo $produk['harga']; ?>, '<?php echo $produk['gambar']; ?>')" data-bs-toggle="modal" data-bs-target="#updateProductModal">Edit</button>
                                    <form method="POST" class="d-inline" onsubmit="return confirm('Anda yakin ingin menghapus produk ini?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="produk_id" value="<?php echo $produk['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada produk ditemukan</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Product Modal -->
    <div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="addProductModalLabel">Tambah Produk Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add">
                        <div class="mb-3">
                            <label for="nama_produk_add" class="form-label">Nama Produk</label>
                            <input type="text" class="form-control" id="nama_produk_add" name="nama_produk" required>
                        </div>
                        <div class="mb-3">
                            <label for="harga_add" class="form-label">Harga</label>
                            <input type="number" class="form-control" id="harga_add" name="harga" required>
                        </div>
                        <div class="mb-3">
                            <label for="gambar_add" class="form-label">Gambar Produk</label>
                            <input type="file" class="form-control" id="gambar_add" name="gambar" accept="image/*" required>
                            <div class="form-text">Format: JPG, PNG, GIF. Maks: 5MB</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Produk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Update Product Modal -->
    <div class="modal fade" id="updateProductModal" tabindex="-1" aria-labelledby="updateProductModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="updateProductModalLabel">Edit Produk</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="produk_id" id="update_produk_id" value="">
                        <div class="mb-3">
                            <label for="nama_produk_update" class="form-label">Nama Produk</label>
                            <input type="text" class="form-control" id="nama_produk_update" name="nama_produk" required>
                        </div>
                        <div class="mb-3">
                            <label for="harga_update" class="form-label">Harga</label>
                            <input type="number" class="form-control" id="harga_update" name="harga" required>
                        </div>
                        <div class="mb-3">
                            <label for="gambar_update" class="form-label">Gambar Produk (kosongkan jika tidak ingin mengganti)</label>
                            <input type="file" class="form-control" id="gambar_update" name="gambar" accept="image/*">
                            <div class="form-text">Format: JPG, PNG, GIF. Maks: 5MB</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Gambar Saat Ini:</label><br>
                            <img id="current_image" src="" alt="Current Image" class="rounded" width="100" height="100" style="object-fit: cover;">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Perbarui Produk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function fillUpdateForm(id, nama, harga, gambar) {
            document.getElementById('update_produk_id').value = id;
            document.getElementById('nama_produk_update').value = nama;
            document.getElementById('harga_update').value = harga;
            document.getElementById('current_image').src = '../assets/img/' + gambar;
        }
    </script>
</body>
</html>