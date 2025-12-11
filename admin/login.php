<?php
session_start();
include '../koneksi.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password']; // Don't hash here, we'll verify with password_verify

    // First get user info to check if exists
    $sql = "SELECT id, nama, password, role FROM users WHERE email = ? AND role = 'admin'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        // Verify password using password_verify (for backward compatibility with existing MD5 passwords)
        $stored_password = $user['password'];
        
        // Check if stored password is MD5 (32 chars) or proper hash
        if (strlen($stored_password) == 32 && ctype_xdigit($stored_password)) {
            // Legacy MD5 check
            if (md5($password) === $stored_password) {
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_nama'] = $user['nama'];
                header("location: dashboard.php");
                exit;
            }
        } else {
            // Proper password hash check
            if (password_verify($password, $stored_password)) {
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_nama'] = $user['nama'];
                // Update password hash if needed
                if (password_needs_rehash($stored_password, PASSWORD_DEFAULT)) {
                    $new_hash = password_hash($password, PASSWORD_DEFAULT);
                    $update_sql = "UPDATE users SET password = ? WHERE id = ?";
                    $update_stmt = $conn->prepare($update_sql);
                    $update_stmt->bind_param("si", $new_hash, $user['id']);
                    $update_stmt->execute();
                    $update_stmt->close();
                }
                header("location: dashboard.php");
                exit;
            }
        }
    }
    
    $error = "Email atau Password salah.";
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - CozyCookies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            background: linear-gradient(135deg, #d2691e, #8b4513);
            background-attachment: fixed;
        }
        .login-container {
            max-width: 400px;
            width: 100%;
            background-color: white !important;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .login-container h2 {
            color: var(--primary-color);
        }
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        .btn-primary:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }
    </style>
</head>
<body>
    <div class="login-container p-4 border rounded bg-white shadow-sm">
        <h2 class="text-center mb-4">Admin Login</h2>
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <form action="login.php" method="post">
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</body>
</html>