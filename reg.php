<?php
session_start();
include 'temp/bd.php';

if (!empty($_POST)) {
    $fio = $_POST['fio'];
    $login = $_POST['login'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $email = $_POST['email'];
    $tel = $_POST['tel'];

    $sql = "INSERT INTO user (login, password, email, tel, role, fio) VALUES ('$login', '$password', '$email', '$tel', 'Клиент', '$fio')";
    $mysqli->query($sql);
    header("Location: avto.php");
    exit();
}

include 'temp/head.php';
include 'temp/nav.php';
?>

<div class="container mt-5" style="max-width: 500px;">
  <h3 class="mb-3">Регистрация</h3>
  <form method="POST" class="needs-validation" novalidate>
    <div class="mb-3">
      <label class="form-label">ФИО</label>
      <input type="text" name="fio" class="form-control" placeholder="Иванов Иван Иванович" pattern="[А-Яа-яЁё\s-]+" required>
      <div class="invalid-feedback">Введите ФИО кириллицей (например: Иванов Иван Иванович)</div>
    </div>
    <div class="mb-3">
      <label class="form-label">Логин</label>
      <input type="text" name="login" class="form-control" placeholder="ivanov123" pattern="[A-Za-z0-9]{3,}" required>
      <div class="invalid-feedback">Минимум 3 латинских символа или цифры</div>
    </div>
    <div class="mb-3">
      <label class="form-label">Пароль</label>
      <input type="password" name="password" class="form-control" placeholder="Минимум 3 символа" minlength="3" required>
      <div class="invalid-feedback">Введите пароль</div>
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" placeholder="example@mail.ru" required>
      <div class="invalid-feedback">Введите корректный email</div>
    </div>
    <div class="mb-3">
      <label class="form-label">Телефон</label>
      <input type="tel" name="tel" class="form-control" placeholder="+79991234567" required>
      <div class="invalid-feedback">Введите телефон</div>
    </div>
    <button type="submit" class="btn btn-primary w-100">Зарегистрироваться</button>
  </form>
</div>

