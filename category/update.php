<?php require_once("../layouts/header.php"); ?>
<?php require_once("../database/connection.php"); ?>

<?php 
  $id = $_GET['id'];
  $req_query = 'SELECT id , name FROM category WHERE id=?';
  $res_item = $pdo->prepare($req_query);
  $res_item->execute([$id]);
  $item_name = $res_item->fetch(PDO::FETCH_ASSOC);

  if(isset($_POST['btn-create'])) {
    $category = $_POST['category'];
    if(empty($category)) {
      $err[] = "Input must not be empty";
    }
    if(empty($err)) {
      try{
        $sql_query = 'UPDATE category SET name=? WHERE id=?';
        $data = $pdo->prepare($sql_query);
        $data->execute([$category, $id]);
        header("Location:./create.php");
      } catch(PDOException $e) {
        echo "<p class='text-danger text-center mt-3'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
      }
    }
  }
?>

<div class="container">
  <div class="row">
    <div class="col-4 mx-auto my-auto">
      <div class="card d-flex flex-column items-center justify-content-center">
        <div class="card-title mx-auto my-2">Category Create Form</div>
        <div class="card-body">
          <form action="" class="text-center" method="post" enctype="multipart/form-data">
            <input type="text" name="category" class="form-control my-3" value="<?php echo $_POST['category'] ?? htmlspecialchars($item_name['name'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="Enter category">
            <?php if(!empty($err)): ?>
              <?php foreach ($err as $error): ?>
                <p class="text-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>
              <?php endforeach; ?>
            <?php endif; ?>
            <input type="submit" name="btn-create" value="Update" class="btn btn-primary rounded shadow-sm w-100">
          </form>
        </div>
      </div>
    </div>
</div>
<?php require_once("../layouts/footer.php"); ?>