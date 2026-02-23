 
<?php 
include '../db.php';

if (!isLoggedIn()) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user's appointments
$stmt = $pdo->prepare("
    SELECT a.*, p.pet_name, p.species, d.name as doctor_name, d.specialization
    FROM appointments a 
    JOIN pets p ON a.pet_id = p.pet_id 
    JOIN doctors d ON a.doctor_id = d.doctor_id 
    WHERE p.user_id = ? 
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
");
$stmt->execute([$user_id]);
$appointments = $stmt->fetchAll();

// Handle appointment cancellation
if (isset($_GET['cancel_id'])) {
    $cancel_id = $_GET['cancel_id'];
    
    // Check if appointment belongs to user
    $check_stmt = $pdo->prepare("
        SELECT a.* FROM appointments a 
        JOIN pets p ON a.pet_id = p.pet_id 
        WHERE a.appointment_id = ? AND p.user_id = ?
    ");
    $check_stmt->execute([$cancel_id, $user_id]);
    $appointment = $check_stmt->fetch();
    
    if ($appointment && $appointment['status'] == 'pending') {
        try {
            $update_stmt = $pdo->prepare("UPDATE appointments SET status = 'cancelled' WHERE appointment_id = ?");
            $update_stmt->execute([$cancel_id]);
            $_SESSION['success'] = "Appointment cancelled successfully!";
            header("Location: view_appointments.php");
            exit();
        } catch(PDOException $e) {
            $error = "Error cancelling appointment: " . $e->getMessage();
        }
    } else {
        $error = "Cannot cancel this appointment!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments - PetCare</title>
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
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">My Appointments</h1>
            <a href="book_appointment.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded flex items-center">
                <i class="fas fa-calendar-plus mr-2"></i> Book New Appointment
            </a>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b">
                <h2 class="text-xl font-semibold">Appointment History</h2>
            </div>
            
            <?php if (count($appointments) > 0): ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pet</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Doctor</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date & Time</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($appointments as $appointment): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div>
                                            <div class="font-medium"><?php echo $appointment['pet_name']; ?></div>
                                            <div class="text-sm text-gray-500"><?php echo $appointment['species']; ?></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div>
                                            <div class="font-medium"><?php echo $appointment['doctor_name']; ?></div>
                                            <div class="text-sm text-gray-500"><?php echo $appointment['specialization']; ?></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div>
                                            <div class="font-medium"><?php echo $appointment['appointment_date']; ?></div>
                                            <div class="text-sm text-gray-500"><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            <?php 
                                            switch($appointment['status']) {
                                                case 'approved': echo 'bg-green-100 text-green-800'; break;
                                                case 'pending': echo 'bg-yellow-100 text-yellow-800'; break;
                                                case 'completed': echo 'bg-blue-100 text-blue-800'; break;
                                                case 'cancelled': echo 'bg-red-100 text-red-800'; break;
                                                default: echo 'bg-gray-100 text-gray-800';
                                            }
                                            ?>">
                                            <?php echo ucfirst($appointment['status']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <?php if ($appointment['status'] == 'pending'): ?>
                                            <a href="view_appointments.php?cancel_id=<?php echo $appointment['appointment_id']; ?>" 
                                               onclick="return confirm('Are you sure you want to cancel this appointment?')"
                                               class="text-red-600 hover:text-red-900 mr-3">
                                                <i class="fas fa-times-circle mr-1"></i> Cancel
                                            </a>
                                        <?php endif; ?>
                                        
                                        <?php if ($appointment['status'] == 'completed'): ?>
                                            <a href="view_medical_history.php?appointment_id=<?php echo $appointment['appointment_id']; ?>" 
                                               class="text-blue-600 hover:text-blue-900">
                                                <i class="fas fa-file-medical mr-1"></i> View Record
                                            </a>
                                        <?php endif; ?>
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
                    <p class="text-gray-500 mb-4">You haven't booked any appointments yet.</p>
                    <a href="book_appointment.php" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded">
                        Book Your First Appointment
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>