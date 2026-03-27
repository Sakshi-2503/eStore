<?php
session_start();

$alertMessage = '';
$alertType = 1; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require './config/db.php';

    $firstName = trim($_POST['first_name']);
    $lastName = trim($_POST['last_name']);
    $address = trim($_POST['address']);
    $city = trim($_POST['city']);
    $state = trim($_POST['state']);
    $zipcode = trim($_POST['zipcode']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (
        empty($firstName) || empty($lastName) || empty($address) ||
        empty($city) || empty($state) || empty($zipcode) ||
        empty($email) || empty($password)
    ) {
        $alertMessage = 'Please fill all fields.';
    } else {

        $checkSql = "SELECT id FROM admin WHERE email = ?";
        $stmt = $conn->prepare($checkSql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $checkResult = $stmt->get_result();

        if ($checkResult->num_rows > 0) {
            $alertMessage = 'Email is already registered.';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

            $insertSql = "INSERT INTO admin (first_name, last_name, address, city, state, zipcode, email, password, created_at)
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
            $stmt = $conn->prepare($insertSql);
            $stmt->bind_param("ssssssss", $firstName, $lastName, $address, $city, $state, $zipcode, $email, $hashedPassword);

            if ($stmt->execute()) {
                $alertType = 0;
                $alertMessage = 'Registration successful. Redirecting to login...';
                header("refresh:2;url=login.php");
            } else {
                $alertMessage = 'Error: Could not register. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Registration</title>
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
      <a href="login.php" class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1 rounded">
        <i class="fas fa-sign-in-alt"></i> Login
      </a>
    <?php endif; ?>
  </div>
</header>

<div class="flex justify-center items-start px-4 pt-6 flex-grow">
  <div class="w-full max-w-xl bg-white rounded-xl shadow-md p-6 border border-gray-100">
    <div class="text-center mb-6">
      <h2 class="text-3xl font-semibold text-gray-800">Admin Registration</h2>
    </div>

    <form method="POST" class="space-y-6">
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label for="first_name" class="block text-sm font-medium text-gray-700">First Name *</label>
          <input id="first_name" name="first_name" type="text" required class="mt-1 block w-full rounded-md border px-3 py-2 text-sm" />
        </div>
        <div>
          <label for="last_name" class="block text-sm font-medium text-gray-700">Last Name *</label>
          <input id="last_name" name="last_name" type="text" required class="mt-1 block w-full rounded-md border px-3 py-2 text-sm" />
        </div>
      </div>

      <div>
        <label for="address" class="block text-sm font-medium text-gray-700">Address *</label>
        <input id="address" name="address" type="text" required class="mt-1 block w-full rounded-md border px-3 py-2 text-sm" />
      </div>

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label for="city" class="block text-sm font-medium text-gray-700">City *</label>
          <input id="city" name="city" type="text" required class="mt-1 block w-full rounded-md border px-3 py-2 text-sm" />
        </div>
        <div>
          <label for="state" class="block text-sm font-medium text-gray-700">State *</label>
          <input id="state" name="state" type="text" required class="mt-1 block w-full rounded-md border px-3 py-2 text-sm" />
        </div>
      </div>

      <div>
        <label for="zipcode" class="block text-sm font-medium text-gray-700">Zipcode *</label>
        <input id="zipcode" name="zipcode" type="text" required class="mt-1 block w-full rounded-md border px-3 py-2 text-sm" />
      </div>

      <div>
        <label for="email" class="block text-sm font-medium text-gray-700">Email *</label>
        <input id="email" name="email" type="email" required class="mt-1 block w-full rounded-md border px-3 py-2 text-sm" />
      </div>

      <div>
        <label for="password" class="block text-sm font-medium text-gray-700">Password *</label>
        <input id="password" name="password" type="password" required class="mt-1 block w-full rounded-md border px-3 py-2 text-sm" />
      </div>

      <div class="text-center pt-4">
        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white text-md px-8 py-2 rounded-md">
          Register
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
