<?php require_once("../layouts/header.php"); ?>
<?php require_once("../database/connection.php"); ?>
<?php 
  $product_query = 'SELECT product.* , category.name as category_name FROM product LEFT JOIN category ON product.category_id = category.id ORDER BY created_at DESC';
  $product_data = $pdo->prepare($product_query);
  $product_data->execute();
  $products = $product_data->fetchAll(PDO::FETCH_ASSOC);

  //echo "<pre>";
  //print_r($products);
  
?>

<div class="container">
  <div class="row">
    <?php foreach ($products as $product): ?>
      <div class="col-10 offset-1">
        <div class="card mb-3">
          <div class="card-body">
            <div class="row">
            
              <div class="col-3">
                <img src="../uploads/<?php echo htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8') ?>" class="w-100" alt="">
              </div>
              <div class="col">
                <h3><?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                <hr>
                <p><?php echo htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8'); ?></p>
                <h5><?php echo htmlspecialchars($product['price'], ENT_QUOTES, 'UTF-8'); ?></h5>
                <p class="">Category: <?php echo htmlspecialchars($product['category_name'], ENT_QUOTES, 'UTF-8'); ?></p>
                <hr>
                <p class="">Created Date: <span class="text-mute"><?php echo htmlspecialchars($product['created_at'], ENT_QUOTES, 'UTF-8'); ?></span></p>
                
                <div class="mt-3">
                  <a href="./details.php?id=<?php echo htmlspecialchars($product['id']); ?>" class="btn btn-sm rounded btn-secondary shadow-sm">Details</a>
                  <a href="./delete.php?id=<?php echo htmlspecialchars($product['id']); ?>" class="btn btn-sm rounded btn-danger shadow-sm">Delete</a>
                  <a href="./update.php?id=<?php echo htmlspecialchars($product['id']); ?>" class="btn btn-sm rounded btn-primary shadow-sm">Update</a>
                </div>
              </div>
            
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php require_once("../layouts/footer.php"); ?>