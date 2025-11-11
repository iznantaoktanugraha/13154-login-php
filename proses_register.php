<?php
/*
File: proses_register.php
Tujuan: Menerima data dari form register.php dan menyimpannya ke database
*/

// 1. Memanggil file koneksi (config.php)
include 'config.php';

// 2. Menerima data yang dikirim dari form
// Kita menggunakan $_POST karena method form adalah "POST"
$nama_lengkap = $_POST['nama_lengkap'];
$username = $_POST['username'];
$password = $_POST['password']; // Ini adalah password mentah (plaintext)

// === Tambahan: Cek apakah username sudah digunakan ===
$cek = mysqli_prepare($koneksi, "SELECT id FROM users WHERE username = ?");
mysqli_stmt_bind_param($cek, "s", $username);
mysqli_stmt_execute($cek);
mysqli_stmt_store_result($cek);

if (mysqli_stmt_num_rows($cek) > 0) {
    echo "<div style='text-align:center; padding: 20px; font-family: Arial, sans-serif; color:red;'>";
    echo "<h2>Registrasi Gagal!</h2>";
    echo "<p>Username sudah digunakan, silakan pilih username lain.</p>";
    echo "<a href='register.php'>Kembali ke Register</a>";
    echo "</div>";
    mysqli_stmt_close($cek);
    mysqli_close($koneksi);
    exit(); // Hentikan eksekusi agar tidak lanjut insert
}
mysqli_stmt_close($cek);
// === Akhir tambahan ===

// 3. Keamanan: Hashing Password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// 4. Keamanan: Mencegah SQL Injection dengan Prepared Statements
$sql = "INSERT INTO users (nama_lengkap, username, password) VALUES (?, ?, ?)";

// 5. Siapkan statement
$stmt = mysqli_prepare($koneksi, $sql);

if ($stmt) {
    // 6. Bind parameter ke placeholder
    mysqli_stmt_bind_param($stmt, "sss", $nama_lengkap, $username, $hashed_password);

    // 7. Eksekusi statement
    if (mysqli_stmt_execute($stmt)) {
        echo "<div style='text-align:center; padding: 20px; font-family: Arial, sans-serif;'>";
        echo "<h2>Registrasi Berhasil!</h2>";
        echo "<p>Akun Anda telah dibuat. Anda akan diarahkan ke halaman Login dalam 3 detik...</p>";
        echo "</div>";
        header("refresh:3;url=index.php");
    } else {
        echo "<div style='text-align:center; padding: 20px; font-family: Arial, sans-serif;'>";
        echo "<h2>Registrasi Gagal!</h2>";
        echo "<p>Error: " . mysqli_error($koneksi) . "</p>";
        echo "<a href='register.php'>Coba lagi</a>";
        echo "</div>";
    }

    mysqli_stmt_close($stmt);
} else {
    echo "Error: Gagal menyiapkan statement SQL.";
}

mysqli_close($koneksi);
?>
