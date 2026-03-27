<?php
session_start();

$alertMessage = '';
$alertType = 1; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require './config/db.php';

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $alertMessage = 'Please fill all fields.';
    } else {

      $sql = "SELECT * FROM admin WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $admin = $result->fetch_assoc();

            if (password_verify($password, $admin['password'])) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['first_name'];
                $_SESSION['admin_lastname'] = $admin['last_name'];
                $alertType = 0;
                $alertMessage = 'Login successful. Redirecting...';
                header("refresh:2;url=dashboard.php");
            } else {
                $alertMessage = 'Invalid password.';
            }
        } else {
            $alertMessage = 'Admin not found.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="h-screen bg-gray-100 flex flex-col">

<header class="header-bg text-white p-4 flex justify-between items-center bg-[#0e1523]">
  <h1 class="text-2xl font-bold"><a href="dashboard.php">eStore</a></h1>

  <div class="flex items-center gap-4 text-sm">
    <?php if (isset($_SESSION['admin_id'])): ?>
      <span>Welcome, <strong><?= htmlspecialchars($_SESSION['admin_name'] . ' ' . $_SESSION['admin_lastname']) ?></strong></span>
      <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
        <i class="fas fa-sign-out-alt"></i> Logout
      </a>
    <?php else: ?>
      <a href="register.php" class="bg-indigo-600 hover:bg-blue-700 text-white px-3 py-1 rounded">
        <i class="fas fa-sign-in-alt"></i> Register
      </a>
    <?php endif; ?>
  </div>
</header>

<div class="flex justify-center items-start px-6 pt-20 flex-grow">
  <div class="w-full max-w-xl bg-white rounded-xl shadow-md p-8 border border-gray-100">
    <div class="text-center mb-6">
      <h2 class="text-3xl font-semibold text-gray-800">Admin Login</h2>
    </div>

    <form method="POST" class="space-y-6">

    <div>
        <label for="email" class="block text-sm font-medium text-gray-700">Email *</label>
        <input
          id="email"
          name="email"
          type="email"
          required
          autocomplete="off"
          class="mt-1 block w-full rounded-md border px-3 py-2 text-sm"
        />
      </div>

      <div>
        <label for="password" class="block text-sm font-medium text-gray-700">Password *</label>
        <input
          id="password"
          name="password"
          type="password"
          required
          class="mt-1 block w-full rounded-md border px-3 py-2 text-sm"
        />
      </div>

      <div class="text-center pt-4">
        <button
          type="submit"
          class="bg-blue-600 hover:bg-blue-700 text-white text-md px-8 py-2 rounded-md"
        >
          Sign In
        </button>
      </div>

      <?php if ($alertMessage !== ''): ?>
      <div class="px-4 py-3 rounded text-sm text-center mt-4 <?= $alertType === 0 ? 'bg-green-100 border border-green-400 text-green-700' : 'bg-red-100 border border-red-400 text-red-700' ?>">
        <?= htmlspecialchars($alertMessage) ?>
      </div>
      <?php endif; ?>
    </form>
  </div>
</div>

</body>
</html>
