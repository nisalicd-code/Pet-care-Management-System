 
<?php 
include '../db.php';

if (!isLoggedIn()) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$appointment_id = $_GET['appointment_id'] ?? null;

// Get medical history for user's pets
$stmt = $pdo->prepare("
    SELECT mh.*, p.pet_name, p.species, d.name as doctor_name, a.appointment_date, a.appointment_time
    FROM medical_history mh
    JOIN pets p ON mh.pet_id = p.pet_id
    JOIN doctors d ON mh.doctor_id = d.doctor_id
    JOIN appointments a ON mh.appointment_id = a.appointment_id
    WHERE p.user_id = ?
    ORDER BY mh.created_at DESC
");
$stmt->execute([$user_id]);
$medical_history = $stmt->fetchAll();

// Get specific appointment record if requested
$specific_record = null;
if ($appointment_id) {
    $specific_stmt = $pdo->prepare("
        SELECT mh.*, p.pet_name, p.species, d.name as doctor_name, a.appointment_date, a.appointment_time
        FROM medical_history mh
        JOIN pets p ON mh.pet_id = p.pet_id
        JOIN doctors d ON mh.doctor_id = d.doctor_id
        JOIN appointments a ON mh.appointment_id = a.appointment_id
        WHERE mh.appointment_id = ? AND p.user_id = ?
    ");
    $specific_stmt->execute([$appointment_id, $user_id]);
    $specific_record = $specific_stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical History - PetCare</title>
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
        <h1 class="text-3xl font-bold mb-8">Medical History</h1>

        <?php if ($specific_record): ?>
            <!-- Single Record View -->
            <div class="bg-white rounded-lg shadow mb-8">
                <div class="px-6 py-4 border-b">
                    <h2 class="text-xl font-semibold">Medical Record Details</h2>
                </div>
                <div class="p-6">
                    <div class="grid md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <h3 class="text-lg font-semibold mb-2">Appointment Information</h3>
                            <div class="space-y-2">
                                <p><strong>Pet:</strong> <?php echo $specific_record['pet_name']; ?> (<?php echo $specific_record['species']; ?>)</p>
                                <p><strong>Doctor:</strong> <?php echo $specific_record['doctor_name']; ?></p>
                                <p><strong>Date:</strong> <?php echo $specific_record['appointment_date']; ?></p>
                                <p><strong>Time:</strong> <?php echo date('h:i A', strtotime($specific_record['appointment_time'])); ?></p>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold mb-2">Medical Details</h3>
                            <div class="space-y-2">
                                <p><strong>Record Date:</strong> <?php echo date('M j, Y', strtotime($specific_record['created_at'])); ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <h4 class="font-semibold text-gray-700 mb-2">Diagnosis</h4>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <?php echo nl2br(htmlspecialchars($specific_record['diagnosis'])); ?>
                            </div>
                        </div>

                        <div>
                            <h4 class="font-semibold text-gray-700 mb-2">Treatment</h4>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <?php echo nl2br(htmlspecialchars($specific_record['treatment'])); ?>
                            </div>
                        </div>

                        <div>
                            <h4 class="font-semibold text-gray-700 mb-2">Medication</h4>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <?php echo nl2br(htmlspecialchars($specific_record['medication'])); ?>
                            </div>
                        </div>

                        <div>
                            <h4 class="font-semibold text-gray-700 mb-2">Vaccination</h4>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <?php echo nl2br(htmlspecialchars($specific_record['vaccination'])); ?>
                            </div>
                        </div>

                        <?php if ($specific_record['notes']): ?>
                            <div>
                                <h4 class="font-semibold text-gray-700 mb-2">Additional Notes</h4>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <?php echo nl2br(htmlspecialchars($specific_record['notes'])); ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mt-6">
                        <a href="view_medical_history.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                            <i class="fas fa-arrow-left mr-2"></i> Back to All Records
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- All Records List -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b">
                <h2 class="text-xl font-semibold">All Medical Records</h2>
            </div>
            
            <?php if (count($medical_history) > 0): ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pet</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Doctor</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Diagnosis</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($medical_history as $record): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div>
                                            <div class="font-medium"><?php echo date('M j, Y', strtotime($record['created_at'])); ?></div>
                                            <div class="text-sm text-gray-500"><?php echo date('h:i A', strtotime($record['created_at'])); ?></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div>
                                            <div class="font-medium"><?php echo $record['pet_name']; ?></div>
                                            <div class="text-sm text-gray-500"><?php echo $record['species']; ?></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap"><?php echo $record['doctor_name']; ?></td>
                                    <td class="px-6 py-4">
                                        <div class="max-w-xs truncate"><?php echo $record['diagnosis']; ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="view_medical_history.php?appointment_id=<?php echo $record['appointment_id']; ?>" 
                                           class="text-blue-600 hover:text-blue-900">
                                            <i class="fas fa-eye mr-1"></i> View Details
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-8">
                    <i class="fas fa-file-medical text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-600 mb-2">No Medical Records Found</h3>
                    <p class="text-gray-500">Medical records will appear here after your appointments are completed by doctors.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>