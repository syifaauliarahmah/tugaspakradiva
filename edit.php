<?php
require_once 'koneksi.php';

$id = $_GET['id'] ?? 0;

// Ambil data produk yang akan diedit
$query = "SELECT * FROM produk WHERE id = $id";
$result = mysqli_query($koneksi, $query);
$produk = mysqli_fetch_assoc($result);

if (!$produk) {
    setPesan('Produk tidak ditemukan!', 'error');
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $harga = mysqli_real_escape_string($koneksi, $_POST['harga']);
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $ukuran = mysqli_real_escape_string($koneksi, $_POST['ukuran']);
    $stok = mysqli_real_escape_string($koneksi, $_POST['stok']);

    // Handle file upload jika ada gambar baru
    $gambar = $produk['gambar'];
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        // Hapus gambar lama jika ada
        if ($gambar && file_exists("uploads/$gambar")) {
            unlink("uploads/$gambar");
        }
        
        $file_name = $_FILES['gambar']['name'];
        $file_tmp = $_FILES['gambar']['tmp_name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($file_ext, $allowed_ext)) {
            $new_file_name = uniqid() . '.' . $file_ext;
            $upload_path = 'uploads/' . $new_file_name;
            
            if (move_uploaded_file($file_tmp, $upload_path)) {
                $gambar = $new_file_name;
            }
        }
    }

    $query_update = "UPDATE produk SET 
                    nama = '$nama',
                    deskripsi = '$deskripsi',
                    harga = '$harga',
                    kategori = '$kategori',
                    ukuran = '$ukuran',
                    stok = '$stok',
                    gambar = '$gambar'
                    WHERE id = $id";

    if (mysqli_query($koneksi, $query_update)) {
        setPesan('Produk berhasil diperbarui!', 'success');
        header('Location: index.php');
        exit();
    } else {
        setPesan('Gagal memperbarui produk: ' . mysqli_error($koneksi), 'error');
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Toko Baju Sederhana</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-edit"></i> Edit Produk</h1>
            <p>Perbarui informasi produk yang sudah ada</p>
        </div>

        <div class="nav">
            <a href="index.php" class="btn btn-success">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>

        <?php tampilkanPesan(); ?>

        <div class="content">
            <div class="form-container">
                <form method="POST" action="" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $produk['id']; ?>">
                    
                    <div class="form-group">
                        <label for="nama"><i class="fas fa-tag"></i> Nama Produk</label>
                        <input type="text" id="nama" name="nama" class="form-control" 
                               value="<?php echo htmlspecialchars($produk['nama']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="deskripsi"><i class="fas fa-align-left"></i> Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" class="form-control" rows="4"><?php echo htmlspecialchars($produk['deskripsi']); ?></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="harga"><i class="fas fa-money-bill-wave"></i> Harga (Rp)</label>
                            <input type="number" id="harga" name="harga" class="form-control" 
                                   value="<?php echo $produk['harga']; ?>" required min="0" step="1000">
                        </div>
                        <div class="form-group">
                            <label for="stok"><i class="fas fa-boxes"></i> Stok</label>
                            <input type="number" id="stok" name="stok" class="form-control" 
                                   value="<?php echo $produk['stok']; ?>" required min="0">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="kategori"><i class="fas fa-list"></i> Kategori</label>
                            <select id="kategori" name="kategori" class="form-control" required>
                                <option value="Kaos" <?php echo $produk['kategori'] == 'Kaos' ? 'selected' : ''; ?>>Kaos</option>
                                <option value="Kemeja" <?php echo $produk['kategori'] == 'Kemeja' ? 'selected' : ''; ?>>Kemeja</option>
                                <option value="Celana" <?php echo $produk['kategori'] == 'Celana' ? 'selected' : ''; ?>>Celana</option>
                                <option value="Jaket" <?php echo $produk['kategori'] == 'Jaket' ? 'selected' : ''; ?>>Jaket</option>
                                <option value="Dress" <?php echo $produk['kategori'] == 'Dress' ? 'selected' : ''; ?>>Dress</option>
                                <option value="Aksesoris" <?php echo $produk['kategori'] == 'Aksesoris' ? 'selected' : ''; ?>>Aksesoris</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="ukuran"><i class="fas fa-ruler"></i> Ukuran</label>
                            <select id="ukuran" name="ukuran" class="form-control" required>
                                <option value="S" <?php echo $produk['ukuran'] == 'S' ? 'selected' : ''; ?>>S (Small)</option>
                                <option value="M" <?php echo $produk['ukuran'] == 'M' ? 'selected' : ''; ?>>M (Medium)</option>
                                <option value="L" <?php echo $produk['ukuran'] == 'L' ? 'selected' : ''; ?>>L (Large)</option>
                                <option value="XL" <?php echo $produk['ukuran'] == 'XL' ? 'selected' : ''; ?>>XL (Extra Large)</option>
                                <option value="XXL" <?php echo $produk['ukuran'] == 'XXL' ? 'selected' : ''; ?>>XXL (Double Extra Large)</option>
                                <option value="All Size" <?php echo $produk['ukuran'] == 'All Size' ? 'selected' : ''; ?>>All Size</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="gambar"><i class="fas fa-image"></i> Gambar Produk</label>
                        <?php if ($produk['gambar']): ?>
                            <div style="margin-bottom: 10px;">
                                <img src="uploads/<?php echo $produk['gambar']; ?>" alt="Gambar Produk" 
                                     class="product-image" style="width: 150px; height: 150px;">
                                <p style="font-size: 12px; color: #666; margin-top: 5px;">
                                    Gambar saat ini. Kosongkan jika tidak ingin mengubah.
                                </p>
                            </div>
                        <?php endif; ?>
                        <input type="file" id="gambar" name="gambar" class="form-control" accept="image/*">
                    </div>

                    <div class="form-group" style="background: #f8f9fa; padding: 15px; border-radius: 8px;">
                        <p style="margin-bottom: 5px; display: flex; align-items: center; gap: 8px;">
                            <i class="fas fa-calendar"></i>
                            <strong>Tanggal Ditambahkan:</strong> 
                            <?php echo date('d M Y H:i', strtotime($produk['tanggal_ditambahkan'])); ?>
                        </p>
                    </div>

                    <div class="form-actions">
                        <button type="reset" class="btn btn-warning">
                            <i class="fas fa-redo"></i> Reset
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="footer">
            <p>&copy; <?php echo date('Y'); ?> Toko Baju Sederhana</p>
        </div>
    </div>

    <script>
        function validateForm() {
            const harga = document.getElementById('harga').value;
            const stok = document.getElementById('stok').value;
            
            if (harga < 0) {
                alert('Harga tidak boleh negatif');
                return false;
            }
            
            if (stok < 0) {
                alert('Stok tidak boleh negatif');
                return false;
            }
            
            return true;
        }
    </script>
</body>
</html>