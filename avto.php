<?php
session_start();
include 'temp/bd.php';
include 'temp/head.php';
include 'temp/nav.php';

if (!empty($_POST)) {
    $login = $_POST['login'];
    $password = $_POST['password'];

    $res = $mysqli->query("SELECT * FROM user WHERE login = '$login'");
    $user = $res->fetch_assoc();

    if ($user && (password_verify($password, $user['password']) || $password == $user['password'])) {
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['fio'] = $user['fio'];

        if ($user['role'] == 'Менеджер') {
            header("Location: menedzher.php");
        } else {
            header("Location: kabinet.php");
        }
        exit();
    } else {
        $error = "Неверный логин или пароль";
    }
}


?>

<div class="container mt-5" style="max-width: 500px;">
<h3 class="mb-3">Вход в систему</h3>
  <?php if ($error != ""): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
  <?php endif; ?>

  <form method="POST" class="needs-validation" novalidate>
    <div class="mb-3">
      <label class="form-label">Логин</label>
      <input type="text" name="login" class="form-control" placeholder="Введите ваш логин" required>
      <div class="invalid-feedback">Введите логин</div>
    </div>
    <div class="mb-3">
      <label class="form-label">Пароль</label>
      <input type="password" name="password" class="form-control" placeholder="Введите ваш пароль" required>
      <div class="invalid-feedback">Введите пароль</div>
    </div>
    <button type="submit" class="btn btn-primary w-100">Войти</button>
  </form>
</div>


