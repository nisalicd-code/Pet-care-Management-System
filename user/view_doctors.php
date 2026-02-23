 
<?php 
include '../db.php';

if (!isLoggedIn()) {
    header("Location: ../login.php");
    exit();
}

// Get all doctors
$stmt = $pdo->query("SELECT * FROM doctors ORDER BY name");
$doctors = $stmt->fetchAll();

// Get doctor schedules
$scheduleStmt = $pdo->query("
    SELECT s.*, d.name as doctor_name 
    FROM schedule s 
    JOIN doctors d ON s.doctor_id = d.doctor_id 
    WHERE s.available_date >= CURDATE() 
    ORDER BY s.available_date, s.available_time
");
$schedules = $scheduleStmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Doctors - PetCare</title>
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
                    <a href="dashboard.php" class="hover:bg-blue-700 px-3 py-2 rounded">Dashboard</a>
                    <a href="../logout.php" class="bg-red-500 hover:bg-red-600 px-3 py-2 rounded">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">Our Veterinary Doctors</h1>

        <!-- Doctors Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
            <?php foreach ($doctors as $doctor): ?>
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-user-md text-blue-600 text-2xl"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold"><?php echo $doctor['name']; ?></h3>
                                <p class="text-blue-600"><?php echo $doctor['specialization']; ?></p>
                            </div>
                        </div>
                        
                        <div class="space-y-2 text-sm text-gray-600">
                            <div class="flex items-center">
                                <i class="fas fa-envelope mr-2 text-gray-400"></i>
                                <span><?php echo $doctor['email']; ?></span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-phone mr-2 text-gray-400"></i>
                                <span><?php echo $doctor['phone']; ?></span>
                            </div>
                        </div>

                        <div class="mt-4">
                            <a href="book_appointment.php?doctor_id=<?php echo $doctor['doctor_id']; ?>" 
                               class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center py-2 rounded">
                                <i class="fas fa-calendar-plus mr-2"></i> Book Appointment
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Doctor Availability -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b">
                <h2 class="text-xl font-semibold">Doctor Availability Schedule</h2>
            </div>
            <div class="p-6">
                <?php if (count($schedules) > 0): ?>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Doctor</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Time</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($schedules as $schedule): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap"><?php echo $schedule['doctor_name']; ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap"><?php echo $schedule['available_date']; ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap"><?php echo date('h:i A', strtotime($schedule['available_time'])); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                <?php echo $schedule['is_available'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                                <?php echo $schedule['is_available'] ? 'Available' : 'Booked'; ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?php if ($schedule['is_available']): ?>
                                                <a href="book_appointment.php?schedule_id=<?php echo $schedule['schedule_id']; ?>" 
                                                   class="text-blue-600 hover:text-blue-900">
                                                    Book Now
                                                </a>
                                            <?php else: ?>
                                                <span class="text-gray-400">Unavailable</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-gray-500 text-center py-4">No available schedules found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>