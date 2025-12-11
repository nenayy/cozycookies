<!DOCTYPE html>
<html>
<head>
    <title>View Admin Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Daftar Admin Users</h2>

        <?php
        include 'koneksi.php';

        $sql = "SELECT id, nama, email, role FROM users WHERE role = 'admin'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            echo "<table class='table table-striped'>";
            echo "<thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th></tr></thead>";
            echo "<tbody>";
            while($row = $result->fetch_assoc()) {
                echo "<tr><td>".$row["id"]."</td><td>".$row["nama"]."</td><td>".$row["email"]."</td><td>".$row["role"]."</td></tr>";
            }
            echo "</tbody>";
            echo "</table>";

            // Tampilkan informasi untuk login
            echo "<div class='alert alert-info'>";
            echo "<h5>Informasi Login Admin:</h5>";
            echo "<p>Gunakan informasi berikut untuk login sebagai admin:</p>";
            echo "<ul>";
            $result = $conn->query("SELECT id, nama, email, role FROM users WHERE role = 'admin'");
            while($row = $result->fetch_assoc()) {
                echo "<li>Nama: ".$row["nama"]."</li>";
                echo "<li>Email: ".$row["email"]."</li>";
                echo "<li>Role: ".$row["role"]."</li>";
                echo "<li><strong>Password: 'admin' (tanpa tanda kutip)</strong></li>";
            }
            echo "</ul>";
            echo "</div>";

            echo "<a href='admin_reset_password.php' class='btn btn-warning'>Reset Password Admin</a>";
            echo " <a href='admin/login.php' class='btn btn-primary'>Login sebagai Admin</a>";
        } else {
            echo "<div class='alert alert-warning'>Tidak ditemukan pengguna admin.</div>";
            echo "<a href='admin_reset_password.php' class='btn btn-warning'>Reset Password Admin</a>";
        }

        $conn->close();
        ?>

        <div class='mt-3'>
            <a href='index.php' class='btn btn-secondary'>Kembali ke Home</a>
        </div>
    </div>
</body>
</html>