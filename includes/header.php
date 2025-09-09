<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Electronics Product Catalog</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    html, body { margin: 0; padding: 0; width: 100%; }
    header {
        border-radius: 0.8rem;
        overflow: hidden;
    }
    nav a {
        border-radius: 0.4rem;
    }
    .add-product-link {
        border-radius: 0.8rem;
    }
  </style>
</head>
<body>
<header class="bg-[#263238] text-[#FFFFFF] p-6 shadow-md relative w-full">
  <h1 class="text-3xl font-bold mb-3 gap-10 ">Electronics Product Catalog</h1>
  <nav class="space-x-4 font-semibold">
    <a href="../electronic_catalog/index.php" class="hover:underline hover:text-[#F7F7F7]">All Products</a> |
    <a href="./electronics.php" class="hover:underline hover:text-[#F7F7F7]">Electronics</a> |
    <a href="./mobiles.php" class="hover:underline hover:text-[#F7F7F7]">Mobiles</a> |
    <a href="./laptops.php" class="hover:underline hover:text-[#F7F7F7]">Laptops</a> |
    <a href="./washing_machines.php" class="hover:underline hover:text-[#F7F7F7]">Washing Machines</a> |
    <a href="./microwaves.php" class="hover:underline hover:text-[#F7F7F7]">Microwaves</a> |
    <a href="./refrigerators.php" class="hover:underline hover:text-[#F7F7F7]">Refrigerators</a> |
  </nav>
  <a href="./add.php" class="add-product-link absolute top-5 right-5 bg-white text-[#263238] px-4 py-2 font-bold shadow-md hover:bg-[#B0BEC5] hover:text-white transition-colors duration-300">Add Product +</a>
  <hr class="border-[#B0BEC5] mt-4" />
</header>
</body>
</html>
