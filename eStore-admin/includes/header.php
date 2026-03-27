<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>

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
<body>

<header>
  <div class="fixed top-0 left-0 z-50 w-full shadow-lg header-bg text-white flex flex-wrap md:flex-nowrap items-center px-3 py-3 gap-y-2">
  
    <div class="text-white px-3 md:w-[23%] w-full flex items-center">
      <h1 class="text-3xl font-bold cursor-pointer">
        <a href="dashboard.php" class="cursor-pointer">eStore</a>
      </h1>
    </div>

    <div class="w-full md:w-[64%] flex items-center justify-center h-[2.5rem]"></div>


    <div class="flex items-center gap-4 text-sm">
  <span>Welcome, <strong>
    <?= isset($_SESSION['admin_name']) ? htmlspecialchars($_SESSION['admin_name']) : 'Admin' ?>
  </strong></span>
  <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">      
    <i class="fas fa-sign-out-alt"></i> Logout
  </a>
</div>
  </header>


<nav class="w-full nav-gradient text-white py-3 px-12 mt-14 flex gap-6 font-semibold shadow-sm">
  <a href="dashboard.php" class="relative hover:after:w-full after:transition-all after:duration-300 after:ease-in-out after:content-[''] after:absolute after:left-0 after:-bottom-1 after:h-[2px] after:bg-red-500 after:w-0">Home</a>
  <a href="product.php" class="relative hover:after:w-full after:transition-all after:duration-300 after:ease-in-out after:content-[''] after:absolute after:left-0 after:-bottom-1 after:h-[2px] after:bg-red-500 after:w-0">Products</a>
  <a href="add.php" class="relative hover:after:w-full after:transition-all after:duration-300 after:ease-in-out after:content-[''] after:absolute after:left-0 after:-bottom-1 after:h-[2px] after:bg-red-500 after:w-0">Add Product</a>
  <a href="categories.php" class="relative hover:after:w-full after:transition-all after:duration-300 after:ease-in-out after:content-[''] after:absolute after:left-0 after:-bottom-1 after:h-[2px] after:bg-red-500 after:w-0">Categories</a>
  <a href="orders.php" class="relative hover:after:w-full after:transition-all after:duration-300 after:ease-in-out after:content-[''] after:absolute after:left-0 after:-bottom-1 after:h-[2px] after:bg-red-500 after:w-0">Orders</a>
  <a href="users.php" class="relative hover:after:w-full after:transition-all after:duration-300 after:ease-in-out after:content-[''] after:absolute after:left-0 after:-bottom-1 after:h-[2px] after:bg-red-500 after:w-0">Users</a>
</nav>
