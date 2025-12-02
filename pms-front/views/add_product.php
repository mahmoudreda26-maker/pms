<?php 
require_once "../core/functions.php";
require_once "../inc/header.php";
?>
    <link href="../css/styles.css" rel="stylesheet" />

<div class="container mt-5">
    <h2>Add New Product</h2>

    <?php showMessage(); ?>

    <form action="../actions/add_product.php" method="POST">
        
        <div class="mb-3">
            <label>Name:</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Price:</label>
            <input type="number" name="price" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Quantity:</label>
            <input type="number" name="quantity" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Description:</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Image URL:</label>
            <input type="text" name="image" class="form-control">
        </div>

        <button class="btn btn-primary">Add Product</button>
    </form>
</div>

<?php require_once "../inc/footer.php"; ?>
