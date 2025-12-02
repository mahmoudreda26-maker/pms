<?php 
require_once "../core/functions.php";
require_once "../inc/header.php";


$products = readData("../data/products.json");

$product = null;

foreach ($products as $p) {
    if ($p["id"] == $id) {
        $product = $p;
        break;
    }
}

if (!$product) {
    setMessage("danger", "Product not found.");
    header("Location: index.php");
    exit;
}
?>

<div class="container mt-5">
    <link href="../css/styles.css" rel="stylesheet" />
    <h2>Edit Product</h2>

    <?php showMessage(); ?>

    <form action="../actions/update_product.php" method="POST">

       

        <div class="mb-3">
            <label>Name:</label>
            <input type="text" name="name" class="form-control" value="<?= $product['name'] ?>" required>
        </div>

        <div class="mb-3">
            <label>Price:</label>
            <input type="number" name="price" class="form-control" value="<?= $product['price'] ?>" required>
        </div>

        <div class="mb-3">
            <label>Quantity:</label>
            <input type="number" name="quantity" class="form-control" value="<?= $product['quantity'] ?>" required>
        </div>

        <div class="mb-3">
            <label>Description:</label>
            <textarea name="description" class="form-control"><?= $product['description'] ?></textarea>
        </div>

         <div class="mb-3">
            <label>Upload Image:</label>
          <input type="file" name="image" class="form-control" required>
         </div>


        <button class="btn btn-success">Update Product</button>

    </form>
</div>

<?php require_once "../inc/footer.php"; ?>
