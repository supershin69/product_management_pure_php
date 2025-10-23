<?php require_once("../layouts/header.php"); ?>
<?php require_once("../database/connection.php"); ?>

<?php 
  $err = [];
  $req_query = "SELECT id , name FROM category ORDER BY created_at DESC";
  $req_data = $pdo->prepare($req_query);
  $req_data->execute();
  $show_data = $req_data->fetchAll(PDO::FETCH_ASSOC);
 /*  echo "<pre>";
  print_r($show_data); */

  if(isset($_POST['btn-create'])) {
    $category = $_POST['category'];
    if(empty($category)) {
      $err[] = "Input must not be empty";
    }
    if(empty($err)) {
      try{
        $sql_query = 'INSERT INTO category (name) VALUES (?)';
        $data = $pdo->prepare($sql_query);
        $data->execute([$category]);
        header("Location:./create.php");
      } catch(PDOException $e) {
        echo "<p class='text-danger text-center mt-3'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
      }
    }
  }

?>

<div class="container">
  <div class="row">
    <div class="col-4">
      <div class="card d-flex flex-column items-center justify-content-center">
        <div class="card-title mx-auto my-2">Category Create Form</div>
        <div class="card-body">
          <form action="" class="text-center" method="post" enctype="multipart/form-data">
            <input type="text" name="category" class="form-control my-3" placeholder="Enter category">
            <?php if(!empty($err)): ?>
              <?php foreach ($err as $error): ?>
                <p class="text-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>
              <?php endforeach; ?>
            <?php endif; ?>
            <input type="submit" name="btn-create" value="Create" class="btn btn-primary rounded shadow-sm w-100">
          </form>
        </div>
      </div>
    </div>

    <div class="col">
      <?php foreach ($show_data as $item): ?>
        <div class="card mb-3">
          <div class="card-body">
            <div class="row">
              <div class="col-9 ms-4"><?php echo htmlspecialchars($item['name'], ENT_QUOTES, "UTF-8"); ?></div>
              <div class="col">
                <a href="./update.php?id=<?php echo htmlspecialchars($item['id'], ENT_QUOTES, 'UTF-8'); ?>" class="text-decoration-none">
                  <button class="btn btn-sm btn-secondary rounded shadow-sm">Update</button>
                </a>
                <a href="./delete.php?id=<?php echo htmlspecialchars($item['id'], ENT_QUOTES, 'UTF-8'); ?>" class="text-decoration-none">
                  <button class="btn btn-sm btn-danger rounded shadow-sm">Delete</button>
                </a>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<?php  require_once("../layouts/footer.php"); ?>