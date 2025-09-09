<link rel="stylesheet" href="electronics.css">

<?php
 require 'includes/header.php';

?>
<form method="GET" action="" class="max-w-4xl mx-auto px-6 py-4 bg-white rounded-lg shadow-md flex flex-wrap items-center gap-6 mb-10">
    <label for="category" class="block text-[#263238] font-semibold">Category:</label>
    <select name="category" id="category" class="border border-[#B0BEC5] rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-[#455A64]">
        <option value="" class="text-[#263238]">All</option>
        <option value="Mobiles" <?php if(isset($_GET['category']) && $_GET['category']=='Mobiles') echo 'selected'; ?>>Mobiles</option>
        <option value="Laptops" <?php if(isset($_GET['category']) && $_GET['category']=='Laptops') echo 'selected'; ?>>Laptops</option>
        <option value="Washing Machines" <?php if(isset($_GET['category']) && $_GET['category']=='Washing Machines') echo 'selected'; ?>>Washing Machines</option>
        <option value="Microwaves" <?php if(isset($_GET['category']) && $_GET['category']=='Microwaves') echo 'selected'; ?>>Microwaves</option>
        <option value="Refrigerators" <?php if(isset($_GET['category']) && $_GET['category']=='Refrigerators') echo 'selected'; ?>>Refrigerators</option>
    </select>

    <label for="min_price" class="block text-[#263238] font-semibold">Min Price:</label>
    <input type="number" name="min_price" id="min_price" value="
    <?php
    
    echo isset($_GET['min_price']) ? htmlspecialchars($_GET['min_price']) : '';?>" class="border border-[#B0BEC5] rounded-md p-2 w-24 focus:outline-none focus:ring-2 focus:ring-[#455A64]">

    <label for="max_price" class="block text-[#263238] font-semibold">Max Price:</label>

    <input type="number" name="max_price" id="max_price" value="
    <?php
    
    echo isset($_GET['max_price']) ? htmlspecialchars($_GET['max_price']) : '';?>" class="border border-[#B0BEC5] rounded-md p-2 w-24 focus:outline-none focus:ring-2 focus:ring-[#455A64]">

    <button type="submit" class="bg-[#263238] text-white font-semibold px-6 py-2 rounded-md hover:bg-[#455A64] transition-colors duration-300">
        Filter
    </button>
</form>


 <?php

$db = new mysqli("localhost", "root", "", "electronics_catalog");
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}




$sql = "SELECT name, category, price, description, image FROM products";
$result = $db->query($sql);





$where = [];
$params = [];
$types = "";


if (!empty($_GET['category'])) {
    $where[] = "category = ?";
    $params[] = $_GET['category'];
    $types .= "s";
}
if (!empty($_GET['min_price'])) {
    $where[] = "price >= ?";
    $params[] = $_GET['min_price'];
    $types .= "d";
}
if (!empty($_GET['max_price'])) {
    $where[] = "price <= ?";
    $params[] = $_GET['max_price'];
    $types .= "d";
}

$sql = "SELECT name, category, price,description, image FROM products";
if ($where) $sql .= " WHERE " . implode(" AND ", $where);

$stmt = $db->prepare($sql);

if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();



?>
<!DOCTYPE html>
<html>
<head>
    <title>Electronics Catalog</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F7F7F7] text-[#263238] font-sans leading-relaxed ">

<h2 class="text-3xl font-bold mb-8 text-[#455A64]">Electronics Catalog</h2>

<?php if ($result && $result->num_rows > 0): ?>
    <ul class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8 max-w-7xl mx-auto">
        <?php while ($row = $result->fetch_assoc()): ?>
            <li class="bg-white p-6 rounded-lg shadow-md flex flex-col items-center">
                <?php
                $imgPath = !empty($row['image']) && file_exists(__DIR__ . '/uploads/' . basename($row['image']))
                    ? 'uploads/' . basename($row['image'])
                    : '';
                if ($imgPath):
                ?>
                    <img class="w-52 h-52 object-contain rounded-md mb-4" src="<?php echo htmlspecialchars($imgPath); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                <?php else: ?>
                    <em class="text-[#B0BEC5] mb-4">No image available</em>
                <?php endif; ?>
                <strong class="text-xl font-semibold mb-2 text-[#263238]">
                    <?php echo htmlspecialchars($row['name']); ?>
                </strong>
                <div class="mb-1 text-[#455A64]">
                    Category: <?php echo htmlspecialchars($row['category']); ?>
                </div>
                <div class="mb-1 font-bold">
                    Price: $<?php echo htmlspecialchars($row['price']); ?>
                </div>
                <div class="mb-4 text-[#455A64]">
                    Description: <?php echo htmlspecialchars($row['description']); ?>
                </div>
            </li>
        <?php endwhile; ?>
    </ul>
<?php else: ?>
    <p class="text-center text-[#455A64]">No products found in catalog.</p>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>
</body>
</html>

