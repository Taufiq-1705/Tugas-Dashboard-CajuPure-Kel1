<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>CajuPure Login</title>
  <link rel="stylesheet" href="login.css">
</head>
<body>

<div class="container">

  <!-- KIRI -->
  <div class="left">
    <img src="assets/logofix.png" 
    style="width:340px; margin:-20px;" 
    class="logo">

    <h1>Welcome again!</h1>
    <p>Please enter your details</p>

    <form action="proses_login.php" method="POST">
      <select name="role">
        <option>Login As</option>
        <option value="admin">Admin</option>
        <option value="pegawai">pegawai</option>
      </select>

      <input name="username" type="text" placeholder="Username" required>
      <input name="password" type="password" placeholder="Password" required>

      <button class="login-btn" type="submit">Log in</button>
    </form>
  </div>

  <!-- KANAN -->
  <div class="right">
    <img src="assets/product.png" class="product">
  </div>

</div>

</body>
</html>
