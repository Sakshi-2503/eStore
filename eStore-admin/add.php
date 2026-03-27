<?php include("includes/header.php"); ?>
<?php
include 'config/db.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'];
  $desc = $_POST['desc'];
  $price = $_POST['price'];
  $ratings = $_POST['ratings'];
  $category = $_POST['category'];
  $keywords = $_POST['keywords'];

  $img = $_FILES['image']['name'];
  $tmp = $_FILES['image']['tmp_name'];

  $uploadDir = __DIR__ . "/uploads/";
  if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true); 
  }

  $uploadPath = $uploadDir . basename($img);
  if (move_uploaded_file($tmp, $uploadPath)) {

  $stmt = $conn->prepare("INSERT INTO products (product_name, product_description, price, ratings, category_id, product_img, keywords)
                            VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdisis", $name, $desc, $price, $ratings, $category, $img, $keywords);

    if ($stmt->execute()) {
      header("Location: ../product.php");
      exit();
    } else {
      echo "Error: " . $stmt->error;
    }

    $stmt->close();
  } else {
    echo "Image upload failed.";
  }

  $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Add Product</title>
  <script src="https://cdn.tailwindcss.com"></script>


  <script src="https://cdn.tailwindcss.com"></script>

  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    .header-bg {
      background-color: #0e1523;
    }

    .nav-gradient {
      background: linear-gradient(to bottom, #1b2434, #0e1523);
    }

    .cart-bg {
      background-color: #2d3748;
    }
  </style>
</head>
<body class="bg-gray-100">


    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-xl max-w-7xl mx-auto p-5 bg-white mt-10 shadow-md rounded-lg">

    <h2 class="text-2xl font-bold mb-10 text-center text-gray-800">Add New Product</h2>
    <form method="POST" enctype="multipart/form-data" class="space-y-4">

    <div class="flex flex-wrap md:flex-nowrap gap-4">
        <div class="w-full md:w-1/2">
          <label class="block text-gray-700 font-medium">Product Name</label>
          <input name="name" type="text" class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2" required>
        </div>
        <div class="w-full md:w-1/2">
          <label class="block text-gray-700 font-medium">Price</label>
          <input name="price" type="number" step="0.01" class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2" required>
        </div>
      </div>

      <div>
        <label class="block text-gray-700 font-medium">Description</label>
        <textarea name="desc" class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2"></textarea>
      </div>

      <div class="flex flex-wrap md:flex-nowrap gap-4">
        <div class="w-full md:w-1/2">
          <label class="block text-gray-700 font-medium">Ratings (0–5, e.g. 4.5)</label>
          <input name="ratings" type="number" step="0.1" min="0" max="5" class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2" required>
        </div>
        <div class="w-full md:w-1/2">
          <label class="block text-gray-700 font-medium">Category ID</label>
          <input name="category" type="number" class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2">
        </div>
      </div>

      <div class="flex flex-wrap md:flex-nowrap gap-4">
        <div class="w-full md:w-1/2">
          <label class="block text-gray-700 font-medium">Keywords</label>
          <input name="keywords" type="text" class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2">
        </div>
        <div class="w-full md:w-1/2">
          <label class="block text-gray-700 font-medium">Product Image</label>
          <input name="image" type="file" class="w-full p-3 border rounded-lg bg-gray-50" required>
        </div>
      </div>

      <div class="text-center">
        <button type="submit" class="bg-yellow-300 hover:bg-yellow font-bold text-black px-4 py-2 rounded-md shadow">
          Add Product
        </button>
      </div>
    </form>
  </div>
</body>
</html>
