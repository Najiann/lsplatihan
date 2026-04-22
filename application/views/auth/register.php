<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>register</title>
</head>
<body>
    <h1>REGISTER FORM</h1>
    <form method="post" action="<?= site_url('auth/register'); ?>">
        <label>Nama</label><br>
        <input type="text" id="nama" name="nama" placeholder="MASUKAN NAMA...." required><br>
        <label>Email</label><br>
        <input type="text" id="email" name="email" placeholder="MASUKAN EMAIL...." required><br>
        <label>Password</label><br>
        <input type="password" id="password" name="password" placeholder="MASUKAN PASSWORD...." required><br>
        <button type="submit" style="background: skyblue; color: black;">REGISTER</button><br>
        <button type="submit" style="background: pink;"><a href="<?= site_url('auth/login'); ?>">LOGIN!</a></button>
    </form>
</body>
</html>