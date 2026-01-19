<?php
require_once 'koneksi.php';

// Hitung statistik
$total_produk = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM produk");
$total_produk = mysqli_fetch_assoc($total_produk)['total'];

$total_stok = mysqli_query($koneksi, "SELECT SUM(stok) as total FROM produk");
$total_stok = mysqli_fetch_assoc($total_stok)['total'];

$total_nilai = mysqli_query($koneksi, "SELECT SUM(harga * stok) as total FROM produk");
$total_nilai = mysqli_fetch_assoc($total_nilai)['total'];

// Ambil semua produk
$query = "SELECT * FROM produk ORDER BY tanggal_ditambahkan DESC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Baju Sederhana - Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-tshirt"></i> Toko Baju Sederhana</h1>
            <p>Sistem Manajemen Produk Pakaian</p>
        </div>

        <div class="nav">
            <div class="nav-info">
                <i class="fas fa-store"></i>
                <span>Dashboard Toko Baju</span>
            </div>
            <a href="tambah.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Produk Baru
            </a>
        </div>

        <?php tampilkanPesan(); ?>

        <div class="content">
            <!-- Statistik -->
            <div class="stats">
                <div class="stat-card">
                    <i class="fas fa-boxes"></i>
                    <div class="stat-value"><?php echo $total_produk; ?></div>
                    <div class="stat-label">Total Produk</div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-layer-group"></i>
                    <div class="stat-value"><?php echo $total_stok ?? 0; ?></div>
                    <div class="stat-label">Total Stok</div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-money-bill-wave"></i>
                    <div class="stat-value">Rp <?php echo number_format($total_nilai ?? 0, 0, ',', '.'); ?></div>
                    <div class="stat-label">Total Nilai Stok</div>
                </div>
            </div>

            <!-- Daftar Produk -->
            <div class="table-container">
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Ukuran</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td>
                                        <div class="product-info">
                                            <div class="product-name"><?php echo htmlspecialchars($row['nama']); ?></div>
                                            <div class="product-desc"><?php echo substr(htmlspecialchars($row['deskripsi']), 0, 50) . '...'; ?></div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-category"><?php echo htmlspecialchars($row['kategori']); ?></span>
                                    </td>
                                    <td>
                                        <span class="badge badge-size"><?php echo htmlspecialchars($row['ukuran']); ?></span>
                                    </td>
                                    <td class="price">Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                                    <td>
                                        <span class="badge badge-stock <?php echo $row['stok'] > 10 ? 'stock-high' : 'stock-low'; ?>">
                                            <?php echo $row['stok']; ?> pcs
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a href="hapus.php?id=<?php echo $row['id']; ?>" 
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                                <i class="fas fa-trash"></i> Hapus
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-tshirt"></i>
                        <h3>Belum Ada Produk</h3>
                        <p>Tambahkan produk pertama Anda untuk mulai berjualan</p>
                        <a href="tambah.php" class="btn btn-primary" style="margin-top: 20px;">
                            <i class="fas fa-plus"></i> Tambah Produk Pertama
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="footer">
            <p>&copy; <?php echo date('Y'); ?> Toko Baju Sederhana. Sistem CRUD dengan PHP & MySQL</p>
        </div>
    </div>

    <script>
        // Auto-hide messages after 5 seconds
        setTimeout(() => {
            const messages = document.querySelectorAll('.pesan');
            messages.forEach(msg => {
                msg.style.opacity = '0';
                msg.style.transition = 'opacity 0.5s';
                setTimeout(() => msg.remove(), 500);
            });
        }, 5000);
    </script>
</body>
</html>

<?php mysqli_close($koneksi); ?>