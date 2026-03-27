<?php include("includes/header.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Font Awesome -->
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


<!-- Main Content -->
<main class="max-w-6xl mx-auto mt-10 px-4">

  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">

    <!-- Card: Manage Products -->
    <a href="product.php" class="bg-white rounded-lg shadow hover:shadow-xl transition p-6 text-center group">
      <div class="text-4xl text-indigo-600 group-hover:text-indigo-800">📦</div>
      <h3 class="mt-4 font-bold text-lg text-gray-700">Manage Products</h3>
      <p class="text-sm text-gray-500">Add, edit, or delete products</p>
    </a>

    <!-- Card: Manage Categories -->
    <a href="categories.php" class="bg-white rounded-lg shadow hover:shadow-xl transition p-6 text-center group">
      <div class="text-4xl text-green-600 group-hover:text-green-800">🗂️</div>
      <h3 class="mt-4 font-bold text-lg text-gray-700">Manage Categories</h3>
      <p class="text-sm text-gray-500">Organize your products</p>
    </a>

    <!-- Card: View Orders -->
    <a href="orders.php" class="bg-white rounded-lg shadow hover:shadow-xl transition p-6 text-center group">
      <div class="text-4xl text-blue-600 group-hover:text-blue-800">📑</div>
      <h3 class="mt-4 font-bold text-lg text-gray-700">View Orders</h3>
      <p class="text-sm text-gray-500">Track all customer orders</p>
    </a>

    <!-- Card: User Management -->
    <a href="users.php" class="bg-white rounded-lg shadow hover:shadow-xl transition p-6 text-center group">
      <div class="text-4xl text-yellow-600 group-hover:text-yellow-800">👥</div>
      <h3 class="mt-4 font-bold text-lg text-gray-700">User Management</h3>
      <p class="text-sm text-gray-500">Manage registered users</p>
    </a>

  </div>
</main>

</body>
</html>
