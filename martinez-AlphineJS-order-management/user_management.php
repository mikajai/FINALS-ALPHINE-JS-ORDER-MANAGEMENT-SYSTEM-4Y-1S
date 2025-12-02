<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}

$admin = $_SESSION['admin'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SBJ | User Management</title>
    <link rel="icon" href="img/sweet-bakes-icon.png" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-[#D4BEE4] font-[Courier] mb-4">

    <?php include 'includes/navbar.php'; ?>

    <div class="max-w-7xl mx-auto mt-6 px-2">

        <!-- search bar and add an admin button -->
        <div x-data="{ show: false }" class="flex justify-between items-center mb-6">
            <div class="w-1/2">
                <input id="searchUser" type="text" placeholder="Search here.." class="w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-[#9B7EBD] focus:outline-none">
            </div>

            <button @click="show = true" id="openAddUserModal" class="bg-[#9B7EBD] hover:bg-[#3B1E54] text-white font-semibold px-4 py-2 rounded-md shadow-md transition">
                Add an Admin
            </button>

                <!-- adding a new admin/user using modal -->
                <div x-show="show" id="addUserModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                    <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6">
                        <h2 class="text-2xl font-semibold mb-4">Add a New Admin</h2>

                        <form id="addUserForm" class="space-y-4">
                            <div class="flex gap-4">
                                <div class="flex-1">
                                    <label for="modal_first_name" class="block text-sm font-medium mb-1">First Name:</label>
                                    <input type="text" id="modal_first_name" name="modal_first_name" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-[#9B7EBD] focus:outline-none">
                                </div>
                                <div class="flex-1">
                                    <label for="modal_last_name" class="block text-sm font-medium mb-1">Last Name:</label>
                                    <input type="text" id="modal_last_name" name="modal_last_name" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-[#9B7EBD] focus:outline-none">
                                </div>
                            </div>

                            <div>
                                <label for="modal_username" class="block text-sm font-medium mb-1">Username:</label>
                                <input type="text" id="modal_username" name="modal_username" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-[#9B7EBD] focus:outline-none">
                            </div>

                            <div class="flex gap-4">
                                <div class="flex-1">
                                    <label for="modal_password" class="block text-sm font-medium mb-1">Password:</label>
                                    <input type="password" id="modal_password" name="modal_password" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-[#9B7EBD] focus:outline-none">
                                </div>
                                <div class="flex-1">
                                    <label for="modal_confirm_password" class="block text-sm font-medium mb-1">Confirm Password:</label>
                                    <input type="password" id="modal_confirm_password" name="modal_confirm_password" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-[#9B7EBD] focus:outline-none">
                                </div>
                            </div>

                            <div class="flex justify-end gap-3 mt-6">
                                <button type="button" @click="show = false" id="closeAddUserModal" class="bg-gray-300 hover:bg-gray-400 text-black font-semibold px-4 py-2 rounded-md transition">Close</button>
                                <button type="submit" class="bg-[#9B7EBD] hover:bg-[#3B1E54] text-white font-semibold px-4 py-2 rounded-md transition">Add User</button>
                            </div>
                        </form>
                    </div>
                </div>

        </div>

        <!-- table for displaying all system users -->
        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse border border-gray-300" id="allUsersTable">
                    <thead>
                        <tr class="bg-[#3B1E54] text-white text-center">
                            <th class="py-3 px-4 border border-gray-300">User ID</th>
                            <th class="py-3 px-4 border border-gray-300">First Name</th>
                            <th class="py-3 px-4 border border-gray-300">Last Name</th>
                            <th class="py-3 px-4 border border-gray-300">Username</th>
                            <th class="py-3 px-4 border border-gray-300">Role</th>
                            <th class="py-3 px-4 border border-gray-300">Status</th>
                            <th class="py-3 px-4 border border-gray-300">Date Added</th>
                            <th class="py-3 px-4 border border-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="allUsersTableBody" class="text-center"></tbody>
                </table>
            </div>
        </div>
    </div>





    <script>
        
        // displays all users on search bar
        async function displayAllUsers(search = '') {
            const res = await fetch('api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ 
                    action: 'getAllUsers', 
                    search 
                })
            });

            const data = await res.json();
            const tbody = document.getElementById('allUsersTableBody');
            tbody.innerHTML = '';

            if (!data.success || !data.users?.length) {
                tbody.innerHTML = '<tr><td colspan="8">No users found.</td></tr>';
                return;
            }

            data.users.forEach(user => {
                const statusColor = user.account_status === 'Active' ? 'text-green-600' : 'text-red-600';
                const btnClass = user.account_status === 'Active' ? 'bg-red-500 hover:bg-red-600 my-3 mx-2' : 'bg-green-500 hover:bg-green-600 my-3 mx-2';
                const btnText = user.account_status === 'Active' ? 'Suspend' : 'Activate';

                const row = 
                    `<tr>
                        <td>${user.user_id}</td>
                        <td>${user.first_name}</td>
                        <td>${user.last_name}</td>
                        <td>${user.username}</td>
                        <td>${user.is_superadmin == 1 ? 'Superadmin' : 'Admin'}</td>
                        <td class="${statusColor} font-semibold">${user.account_status}</td>
                        <td>${user.date_added}</td>
                        <td>
                            <button 
                                class="toggleStatus ${btnClass} text-white px-3 py-2 rounded-md transition"
                                data-id="${user.user_id}" 
                                data-status="${user.account_status}">
                                ${btnText}
                            </button>
                        </td>
                    </tr>`;
                tbody.insertAdjacentHTML('beforeend', row);
            });
        }

        // using search bar to filter all displayed users
        document.getElementById('searchUser').addEventListener('input', e => {
            displayAllUsers(e.target.value);
        });
        
        // shows all users in the system both superadmins and admins
        displayAllUsers();


        // for changing user account status to suspended or activate
        document.addEventListener('click', async (event) => {
            if (event.target.classList.contains('toggleStatus')) {
                const id = event.target.dataset.id;
                const currentStatus = event.target.dataset.status;
                const newStatus = currentStatus === 'Active' ? 'Suspended' : 'Active';

                const { isConfirmed } = await Swal.fire({
                    title: `Are you sure you want to ${newStatus === 'Suspended' ? 'Suspend' : 'Activate'} this account?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes',
                    cancelButtonText: 'No'
                });

                if (!isConfirmed) return;

                const res = await fetch('api.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ 
                        action: 'updateUserStatus', 
                        user_id: id, 
                        status: newStatus 
                    })
                });

                const data = await res.json();
                if (data.success) {
                    Swal.fire('Success', 'User status updated.', 'success');
                    displayAllUsers();
                } else {
                    Swal.fire('Error', 'Failed to update user.', 'error');
                }
            }
        });


        // adding a new user after submission
        document.getElementById('addUserForm').addEventListener('submit', async (event) => {
            event.preventDefault();

            const first_name = modal_first_name.value.trim();
            const last_name = modal_last_name.value.trim();
            const username = modal_username.value.trim();
            const password = modal_password.value.trim();
            const confirm_password = modal_confirm_password.value.trim();

            // checks if there is an empty field
            if (!first_name || !last_name || !username || !password || !confirm_password) {
                Swal.fire('Error', 'All input fields are required.', 'error');
                return;
            }

            // checks if password is at least 8 characters
            if (password.length < 8) {
                Swal.fire('Error', 'Password must be at least 8 characters.', 'error');
                return;
            }

            // checks if both passwords do not match
            if (password !== confirm_password) {
                Swal.fire('Error', 'Passwords do not match.', 'error');
                return;
            }

            const res = await fetch('api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ 
                    action: 'registerUser', 
                    first_name, 
                    last_name, 
                    username, 
                    password 
                })
            });

            const data = await res.json();

            if (data.success) {
                Swal.fire('Success', data.message || 'New user added!', 'success');
                document.getElementById('addUserForm').reset();
                document.getElementById('addUserModal').classList.add('hidden');
                displayAllUsers();
            } else {
                Swal.fire('Error', data.message || 'Failed to add user.', 'error');
            }
        });


        // logout logic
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