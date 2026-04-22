<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Tambah Barang Baru</h3>
    <form action="<?= site_url('barang/proses_tambah') ?>" method="post">
        <input type="text" name="nama_barang" placeholder="Nama Barang" required><br>
        <input type="number" name="stok" placeholder="Stok" required><br>
        <input type="number" name="harga" placeholder="Harga" required><br>
    
        <label>Pilih Kategori:</label>
        <select name="id_kategori" required>
            <option value="">-- Pilih --</option>
            <?php foreach($kategori as $k) : ?>
                <option value="<?= $k->id_kategori ?>"><?= $k->nama_kategori ?></option>
            <?php endforeach; ?>
        </select>
        <br><br>
        <button type="submit">Simpan Barang</button>
    </form>
</body>
</html>