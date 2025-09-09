<link rel="stylesheet" href="style.css" />
<?php

require 'db_connect.php'; 
require 'includes/header.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $price = trim($_POST['price']);
    $stock = trim($_POST['stock']);
    $description = trim($_POST['description']);

   
    if (
        empty($name) || empty($category) || empty($price) ||
        empty($stock) || empty($description)
    ) {
        $message = "Please fill in all fields.";
    } elseif (!is_numeric($price) || !is_numeric($stock) || $price < 0 || $stock < 0) {
        $message = "Price and stock must be positive numbers.";
    } elseif (!isset($_FILES['image']) || $_FILES['image']['error'] != 0) {
        $message = "Error uploading image.";
    } else {
       $file = $_FILES['image'];
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $max_size = 2 * 1024 * 1024; 

        if (!in_array($file['type'], $allowed_types)) {
            $message = "Invalid image type. Only JPG, PNG, GIF allowed.";
        } elseif ($file['size'] > $max_size) {
            $message = "Image must be less than 2MB.";
        } else {
        
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $unique = uniqid('img_', true) . '.' . $ext;
           $upload_dir = __DIR__ . '/uploads';
            $upload_path = $upload_dir . '/' . $unique;


            if (move_uploaded_file($file['tmp_name'], $upload_path)) {
              
                $relative_path = 'uploads/' . $unique;

            
               $stmt = $db->prepare("INSERT INTO products (`name`, `category`, `price`, `description`, `stock`, `image`) VALUES (?, ?, ?, ?, ?, ?)");

                $stmt->bind_param('ssdsds', $name, $category, $price, $description, $stock, $relative_path);



                if ($stmt->execute()) {
                    $message = "Product added successfully!";
                } else {
                    $message = "Database error: " . $db->$error;
                    unlink($upload_path);
                }
                $stmt->close();
            } else {
                $message = "Error saving uploaded image.";
            }
        }
    }
}
?>

<div class="max-w-lg mx-auto p-8 bg-white rounded-xl shadow-lg mt-10">
    <h2 class="text-2xl font-bold mb-6 text-[#263238]">Add New Product</h2>
    <?php if (!empty($message)): ?>
        <div class="mb-6 text-green-600 font-semibold"><?= htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" enctype="multipart/form-data">
        <div class="mb-5">
            <label for="name" class="block text-[#263238] font-semibold mb-2">Product Name</label>
            <input type="text" id="name" name="name" required class="w-full border border-[#B0BEC5] rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-[#455A64]" />
        </div>
        <div class="mb-5">
            <label for="category" class="block text-[#263238] font-semibold mb-2">Category</label>
            <select id="category" name="category" required class="w-full border border-[#B0BEC5] rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-[#455A64]">
                <option value="Mobiles">Mobiles</option>
                <option value="Microwaves">Microwaves</option>
                <option value="Refrigerators">Refrigerators</option>
                <option value="Washing Machines">Washing Machines</option>
                <option value="Laptops">Laptops</option>
            </select>
        </div>
        <div class="mb-5">
            <label for="price" class="block text-[#263238] font-semibold mb-2">Price ($)</label>
            <input type="number" id="price" name="price" step="0.01" required class="w-full border border-[#B0BEC5] rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-[#455A64]" />
        </div>
        <div class="mb-5">
            <label for="stock" class="block text-[#263238] font-semibold mb-2">Stock</label>
            <input type="number" id="stock" name="stock" required class="w-full border border-[#B0BEC5] rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-[#455A64]" />
        </div>
        <div class="mb-5">
            <label for="description" class="block text-[#263238] font-semibold mb-2">Description</label>
            <textarea id="description" name="description" required class="w-full border border-[#B0BEC5] rounded-md p-3 resize-none h-28 focus:outline-none focus:ring-2 focus:ring-[#455A64]"></textarea>
        </div>
        <div class="mb-5">
            <label for="image" class="block text-[#263238] font-semibold mb-2">Product Image</label>
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif" required class="w-full text-[#263238]" />
            <p class="text-[#455A64] text-sm mt-1">Max 2MB. JPG, PNG, GIF only.</p>
        </div>
        <div class="mt-6">
            <button type="submit" class="bg-[#263238] text-white font-semibold px-6 py-3 rounded-md hover:bg-[#455A64] transition-colors duration-300 w-full">
                Add Product
            </button>
        </div>
    </form>
</div>
