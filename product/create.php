<?php require_once("../layouts/header.php"); ?>
<?php require_once("../database/connection.php"); ?>
<?php 
  try {
    $name_error = [];
    $price_error = [];
    $description_error = [];
    $image_error = [];
    $category_error = [];

    $sql_query = 'SELECT id , name FROM category';
    $data = $pdo->prepare($sql_query);
    $data->execute();
    $categories = $data->fetchAll(PDO::FETCH_ASSOC);

    if(isset($_POST['btn-create'])) {
      $product = $_POST['name'];
      $price = $_POST['price'];
      $description = $_POST['description'];
      $category_id = $_POST['category'];
      $image = $_FILES['image'];

      if(empty($product)) {
        $name_error[] = "Name is required.";
      }

      if(empty($price)) {
        $price_error[] = "Price is required.";
      }

      if(empty($description)) {
        $description_error[] = "Description is required.";
      }

      if(empty($category_id)) {
        $category_error[] = "Please choose a category";
      }

      if($image['size'] <= 0) {
        $image_error[] = "Please upload an image.";
      }

      if(!$name_error && !$price_error && !$description_error && !$image_error && !$category_error) {
        // image 
        $tmp_name = $image['tmp_name'];
        $image_name = time() . "_" . basename($image['name']);
        $upload_dir = "../uploads/";
        $upload_path = $upload_dir . $image_name;

        if(move_uploaded_file($tmp_name, $upload_path)) {
          $query = 'INSERT INTO product (name, price, description, image, category_id) VALUES (?, ?, ?, ?, ?)';
          $data = $pdo->prepare($query);
          $data->execute([$product, $price, $description, $upload_path, $category_id]);
          header("Location:./list.php");
        } else {
          $image_error[] = "Failed to upload image";
        }

       
      }
    }

   
    //print_r($categories);

  } catch(PDOException $e) {
    echo "Sql Error" . $e;
  }
  
?>

<div class="container">
  <div class="row">
    <div class="col-8 offset-2">
      <div class="card">
        <div class="card-body">
          <form action="" method="post" enctype="multipart/form-data">
            <div class="mb-4">
              <div class="d-flex justify-content-center mb-3">
                <img class="w-25" src="" alt="" id="output">
              </div>
              <input type="file" name="image" id="" accept="image/*" onchange="loadfile(event)" class="form-control">
              <?php if(!empty($image_error)): ?>
                <?php foreach ($image_error as $error): ?>
                  <p class="text-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>

            <div class="mb-4">
              <input type="text" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" class="form-control" placeholder="Enter product name">
              <?php if(!empty($name_error)): ?>
                <?php foreach ($name_error as $error): ?>
                  <p class="text-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
            
            <div class="mb-4">
              <input type="number" name="price" value="<?php echo htmlspecialchars($_POST['price'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" class="form-control" placeholder="Enter product price">
              <?php if(!empty($price_error)): ?>
                <?php foreach ($price_error as $error): ?>
                  <p class="text-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>

            <div class="mb-4">
              <textarea name="description" rows="10" cols="30" class="form-control" placeholder="Enter product description"><?php echo htmlspecialchars($_POST['description'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
              <?php if(!empty($description_error)): ?>
                <?php foreach ($description_error as $error): ?>
                  <p class="text-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>

            <div class="mb-4">
              <select name="category" value="<?php echo htmlspecialchars($_POST['category'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" class="form-control">
                <option value="">Choose Category</option>
                <?php foreach ($categories as $category): ?>
                  <option value="<?php echo htmlspecialchars($category['id'], ENT_QUOTES, 'UTF-8'); ?>" <?php echo (isset($_POST['category']) && $_POST['category'] == $category['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
              </select>
              <?php if(!empty($category_error)): ?>
                <?php foreach ($category_error as $error): ?>
                  <p class="text-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
            
            <div class="mb-4">
              <input type="submit" name="btn-create" id="" value="Create" class="form-control w-100 btn btn-primary rounded shadow-sm">
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once("../layouts/footer.php"); ?>