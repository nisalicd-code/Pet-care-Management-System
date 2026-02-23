 
<?php 
include '../db.php';

if (!isDoctorLoggedIn()) {
    header("Location: doctor_login.php");
    exit();
}

$doctor_id = $_SESSION['doctor_id'];

// Get filter parameters
$pet_filter = $_GET['pet_filter'] ?? '';
$date_from = $_GET['date_from'] ?? '';
$date_to = $_GET['date_to'] ?? '';

// Build query
$query = "
    SELECT mh.*, p.pet_name, p.species, p.breed, u.name as owner_name, 
           a.appointment_date, a.appointment_time
    FROM medical_history mh 
    JOIN pets p ON mh.pet_id = p.pet_id 
    JOIN users u ON p.user_id = u.user_id
    LEFT JOIN appointments a ON mh.appointment_id = a.appointment_id
    WHERE mh.doctor_id = ?
";

$params = [$doctor_id];

// Apply filters
if (!empty($pet_filter)) {
    $query .= " AND (p.pet_name LIKE ? OR p.species LIKE ?)";
    $params[] = "%$pet_filter%";
    $params[] = "%$pet_filter%";
}

if (!empty($date_from)) {
    $query .= " AND DATE(mh.created_at) >= ?";
    $params[] = $date_from;
}

if (!empty($date_to)) {
    $query .= " AND DATE(mh.created_at) <= ?";
    $params[] = $date_to;
}

$query .= " ORDER BY mh.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$medical_records = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Medical History - PetCare</title>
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
            <h1 class="text-3xl font-bold">Medical Records</h1>
            <a href="add_medical_history.php" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded flex items-center">
                <i class="fas fa-plus-circle mr-2"></i> Add New Record
            </a>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-4">
                <form method="GET" class="grid md:grid-cols-4 gap-4">
                    <div>
                        <label for="pet_filter" class="block text-sm font-medium text-gray-700">Pet Name/Species</label>
                        <input type="text" id="pet_filter" name="pet_filter" value="<?php echo htmlspecialchars($pet_filter); ?>" 
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500"
                            placeholder="Filter by pet...">
                    </div>
                    <div>
                        <label for="date_from" class="block text-sm font-medium text-gray-700">From Date</label>
                        <input type="date" id="date_from" name="date_from" value="<?php echo $date_from; ?>" 
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500">
                    </div>
                    <div>
                        <label for="date_to" class="block text-sm font-medium text-gray-700">To Date</label>
                        <input type="date" id="date_to" name="date_to" value="<?php echo $date_to; ?>" 
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500">
                    </div>
                    <div class="flex items-end space-x-2">
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                            Apply Filters
                        </button>
                        <a href="view_medical_history.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                            Clear
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Medical Records -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b">
                <h2 class="text-xl font-semibold">
                    Medical Records (<?php echo count($medical_records); ?>)
                </h2>
            </div>
            <div class="p-6">
                <?php if (count($medical_records) > 0): ?>
                    <div class="space-y-6">
                        <?php foreach ($medical_records as $record): ?>
                            <div class="border rounded-lg p-6 hover:shadow-md transition-shadow">
                                <div class="flex justify-between items-start mb-4">
                                    <div>
                                        <h3 class="text-lg font-semibold">
                                            <?php echo $record['pet_name']; ?>
                                            <span class="text-sm font-normal text-gray-600 ml-2">
                                                (<?php echo $record['species']; ?> - <?php echo $record['breed'] ?: 'Mixed'; ?>)
                                            </span>
                                        </h3>
                                        <p class="text-gray-600">
                                            Owner: <?php echo $record['owner_name']; ?> 
                                            <?php if ($record['appointment_date']): ?>
                                                • Appointment: <?php echo date('M j, Y', strtotime($record['appointment_date'])); ?>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                    <div class="text-right text-sm text-gray-500">
                                        <?php echo date('M j, Y g:i A', strtotime($record['created_at'])); ?>
                                    </div>
                                </div>

                                <div class="grid md:grid-cols-2 gap-4 text-sm">
                                    <?php if (!empty($record['diagnosis'])): ?>
                                        <div>
                                            <span class="font-medium text-gray-700">Diagnosis:</span>
                                            <p class="mt-1 text-gray-600"><?php echo nl2br(htmlspecialchars($record['diagnosis'])); ?></p>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!empty($record['treatment'])): ?>
                                        <div>
                                            <span class="font-medium text-gray-700">Treatment:</span>
                                            <p class="mt-1 text-gray-600"><?php echo nl2br(htmlspecialchars($record['treatment'])); ?></p>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!empty($record['medication'])): ?>
                                        <div>
                                            <span class="font-medium text-gray-700">Medication:</span>
                                            <p class="mt-1 text-gray-600"><?php echo nl2br(htmlspecialchars($record['medication'])); ?></p>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!empty($record['vaccination'])): ?>
                                        <div>
                                            <span class="font-medium text-gray-700">Vaccination:</span>
                                            <p class="mt-1 text-gray-600"><?php echo nl2br(htmlspecialchars($record['vaccination'])); ?></p>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!empty($record['notes'])): ?>
                                        <div class="md:col-span-2">
                                            <span class="font-medium text-gray-700">Notes:</span>
                                            <p class="mt-1 text-gray-600"><?php echo nl2br(htmlspecialchars($record['notes'])); ?></p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8">
                        <i class="fas fa-file-medical text-4xl text-gray-300 mb-4"></i>
                        <h3 class="text-lg font-semibold text-gray-600 mb-2">No Medical Records Found</h3>
                        <p class="text-gray-500 mb-4">No medical records match your current filters.</p>
                        <a href="add_medical_history.php" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                            Add Your First Medical Record
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>