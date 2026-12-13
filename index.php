<?php
session_start();
include 'temp/head.php';
include 'temp/bd.php';
session_start();
if(!empty($_SESSION['role'])){
    $role=($_SESSION['role']);
    if($role=='Клиент'){
        include 'temp/nav_client.php';
    }
    if($role=='Админ'){
        include 'temp/nav_manager.php';
    }
}else{
    include 'temp/nav.php';
}
?>
<div class="container mt-4">
  <h2 class="mb-4">Наше меню</h2>
  <div class="row">
    <?php
    $sql = "SELECT blyuda.*, kategorii.nazvanie_kat FROM blyuda JOIN kategorii ON blyuda.id_kategoriya = kategorii.id_kategoriya";
    $res = $mysqli->query($sql);
    while ($row = $res->fetch_assoc()):
    ?>
    <div class="col-md-4 mb-4">
      <div class="card">
        <img src="<?php echo $row['foto']; ?>" class="card-img-top" style="height: 220px; object-fit: cover;">
        <div class="card-body">
          <h5 class="card-title"><?php echo $row['nazvanie']; ?></h5>
          <p class="card-text">Категория: <?php echo $row['nazvanie_kat']; ?></p>
          <p class="card-text">Цена: <b><?php echo $row['cena']; ?> руб.</b></p>
          <?php if (isset($_SESSION['id_user']) && $_SESSION['role'] == 'Клиент'): ?>
            <a href="zakaz.php?id=<?php echo $row['id_blyudo']; ?>" class="btn btn-primary">Заказать</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
</div>