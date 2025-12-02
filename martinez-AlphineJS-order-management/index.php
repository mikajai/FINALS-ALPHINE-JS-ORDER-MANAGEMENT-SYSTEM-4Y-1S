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
    <title>SBJ | Home</title>
    <link rel="icon" href="img/sweet-bakes-icon.png" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-[#EEEEEE] font-[Courier]">

    <?php include 'includes/navbar.php'; ?>

    <section class="py-6 px-10 bg-[#D4BEE4] min-h-screen flex gap-2">

        <!-- add a new menu button, croissant and pastries header, product previews -->
        <div class="flex-1 rounded-md p-2" x-data="{ activeHeader: 'croissant' }">
            <button id="openAddMenuModal" class="bg-[#9B7EBD] hover:bg-[#3B1E54] text-white font-semibold px-4 py-2 mb-2 rounded-md shadow-md transition">
                Add a New Menu
            </button>
        
            <div class="menu flex-1">
                <section id="croissant-pastry-header" class="relative w-full mb-3">
                    <div class="container max-w-full h-16 grid grid-cols-2 bg-[#3B1E54] text-white items-center">
                        <button @click="activeHeader = 'croissant'" id="croissantHeader" class="text-lg tracking-widest h-full w-full flex items-center justify-center">CROISSANTS</button>
                        <button @click="activeHeader = 'pastries'" id="pastriesHeader" class="text-lg tracking-widest h-full w-full flex items-center justify-center">PASTRIES</button>
                    </div>
                </section>

                <!-- croissant menu preview -->
                <div id="croissantPreview" class="grid grid-cols-4 gap-4" x-show="activeHeader === 'croissant'"></div>

                <!-- pastries menu preview -->
                <div id="pastriesPreview" class="grid grid-cols-4 gap-4" x-show="activeHeader === 'pastries'"></div>
            </div>
        </div>


        <!-- ordered items -->
        <div class="orderedItems w-80 bg-white border border-gray-200 rounded-md shadow-md p-4">
            <h2 class="text-xl font-semibold mb-4">Ordered Items</h2>

            <div class="orderedList flex flex-col gap-2 h-auto border border-gray-200 p-4 mb-2"></div>
            
            <div class="total text-lg font-bold mt-4">Total: </div>

            <div class="payment mt-4 flex flex-col gap-2">
                <label for="amount" class="block text-gray-700 text-sm font-bold">Enter the amount here</label>
                <input type="number" id="amount" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <button class="bg-[#9B7EBD] hover:bg-[#3B1E54] text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Pay!</button>
            </div>
        </div>

    </section>

    <!-- order receipt section -->
    <section>
        <div id="receipt" class="hidden fixed top-0 left-0 w-full h-full bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white p-8 rounded-lg shadow-lg w-[500px] h-auto text-center font-[Courier]">
                <h2 class="text-2xl font-bold mb-1">Receipt</h2>
                <p class="text-xs mb-5 text-[#3B1E54]">Thanks for ordering at Sweet Bakes by J.</p>
                
                <div id="receiptDetails" class="text-left mb-4"></div>
                    <button onclick="window.print()" class="bg-[#9B7EBD] hover:bg-[#3B1E54] text-white py-2 px-4 rounded mr-2">Print</button>
                    <button onclick="closeReceipt()" class="bg-gray-300 hover:bg-gray-400 text-black py-2 px-4 rounded">Close</button>
                </div>
            </div>
        </div>
    </section>


    <!-- adding a new menu using modal -->
    <div id="addMenuModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6">
            <h2 class="text-2xl font-semibold mb-4">Add a New Menu</h2>

            <form id="addMenuForm" class="space-y-4" enctype="multipart/form-data">
                <div>
                    <label for="product_image" class="block text-sm font-medium mb-1">Product Image:</label>
                    <input type="file" id="product_image" name="product_image" accept="image/*" required
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-[#9B7EBD] focus:outline-none">
                </div>

                <div class="flex gap-4">
                    <div class="flex-1">
                    <label for="product_name" class="block text-sm font-medium mb-1">Product Name:</label>
                    <input type="text" id="product_name" name="product_name"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-[#9B7EBD] focus:outline-none"
                        required>
                    </div>
                    <div class="flex-1">
                    <label for="product_price" class="block text-sm font-medium mb-1">Product Price:</label>
                    <input type="number" id="product_price" name="product_price" step="0.01"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-[#9B7EBD] focus:outline-none"
                        required>
                    </div>
                </div>

                <div>
                    <label for="product_category" class="block text-sm font-medium mb-1">Product Category:</label>
                    <select id="product_category" name="product_category" required
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-[#9B7EBD] focus:outline-none">
                    <option value="" disabled selected>Select a category</option>
                    <option value="croissants">Croissants</option>
                    <option value="pastries">Pastries</option>
                    </select>
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" id="closeAddMenuModal"
                    class="bg-gray-300 hover:bg-gray-400 text-black font-semibold px-4 py-2 rounded-md transition">Close</button>
                    <button type="submit"
                    class="bg-[#9B7EBD] hover:bg-[#3B1E54] text-white font-semibold px-4 py-2 rounded-md transition">Add Menu</button>
                </div>
            </form>
        </div>
    </div>



    <script>

        // ordered items section
        let orders = []; // empty on load
        let total = 0; // zero on load

        function updateList() {
            const orderedList = document.querySelector('.orderedList');
            const displayTotal = document.querySelector('.total');

            orderedList.innerHTML = '';
            orders.forEach(item => {
                orderedList.innerHTML += `
                    <div class="flex justify-between items-center w-full mb-2 border-b pb-2">
                        <div class="flex flex-col">
                        <div class="flex justify-between items-center w-full">
                            <h1 class="text-md font-semibold">${item.name}</h1>
                            <p class="text-right font-semibold ml-2">Php ${item.itemTotal.toFixed(2)}</p>
                        </div>
                        <p class="text-sm text-gray-600">Qty: ${item.quantity}</p>
                        </div>
                    </div>`;

            });

            displayTotal.textContent = `Total: Php ${total.toFixed(2)}`;
        }


        // add to order button logic
        $(document).on('click', '.add-to-order', function () {
            const card = $(this).closest('.flex-col');
            const name = card.find('.item-name').text();
            const price = parseFloat(card.find('.item-price').text().replace(/[^\d.]/g, ''));
            const quantity = parseInt(card.find('.item-quantity').val());

            // there must be a valid quantity of orderr
            if (!quantity || quantity <= 0) {
                Swal.fire('Error', 'Enter a valid quantity.', 'warning');
                return;
            }

            const itemTotal = price * quantity;
            orders.push({ name, quantity, itemTotal });
            total += itemTotal;
            updateList();
        });

        
        // handles payment button
        $('.payment button').on('click', function () {
            const paid = parseFloat($('#amount').val());

            // error if a number is not used/invalid payment amount
            if (isNaN(paid) || paid <= 0) {
                Swal.fire('Error', 'Please enter a valid payment amount.', 'error');
                return;
            }

            // error if the payment is unsufficient
            if (paid < total) {
                Swal.fire('Error', 'Not enough balance. Please try again.', 'error');
                return;
            }

            const change = paid - total;

            // save order in database
            fetch('api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action: 'saveOrder',
                    orders: orders,
                    total: total,
                    paid: paid,
                    change: change
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showReceipt(paid, change);
                    resetOrder();
                    Swal.fire('Success', 'Payment completed successfully!', 'success');
                } else {
                    Swal.fire('Error', data.message || 'Unknown error occurred.', 'error');
                }
            })
            .catch(err => {
                console.error(err);
                Swal.fire('Error', 'Failed to save order. Please try again later.', 'error');
            });
        });



        // reset order form for next transaction
        function resetOrder() {
            orders = [];
            total = 0;

            updateList();
            $('#amount').val('');
            $('.item-quantity').val('');
        }


        // for showing receipt
        function showReceipt(paid, change) {
            const receipt = document.getElementById('receipt');
            const receiptDetails = document.getElementById('receiptDetails');

            let receiptHTML = '';
            orders.forEach(item => { receiptHTML += 
                `<div class="flex justify-between mb-1">
                    <span>${item.name} x ${item.quantity}</span>
                    <span>Php ${item.itemTotal.toFixed(2)}</span>
                </div>`;
            });

            receiptHTML += 
                `<hr class="my-2">
                <div class="flex justify-between font-bold">
                    <span>Total:</span>
                    <span>Php ${total.toFixed(2)}</span>
                </div>
                <div class="flex justify-between">
                    <span>Paid:</span>
                    <span>Php ${paid.toFixed(2)}</span>
                </div>
                <div class="flex justify-between">
                    <span>Change:</span>
                    <span>Php ${change.toFixed(2)}</span>
                </div>`;

            receiptDetails.innerHTML = receiptHTML;
            receipt.classList.remove('hidden');
        }

        // handles closing or hiding receipt
        function closeReceipt() {
            document.getElementById('receipt').classList.add('hidden');
        }


        // showing adding a new menu modal
        const addMenuModal = document.getElementById('addMenuModal');
        const openAddMenuModal = document.getElementById('openAddMenuModal');
        const closeAddMenuModal = document.getElementById('closeAddMenuModal');
        const addMenuForm = document.getElementById('addMenuForm');

        openAddMenuModal.addEventListener('click', () => addMenuModal.classList.remove('hidden'));
        closeAddMenuModal.addEventListener('click', () => addMenuModal.classList.add('hidden'));


        // submitting a new product/menu
        $('#addMenuForm').on('submit', async function (e) {
            e.preventDefault();
            
            // used because a file need to be uploaded
            const formData = new FormData(this);
            formData.append('action', 'addNewMenu');

            try {
                const res = await fetch('api.php', { 
                    method: 'POST', 
                    body: formData 
                });

                const data = await res.json();

                if (data.success) {
                    Swal.fire('Success', data.message, 'success');
                    $('#addMenuModal').addClass('hidden');
                    this.reset();
                    loadProducts();
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            } catch (err) {
                Swal.fire('Error', 'Something went wrong.', 'error');
            }
        });

        
        // displays all product depending on its category
        async function loadProducts() {
            const res = await fetch('api.php', {
                method: 'POST',
                headers: { 'Content-Type':'application/json'},
                body: JSON.stringify({
                    action: 'getAllMenu'
                })
            });

            const data = await res.json();

            if (data.success) {
                $('#croissantPreview').empty();
                $('#pastriesPreview').empty();

                data.products.forEach(product => {
                    const card = 
                    `<div class="flex flex-col border bg-white rounded-md shadow-md p-4">
                        <img src="img/${product.product_image_path}" alt="${product.product_name}" class="h-40 w-full object-cover rounded-md">
                        <h1 class="item-name mt-4 text-sm font-semibold">${product.product_name}</h1>
                        <p class="item-price text-[#3B1E54]">Php ${parseFloat(product.product_price).toFixed(2)}</p>
                        <input type="number" class="item-quantity text-sm my-2 border rounded-md py-2 px-3" min="0" placeholder="Enter Quantity">

                        <div class="flex justify-end mt-2">
                            <button class="add-to-order bg-[#9B7EBD] hover:bg-[#3B1E54] text-white text-sm font-[Courier] px-3 py-2 rounded-md tracking-wider">Add to order</button>
                        </div>
                    </div>`;

                    if (product.product_category === 'croissants') {
                        $('#croissantPreview').append(card);
                    } else if (product.product_category === 'pastries') {
                        $('#pastriesPreview').append(card);
                    }
                });
            }
        }


        // display all menu items
        $(document).ready(function() {
            loadProducts();
        });


        // logout button
        document.getElementById('logoutButton').addEventListener('click', async (event) => {
            event.preventDefault();

            const {isConfirmed} = await Swal.fire({
                title: 'You are Logging Out..',
                showCancelButton: true,
                confirmButtonText: 'Log Out',
                cancelButtonText: 'Cancel',
                icon: 'warning'
            });

            if (!isConfirmed) return;

            try {
                const res = await fetch('api.php', {
                    method: 'POST',
                    headers: { 'Content-Type':'application/json'},
                    body: JSON.stringify({
                        action: 'logoutUser'
                    })
                });

                const data = await res.json();

                if (data.success) {
                    window.location.href = 'login.php';
                } else {
                    Swal.fire('Error', data.message || 'Something went wrong logging out.', 'error');
                }
            } catch(err) {
                console.error(err);
                Swal.fire('Error','Something went wrong.','error');
            }
        });
    </script>
</body>
</html>