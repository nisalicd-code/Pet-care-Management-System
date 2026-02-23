 
<?php 
include '../db.php';

if (!isLoggedIn()) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user's pets
$stmt = $pdo->prepare("SELECT * FROM pets WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$pets = $stmt->fetchAll();

// Handle pet deletion
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    
    // Check if pet belongs to user
    $stmt = $pdo->prepare("SELECT * FROM pets WHERE pet_id = ? AND user_id = ?");
    $stmt->execute([$delete_id, $user_id]);
    $pet = $stmt->fetch();
    
    if ($pet) {
        try {
            $stmt = $pdo->prepare("DELETE FROM pets WHERE pet_id = ?");
            $stmt->execute([$delete_id]);
            $_SESSION['success'] = "Pet deleted successfully!";
            header("Location: view_pets.php");
            exit();
        } catch(PDOException $e) {
            $error = "Error deleting pet: " . $e->getMessage();
        }
    } else {
        $error = "Pet not found or access denied!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Pets - PetCare</title>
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
            <h1 class="text-3xl font-bold">My Pets</h1>
            <a href="add_pet.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded flex items-center">
                <i class="fas fa-plus-circle mr-2"></i> Add New Pet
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

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($pets as $pet): ?>
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-xl font-semibold"><?php echo $pet['pet_name']; ?></h3>
                            <span class="bg-blue-100 text-blue-800 text-sm px-2 py-1 rounded"><?php echo $pet['species']; ?></span>
                        </div>
                        
                        <div class="space-y-2 text-sm text-gray-600">
                            <div class="flex items-center">
                                <i class="fas fa-dna mr-2 text-purple-500"></i>
                                <span>Breed: <?php echo $pet['breed'] ?: 'Not specified'; ?></span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-birthday-cake mr-2 text-green-500"></i>
                                <span>Age: <?php echo $pet['age']; ?> years</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-calendar mr-2 text-yellow-500"></i>
                                <span>Added: <?php echo date('M j, Y', strtotime($pet['created_at'])); ?></span>
                            </div>
                        </div>

                        <div class="mt-6 flex space-x-2">
                            <a href="edit_pet.php?id=<?php echo $pet['pet_id']; ?>" 
                               class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white text-center py-2 rounded">
                                <i class="fas fa-edit mr-1"></i> Edit
                            </a>
                            <a href="view_pets.php?delete_id=<?php echo $pet['pet_id']; ?>" 
                               onclick="return confirm('Are you sure you want to delete <?php echo $pet['pet_name']; ?>?')"
                               class="flex-1 bg-red-500 hover:bg-red-600 text-white text-center py-2 rounded">
                                <i class="fas fa-trash mr-1"></i> Delete
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (count($pets) == 0): ?>
            <div class="bg-white rounded-lg shadow p-8 text-center">
                <i class="fas fa-paw text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">No Pets Added Yet</h3>
                <p class="text-gray-500 mb-4">Start by adding your first pet to manage their care.</p>
                <a href="add_pet.php" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded">
                    Add Your First Pet
                </a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>