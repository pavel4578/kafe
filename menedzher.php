<?php
session_start();
include 'temp/bd.php';
include 'temp/head.php';
include 'temp/nav.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Менеджер') {
    header("Location: avto.php");
    exit();
}

if (isset($_GET['del'])) {
    $id_del = $_GET['del'];
    $mysqli->query("DELETE FROM blyuda WHERE id_blyudo = '$id_del'");
    header("Location: menedzher.php");
    exit();
}

if (isset($_POST['add'])) {
    $nazvanie = $_POST['nazvanie'];
    $id_kategoriya = $_POST['id_kategoriya'];
    $cena = $_POST['cena'];
    $foto = "img/" . basename($_FILES['foto']['name']);
    move_uploaded_file($_FILES['foto']['tmp_name'], $foto);

    $mysqli->query("INSERT INTO blyuda (id_kategoriya, nazvanie, foto, cena) VALUES ('$id_kategoriya', '$nazvanie', '$foto', '$cena')");
    header("Location: menedzher.php");
    exit();
}

if (isset($_POST['edit'])) {
    $id_blyudo = $_POST['id_blyudo'];
    $nazvanie = $_POST['nazvanie'];
    $id_kategoriya = $_POST['id_kategoriya'];
    $cena = $_POST['cena'];
    $mysqli->query("UPDATE blyuda SET nazvanie = '$nazvanie', id_kategoriya = '$id_kategoriya', cena = '$cena' WHERE id_blyudo = '$id_blyudo'");
    header("Location: menedzher.php");
    exit();
}

?>

<div class="container mt-4">
  <h3>Управление блюдами</h3>

  <form method="POST" enctype="multipart/form-data" class="row g-3 mb-4 mt-2">
    <div class="col-md-3">
      <input type="text" name="nazvanie" class="form-control" placeholder="Название блюда" required>
    </div>
    <div class="col-md-3">
      <select name="id_kategoriya" class="form-select" required>
        <?php
        $res_k = $mysqli->query("SELECT * FROM kategorii");
        while ($k = $res_k->fetch_assoc()):
        ?>
          <option value="<?php echo $k['id_kategoriya']; ?>"><?php echo $k['nazvanie_kat']; ?></option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-2">
      <input type="number" name="cena" class="form-control" placeholder="Цена" required>
    </div>
    <div class="col-md-2">
      <input type="file" name="foto" class="form-control" required>
    </div>
    <div class="col-md-2">
      <button type="submit" name="add" class="btn btn-success w-100">Добавить</button>
    </div>
  </form>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>ID</th>
        <th>Фото</th>
        <th>Название</th>
        <th>Категория</th>
        <th>Цена</th>
        <th>Действия</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $res = $mysqli->query("SELECT * FROM blyuda");
      while ($row = $res->fetch_assoc()):
      ?>
      <tr>
        <form method="POST">
          <td><?php echo $row['id_blyudo']; ?><input type="hidden" name="id_blyudo" value="<?php echo $row['id_blyudo']; ?>"></td>
          <td><img src="<?php echo $row['foto']; ?>" width="60"></td>
          <td><input type="text" name="nazvanie" class="form-control" value="<?php echo $row['nazvanie']; ?>"></td>
          <td>
            <select name="id_kategoriya" class="form-select">
              <?php
              $res_k2 = $mysqli->query("SELECT * FROM kategorii");
              while ($k2 = $res_k2->fetch_assoc()):
              ?>
                <option value="<?php echo $k2['id_kategoriya']; ?>" <?php if ($k2['id_kategoriya'] == $row['id_kategoriya']) echo 'selected'; ?>>
                  <?php echo $k2['nazvanie_kat']; ?>
                </option>
              <?php endwhile; ?>
            </select>
          </td>
          <td><input type="number" name="cena" class="form-control" value="<?php echo $row['cena']; ?>"></td>
          <td>
            <button type="submit" name="edit" class="btn btn-warning btn-sm">Сохранить</button>
            <a href="menedzher.php?del=<?php echo $row['id_blyudo']; ?>" class="btn btn-danger btn-sm">Удалить</a>
          </td>
        </form>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>


