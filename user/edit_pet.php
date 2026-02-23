 
<?php 
include '../db.php';

if (!isLoggedIn()) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$pet_id = $_GET['id'] ?? null;

if (!$pet_id) {
    header("Location: view_pets.php");
    exit();
}

// Check if pet belongs to user
$stmt = $pdo->prepare("SELECT * FROM pets WHERE pet_id = ? AND user_id = ?");
$stmt->execute([$pet_id, $user_id]);
$pet = $stmt->fetch();

if (!$pet) {
    header("Location: view_pets.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pet_name = $_POST['pet_name'];
    $species = $_POST['species'];
    $breed = $_POST['breed'];
    $age = $_POST['age'];

    try {
        $stmt = $pdo->prepare("UPDATE pets SET pet_name = ?, species = ?, breed = ?, age = ? WHERE pet_id = ?");
        $stmt->execute([$pet_name, $species, $breed, $age, $pet_id]);
        
        $_SESSION['success'] = "Pet updated successfully!";
        header("Location: view_pets.php");
        exit();
    } catch(PDOException $e) {
        $error = "Error updating pet: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pet - PetCare</title>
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
                <h2 class="text-xl font-semibold">Edit Pet</h2>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 m-4 rounded">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="p-6 space-y-6">
                <div>
                    <label for="pet_name" class="block text-sm font-medium text-gray-700">Pet Name</label>
                    <input type="text" id="pet_name" name="pet_name" value="<?php echo htmlspecialchars($pet['pet_name']); ?>" required 
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label for="species" class="block text-sm font-medium text-gray-700">Species</label>
                    <select id="species" name="species" required 
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Species</option>
                        <option value="Dog" <?php echo $pet['species'] == 'Dog' ? 'selected' : ''; ?>>Dog</option>
                        <option value="Cat" <?php echo $pet['species'] == 'Cat' ? 'selected' : ''; ?>>Cat</option>
                        <option value="Bird" <?php echo $pet['species'] == 'Bird' ? 'selected' : ''; ?>>Bird</option>
                        <option value="Rabbit" <?php echo $pet['species'] == 'Rabbit' ? 'selected' : ''; ?>>Rabbit</option>
                        <option value="Other" <?php echo $pet['species'] == 'Other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>

                <div>
                    <label for="breed" class="block text-sm font-medium text-gray-700">Breed</label>
                    <input type="text" id="breed" name="breed" value="<?php echo htmlspecialchars($pet['breed']); ?>"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label for="age" class="block text-sm font-medium text-gray-700">Age (years)</label>
                    <input type="number" id="age" name="age" value="<?php echo $pet['age']; ?>" min="0" max="50" step="0.1"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div class="flex justify-end space-x-3">
                    <a href="view_pets.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Cancel</a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Update Pet</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>