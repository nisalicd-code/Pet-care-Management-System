 
<?php 
include '../db.php';

if (!isDoctorLoggedIn()) {
    header("Location: doctor_login.php");
    exit();
}

$doctor_id = $_SESSION['doctor_id'];

// Get current doctor data
$stmt = $pdo->prepare("SELECT * FROM doctors WHERE doctor_id = ?");
$stmt->execute([$doctor_id]);
$doctor = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $specialization = $_POST['specialization'];
    $phone = $_POST['phone'];
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];

    try {
        // Verify current password if changing password
        if (!empty($current_password) && !empty($new_password)) {
            if (!password_verify($current_password, $doctor['password'])) {
                $error = "Current password is incorrect!";
            } else {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE doctors SET name = ?, email = ?, specialization = ?, phone = ?, password = ? WHERE doctor_id = ?");
                $stmt->execute([$name, $email, $specialization, $phone, $hashed_password, $doctor_id]);
                $success = "Profile and password updated successfully!";
            }
        } else {
            // Update without password change
            $stmt = $pdo->prepare("UPDATE doctors SET name = ?, email = ?, specialization = ?, phone = ? WHERE doctor_id = ?");
            $stmt->execute([$name, $email, $specialization, $phone, $doctor_id]);
            $success = "Profile updated successfully!";
            
            // Update session
            $_SESSION['doctor_name'] = $name;
            $_SESSION['doctor_email'] = $email;
            $_SESSION['doctor_specialization'] = $specialization;
        }
        
        // Refresh doctor data
        $stmt = $pdo->prepare("SELECT * FROM doctors WHERE doctor_id = ?");
        $stmt->execute([$doctor_id]);
        $doctor = $stmt->fetch();
        
    } catch(PDOException $e) {
        $error = "Error updating profile: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Profile - PetCare</title>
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
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b">
                    <h2 class="text-xl font-semibold">Doctor Profile</h2>
                    <p class="text-gray-600 text-sm">Update your personal information and password</p>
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

                <form method="POST" class="p-6 space-y-6">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
                            <input type="text" id="name" name="name" value="<?php echo $doctor['name']; ?>" required 
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500">
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" id="email" name="email" value="<?php echo $doctor['email']; ?>" required 
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500">
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label for="specialization" class="block text-sm font-medium text-gray-700">Specialization</label>
                            <input type="text" id="specialization" name="specialization" value="<?php echo $doctor['specialization']; ?>" required 
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500">
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
                            <input type="tel" id="phone" name="phone" value="<?php echo $doctor['phone']; ?>" 
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500">
                        </div>
                    </div>

                    <div class="border-t pt-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Change Password</h3>
                        <p class="text-sm text-gray-600 mb-4">Leave blank if you don't want to change password</p>
                        
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label for="current_password" class="block text-sm font-medium text-gray-700">Current Password</label>
                                <input type="password" id="current_password" name="current_password" 
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500">
                            </div>

                            <div>
                                <label for="new_password" class="block text-sm font-medium text-gray-700">New Password</label>
                                <input type="password" id="new_password" name="new_password" 
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500">
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 pt-6">
                        <a href="doctor_dashboard.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Cancel</a>
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Update Profile</button>
                    </div>
                </form>
            </div>

            <!-- Profile Info Card -->
            <div class="bg-white rounded-lg shadow mt-6">
                <div class="px-6 py-4 border-b">
                    <h2 class="text-xl font-semibold">Profile Information</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <i class="fas fa-user text-green-600 w-6"></i>
                            <span class="ml-3 font-medium">Name:</span>
                            <span class="ml-2"><?php echo $doctor['name']; ?></span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-envelope text-green-600 w-6"></i>
                            <span class="ml-3 font-medium">Email:</span>
                            <span class="ml-2"><?php echo $doctor['email']; ?></span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-stethoscope text-green-600 w-6"></i>
                            <span class="ml-3 font-medium">Specialization:</span>
                            <span class="ml-2"><?php echo $doctor['specialization']; ?></span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-phone text-green-600 w-6"></i>
                            <span class="ml-3 font-medium">Phone:</span>
                            <span class="ml-2"><?php echo $doctor['phone'] ?: 'Not provided'; ?></span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-calendar text-green-600 w-6"></i>
                            <span class="ml-3 font-medium">Member Since:</span>
                            <span class="ml-2"><?php echo date('F j, Y', strtotime($doctor['created_at'])); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>