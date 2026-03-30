<?php
session_start(); // Memulai session agar bisa dihapus

// Menghapus semua data session
session_unset();
session_destroy();

// Menampilkan pesan dan mengarahkan kembali ke halaman login
echo "<script>
    alert('Anda telah berhasil logout');
    window.location.href = 'login.php';
</script>";
exit();
?>