<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$admin = $_SESSION['admin'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SBJ | Product List</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-[#D4BEE4] font-[Courier]">

    <?php include 'includes/navbar.php'; ?>

    <div class="max-w-7xl mx-auto mt-6 px-2" x-data="productListTable()" x-init="loadProducts()">
        <div class="bg-white rounded-lg shadow-md p-4 overflow-x-auto">
            <h1 class="text-2xl font-bold mb-4 text-[#3B1E54]">Product List</h1>

            <!-- product table -->
            <table class="w-full border-collapse border border-gray-300">
                <thead class="bg-[#3B1E54] text-white text-center">
                    <tr>
                        <th class="p-3 border border-gray-300">Product ID</th>
                        <th class="p-3 border border-gray-300">Image</th>
                        <th class="p-3 border border-gray-300">Product Name</th>
                        <th class="p-3 border border-gray-300">Category</th>
                        <th class="p-3 border border-gray-300">Price (₱)</th>
                        <th class="p-3 border border-gray-300">Added By</th>
                        <th class="p-3 border border-gray-300">Date Added</th>
                    </tr>
                </thead>
                <tbody id="productTable" class="text-center">
                    <template x-for="product in products" :key="product.product_id">
                        <tr class="border-t hover:bg-purple-50 transition">
                            <td class="p-2" x-text="product.product_id"></td>
                            <td class="p-2">
                                <img :src="product.product_image_path ? `img/${product.product_image_path}` : 'img/no-image.png'" alt="Product Image" class="w-12 h-12 object-cover rounded-md mx-auto">
                            </td>
                            <td class="p-2 font-medium" x-text="product.product_name"></td>
                            <td class="p-2" x-text="product.product_category"></td>
                            <td class="p-2" x-text="₱${parseFloat(product.product_price).toFixed(2)}"></td>
                            <td class="p-2" x-text="product.added_by_name"></td>
                            <td class="p-2" x-text="product.date_added ?? '' "></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    <script>

        function productListTable() {
            return {
                products: [],
                loadProducts() {
                    $.post('api.php', { action: 'getAllMenu' }, (res) => {
                        if (!res.success) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'Failed to load products.',
                                confirmButtonColor: '#9B7EBD'
                            });
                            return;
                        }
                        this.products = res.products;
                    }, 'json');
                }
            }
        }

        // logout button
        document.getElementById('logoutButton').addEventListener('click', async (event) => {
            event.preventDefault();

            const { isConfirmed } = await Swal.fire({
                title: 'You are Logging Out..',
                showCancelButton: true,
                confirmButtonText: 'Log Out',
                cancelButtonText: 'Cancel',
                icon: 'warning'
            });

            if (!isConfirmed) return;

            const res = await fetch('api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'logoutUser' })
            });

            const data = await res.json();

            if (data.success) {
                window.location.href = 'login.php';
            } else {
                Swal.fire('Error', 'Something went wrong logging out.', 'error');
            }
        });
    </script>
</body>
</html>
