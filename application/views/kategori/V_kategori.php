<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>kategori kategori kategori</title>
</head>
<body>
    <h1>DATA KATEGORI</h1>
    <button style="background: skyblue;"><a href="<?= site_url('kategori/tambah') ?>" style="color: black;">Tambah Data</a></button>
    <table border="1" cellpadding="8">
        <tr>
            <td>No</td>
            <td>Nama Kategori</td>
            <td>Aksi</td>
        </tr>
        <?php 
        $no =1;
        foreach ($kategori as $k) :
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $k->nama_kategori; ?></td>
            <td>
                <a href="<?= site_url('kategori/edit/'.$k->id_kategori); ?>">Edit</a>
                <a href="<?= site_url('kategori/delete/'.$k->id_kategori); ?>">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>