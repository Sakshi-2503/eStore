<?php include("includes/header.php"); ?>
<?php
include './config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $parent_id = $_POST['parent_category_id'] !== '' ? (int)$_POST['parent_category_id'] : 'NULL';

    $sql = "INSERT INTO categories (category, parent_category_id) VALUES ('$category', $parent_id)";
    mysqli_query($conn, $sql);
    header("Location: categories.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM categories WHERE id = $id");
    header("Location: categories.php");
    exit;
}

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY parent_category_id ASC");
$categoryList = [];
while ($row = mysqli_fetch_assoc($categories)) {
    $categoryList[] = $row;
}

function getCategoryNameById($id, $allCategories) {
    foreach ($allCategories as $cat) {
        if ($cat['id'] == $id) return $cat['category'];
    }
    return '—';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Products</title>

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

<div class="max-w-7xl mx-auto px-6 py-9 grid grid-cols-1 md:grid-cols-2 gap-8">
    <div class="bg-white rounded-lg shadow p-8">
        <h2 class="text-xl font-bold mb-4">Add New Category</h2>
        <form method="POST">
            <div class="mb-4">
                <label class="block mb-1 font-semibold">Category Name</label>
                <input type="text" name="category" required class="w-full border px-3 py-2 rounded">
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-semibold">Parent Category (optional)</label>
                <select name="parent_category_id" class="w-full border px-3 py-2 rounded">
                    <option value="">-- None --</option>
                    <?php foreach ($categoryList as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['category']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" name="add_category" class="bg-yellow-300 hover:bg-yellow font-bold text-black px-4 py-2 rounded-md shadow">Add Category
            </button>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow p-6 overflow-auto">
        <h2 class="text-xl font-bold mb-4">All Categories</h2>
        <table class="w-full table-auto border-collapse">
            <thead class="bg-gray-800 text-white">
                <tr>
                    <th class="py-2 px-4 text-left">ID</th>
                    <th class="py-2 px-4 text-left">Category</th>
                    <th class="py-2 px-4 text-left">Parent</th>
                    <th class="py-2 px-4 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categoryList as $cat): ?>
                <tr class="border-b hover:bg-gray-50">
                    <td class="py-2 px-4"><?= $cat['id'] ?></td>
                    <td class="py-2 px-4"><?= htmlspecialchars($cat['category']) ?></td>
                    <td class="py-2 px-4"><?= $cat['parent_category_id'] ? getCategoryNameById($cat['parent_category_id'], $categoryList) : '—' ?></td>
                    <td class="py-2 px-4">
                        <a href="?delete=<?= $cat['id'] ?>"
                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded inline-flex items-center gap-1 ml-2"  
                        onclick="return confirm('Delete this category?')">
                            <i class="fas fa-trash-alt"></i> Delete
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
