 
<?php 
include '../db.php';

if (!isDoctorLoggedIn()) {
    header("Location: doctor_login.php");
    exit();
}

$doctor_id = $_SESSION['doctor_id'];

// Handle appointment status update
if (isset($_GET['action']) && isset($_GET['id'])) {
    $appointment_id = $_GET['id'];
    $action = $_GET['action'];
    
    // Verify appointment belongs to doctor
    $stmt = $pdo->prepare("SELECT * FROM appointments WHERE appointment_id = ? AND doctor_id = ?");
    $stmt->execute([$appointment_id, $doctor_id]);
    $appointment = $stmt->fetch();
    
    if ($appointment) {
        try {
            switch($action) {
                case 'approve':
                    $stmt = $pdo->prepare("UPDATE appointments SET status = 'approved' WHERE appointment_id = ?");
                    $stmt->execute([$appointment_id]);
                    $success = "Appointment approved successfully!";
                    break;
                    
                case 'complete':
                    $stmt = $pdo->prepare("UPDATE appointments SET status = 'completed' WHERE appointment_id = ?");
                    $stmt->execute([$appointment_id]);
                    $success = "Appointment marked as completed!";
                    break;
                    
                case 'cancel':
                    $stmt = $pdo->prepare("UPDATE appointments SET status = 'cancelled' WHERE appointment_id = ?");
                    $stmt->execute([$appointment_id]);
                    $success = "Appointment cancelled!";
                    break;
            }
        } catch(PDOException $e) {
            $error = "Error updating appointment: " . $e->getMessage();
        }
    } else {
        $error = "Appointment not found or access denied!";
    }
}

// Get filter parameters
$filter = $_GET['filter'] ?? 'all';
$status_filter = $_GET['status'] ?? '';

// Build query based on filters
$query = "
    SELECT a.*, p.pet_name, p.species, p.breed, p.age, u.name as owner_name, u.phone as owner_phone 
    FROM appointments a 
    JOIN pets p ON a.pet_id = p.pet_id 
    JOIN users u ON p.user_id = u.user_id
    WHERE a.doctor_id = ?
";

$params = [$doctor_id];

// Apply date filter
if ($filter == 'today') {
    $query .= " AND a.appointment_date = CURDATE()";
} elseif ($filter == 'upcoming') {
    $query .= " AND a.appointment_date >= CURDATE() AND a.status IN ('pending', 'approved')";
} elseif ($filter == 'past') {
    $query .= " AND a.appointment_date < CURDATE()";
}

// Apply status filter
if (!empty($status_filter)) {
    $query .= " AND a.status = ?";
    $params[] = $status_filter;
}

$query .= " ORDER BY a.appointment_date DESC, a.appointment_time DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$appointments = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Appointments - PetCare</title>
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
                    <a href="doctor_dashboard.php" class="hover:bg-green-700 px-3 py-2 rounded">Dashboard</a>
                    <a href="../logout.php" class="bg-red-500 hover:bg-red-600 px-3 py-2 rounded">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Appointments</h1>
        </div>

        <?php if (isset($success)): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-4">
                <form method="GET" class="flex flex-wrap gap-4 items-end">
                    <div>
                        <label for="filter" class="block text-sm font-medium text-gray-700">Date Filter</label>
                        <select id="filter" name="filter" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500">
                            <option value="all" <?php echo ($filter == 'all') ? 'selected' : ''; ?>>All Appointments</option>
                            <option value="today" <?php echo ($filter == 'today') ? 'selected' : ''; ?>>Today Only</option>
                            <option value="upcoming" <?php echo ($filter == 'upcoming') ? 'selected' : ''; ?>>Upcoming</option>
                            <option value="past" <?php echo ($filter == 'past') ? 'selected' : ''; ?>>Past Appointments</option>
                        </select>
                    </div>
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700">Status Filter</label>
                        <select id="status" name="status" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500">
                            <option value="">All Status</option>
                            <option value="pending" <?php echo ($status_filter == 'pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="approved" <?php echo ($status_filter == 'approved') ? 'selected' : ''; ?>>Approved</option>
                            <option value="completed" <?php echo ($status_filter == 'completed') ? 'selected' : ''; ?>>Completed</option>
                            <option value="cancelled" <?php echo ($status_filter == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                            Apply Filters
                        </button>
                    </div>
                    <div>
                        <a href="doctor_appointments.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                            Clear Filters
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Appointments List -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b">
                <h2 class="text-xl font-semibold">
                    <?php
                    $filter_text = "";
                    if ($filter == 'today') $filter_text = "Today's ";
                    elseif ($filter == 'upcoming') $filter_text = "Upcoming ";
                    elseif ($filter == 'past') $filter_text = "Past ";
                    echo $filter_text . "Appointments (" . count($appointments) . ")";
                    ?>
                </h2>
            </div>
            <div class="p-6">
                <?php if (count($appointments) > 0): ?>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date & Time</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pet & Owner</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Details</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($appointments as $appointment): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="font-medium"><?php echo date('M j, Y', strtotime($appointment['appointment_date'])); ?></div>
                                            <div class="text-sm text-gray-500"><?php echo date('g:i A', strtotime($appointment['appointment_time'])); ?></div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="font-medium"><?php echo $appointment['pet_name']; ?></div>
                                            <div class="text-sm text-gray-500"><?php echo $appointment['owner_name']; ?></div>
                                            <div class="text-sm text-gray-500"><?php echo $appointment['owner_phone']; ?></div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm">
                                                <span class="font-medium">Species:</span> <?php echo $appointment['species']; ?>
                                            </div>
                                            <div class="text-sm">
                                                <span class="font-medium">Breed:</span> <?php echo $appointment['breed'] ?: 'N/A'; ?>
                                            </div>
                                            <div class="text-sm">
                                                <span class="font-medium">Age:</span> <?php echo $appointment['age']; ?> years
                                            </div>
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
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex flex-col space-y-1">
                                                <?php if ($appointment['status'] == 'pending'): ?>
                                                    <a href="doctor_appointments.php?action=approve&id=<?php echo $appointment['appointment_id']; ?>" 
                                                       class="text-green-600 hover:text-green-900">Approve</a>
                                                <?php endif; ?>
                                                
                                                <?php if (in_array($appointment['status'], ['pending', 'approved'])): ?>
                                                    <a href="doctor_appointments.php?action=complete&id=<?php echo $appointment['appointment_id']; ?>" 
                                                       class="text-blue-600 hover:text-blue-900">Complete</a>
                                                    <a href="doctor_appointments.php?action=cancel&id=<?php echo $appointment['appointment_id']; ?>" 
                                                       class="text-red-600 hover:text-red-900">Cancel</a>
                                                <?php endif; ?>
                                                
                                                <a href="add_medical_history.php?appointment_id=<?php echo $appointment['appointment_id']; ?>" 
                                                   class="text-purple-600 hover:text-purple-900">Add Record</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8">
                        <i class="fas fa-calendar-times text-4xl text-gray-300 mb-4"></i>
                        <h3 class="text-lg font-semibold text-gray-600 mb-2">No Appointments Found</h3>
                        <p class="text-gray-500">No appointments match your current filters.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>