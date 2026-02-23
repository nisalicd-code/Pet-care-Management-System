 <?php 
include '../db.php';

if (!isAdminLoggedIn()) {
    header("Location: admin_login.php");
    exit();
}

// Get statistics
$users_count = $pdo->query("SELECT COUNT(*) as count FROM users")->fetch()['count'];
$doctors_count = $pdo->query("SELECT COUNT(*) as count FROM doctors")->fetch()['count'];
$pets_count = $pdo->query("SELECT COUNT(*) as count FROM pets")->fetch()['count'];
$appointments_count = $pdo->query("SELECT COUNT(*) as count FROM appointments")->fetch()['count'];

// Get recent appointments
$recent_appointments = $pdo->query("
    SELECT a.*, p.pet_name, u.name as owner_name, d.name as doctor_name 
    FROM appointments a 
    JOIN pets p ON a.pet_id = p.pet_id 
    JOIN users u ON p.user_id = u.user_id 
    JOIN doctors d ON a.doctor_id = d.doctor_id 
    ORDER BY a.created_at DESC 
    LIMIT 5
")->fetchAll();

// Get recent users
$recent_users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - PetCare</title>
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
                    <span>Welcome, <?php echo $_SESSION['admin_username']; ?></span>
                    <a href="../logout.php" class="bg-red-500 hover:bg-red-600 px-3 py-2 rounded">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar and Main Content -->
    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-lg min-h-screen">
            <div class="p-4">
                <nav class="space-y-2">
                    <a href="admin_dashboard.php" class="flex items-center space-x-2 bg-purple-100 text-purple-700 px-4 py-2 rounded-lg">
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
                    <a href="view_users.php" class="flex items-center space-x-2 hover:bg-gray-100 px-4 py-2 rounded-lg">
                        <i class="fas fa-users"></i>
                        <span>View Users</span>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-8">
            <!-- Stats -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <i class="fas fa-users text-blue-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600">Total Users</p>
                            <p class="text-2xl font-bold"><?php echo $users_count; ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-100 rounded-lg">
                            <i class="fas fa-user-md text-green-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600">Total Doctors</p>
                            <p class="text-2xl font-bold"><?php echo $doctors_count; ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-yellow-100 rounded-lg">
                            <i class="fas fa-paw text-yellow-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600">Total Pets</p>
                            <p class="text-2xl font-bold"><?php echo $pets_count; ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-purple-100 rounded-lg">
                            <i class="fas fa-calendar-check text-purple-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600">Total Appointments</p>
                            <p class="text-2xl font-bold"><?php echo $appointments_count; ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Appointments and Users -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Recent Appointments -->
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b">
                        <h2 class="text-xl font-semibold">Recent Appointments</h2>
                    </div>
                    <div class="p-6">
                        <?php if (count($recent_appointments) > 0): ?>
                            <div class="space-y-4">
                                <?php foreach ($recent_appointments as $appointment): ?>
                                    <div class="flex items-center justify-between p-3 border rounded-lg">
                                        <div>
                                            <p class="font-semibold"><?php echo $appointment['pet_name']; ?></p>
                                            <p class="text-sm text-gray-600"><?php echo $appointment['owner_name']; ?> → Dr. <?php echo $appointment['doctor_name']; ?></p>
                                            <p class="text-xs text-gray-500"><?php echo $appointment['appointment_date']; ?> at <?php echo $appointment['appointment_time']; ?></p>
                                        </div>
                                        <span class="px-2 py-1 text-xs rounded-full 
                                            <?php echo $appointment['status'] == 'approved' ? 'bg-green-100 text-green-800' : 
                                                  ($appointment['status'] == 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                                  'bg-red-100 text-red-800'); ?>">
                                            <?php echo ucfirst($appointment['status']); ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="mt-4 text-center">
                                <a href="view_all_appointments.php" class="text-purple-600 hover:text-purple-500 text-sm">
                                    View All Appointments →
                                </a>
                            </div>
                        <?php else: ?>
                            <p class="text-gray-500 text-center py-4">No appointments found.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Recent Users -->
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b">
                        <h2 class="text-xl font-semibold">Recent Users</h2>
                    </div>
                    <div class="p-6">
                        <?php if (count($recent_users) > 0): ?>
                            <div class="space-y-4">
                                <?php foreach ($recent_users as $user): ?>
                                    <div class="flex items-center justify-between p-3 border rounded-lg">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                                                <i class="fas fa-user text-purple-600"></i>
                                            </div>
                                            <div>
                                                <p class="font-semibold"><?php echo $user['name']; ?></p>
                                                <p class="text-sm text-gray-600"><?php echo $user['email']; ?></p>
                                            </div>
                                        </div>
                                        <span class="text-xs text-gray-500">
                                            <?php echo date('M j, Y', strtotime($user['created_at'])); ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="mt-4 text-center">
                                <a href="view_users.php" class="text-purple-600 hover:text-purple-500 text-sm">
                                    View All Users →
                                </a>
                            </div>
                        <?php else: ?>
                            <p class="text-gray-500 text-center py-4">No users found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
