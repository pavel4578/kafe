<?php
session_start();
include 'temp/bd.php';
include 'temp/head.php';
include 'temp/nav.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: avto.php");
    exit();
}

if (!empty($_POST)) {
    $id_user = $_SESSION['id_user'];
    $id_blyudo = $_POST['id_blyudo'];
    $kolichestvo = $_POST['kolichestvo'];
    $data_zakaza = date("Y-m-d");

    $res_b = $mysqli->query("SELECT cena FROM blyuda WHERE id_blyudo = '$id_blyudo'");
    $blyudo = $res_b->fetch_assoc();
    $itogo_cena = $blyudo['cena'] * $kolichestvo;

    $mysqli->query("INSERT INTO zakazy (id_user, id_blyudo, data_zakaza, kolichestvo, itogo_cena) VALUES ('$id_user', '$id_blyudo', '$data_zakaza', '$kolichestvo', '$itogo_cena')");
    header("Location: kabinet.php");
    exit();
}

$selected_id = isset($_GET['id']) ? $_GET['id'] : 0;
?>

<div class="container mt-5" style="max-width: 500px;">
  <h3 class="mb-3">Оформление заказа</h3>
  <form method="POST" class="needs-validation" novalidate>
    <div class="mb-3">
      <label class="form-label">Выберите блюдо</label>
      <select name="id_blyudo" class="form-select" required>
        <?php
        $res = $mysqli->query("SELECT * FROM blyuda");
        while ($row = $res->fetch_assoc()):
        ?>
          <option value="<?php echo $row['id_blyudo']; ?>" <?php if ($row['id_blyudo'] == $selected_id) echo 'selected'; ?>>
            <?php echo $row['nazvanie']; ?> (<?php echo $row['cena']; ?> руб.)
          </option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Количество порций</label>
      <input type="number" name="kolichestvo" class="form-control" min="1" max="50" value="1" required>
      <div class="invalid-feedback">Укажите количество порций</div>
    </div>
    <button type="submit" class="btn btn-success w-100">Заказать</button>
  </form>
</div>


