 
<?php 
include '../db.php';

if (!isDoctorLoggedIn()) {
    header("Location: doctor_login.php");
    exit();
}

$doctor_id = $_SESSION['doctor_id'];

// Get today's appointments
$stmt = $pdo->prepare("
    SELECT a.*, p.pet_name, p.species, p.breed, u.name as owner_name 
    FROM appointments a 
    JOIN pets p ON a.pet_id = p.pet_id 
    JOIN users u ON p.user_id = u.user_id
    WHERE a.doctor_id = ? AND a.appointment_date = CURDATE() 
    ORDER BY a.appointment_time
");
$stmt->execute([$doctor_id]);
$today_appointments = $stmt->fetchAll();

// Get appointment stats
$stmt = $pdo->prepare("
    SELECT status, COUNT(*) as count 
    FROM appointments 
    WHERE doctor_id = ? 
    GROUP BY status
");
$stmt->execute([$doctor_id]);
$appointment_stats = $stmt->fetchAll();

// Get total medical records added
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM medical_history WHERE doctor_id = ?");
$stmt->execute([$doctor_id]);
$medical_records_count = $stmt->fetch()['count'];

// Get upcoming appointments count
$stmt = $pdo->prepare("
    SELECT COUNT(*) as count 
    FROM appointments 
    WHERE doctor_id = ? AND appointment_date > CURDATE() AND status IN ('pending', 'approved')
");
$stmt->execute([$doctor_id]);
$upcoming_count = $stmt->fetch()['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard - PetCare</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-green-600 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-user-md text-2xl"></i>
                    <span class="text-xl font-bold">PetCare Doctor</span>
                </div>
                <div class="flex items-center space-x-4">
                    <span>Dr. <?php echo $_SESSION['doctor_name']; ?> (<?php echo $_SESSION['doctor_specialization']; ?>)</span>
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
                        <i class="fas fa-calendar-day text-blue-600 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Today's Appointments</p>
                        <p class="text-2xl font-bold"><?php echo count($today_appointments); ?></p>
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
                        <p class="text-2xl font-bold"><?php echo $upcoming_count; ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-purple-100 rounded-lg">
                        <i class="fas fa-file-medical text-purple-600 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Medical Records</p>
                        <p class="text-2xl font-bold"><?php echo $medical_records_count; ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-yellow-100 rounded-lg">
                        <i class="fas fa-stethoscope text-yellow-600 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Appointment Status</p>
                        <p class="text-2xl font-bold">
                            <?php 
                            $total = 0;
                            foreach($appointment_stats as $stat) {
                                $total += $stat['count'];
                            }
                            echo $total;
                            ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <a href="doctor_schedule.php" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition-shadow text-center">
                <i class="fas fa-calendar-alt text-blue-600 text-2xl mb-2"></i>
                <p class="font-semibold">Manage Schedule</p>
            </a>
            <a href="doctor_appointments.php" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition-shadow text-center">
                <i class="fas fa-list-alt text-green-600 text-2xl mb-2"></i>
                <p class="font-semibold">View Appointments</p>
            </a>
            <a href="add_medical_history.php" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition-shadow text-center">
                <i class="fas fa-file-medical text-purple-600 text-2xl mb-2"></i>
                <p class="font-semibold">Add Medical Record</p>
            </a>
            <a href="doctor_profile.php" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition-shadow text-center">
                <i class="fas fa-user-cog text-yellow-600 text-2xl mb-2"></i>
                <p class="font-semibold">Update Profile</p>
            </a>
        </div>

        <!-- Today's Appointments -->
        <div class="bg-white rounded-lg shadow mb-8">
            <div class="px-6 py-4 border-b">
                <h2 class="text-xl font-semibold">Today's Appointments (<?php echo date('F j, Y'); ?>)</h2>
            </div>
            <div class="p-6">
                <?php if (count($today_appointments) > 0): ?>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Time</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pet</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Owner</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Species</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($today_appointments as $appointment): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?php echo date('g:i A', strtotime($appointment['appointment_time'])); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="font-medium"><?php echo $appointment['pet_name']; ?></div>
                                            <div class="text-sm text-gray-500"><?php echo $appointment['breed']; ?></div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap"><?php echo $appointment['owner_name']; ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap"><?php echo $appointment['species']; ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                <?php echo $appointment['status'] == 'approved' ? 'bg-green-100 text-green-800' : 
                                                      ($appointment['status'] == 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                                      ($appointment['status'] == 'completed' ? 'bg-blue-100 text-blue-800' : 
                                                      'bg-red-100 text-red-800')); ?>">
                                                <?php echo ucfirst($appointment['status']); ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <?php if ($appointment['status'] == 'pending' || $appointment['status'] == 'approved'): ?>
                                                <a href="doctor_appointments.php?action=complete&id=<?php echo $appointment['appointment_id']; ?>" 
                                                   class="text-green-600 hover:text-green-900 mr-3">Complete</a>
                                                <a href="add_medical_history.php?appointment_id=<?php echo $appointment['appointment_id']; ?>" 
                                                   class="text-blue-600 hover:text-blue-900">Add Record</a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-gray-500 text-center py-4">No appointments scheduled for today.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Appointment Status Overview -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b">
                <h2 class="text-xl font-semibold">Appointment Overview</h2>
            </div>
            <div class="p-6">
                <div class="grid md:grid-cols-4 gap-4">
                    <?php 
                    $statusColors = [
                        'pending' => 'bg-yellow-100 text-yellow-800',
                        'approved' => 'bg-green-100 text-green-800', 
                        'completed' => 'bg-blue-100 text-blue-800',
                        'cancelled' => 'bg-red-100 text-red-800'
                    ];
                    
                    foreach($appointment_stats as $stat): 
                        $color = $statusColors[$stat['status']] ?? 'bg-gray-100 text-gray-800';
                    ?>
                        <div class="text-center p-4 border rounded-lg">
                            <div class="text-2xl font-bold mb-2"><?php echo $stat['count']; ?></div>
                            <span class="px-3 py-1 rounded-full text-sm font-medium <?php echo $color; ?>">
                                <?php echo ucfirst($stat['status']); ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>