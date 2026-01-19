<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $harga = mysqli_real_escape_string($koneksi, $_POST['harga']);
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $ukuran = mysqli_real_escape_string($koneksi, $_POST['ukuran']);
    $stok = mysqli_real_escape_string($koneksi, $_POST['stok']);

    // Handle file upload
    $gambar = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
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

    $query = "INSERT INTO produk (nama, deskripsi, harga, kategori, ukuran, stok, gambar) 
              VALUES ('$nama', '$deskripsi', '$harga', '$kategori', '$ukuran', '$stok', '$gambar')";

    if (mysqli_query($koneksi, $query)) {
        setPesan('Produk berhasil ditambahkan!', 'success');
        header('Location: index.php');
        exit();
    } else {
        setPesan('Gagal menambahkan produk: ' . mysqli_error($koneksi), 'error');
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Toko Baju Sederhana</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-plus-circle"></i> Tambah Produk Baru</h1>
            <p>Isi form di bawah untuk menambahkan produk baju baru</p>
        </div>

        <div class="nav">
            <a href="index.php" class="btn btn-success">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>

        <?php tampilkanPesan(); ?>

        <div class="content">
            <div class="form-container">
                <form method="POST" action="" enctype="multipart/form-data" onsubmit="return validateForm()">
                    <div class="form-group">
                        <label for="nama"><i class="fas fa-tag"></i> Nama Produk</label>
                        <input type="text" id="nama" name="nama" class="form-control" 
                               required placeholder="Contoh: Kaos Polo Basic">
                    </div>

                    <div class="form-group">
                        <label for="deskripsi"><i class="fas fa-align-left"></i> Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" class="form-control" 
                                  rows="4" placeholder="Deskripsi lengkap produk..."></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="harga"><i class="fas fa-money-bill-wave"></i> Harga (Rp)</label>
                            <input type="number" id="harga" name="harga" class="form-control" 
                                   required min="0" step="1000" placeholder="120000">
                        </div>
                        <div class="form-group">
                            <label for="stok"><i class="fas fa-boxes"></i> Stok</label>
                            <input type="number" id="stok" name="stok" class="form-control" 
                                   required min="0" placeholder="25">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="kategori"><i class="fas fa-list"></i> Kategori</label>
                            <select id="kategori" name="kategori" class="form-control" required>
                                <option value="">Pilih Kategori</option>
                                <option value="Kaos">Kaos</option>
                                <option value="Kemeja">Kemeja</option>
                                <option value="Celana">Celana</option>
                                <option value="Jaket">Jaket</option>
                                <option value="Dress">Dress</option>
                                <option value="Aksesoris">Aksesoris</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="ukuran"><i class="fas fa-ruler"></i> Ukuran</label>
                            <select id="ukuran" name="ukuran" class="form-control" required>
                                <option value="">Pilih Ukuran</option>
                                <option value="S">S (Small)</option>
                                <option value="M">M (Medium)</option>
                                <option value="L">L (Large)</option>
                                <option value="XL">XL (Extra Large)</option>
                                <option value="XXL">XXL (Double Extra Large)</option>
                                <option value="All Size">All Size</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="gambar"><i class="fas fa-image"></i> Gambar Produk</label>
                        <input type="file" id="gambar" name="gambar" class="form-control" 
                               accept="image/*" onchange="previewImage(this)">
                        <img id="imagePreview" class="image-preview" src="#" alt="Preview Gambar">
                    </div>

                    <div class="form-actions">
                        <button type="reset" class="btn btn-warning">
                            <i class="fas fa-redo"></i> Reset Form
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Produk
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

        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>