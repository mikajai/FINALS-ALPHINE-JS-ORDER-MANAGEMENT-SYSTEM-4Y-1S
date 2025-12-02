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
    <title>SBJ | Transaction Reports</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-[#D4BEE4] font-[Courier]">

    <?php include 'includes/navbar.php'; ?>

    <div class="max-w-7xl mx-auto mt-6 px-2">

        <!-- start and end date, filter and print button -->
        <div class="flex flex-wrap gap-3 mb-6 items-center">
            <input type="date" id="date_start" class="p-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-[#9B7EBD] focus:outline-none">
            <input type="date" id="date_end" class="p-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-[#9B7EBD] focus:outline-none">
            <button id="filterBtn" class="bg-[#9B7EBD] hover:bg-[#3B1E54] text-white px-4 py-2 rounded-md transition shadow-md">Filter</button>
            <button id="printBtn" class="bg-green-500 hover:bg-green-700 text-white px-4 py-2 rounded-md transition shadow-md">Print</button>
        </div>

        <!-- transaction list table -->
        <div id="printableDiv" class="bg-white rounded-lg shadow-md p-5 overflow-x-auto">
            <table class="w-full border-collapse border border-gray-300">
                <div class="flex items-center gap-3 mb-4">
                    <img src="img/sweet-bakes-icon.png" alt="icon" class="h-10 w-auto">
                    <h1 class="mt-2 text-2xl font-bold text-[#3B1E54]">Transaction History</h1>
                </div>
                
                <thead class="bg-[#3B1E54] text-white text-center">
                    <tr>
                        <th class="p-3 border border-gray-300">Order ID</th>
                        <th class="p-3 border border-gray-300">Items</th>
                        <th class="p-3 border border-gray-300">Total</th>
                        <th class="p-3 border border-gray-300">Payment</th>
                        <th class="p-3 border border-gray-300">Change</th>
                        <th class="p-3 border border-gray-300">Cashier</th>
                        <th class="p-3 border border-gray-300">Date</th>
                    </tr>
                </thead>
                <tbody id="transactionTable" class="text-center"></tbody>
                <tfoot class="bg-gray-200 font-bold text-center">
                    <tr>
                        <td colspan="6" class="p-2 text-right">Total Sales:</td>
                        <td id="totalSales" class="p-2 text-left"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <script>
        function loadTransactions() {
            const start = $('#date_start').val();
            const end = $('#date_end').val();

            $.post('api.php', { 
                action: 'getAllTransactions', 
                start, 
                end }, function(res) {
                if (!res.success) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Failed to load transactions',
                        confirmButtonColor: '#9B7EBD'
                    });
                    return;
                }

                const tbody = $('#transactionTable');
                tbody.empty();

                let totalSales = 0;

                res.transactions.forEach(t => {
                    const items = JSON.parse(t.order_items)
                        .map(i => `${i.name} (x${i.quantity})`)
                        .join(', ');

                    tbody.append(`
                        <tr class="border-t">
                            <td class="p-2 text-center">${t.order_id}</td>
                            <td class="p-2 text-center">${items}</td>
                            <td class="p-2 text-center">₱${parseFloat(t.total_amount).toFixed(2)}</td>
                            <td class="p-2 text-center">₱${parseFloat(t.paid_amount).toFixed(2)}</td>
                            <td class="p-2 text-center">₱${parseFloat(t.change_amount).toFixed(2)}</td>
                            <td class="p-2 text-center">${t.cashier_name}</td>
                            <td class="p-2 text-center">${t.date_created}</td>
                        </tr>
                    `);

                    totalSales += parseFloat(t.total_amount);
                });

                $('#totalSales').text('₱' + totalSales.toFixed(2));
            }, 'json');
        }

        $(document).ready(function() {
            loadTransactions();

            $('#filterBtn').on('click', function() {
                loadTransactions()
            });

            $('#printBtn').on('click', function() {
                const printContent = document.getElementById('printableDiv').outerHTML;
                const original = document.body.innerHTML;

                document.body.innerHTML = printContent;
                window.print();
                document.body.innerHTML = original;
                location.reload();
            });
        });

        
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
                body: JSON.stringify({ 
                    action: 'logoutUser' 
                })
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
