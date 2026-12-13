<?php
session_start();
include 'temp/bd.php';
include 'temp/head.php';
include 'temp/nav.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Менеджер') {
    header("Location: avto.php");
    exit();
}
$data_s = isset($_POST['data_s']) ? $_POST['data_s'] : date("Y-m-01");
$data_po = isset($_POST['data_po']) ? $_POST['data_po'] : date("Y-m-d");
?>

<div class="container mt-4">
  <h3>Отчет по категориям блюд за период</h3>
  <form method="POST" class="row g-3 mb-4 mt-2">
    <div class="col-md-3">
      <label class="form-label">С даты</label>
      <input type="date" name="data_s" class="form-control" value="<?php echo $data_s; ?>" required>
    </div>
    <div class="col-md-3">
      <label class="form-label">По дату</label>
      <input type="date" name="data_po" class="form-control" value="<?php echo $data_po; ?>" required>
    </div>
    <div class="col-md-2 d-flex align-items-end">
      <button type="submit" class="btn btn-primary w-100">Сформировать</button>
    </div>
  </form>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Категория блюд</th>
        <th>Количество заказанных порций</th>
        <th>Выручка по категории</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $sql = "SELECT kategorii.nazvanie_kat, SUM(zakazy.kolichestvo) AS vsego_porciy, SUM(zakazy.itogo_cena) AS summa_kat 
              FROM zakazy 
              JOIN blyuda ON zakazy.id_blyudo = blyuda.id_blyudo 
              JOIN kategorii ON blyuda.id_kategoriya = kategorii.id_kategoriya 
              WHERE zakazy.data_zakaza BETWEEN '$data_s' AND '$data_po' 
              GROUP BY kategorii.id_kategoriya";
      $res = $mysqli->query($sql);
      $obshaya_summa = 0;
      while ($row = $res->fetch_assoc()):
        $obshaya_summa += $row['summa_kat'];
      ?>
      <tr>
        <td><?php echo $row['nazvanie_kat']; ?></td>
        <td><?php echo $row['vsego_porciy']; ?></td>
        <td><?php echo $row['summa_kat']; ?> руб.</td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
  <h5>Общая выручка за период: <?php echo $obshaya_summa; ?> руб.</h5>
</div>

