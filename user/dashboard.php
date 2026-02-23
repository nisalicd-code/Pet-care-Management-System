 
<?php 
include '../db.php';

if (!isLoggedIn()) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user's pets count
$stmt = $pdo->prepare("SELECT COUNT(*) as pet_count FROM pets WHERE user_id = ?");
$stmt->execute([$user_id]);
$pet_count = $stmt->fetch()['pet_count'];

// Get upcoming appointments
$stmt = $pdo->prepare("
    SELECT a.*, p.pet_name, d.name as doctor_name 
    FROM appointments a 
    JOIN pets p ON a.pet_id = p.pet_id 
    JOIN doctors d ON a.doctor_id = d.doctor_id 
    WHERE p.user_id = ? AND a.appointment_date >= CURDATE() 
    ORDER BY a.appointment_date, a.appointment_time 
    LIMIT 5
");
$stmt->execute([$user_id]);
$appointments = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - PetCare</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-paw text-2xl"></i>
                    <span class="text-xl font-bold">PetCare</span>
                </div>
                <div class="flex items-center space-x-4">
                    <span>Welcome, <?php echo $_SESSION['user_name']; ?></span>
                    <a href="../logout.php" class="bg-red-500 hover:bg-red-600 px-3 py-2 rounded">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <!-- Stats -->
        <div class="grid md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-100 rounded-lg">
                        <i class="fas fa-paw text-blue-600 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Total Pets</p>
                        <p class="text-2xl font-bold"><?php echo $pet_count; ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-green-100 rounded-lg">
                        <i class="fas fa-calendar-check text-green-600 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Upcoming Appointments</p>
                        <p class="text-2xl font-bold"><?php echo count($appointments); ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-purple-100 rounded-lg">
                        <i class="fas fa-user-md text-purple-600 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Available Doctors</p>
                        <p class="text-2xl font-bold">
                            <?php 
                            $stmt = $pdo->query("SELECT COUNT(*) as count FROM doctors");
                            echo $stmt->fetch()['count'];
                            ?>
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-yellow-100 rounded-lg">
                        <i class="fas fa-file-medical text-yellow-600 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Medical Records</p>
                        <p class="text-2xl font-bold">
                            <?php 
                            $stmt = $pdo->prepare("
                                SELECT COUNT(*) as count FROM medical_history mh
                                JOIN pets p ON mh.pet_id = p.pet_id
                                WHERE p.user_id = ?
                            ");
                            $stmt->execute([$user_id]);
                            echo $stmt->fetch()['count'];
                            ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <a href="add_pet.php" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition-shadow text-center">
                <i class="fas fa-plus-circle text-blue-600 text-2xl mb-2"></i>
                <p class="font-semibold">Add New Pet</p>
            </a>
            <a href="view_doctors.php" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition-shadow text-center">
                <i class="fas fa-user-md text-green-600 text-2xl mb-2"></i>
                <p class="font-semibold">View Doctors</p>
            </a>
            <a href="book_appointment.php" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition-shadow text-center">
                <i class="fas fa-calendar-plus text-purple-600 text-2xl mb-2"></i>
                <p class="font-semibold">Book Appointment</p>
            </a>
            <a href="view_medical_history.php" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition-shadow text-center">
                <i class="fas fa-file-medical text-yellow-600 text-2xl mb-2"></i>
                <p class="font-semibold">Medical History</p>
            </a>
        </div>

        <!-- Upcoming Appointments -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b">
                <h2 class="text-xl font-semibold">Upcoming Appointments</h2>
            </div>
            <div class="p-6">
                <?php if (count($appointments) > 0): ?>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pet</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Doctor</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Time</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($appointments as $appointment): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap"><?php echo $appointment['pet_name']; ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap"><?php echo $appointment['doctor_name']; ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap"><?php echo $appointment['appointment_date']; ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap"><?php echo $appointment['appointment_time']; ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                <?php echo $appointment['status'] == 'approved' ? 'bg-green-100 text-green-800' : 
                                                      ($appointment['status'] == 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                                      'bg-red-100 text-red-800'); ?>">
                                                <?php echo ucfirst($appointment['status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-gray-500 text-center py-4">No upcoming appointments.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>