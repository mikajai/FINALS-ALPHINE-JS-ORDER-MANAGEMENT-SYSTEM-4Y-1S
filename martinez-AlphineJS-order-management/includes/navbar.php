<nav class="bg-white shadow-md top-0 py-2 left-0 w-full z-50">
    <div class="container mx-auto px-6 flex items-center justify-between">

        <a href="index.php" class="flex flex-col items-start">
            <div class="flex items-center">
                <img src="img/sweet-bakes-icon.png" alt="icon" class="h-12 w-auto">
                <img src="img/name.png" alt="name" class="h-11 w-auto ml-3 mt-4">
            </div>
            <p class="text-sm text-black mb-2">Signed in as <span class="font-semibold text-[#3B1E54"><?= ($admin['username']) ?></span></p>
        </a>

        <ul class="flex space-x-5 text-black font-medium">
            <li>
                <a href="index.php" class="hover:text-[#9B7EBD] transition">Home</a> |
            </li>

            <?php if ($admin['is_superadmin']): ?>
                <li>
                    <a href="user_management.php" class="hover:text-[#9B7EBD] transition">User Management</a> |
                </li>
            <?php endif; ?>

            <li>
                <a href="view_products.php" class="hover:text-[#9B7EBD] transition">Product List</a> | 
            </li>

            <li>
                <a href="view_transactions.php" class="hover:text-[#9B7EBD] transition">Transaction List</a> | 
            </li>

            <li>
                <a href="#" id="logoutButton" class="hover:text-[#9B7EBD] transition">Log Out</a> 
            </li>
        </ul>
    </div>
</nav>