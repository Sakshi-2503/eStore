<?php
include("includes/header.php");
include './config/db.php';

if (!$conn) {
    die("Database connection failed.");
}

$sql = "SELECT * FROM orders";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Orders</title>

  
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
<body class="bg-gray-50 text-gray-800">

<div class="max-w-7xl mx-auto px-6 py-10">
  <h1 class="text-3xl font-bold mb-6 text-gray-800">All Client Orders</h1>

  <div class="overflow-x-auto shadow-lg rounded-lg border border-gray-200 bg-white">
    <table class="min-w-full text-sm text-left">
      <thead class="bg-gray-100 text-gray-700 text-base font-semibold">
        <tr>
          <th class="px-4 py-3">ID</th>
          <th class="px-4 py-3">User Name</th>
          <th class="px-4 py-3">Address</th>
          <th class="px-4 py-3">City</th>
          <th class="px-4 py-3">State</th>
          <th class="px-4 py-3">PIN</th>
          <th class="px-4 py-3">Total (₹)</th>
          <th class="px-4 py-3">User ID</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-200">
        <?php $count = 1; ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr class="hover:bg-gray-50 transition">
          <td class="px-4 py-3 font-medium"><?= $count++ ?></td>
          <td class="px-4 py-3"><?= htmlspecialchars($row['userName']) ?></td>
          <td class="px-4 py-3"><?= htmlspecialchars($row['address']) ?></td>
          <td class="px-4 py-3"><?= htmlspecialchars($row['city']) ?></td>
          <td class="px-4 py-3"><?= htmlspecialchars($row['state']) ?></td>
          <td class="px-4 py-3"><?= htmlspecialchars($row['pin']) ?></td>
          <td class="px-4 py-3">₹<?= number_format($row['total'], 2) ?></td>
          <td class="px-4 py-3"><?= htmlspecialchars($row['userId']) ?></td>
        </tr>
        <?php endwhile; ?>
        <?php if (mysqli_num_rows($result) === 0): ?>
        <tr>
          <td colspan="8" class="text-center py-6 text-gray-500">No orders found.</td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
