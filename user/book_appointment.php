 
<?php 
include '../db.php';

if (!isLoggedIn()) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$doctor_id = $_GET['doctor_id'] ?? null;
$schedule_id = $_GET['schedule_id'] ?? null;

// Get user's pets
$pets_stmt = $pdo->prepare("SELECT * FROM pets WHERE user_id = ?");
$pets_stmt->execute([$user_id]);
$pets = $pets_stmt->fetchAll();

// Get doctors
$doctors_stmt = $pdo->query("SELECT * FROM doctors ORDER BY name");
$doctors = $doctors_stmt->fetchAll();

// If schedule_id is provided, get schedule details
$selected_schedule = null;
if ($schedule_id) {
    $schedule_stmt = $pdo->prepare("
        SELECT s.*, d.name as doctor_name 
        FROM schedule s 
        JOIN doctors d ON s.doctor_id = d.doctor_id 
        WHERE s.schedule_id = ? AND s.is_available = 1
    ");
    $schedule_stmt->execute([$schedule_id]);
    $selected_schedule = $schedule_stmt->fetch();
    
    if ($selected_schedule) {
        $doctor_id = $selected_schedule['doctor_id'];
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pet_id = $_POST['pet_id'];
    $doctor_id = $_POST['doctor_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $reason = $_POST['reason'] ?? '';

    // Check if pet belongs to user
    $pet_check = $pdo->prepare("SELECT * FROM pets WHERE pet_id = ? AND user_id = ?");
    $pet_check->execute([$pet_id, $user_id]);
    
    if (!$pet_check->fetch()) {
        $error = "Invalid pet selection!";
    } else {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO appointments (pet_id, doctor_id, appointment_date, appointment_time, reason) 
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([$pet_id, $doctor_id, $appointment_date, $appointment_time, $reason]);
            
            // If booking from schedule, mark as unavailable
            if ($schedule_id && $selected_schedule) {
                $update_stmt = $pdo->prepare("UPDATE schedule SET is_available = 0 WHERE schedule_id = ?");
                $update_stmt->execute([$schedule_id]);
            }
            
            $_SESSION['success'] = "Appointment booked successfully!";
            header("Location: view_appointments.php");
            exit();
        } catch(PDOException $e) {
            $error = "Error booking appointment: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - PetCare</title>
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
        <div class="max-w-2xl mx-auto bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b">
                <h2 class="text-xl font-semibold">Book Appointment</h2>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 m-4 rounded">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 m-4 rounded">
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="p-6 space-y-6">
                <div>
                    <label for="pet_id" class="block text-sm font-medium text-gray-700">Select Pet</label>
                    <select id="pet_id" name="pet_id" required 
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select your pet</option>
                        <?php foreach ($pets as $pet): ?>
                            <option value="<?php echo $pet['pet_id']; ?>">
                                <?php echo $pet['pet_name']; ?> (<?php echo $pet['species']; ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (count($pets) == 0): ?>
                        <p class="text-red-500 text-sm mt-1">No pets found. <a href="add_pet.php" class="text-blue-600 underline">Add a pet first</a></p>
                    <?php endif; ?>
                </div>

                <div>
                    <label for="doctor_id" class="block text-sm font-medium text-gray-700">Select Doctor</label>
                    <select id="doctor_id" name="doctor_id" required 
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select doctor</option>
                        <?php foreach ($doctors as $doctor): ?>
                            <option value="<?php echo $doctor['doctor_id']; ?>" 
                                <?php echo ($doctor_id == $doctor['doctor_id']) ? 'selected' : ''; ?>>
                                <?php echo $doctor['name']; ?> - <?php echo $doctor['specialization']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <?php if ($selected_schedule): ?>
                    <!-- Pre-filled from schedule -->
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <p class="text-blue-700 font-semibold">Pre-selected Schedule:</p>
                        <p>Doctor: <?php echo $selected_schedule['doctor_name']; ?></p>
                        <p>Date: <?php echo $selected_schedule['available_date']; ?></p>
                        <p>Time: <?php echo date('h:i A', strtotime($selected_schedule['available_time'])); ?></p>
                        <input type="hidden" name="appointment_date" value="<?php echo $selected_schedule['available_date']; ?>">
                        <input type="hidden" name="appointment_time" value="<?php echo $selected_schedule['available_time']; ?>">
                    </div>
                <?php else: ?>
                    <!-- Manual date/time selection -->
                    <div>
                        <label for="appointment_date" class="block text-sm font-medium text-gray-700">Appointment Date</label>
                        <input type="date" id="appointment_date" name="appointment_date" min="<?php echo date('Y-m-d'); ?>" required 
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label for="appointment_time" class="block text-sm font-medium text-gray-700">Appointment Time</label>
                        <input type="time" id="appointment_time" name="appointment_time" required 
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                <?php endif; ?>

                <div>
                    <label for="reason" class="block text-sm font-medium text-gray-700">Reason for Visit (Optional)</label>
                    <textarea id="reason" name="reason" rows="3"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Briefly describe the reason for the appointment..."></textarea>
                </div>

                <div class="flex justify-end space-x-3">
                    <a href="view_doctors.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Cancel</a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded" 
                        <?php echo count($pets) == 0 ? 'disabled' : ''; ?>>
                        Book Appointment
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Set minimum date to today
        document.getElementById('appointment_date').min = new Date().toISOString().split('T')[0];
    </script>
</body>
</html>