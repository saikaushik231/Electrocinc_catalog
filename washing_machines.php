<link rel="stylesheet" href="style.css" /><?php
require 'includes/header.php';
$db = new mysqli("localhost", "root", "", "electronics_catalog");
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

$sql = "SELECT name, price, description, image FROM products WHERE category = 'Washing Machines'";
$result = $db->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Washing Machines Catalog</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F7F7F7] text-[#263238] font-sans leading-relaxed">

    <h2 class="text-3xl font-bold mb-8 text-[#455A64]">Washing Machines</h2>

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
                        <img class="w-52 h-52 object-contain rounded-md mb-4"
                             src="<?php echo htmlspecialchars($imgPath); ?>"
                             alt="<?php echo htmlspecialchars($row['name']); ?>">
                    <?php else: ?>
                        <em class="text-[#B0BEC5] mb-4">No image available</em>
                    <?php endif; ?>
                    <strong class="text-xl font-semibold mb-2 text-[#263238]">
                        <?php echo htmlspecialchars($row['name']); ?>
                    </strong>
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
        <p class="text-center text-[#455A64]">No washing machines found in the catalog.</p>
    <?php endif; ?>

</body>
</html>

