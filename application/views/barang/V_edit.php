<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Edit Barang Baru</h3>
    <form action="<?= site_url('barang/update') ?>" method="post">
        <input type="hidden" name="id_barang" placeholder="id" value="<?= $barang->id_barang ?>"><br>
        <input type="text" name="nama_barang" placeholder="Nama Barang" value="<?= $barang->nama_barang ?>" required><br>
        <input type="number" name="stok" placeholder="Stok" value="<?= $barang->stok ?>" required><br>
        <input type="number" name="harga" placeholder="Harga" value="<?= $barang->harga ?>" required><br>
    
        <label>Pilih Kategori:</label>
        <select name="id_kategori" required>
            <option value="">-- Pilih --</option>
            <?php foreach($kategori as $k) : ?>
                <option value="<?= $k->id_kategori ?>"><?= $k->nama_kategori == $barang->id_kategori ?></option>
            <?php endforeach; ?>
        </select>
        <br><br>
        <button type="submit">update Barang</button>
    </form>
</body>
</html>