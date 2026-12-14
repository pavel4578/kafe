<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">Кафе «ВКУСНЯШКА»</a>
    <div class="navbar-nav ms-auto">
      <a class="nav-link" href="index.php">Главная</a>
      <?php if (!isset($_SESSION['id_user'])): ?>
        <a class="nav-link" href="avto.php">Вход</a>
        <a class="nav-link" href="reg.php">Регистрация</a>
      <?php else: ?>
        <?php if ($_SESSION['role'] == 'Менеджер'): ?>
          <a class="nav-link" href="menedzher.php">Управление блюдами</a>
          <a class="nav-link" href="otchet.php">Отчет по категориям</a>
        <?php else: ?>
          <a class="nav-link" href="zakaz.php">Оформить заказ</a>
          <a class="nav-link" href="kabinet.php">Личный кабинет</a>
        <?php endif; ?>
        <a class="nav-link" href="logout.php">Выйти (<?php echo $_SESSION['fio']; ?>)</a>
      <?php endif; ?>
    </div>
  </div>
</nav>