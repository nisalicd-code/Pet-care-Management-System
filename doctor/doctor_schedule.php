<?php 
include '../db.php';

if (!isDoctorLoggedIn()) {
    header("Location: doctor_login.php");
    exit();
}

$doctor_id = $_SESSION['doctor_id'];

// Handle schedule addition
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_schedule'])) {
    $available_date = $_POST['available_date'];
    $available_time = $_POST['available_time'];

    try {
        // Check if slot already exists
        $stmt = $pdo->prepare("SELECT * FROM schedule WHERE doctor_id = ? AND available_date = ? AND available_time = ?");
        $stmt->execute([$doctor_id, $available_date, $available_time]);
        
        if ($stmt->rowCount() == 0) {
            $stmt = $pdo->prepare("INSERT INTO schedule (doctor_id, available_date, available_time) VALUES (?, ?, ?)");
            $stmt->execute([$doctor_id, $available_date, $available_time]);
            $success = "Time slot added successfully!";
        } else {
            $error = "This time slot already exists!";
        }
    } catch(PDOException $e) {
        $error = "Error adding time slot: " . $e->getMessage();
    }
}

// Handle schedule deletion
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    
    try {
        $stmt = $pdo->prepare("DELETE FROM schedule WHERE schedule_id = ? AND doctor_id = ?");
        $stmt->execute([$delete_id, $doctor_id]);
        $success = "Time slot deleted successfully!";
    } catch(PDOException $e) {
        $error = "Error deleting time slot: " . $e->getMessage();
    }
}

// Get doctor's schedule
$stmt = $pdo->prepare("
    SELECT s.*, 
           (SELECT COUNT(*) FROM appointments a 
            WHERE a.doctor_id = s.doctor_id 
            AND a.appointment_date = s.available_date 
            AND a.appointment_time = s.available_time 
            AND a.status IN ('pending', 'approved')) as booked_count
    FROM schedule s 
    WHERE s.doctor_id = ? AND s.available_date >= CURDATE() 
    ORDER BY s.available_date, s.available_time
");
$stmt->execute([$doctor_id]);
$schedule = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Schedule - PetCare</title>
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
            <h1 class="text-3xl font-bold">Manage Schedule</h1>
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

        <!-- Add Schedule Form -->
        <div class="bg-white rounded-lg shadow mb-8">
            <div class="px-6 py-4 border-b">
                <h2 class="text-xl font-semibold">Add Available Time Slot</h2>
            </div>
            <form method="POST" class="p-6">
                <div class="grid md:grid-cols-3 gap-4">
                    <div>
                        <label for="available_date" class="block text-sm font-medium text-gray-700">Date</label>
                        <input type="date" id="available_date" name="available_date" min="<?php echo date('Y-m-d'); ?>" required 
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500">
                    </div>
                    <div>
                        <label for="available_time" class="block text-sm font-medium text-gray-700">Time</label>
                        <input type="time" id="available_time" name="available_time" required 
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" name="add_schedule" 
                            class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                            Add Time Slot
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Schedule List -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b">
                <h2 class="text-xl font-semibold">Your Available Schedule</h2>
                <p class="text-gray-600 text-sm">Future dates only</p>
            </div>
            <div class="p-6">
                <?php if (count($schedule) > 0): ?>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Day</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Time</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($schedule as $slot): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?php echo date('M j, Y', strtotime($slot['available_date'])); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?php echo date('l', strtotime($slot['available_date'])); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?php echo date('g:i A', strtotime($slot['available_time'])); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?php if ($slot['booked_count'] > 0): ?>
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                    Booked
                                                </span>
                                            <?php else: ?>
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                    Available
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <a href="doctor_schedule.php?delete_id=<?php echo $slot['schedule_id']; ?>" 
                                               onclick="return confirm('Are you sure you want to delete this time slot?')"
                                               class="text-red-600 hover:text-red-900">
                                                <i class="fas fa-trash mr-1"></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8">
                        <i class="fas fa-calendar-times text-4xl text-gray-300 mb-4"></i>
                        <h3 class="text-lg font-semibold text-gray-600 mb-2">No Schedule Added</h3>
                        <p class="text-gray-500">Add your available time slots using the form above.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Instructions -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mt-6">
            <h3 class="text-lg font-semibold text-blue-800 mb-2">Schedule Management Tips</h3>
            <ul class="text-blue-700 space-y-1">
                <li>• Add your available time slots for future dates only</li>
                <li>• Patients can only book available time slots</li>
                <li>• Booked time slots cannot be deleted if appointments exist</li>
                <li>• Keep your schedule updated regularly</li>
            </ul>
        </div>
    </div>
</body>
</html>