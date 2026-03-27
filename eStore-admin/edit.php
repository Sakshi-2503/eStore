<?php include("includes/header.php"); ?>
<?php
include './config/db.php';  

if (!isset($_GET['id'])) {
  die("Product ID not provided.");
}

$id = intval($_GET['id']); 
$result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");

if (!$result || mysqli_num_rows($result) == 0) {
  die("Product not found.");
}

$product = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  $desc = mysqli_real_escape_string($conn, $_POST['desc']);
  $price = floatval($_POST['price']);
  $ratings = intval($_POST['ratings']);
  $category = intval($_POST['category']);
  $keywords = mysqli_real_escape_string($conn, $_POST['keywords']);

  if (!empty($_FILES['image']['name'])) {
    $img = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "./uploads/" . $img);
    mysqli_query($conn, "UPDATE products SET product_img='$img' WHERE id=$id");
  }

  mysqli_query($conn, "UPDATE products SET 
    product_name='$name', 
    product_description='$desc',
    price=$price,
    ratings=$ratings,
    category_id=$category,
    keywords='$keywords'
    WHERE id=$id");

  header("Location: product.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Edit Product</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    .header-bg {
      background-color: #0e1523;
    }
    .nav-gradient {
      background: linear-gradient(to bottom, #1b2434, #0e1523);
    }
  </style>
</head>

<body class="bg-gray-100">


<div class="container mx-auto px-4 md:px-20 mt-5 ">
  <div class="bg-white p-5 rounded-2xl shadow-xl w-full max-w-4xl mx-auto">
    <h2 class="text-2xl font-bold mb-6 text-center">Edit Product</h2>
    <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="block mb-1 font-medium">Name</label>
        <input name="name" value="<?= htmlspecialchars($product['product_name']) ?>" required class="w-full border px-3 py-2 rounded">
      </div>

      <div>
        <label class="block mb-1 font-medium">Price</label>
        <input type="number" name="price" value="<?= $product['price'] ?>" required class="w-full border px-3 py-2 rounded">
      </div>

      <div class="md:col-span-2">
        <label class="block mb-1 font-medium">Description</label>
        <textarea name="desc" class="w-full border px-3 py-2 rounded"><?= htmlspecialchars($product['product_description']) ?></textarea>
      </div>

      <div>
        <label class="block mb-1 font-medium">Ratings</label>
        <input type="number" name="ratings" value="<?= $product['ratings'] ?>" max="5" min="1" required class="w-full border px-3 py-2 rounded">
      </div>

      <div>
        <label class="block mb-1 font-medium">Category ID</label>
        <input name="category" value="<?= $product['category_id'] ?>" class="w-full border px-3 py-2 rounded">
      </div>

      <div class="md:col-span-2">
        <label class="block mb-1 font-medium">Keywords</label>
        <input name="keywords" value="<?= htmlspecialchars($product['keywords']) ?>" class="w-full border px-3 py-2 rounded">
      </div>

      <div class="md:col-span-2">
        <label class="block mb-1 font-medium">Image</label>
        <input type="file" name="image" class="w-full">
        <?php if ($product['product_img']) { ?>
          <img src="./uploads/<?= htmlspecialchars($product['product_img']) ?>" class="w-20 h-20 object-cover mt-2 rounded">
        <?php } ?>
      </div>

      <div class="md:col-span-2  text-center">
        <button type="submit"class="bg-yellow-300 hover:bg-yellow font-bold text-black px-4 py-2 rounded-md shadow">Update Product</button>
      </div>
    </form>
  </div>
</div>

</body>
</html>
