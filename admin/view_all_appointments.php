 <?php 
include '../db.php';

if (!isAdminLoggedIn()) {
    header("Location: admin_login.php");
    exit();
}

// Get all appointments with related data
$appointments = $pdo->query("
    SELECT a.*, p.pet_name, p.species, u.name as owner_name, u.email as owner_email, 
           d.name as doctor_name, d.specialization
    FROM appointments a 
    JOIN pets p ON a.pet_id = p.pet_id 
    JOIN users u ON p.user_id = u.user_id 
    JOIN doctors d ON a.doctor_id = d.doctor_id 
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Appointments - PetCare Admin</title>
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
                    <a href="view_all_appointments.php" class="flex items-center space-x-2 bg-purple-100 text-purple-700 px-4 py-2 rounded-lg">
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
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold">All Appointments</h1>
                <div class="text-sm text-gray-600">
                    Total: <?php echo count($appointments); ?> appointments
                </div>
            </div>

            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b">
                    <h2 class="text-xl font-semibold">Appointment History</h2>
                </div>
                
                <?php if (count($appointments) > 0): ?>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pet & Owner</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Doctor</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date & Time</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Booked On</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($appointments as $appointment): ?>
                                    <tr>
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-medium text-gray-900"><?php echo $appointment['pet_name']; ?></div>
                                            <div class="text-sm text-gray-500"><?php echo $appointment['owner_name']; ?></div>
                                            <div class="text-xs text-gray-400"><?php echo $appointment['owner_email']; ?></div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-medium text-gray-900">Dr. <?php echo $appointment['doctor_name']; ?></div>
                                            <div class="text-sm text-gray-500"><?php echo $appointment['specialization']; ?></div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900"><?php echo $appointment['appointment_date']; ?></div>
                                            <div class="text-sm text-gray-500"><?php echo $appointment['appointment_time']; ?></div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                <?php echo $appointment['status'] == 'approved' ? 'bg-green-100 text-green-800' : 
                                                      ($appointment['status'] == 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                                      ($appointment['status'] == 'completed' ? 'bg-blue-100 text-blue-800' : 
                                                      'bg-red-100 text-red-800')); ?>">
                                                <?php echo ucfirst($appointment['status']); ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <?php echo date('M j, Y g:i A', strtotime($appointment['created_at'])); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8">
                        <i class="fas fa-calendar-times text-6xl text-gray-300 mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-600 mb-2">No Appointments Found</h3>
                        <p class="text-gray-500">No appointments have been booked yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
