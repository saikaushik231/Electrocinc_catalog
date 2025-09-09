<?php
include 'db_connect.php';
require 'includes/header.php';

$categories = [
    [
        'name' => 'Mobiles',
        'url' => 'mobiles.php',
        'image' => 'https://th.bing.com/th/id/OIP.5qs5kPoQfTYiQOlgPA9s9gHaFj?w=207&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3'
    ],
    [
        'name' => 'Washing Machines',
        'url' => 'washing_machines.php',
        'image' => 'https://th.bing.com/th/id/OIP.az3rKhmADPJGe5oNSQOCfwHaHa?w=203&h=204&c=7&r=0&o=5&dpr=1.3&pid=1.7'
    ],
    [
        'name' => 'Refrigerators',
        'url' => 'refrigerators.php',
        'image' => 'https://th.bing.com/th/id/OIP.Yc9V0G4AHgIlqwjaXg87fwHaII?w=190&h=208&c=7&r=0&o=5&dpr=1.3&pid=1.7'
    ],
    [
        'name' => 'Microwaves',
        'url' => 'microwaves.php',
        'image' => 'https://th.bing.com/th/id/OIP.i4I4wei9aC7RDEFwnpyw-gHaHa?w=179&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3'
    ],
    [
        'name' => 'Laptops',
        'url' => 'laptops.php',
        'image' => 'https://th.bing.com/th/id/OIP.nDWm4dmkK5L5T_BUECgEYAHaFK?w=270&h=188&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3'
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Welcome to Electronics Catalog</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F7F7F7] text-[#263238] font-sans">

<!-- Add margin top (e.g., mt-16) to create gap from header -->
<!-- Center the text with text-center -->
<!-- Use font-serif for different font style -->
<h2 class="text-3xl font-bold mt-16 mb-10 px-6 text-[#455A64] text-center font-serif">
    Welcome to Electronics Catalog
</h2>

<div class="max-w-7xl mx-auto px-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-10">
    <?php foreach ($categories as $category): ?>
        <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300 cursor-pointer">
            <a href="<?php echo htmlspecialchars($category['url']); ?>" class="block">
                <img src="<?php echo htmlspecialchars($category['image']); ?>" alt="<?php echo htmlspecialchars($category['name']); ?>"
                     class="w-full h-48 object-cover transition-transform duration-300 hover:scale-105" />
                <h3 class="text-xl font-semibold text-[#263238] p-4 text-center">
                    <?php echo htmlspecialchars($category['name']); ?>
                </h3>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<?php
require 'includes/footer.php';
?>

</body>
</html>
