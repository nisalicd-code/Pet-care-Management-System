 <?php 
include '../db.php';

if (!isAdminLoggedIn()) {
    header("Location: admin_login.php");
    exit();
}

// Get all users with their pet counts
$users = $pdo->query("
    SELECT u.*, COUNT(p.pet_id) as pet_count 
    FROM users u 
    LEFT JOIN pets p ON u.user_id = p.user_id 
    GROUP BY u.user_id 
    ORDER BY u.created_at DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Users - PetCare Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-purple-600 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-cog text-2xl"></i>
                    <span class="text-xl font-bold">PetCare Admin</span>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="admin_dashboard.php" class="hover:bg-purple-700 px-3 py-2 rounded">Dashboard</a>
                    <a href="../logout.php" class="bg-red-500 hover:bg-red-600 px-3 py-2 rounded">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-lg min-h-screen">
            <div class="p-4">
                <nav class="space-y-2">
                    <a href="admin_dashboard.php" class="flex items-center space-x-2 hover:bg-gray-100 px-4 py-2 rounded-lg">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="add_doctor.php" class="flex items-center space-x-2 hover:bg-gray-100 px-4 py-2 rounded-lg">
                        <i class="fas fa-user-plus"></i>
                        <span>Add Doctor</span>
                    </a>
                    <a href="manage_doctors.php" class="flex items-center space-x-2 hover:bg-gray-100 px-4 py-2 rounded-lg">
                        <i class="fas fa-user-md"></i>
                        <span>Manage Doctors</span>
                    </a>
                    <a href="view_all_appointments.php" class="flex items-center space-x-2 hover:bg-gray-100 px-4 py-2 rounded-lg">
                        <i class="fas fa-calendar-alt"></i>
                        <span>All Appointments</span>
                    </a>
                    <a href="view_users.php" class="flex items-center space-x-2 bg-purple-100 text-purple-700 px-4 py-2 rounded-lg">
                        <i class="fas fa-users"></i>
                        <span>View Users</span>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold">Registered Users</h1>
                <div class="text-sm text-gray-600">
                    Total: <?php echo count($users); ?> users
                </div>
            </div>

            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b">
                    <h2 class="text-xl font-semibold">User Management</h2>
                </div>
                
                <?php if (count($users) > 0): ?>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pets</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Joined</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-10 w-10">
                                                    <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                                        <i class="fas fa-user text-blue-600"></i>
                                                    </div>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900"><?php echo $user['name']; ?></div>
                                                    <div class="text-sm text-gray-500"><?php echo $user['email']; ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <?php echo $user['phone'] ?: 'Not provided'; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                <?php echo $user['pet_count']; ?> pets
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <?php echo date('M j, Y', strtotime($user['created_at'])); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <a href="user_details.php?id=<?php echo $user['user_id']; ?>" 
                                               class="text-purple-600 hover:text-purple-900 mr-3">
                                                <i class="fas fa-eye"></i> View Details
                                            </a>
                                            <a href="delete_user.php?id=<?php echo $user['user_id']; ?>" 
                                               onclick="return confirm('Are you sure you want to delete <?php echo $user['name']; ?>? This will also delete all their pets and appointments.')"
                                               class="text-red-600 hover:text-red-900">
                                                <i class="fas fa-trash"></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8">
                        <i class="fas fa-users text-6xl text-gray-300 mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-600 mb-2">No Users Found</h3>
                        <p class="text-gray-500">No users have registered yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
