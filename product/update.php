<?php require_once("../layouts/header.php"); ?>
<?php require_once("../database/connection.php"); ?>
<?php 
  try {
    $name_error = [];
    $price_error = [];
    $description_error = [];
    $image_error = [];
    $category_error = [];
    $product_id = $_GET['id'];

    // Fetch existing product data
    $product_query = 'SELECT * FROM product WHERE id = ?';
    $product_stmt = $pdo->prepare($product_query);
    $product_stmt->execute([$product_id]);
    $existing_product = $product_stmt->fetch(PDO::FETCH_ASSOC);

    // Fetch all categories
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

      // Image is optional for update
      $has_new_image = $image['size'] > 0;

      if(!$name_error && !$price_error && !$description_error && !$image_error && !$category_error) {
        // Handle image upload if new image is provided
        if($has_new_image) {
          $tmp_name = $image['tmp_name'];
          $image_name = time() . "_" . basename($image['name']);
          $upload_dir = "../uploads/";
          $upload_path = $upload_dir . $image_name;

          if(move_uploaded_file($tmp_name, $upload_path)) {
            // Update with new image
            $query = 'UPDATE product SET name=?, price=?, description=?, image=?, category_id=? WHERE id=?';
            $data = $pdo->prepare($query);
            $data->execute([$product, $price, $description, $upload_path, $category_id, $product_id]);
            header("Location:./list.php");
          } else {
            $image_error[] = "Failed to upload image";
          }
        } else {
          // Update without changing image
          $query = 'UPDATE product SET name=?, price=?, description=?, category_id=? WHERE id=?';
          $data = $pdo->prepare($query);
          $data->execute([$product, $price, $description, $category_id, $product_id]);
          header("Location:./list.php");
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
                <img class="w-25" src="<?php echo htmlspecialchars($existing_product['image'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" alt="Product Image" id="output">
              </div>
              <input type="file" name="image" id="" accept="image/*" onchange="loadfile(event)" class="form-control">
              <?php if(!empty($image_error)): ?>
                <?php foreach ($image_error as $error): ?>
                  <p class="text-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>

            <div class="mb-4">
              <input type="text" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? $existing_product['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" class="form-control" placeholder="Enter product name">
              <?php if(!empty($name_error)): ?>
                <?php foreach ($name_error as $error): ?>
                  <p class="text-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
            
            <div class="mb-4">
              <input type="number" name="price" value="<?php echo htmlspecialchars($_POST['price'] ?? $existing_product['price'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" class="form-control" placeholder="Enter product price">
              <?php if(!empty($price_error)): ?>
                <?php foreach ($price_error as $error): ?>
                  <p class="text-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>

            <div class="mb-4">
              <textarea name="description" rows="10" cols="30" class="form-control" placeholder="Enter product description"><?php echo htmlspecialchars($_POST['description'] ?? $existing_product['description'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
              <?php if(!empty($description_error)): ?>
                <?php foreach ($description_error as $error): ?>
                  <p class="text-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>

            <div class="mb-4">
              <select name="category" class="form-control">
                <option value="">Choose Category</option>
                <?php foreach ($categories as $category): ?>
                  <?php
                    $selected = '';
                    if(isset($_POST['category'])) {
                      $selected = ($_POST['category'] == $category['id']) ? 'selected' : '';
                    } else {
                      $selected = ($existing_product['category_id'] == $category['id']) ? 'selected' : '';
                    }
                  ?>
                  <option value="<?php echo htmlspecialchars($category['id'], ENT_QUOTES, 'UTF-8'); ?>" <?php echo $selected; ?>><?php echo htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
              </select>
              <?php if(!empty($category_error)): ?>
                <?php foreach ($category_error as $error): ?>
                  <p class="text-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
            
            <div class="mb-4">
              <input type="submit" name="btn-create" id="" value="Update" class="form-control w-100 btn btn-primary rounded shadow-sm">
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once("../layouts/footer.php"); ?>