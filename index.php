 
<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Care Management System</title>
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
                <div class="flex space-x-4">
                    <a href="login.php" class="hover:bg-blue-700 px-3 py-2 rounded">User Login</a>
                    <a href="doctor/doctor_login.php" class="hover:bg-blue-700 px-3 py-2 rounded">Doctor Login</a>
                    <a href="admin/admin_login.php" class="hover:bg-blue-700 px-3 py-2 rounded">Admin Login</a>
                    <a href="register.php" class="bg-green-500 hover:bg-green-600 px-3 py-2 rounded">Register</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bg-blue-500 text-white py-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-5xl font-bold mb-6">Welcome to PetCare</h1>
            <p class="text-xl mb-8">Comprehensive pet care management for pet owners, doctors, and administrators</p>
            <div class="flex justify-center space-x-4">
                <a href="register.php" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100">
                    Get Started
                </a>
                <a href="login.php" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600">
                    Sign In
                </a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12">Our Services</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Pet Owner Card -->
                <div class="bg-gray-50 p-6 rounded-lg shadow-md text-center">
                    <i class="fas fa-user text-4xl text-blue-500 mb-4"></i>
                    <h3 class="text-xl font-semibold mb-3">For Pet Owners</h3>
                    <ul class="text-gray-600 text-left space-y-2">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Manage your pets</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Book appointments</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>View medical history</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Find doctors</li>
                    </ul>
                </div>

                <!-- Doctor Card -->
                <div class="bg-gray-50 p-6 rounded-lg shadow-md text-center">
                    <i class="fas fa-user-md text-4xl text-green-500 mb-4"></i>
                    <h3 class="text-xl font-semibold mb-3">For Doctors</h3>
                    <ul class="text-gray-600 text-left space-y-2">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Manage schedule</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>View appointments</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Add medical records</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Update patient status</li>
                    </ul>
                </div>

                <!-- Admin Card -->
                <div class="bg-gray-50 p-6 rounded-lg shadow-md text-center">
                    <i class="fas fa-cog text-4xl text-purple-500 mb-4"></i>
                    <h3 class="text-xl font-semibold mb-3">For Administrators</h3>
                    <ul class="text-gray-600 text-left space-y-2">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Manage doctors</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>View all appointments</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Monitor system</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>User management</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; 2024 PetCare Management System. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>