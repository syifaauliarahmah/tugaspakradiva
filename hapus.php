<?php
require_once 'koneksi.php';

$id = $_GET['id'] ?? 0;

if ($id > 0) {
    // Ambil data produk untuk mendapatkan nama dan gambar
    $query_select = "SELECT nama, gambar FROM produk WHERE id = $id";
    $result = mysqli_query($koneksi, $query_select);
    $produk = mysqli_fetch_assoc($result);
    
    if ($produk) {
        // Hapus gambar dari server jika ada
        if ($produk['gambar'] && file_exists("uploads/{$produk['gambar']}")) {
            unlink("uploads/{$produk['gambar']}");
        }
        
        // Hapus dari database
        $query_delete = "DELETE FROM produk WHERE id = $id";
        
        if (mysqli_query($koneksi, $query_delete)) {
            setPesan("Produk '{$produk['nama']}' berhasil dihapus!", 'success');
        } else {
            setPesan('Gagal menghapus produk: ' . mysqli_error($koneksi), 'error');
        }
    } else {
        setPesan('Produk tidak ditemukan!', 'error');
    }
} else {
    setPesan('ID produk tidak valid!', 'error');
}

header('Location: index.php');
exit();
?>