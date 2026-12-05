<?php

require_once __DIR__ . '/classes/ProdukCokelat.php';

session_start();

function formatRupiah(float $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function produkDefault(): array
{
    return [
        new ProdukCokelat('Praline Isi Kacang Mede', 35000, 25, 'Milk Chocolate 45%', 120),
        new ProdukCokelat('Truffle Cokelat Hitam Bubuk Kakao', 42000, 15, 'Dark Chocolate 70%', 150),
        new ProdukCokelat('Cokelat Batang Almond Panggang', 28000, 40, 'Dark Milk 55%', 90),
    ];
}

if (!isset($_SESSION['katalog_cokelat']) || !is_array($_SESSION['katalog_cokelat'])) {
    $_SESSION['katalog_cokelat'] = produkDefault();
}

$daftarProduk = &$_SESSION['katalog_cokelat'];
$pesan = '';
$tipePesan = 'info';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'tambah_produk') {
        $nama = (string) ($_POST['nama'] ?? '');
        $varian = (string) ($_POST['varian'] ?? 'Dark Chocolate');
        $berat = (int) ($_POST['berat'] ?? 0);
        $harga = (float) ($_POST['harga'] ?? 0);
        $stok = (int) ($_POST['stok'] ?? 0);

        if (trim($nama) === '' || $harga <= 0 || $berat <= 0) {
            $pesan = 'Nama produk, berat (gram), dan harga dasar wajib diisi dengan nilai valid.';
            $tipePesan = 'error';
        } else {
            $daftarProduk[] = new ProdukCokelat($nama, $harga, $stok, $varian, $berat);
            $pesan = "Produk olahan cokelat '{$nama}' berhasil ditambahkan.";
            $tipePesan = 'sukses';
        }
    } elseif ($aksi === 'ubah_stok') {
        $index = (int) ($_POST['index'] ?? -1);
        $jumlah = (int) ($_POST['jumlah'] ?? 0);
        $mode = (string) ($_POST['mode'] ?? '');

        if (!isset($daftarProduk[$index])) {
            $pesan = 'Produk tidak ditemukan.';
            $tipePesan = 'error';
        } elseif ($mode === 'tambah') {
            if ($daftarProduk[$index]->tambahStok($jumlah)) {
                $pesan = "Stok '{$daftarProduk[$index]->getNama()}' ditambah {$jumlah}.";
                $tipePesan = 'sukses';
            } else {
                $pesan = 'Jumlah penambahan stok harus lebih dari 0.';
                $tipePesan = 'error';
            }
        } elseif ($mode === 'kurangi') {
            if ($daftarProduk[$index]->kurangiStok($jumlah)) {
                $pesan = "Stok '{$daftarProduk[$index]->getNama()}' dikurangi {$jumlah}.";
                $tipePesan = 'sukses';
            } else {
                $pesan = 'Gagal mengurangi stok. Pastikan jumlah valid dan tidak melebihi stok tersedia.';
                $tipePesan = 'error';
            }
        }
    } elseif ($aksi === 'hapus_produk') {
        $index = (int) ($_POST['index'] ?? -1);

        if (!isset($daftarProduk[$index])) {
            $pesan = 'Produk tidak ditemukan atau sudah dihapus.';
            $tipePesan = 'error';
        } else {
            $namaTerhapus = $daftarProduk[$index]->getNama();
            unset($daftarProduk[$index]);
            // Rapikan kembali index array (0, 1, 2, ...) agar nomor baris & index form tidak melompat
            $daftarProduk = array_values($daftarProduk);
            $pesan = "Produk '{$namaTerhapus}' berhasil dihapus.";
            $tipePesan = 'sukses';
        }
    } 
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog & Stok Makanan Olahan Cokelat (Non-Cookie)</title>
</head>
<body>
    <div class="top-bar">
        <div>
            <h1>Katalog Makanan Olahan Cokelat</h1>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Produk Olahan Cokelat</th>
                <th>Varian</th>
                <th>Berat</th>
                <th>Harga Dasar</th>
                <th>Harga Akhir (+PPN)</th>
                <th>Stok</th>
                <th>Atur Stok</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($daftarProduk)): ?>
                <tr><td colspan="8">Belum ada produk</td></tr>
            <?php else: ?>
                <?php foreach ($daftarProduk as $idx => $produk): ?>
                    <tr>
                        <td><?= $idx + 1 ?></td>
                        <td><strong><?= htmlspecialchars($produk->getNama()) ?></strong></td>
                        <td><?= htmlspecialchars($produk->getVarianCokelat()) ?></td>
                        <td><?= $produk->getBeratGram() ?> g</td>
                        <td><?= formatRupiah($produk->getHargaDasar()) ?></td>
                        <td><strong><?= formatRupiah($produk->hitungHargaAkhir()) ?></strong></td>
                        <td><?= $produk->getStok() ?> pcs</td>
                        <td>
                            <form method="POST" class="aksi-inline">
                                <input type="hidden" name="aksi" value="ubah_stok">
                                <input type="hidden" name="index" value="<?= $idx ?>">
                                <input type="number" name="jumlah" min="1" value="1" required>
                                <button type="submit" name="mode" value="tambah">+ Stok</button>
                                <button type="submit" name="mode" value="kurangi" class="btn-secondary">- Stok</button>
                            </form>
                        </td>
                        <td>
                            <form method="POST" onsubmit="return confirm('Hapus produk ini?');">
                                    <input type="hidden" name="aksi" value="hapus_produk">
                                    <input type="hidden" name="index" value="<?= $idx ?>">
                                    <button type="submit" class="btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="card">
        <h3>Tambah Produk Olahan Cokelat Baru</h3>
        <form method="POST">
            <input type="hidden" name="aksi" value="tambah_produk">
            <div class="grid">
                <div>
                    <label for="nama">Nama Produk</label>
                    <input type="text" id="nama" name="nama" placeholder="Contoh: Cokelat Mint Bar" required>
                </div>
                <div>
                    <label for="varian">Varian Cokelat</label>
                    <select id="varian" name="varian">
                        <option value="Dark Chocolate 70%">Dark Chocolate 70%</option>
                        <option value="Milk Chocolate 45%">Milk Chocolate 45%</option>
                        <option value="White Chocolate">White Chocolate</option>
                        <option value="Dark Milk 55%">Dark Milk 55%</option>
                    </select>
                </div>
                <div>
                    <label for="berat">Berat (gram)</label>
                    <input type="number" id="berat" name="berat" min="1" value="100" required>
                </div>
                <div>
                    <label for="harga">Harga Dasar (Rp)</label>
                    <input type="number" id="harga" name="harga" min="1" value="25000" required>
                </div>
                <div>
                    <label for="stok">Stok Awal</label>
                    <input type="number" id="stok" name="stok" min="0" value="10" required>
                </div>
            </div>
            <div style="margin-top: 12px;">
                <button type="submit">Simpan ke Katalog</button>
            </div>
        </form>
    </div>
</body>
</html>