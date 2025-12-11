<?php
session_start();
include '../koneksi.php';

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_to_cart'])) {

    // Sanitize and get form data
    $produk_id = filter_input(INPUT_POST, 'produk_id', FILTER_VALIDATE_INT);
    $harga = filter_input(INPUT_POST, 'harga', FILTER_VALIDATE_INT);
    $jumlah = filter_input(INPUT_POST, 'jumlah', FILTER_VALIDATE_INT);
    
    $nama_pemesan = filter_input(INPUT_POST, 'nama_pemesan', FILTER_SANITIZE_STRING);
    $alamat = filter_input(INPUT_POST, 'alamat', FILTER_SANITIZE_STRING);
    $no_hp = filter_input(INPUT_POST, 'no_hp', FILTER_SANITIZE_STRING);

    // Basic validation
    if (!$produk_id || !$harga || !$jumlah || empty($nama_pemesan) || empty($alamat) || empty($no_hp)) {
        // Handle invalid data, maybe redirect back with an error
        header('Location: menu.php?error=invalid_data');
        exit;
    }

    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        // Redirect to login page if not logged in
        header("location: login.php");
        exit;
    }

    $total_harga = $harga * $jumlah;
    $user_id = $_SESSION['user_id']; // Now we can safely assign this since we verified the user is logged in

    // Start transaction
    $conn->begin_transaction();

    try {
        // 1. Insert into pesanan table
        $sql_pesanan = "INSERT INTO pesanan (user_id, nama_pemesan, alamat, no_hp, total_harga) VALUES (?, ?, ?, ?, ?)";
        $stmt_pesanan = $conn->prepare($sql_pesanan);
        $stmt_pesanan->bind_param("isssi", $user_id, $nama_pemesan, $alamat, $no_hp, $total_harga);
        $stmt_pesanan->execute();

        // Get the new pesanan_id
        $pesanan_id = $stmt_pesanan->insert_id;

        // 2. Insert into detail_pesanan table
        $subtotal = $total_harga; // Since it's one product type per order
        $sql_detail = "INSERT INTO detail_pesanan (pesanan_id, produk_id, jumlah, subtotal) VALUES (?, ?, ?, ?)";
        $stmt_detail = $conn->prepare($sql_detail);
        $stmt_detail->bind_param("iiii", $pesanan_id, $produk_id, $jumlah, $subtotal);
        $stmt_detail->execute();

        // If all queries are successful, commit the transaction
        $conn->commit();

        // Redirect to a success page
        header("Location: pesanan_sukses.php?order_id=" . $pesanan_id);
        exit;

    } catch (Exception $e) {
        // If any query fails, roll back the transaction
        $conn->rollback();

        // Handle error, maybe log it and show a generic error page
        // For now, redirect to menu with an error
        header("Location: menu.php?error=order_failed");
        exit;
    }

} else {
    // If not a POST request, redirect to menu
    header("Location: menu.php");
    exit;
}
?>