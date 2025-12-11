<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Reset Password Admin</h2>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            include 'koneksi.php';

            $email = $_POST['email'];
            $new_password = $_POST['new_password'];

            // Hash password baru
            $hashed_password = md5($new_password);

            // Update password admin di database
            $sql = "UPDATE users SET password = ? WHERE email = ? AND role = 'admin'";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $hashed_password, $email);

            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    echo "<div class='alert alert-success'>Password admin berhasil direset!</div>";
                    echo "<div class='card'>";
                    echo "<div class='card-body'>";
                    echo "<p><strong>Email:</strong> $email</p>";
                    echo "<p><strong>Password baru:</strong> $new_password</p>";
                    echo "<a href='admin/login.php' class='btn btn-primary'>Login sebagai Admin</a>";
                    echo "</div>";
                    echo "</div>";
                } else {
                    echo "<div class='alert alert-danger'>Tidak ditemukan pengguna admin dengan email tersebut. Pastikan email yang Anda masukkan benar.</div>";
                }
            } else {
                echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
            }

            $stmt->close();
            $conn->close();
        } else {
        ?>

        <div class="row">
            <div class="col-md-6">
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Admin</label>
                        <input type="email" class="form-control" id="email" name="email" value="admin@sweetbite.com" placeholder="Masukkan email admin" required>
                    </div>
                    <div class="mb-3">
                        <label for="new_password" class="form-label">Password Baru</label>
                        <input type="text" class="form-control" id="new_password" name="new_password" placeholder="Masukkan password baru" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Reset Password</button>
                </form>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Catatan Penting</h5>
                    </div>
                    <div class="card-body">
                        <p>Gunakan halaman ini untuk mereset password admin.</p>
                        <ol>
                            <li>Alamat email admin standar: <strong>admin@sweetbite.com</strong></li>
                            <li>Masukkan password baru yang Anda inginkan</li>
                            <li>Klik "Reset Password"</li>
                            <li>Gunakan password baru untuk login</li>
                        </ol>

                        <div class="mt-3">
                            <h6>Informasi Login Saat Ini:</h6>
                            <ul class="list-group">
                                <li class="list-group-item">Email: admin@sweetbite.com</li>
                                <li class="list-group-item">Password saat ini: admin</li>
                            </ul>
                        </div>

                        <p class="mt-3"><strong>Untuk melihat daftar admin yang terdaftar:</strong> <a href="view_admins.php" class="btn btn-info">Lihat Admin</a></p>
                    </div>
                </div>
            </div>
        </div>

        <?php } ?>
    </div>
</body>
</html>