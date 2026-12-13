<?php
session_start();
include 'temp/bd.php';
include 'temp/head.php';
include 'temp/nav.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: avto.php");
    exit();
}
$id_user = $_SESSION['id_user'];
if (!empty($_POST)) {
    $fio = $_POST['fio'];
    $email = $_POST['email'];
    $tel = $_POST['tel'];
    $mysqli->query("UPDATE user SET fio = '$fio', email = '$email', tel = '$tel' WHERE id_user = '$id_user'");
    $_SESSION['fio'] = $fio;
}
$res_u = $mysqli->query("SELECT * FROM user WHERE id_user = '$id_user'");
$user = $res_u->fetch_assoc();
?>
<div class="container mt-4">
  <div class="row">
    <div class="col-md-5">
      <h4>Личные данные</h4>
      <form method="POST" class="needs-validation" novalidate>
        <div class="mb-3">
          <label class="form-label">ФИО</label>
          <input type="text" name="fio" class="form-control" value="<?php echo $user['fio']; ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="<?php echo $user['email']; ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Телефон</label>
          <input type="text" name="tel" class="form-control" value="<?php echo $user['tel']; ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Сохранить изменения</button>
      </form>
    </div>

    <div class="col-md-7">
      <h4>Мои заказы</h4>
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>Блюдо</th>
            <th>Дата</th>
            <th>Кол-во</th>
            <th>Итого</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sql_z = "SELECT zakazy.*, blyuda.nazvanie FROM zakazy JOIN blyuda ON zakazy.id_blyudo = blyuda.id_blyudo WHERE zakazy.id_user = '$id_user'";
          $res_z = $mysqli->query($sql_z);
          while ($z = $res_z->fetch_assoc()):
          ?>
          <tr>
            <td><?php echo $z['nazvanie']; ?></td>
            <td><?php echo $z['data_zakaza']; ?></td>
            <td><?php echo $z['kolichestvo']; ?></td>
            <td><?php echo $z['itogo_cena']; ?> руб.</td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>


