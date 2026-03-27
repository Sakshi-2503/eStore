<?php include("includes/header.php"); ?>
<?php
include 'config/db.php';

$products = mysqli_query($conn, "SELECT * FROM products");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Products</title>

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

<div class="container mx-auto px-4 md:px-20 mt-10">

  <div class="bg-white p-6 rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-2xl md:text-3xl font-bold text-gray-800">All Products</h1>
      <a href="add.php" class="bg-yellow-300 hover:bg-yellow font-bold text-black px-4 py-2 rounded-md shadow">
        <i class="fas fa-plus mr-1"></i> Add Product
      </a>
    </div>

    <!-- Product Table -->
    <div class="overflow-x-auto max-h-[500px] border rounded">
      <table class="min-w-full text-sm text-center border-collapse">
        <thead class="bg-gray-100 sticky top-0 text-gray-700">
          <tr>
            <th class="px-4 py-2 border">ID</th>
            <th class="px-4 py-2 border">Name</th>
            <th class="px-4 py-2 border">Price</th>
            <th class="px-4 py-2 border">Ratings</th>
            <th class="px-4 py-2 border">Category</th>
            <th class="px-4 py-2 border">Image</th>
            <th class="px-4 py-2 border">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = mysqli_fetch_assoc($products)) { ?>
            <tr class="hover:bg-gray-50">
              <td class="px-4 py-2 border"><?= $row['id'] ?></td>
              <td class="px-4 py-2 border"><?= htmlspecialchars($row['product_name']) ?></td>
              <td class="px-4 py-2 border text-green-600 font-semibold">₹<?= number_format($row['price'], 2) ?></td>
              <td class="px-4 py-2 border"><?= $row['ratings'] ?>/5</td>
              <td class="px-4 py-2 border"><?= $row['category_id'] ?></td>
              <td class="px-4 py-2 border">
                <?php if (!empty($row['product_img'])) { ?>
                  <img src="products/uploads/<?= htmlspecialchars($row['product_img']) ?>" class="w-14 h-14 object-cover rounded mx-auto" alt="Product Image">
                <?php } else { echo "No image"; } ?>
              </td>
                  <td class="px-4 py-2 border">
                  <a href="edit.php?id=<?= $row['id'] ?>" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded inline-flex items-center gap-1">
                    <i class="fas fa-edit"></i> Edit
                  </a>

                  <a href="delete.php?id=<?= $row['id'] ?>" 
                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded inline-flex items-center gap-1 ml-2" 
                    onclick="return confirm('Are you sure you want to delete this product?')">
                    <i class="fas fa-trash-alt"></i> Delete
                  </a>
                </td>

            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

</body>
</html>
