<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <button style="background: skyblue;"><a href="<?= site_url('barang/tambah') ?>" style="color: black;">Tambah Data</a></button>
    <table border="1">
        <tr>
            <th>Nama Barang</th>
            <th>Kategori</th> <th>Stok</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
        <?php foreach($barang as $b) : ?>
        <tr>
            <td><?= $b->nama_barang ?></td>
            <td><?= $b->nama_kategori ?></td> <td><?= $b->stok ?></td>
            <td><?= number_format($b->harga) ?></td>
            <td>
                <a href="<?= site_url('barang/edit/'.$b->id_barang) ?>" style="color: black;">edit Data</a>
                <a href="<?= site_url('barang/delete/'.$b->id_barang) ?>" style="color: black;">hapus Data</a>
            </td>
        </tr>
        <?php endforeach; ?>
</table>
</body>
</html>