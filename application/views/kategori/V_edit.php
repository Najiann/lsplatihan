<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>edit</title>
</head>
<body>
    <h1>form edit</h1>
    <form method="post" action="<?= site_url('kategori/update') ?>">
        <input type="hidden" id="id_kategori" name="id_kategori" value="<?= $kategori->id_kategori ?>"><br>   
        <input type="text" id="nama_kategori" name="nama_kategori" placeholder="MSUKAN NAMA" value="<?= $kategori->nama_kategori ?>" required><br>   
        <button type="submit">KIRIM</button><br>
        <button><a href="<?= site_url('kategori') ?>">Kembali</a></button>
    </form>
</body>
</html>