 <?php 
include '../db.php';

if (!isDoctorLoggedIn()) {
    header("Location: doctor_login.php");
    exit();
}

$doctor_id = $_SESSION['doctor_id'];

// Get appointment details if provided
$appointment_id = $_GET['appointment_id'] ?? null;
$appointment = null;
$pet = null;

if ($appointment_id) {
    $stmt = $pdo->prepare("
        SELECT a.*, p.*, u.name as owner_name 
        FROM appointments a 
        JOIN pets p ON a.pet_id = p.pet_id 
        JOIN users u ON p.user_id = u.user_id
        WHERE a.appointment_id = ? AND a.doctor_id = ?
    ");
    $stmt->execute([$appointment_id, $doctor_id]);
    $appointment = $stmt->fetch();
    
    if ($appointment) {
        $pet = $appointment;
    }
}

// Get doctor's recent appointments for dropdown
$stmt = $pdo->prepare("
    SELECT a.appointment_id, a.appointment_date, p.pet_name, p.pet_id 
    FROM appointments a 
    JOIN pets p ON a.pet_id = p.pet_id 
    WHERE a.doctor_id = ? AND a.status IN ('completed', 'approved')
    ORDER BY a.appointment_date DESC 
    LIMIT 50
");
$stmt->execute([$doctor_id]);
$recent_appointments = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pet_id = $_POST['pet_id'];
    $appointment_id = $_POST['appointment_id'] ?: null;
    $diagnosis = $_POST['diagnosis'];
    $treatment = $_POST['treatment'];
    $medication = $_POST['medication'];
    $vaccination = $_POST['vaccination'];
    $notes = $_POST['notes'];

    try {
        $stmt = $pdo->prepare("
            INSERT INTO medical_history (pet_id, doctor_id, appointment_id, diagnosis, treatment, medication, vaccination, notes) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$pet_id, $doctor_id, $appointment_id, $diagnosis, $treatment, $medication, $vaccination, $notes]);
        
        $success = "Medical record added successfully!";
        
        // Clear form if not from appointment
        if (!isset($_GET['appointment_id'])) {
            unset($_POST);
        }
    } catch(PDOException $e) {
        $error = "Error adding medical record: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Medical History - PetCare</title>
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
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b">
                    <h2 class="text-xl font-semibold">Add Medical Record</h2>
                    <p class="text-gray-600 text-sm">Record medical history for patient pets</p>
                </div>
                
                <?php if (isset($success)): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 m-4 rounded">
                        <?php echo $success; ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($error)): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 m-4 rounded">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <!-- Appointment Info -->
                <?php if ($appointment): ?>
                    <div class="bg-blue-50 border border-blue-200 m-4 p-4 rounded-lg">
                        <h3 class="font-semibold text-blue-800 mb-2">Appointment Information</h3>
                        <div class="grid md:grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="font-medium">Pet:</span> <?php echo $appointment['pet_name']; ?>
                            </div>
                            <div>
                                <span class="font-medium">Owner:</span> <?php echo $appointment['owner_name']; ?>
                            </div>
                            <div>
                                <span class="font-medium">Date:</span> <?php echo date('M j, Y', strtotime($appointment['appointment_date'])); ?>
                            </div>
                            <div>
                                <span class="font-medium">Time:</span> <?php echo date('g:i A', strtotime($appointment['appointment_time'])); ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <form method="POST" class="p-6 space-y-6">
                    <!-- Pet Selection -->
                    <div>
                        <label for="appointment_id" class="block text-sm font-medium text-gray-700">Select Appointment (Optional)</label>
                        <select id="appointment_id" name="appointment_id" 
                            onchange="if(this.value) { window.location.href = 'add_medical_history.php?appointment_id=' + this.value; }"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500">
                            <option value="">-- Select from recent appointments --</option>
                            <?php foreach ($recent_appointments as $apt): ?>
                                <option value="<?php echo $apt['appointment_id']; ?>" 
                                    <?php echo ($appointment_id == $apt['appointment_id']) ? 'selected' : ''; ?>>
                                    <?php echo $apt['appointment_date'] . ' - ' . $apt['pet_name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Manual Pet ID (hidden if from appointment) -->
                    <input type="hidden" name="pet_id" value="<?php echo $appointment ? $appointment['pet_id'] : ''; ?>" id="pet_id_field">

                    <?php if (!$appointment): ?>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Or enter Pet ID manually</label>
                            <input type="number" name="pet_id" required 
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500"
                                placeholder="Enter Pet ID">
                        </div>
                    <?php endif; ?>

                    <!-- Medical Information -->
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label for="diagnosis" class="block text-sm font-medium text-gray-700">Diagnosis</label>
                            <textarea id="diagnosis" name="diagnosis" rows="3" required 
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500"
                                placeholder="Enter diagnosis details"><?php echo $_POST['diagnosis'] ?? ''; ?></textarea>
                        </div>

                        <div class="md:col-span-2">
                            <label for="treatment" class="block text-sm font-medium text-gray-700">Treatment</label>
                            <textarea id="treatment" name="treatment" rows="3" 
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500"
                                placeholder="Enter treatment details"><?php echo $_POST['treatment'] ?? ''; ?></textarea>
                        </div>

                        <div>
                            <label for="medication" class="block text-sm font-medium text-gray-700">Medication</label>
                            <textarea id="medication" name="medication" rows="2" 
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500"
                                placeholder="Enter prescribed medication"><?php echo $_POST['medication'] ?? ''; ?></textarea>
                        </div>

                        <div>
                            <label for="vaccination" class="block text-sm font-medium text-gray-700">Vaccination</label>
                            <textarea id="vaccination" name="vaccination" rows="2" 
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500"
                                placeholder="Enter vaccination details"><?php echo $_POST['vaccination'] ?? ''; ?></textarea>
                        </div>

                        <div class="md:col-span-2">
                            <label for="notes" class="block text-sm font-medium text-gray-700">Additional Notes</label>
                            <textarea id="notes" name="notes" rows="3" 
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500"
                                placeholder="Enter any additional notes or recommendations"><?php echo $_POST['notes'] ?? ''; ?></textarea>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 pt-6">
                        <a href="doctor_dashboard.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Cancel</a>
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Save Medical Record</button>
                    </div>
                </form>
            </div>

            <!-- Quick Tips -->
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mt-6">
                <h3 class="text-lg font-semibold text-yellow-800 mb-2">Medical Record Guidelines</h3>
                <ul class="text-yellow-700 space-y-1 text-sm">
                    <li>• Be specific and detailed in diagnosis and treatment descriptions</li>
                    <li>• Include dosage and frequency for medications</li>
                    <li>• Note any follow-up requirements or next appointment recommendations</li>
                    <li>• Record vaccination types and dates accurately</li>
                    <li>• Medical records are permanent and visible to pet owners</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>
