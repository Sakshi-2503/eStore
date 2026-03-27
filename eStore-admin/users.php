<?php
include './config/db.php';

$sql = "SELECT id, firstName, lastName, email FROM users ORDER BY id ASC";
$result = mysqli_query($conn, $sql);
?>

<?php include("includes/header.php"); ?>

<div class="max-w-6xl mx-auto px-6 py-10">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">User Management</h1>

    <div class="bg-white shadow-md rounded-lg border border-gray-200 overflow-x-auto">
        <div style="max-height: 700px; overflow-y: auto;">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-gray-100 text-gray-700 text-base font-semibold sticky top-0 z-10">
                    <tr>
                        <th class="px-6 py-3">ID</th>
                        <th class="px-6 py-3">First Name</th>
                        <th class="px-6 py-3">Last Name</th>
                        <th class="px-6 py-3">Email</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-gray-800">
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium"><?php echo $row['id']; ?></td>
                                <td class="px-6 py-4"><?php echo htmlspecialchars($row['firstName']); ?></td>
                                <td class="px-6 py-4"><?php echo htmlspecialchars($row['lastName']); ?></td>
                                <td class="px-6 py-4"><?php echo htmlspecialchars($row['email']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center px-6 py-6 text-gray-500">No users found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
