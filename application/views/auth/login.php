<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
</head>
<body>
    <h1>LOGIN FORM</h1>
    <form method="post" action="<?= site_url('auth/login'); ?>">
        <?= $this->session->flashdata('error'); ?>
        <label>Email</label><br>
        <input type="text" id="email" name="email" placeholder="MASUKAN EMAIL...." required><br>
        <label>Password</label><br>
        <input type="password" id="password" name="password" placeholder="MASUKAN PASSWORD...." required><br>
        <button type="submit" style="background: skyblue;">LOGIN</button>
        <br>
        <button type="submit" style="background: pink;"><a href="<?= site_url('auth/register'); ?>">REGISTER!</a></button>
    </form>
</body>
</html>