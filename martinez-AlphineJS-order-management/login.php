<?php
session_start();

if (isset($_SESSION['admin'])) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>

    <link rel="icon" href="img/sweet-bakes-icon.png" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-[#D4BEE4] flex items-center justify-center min-h-screen font-[Courier]">
    
    <div class="bg-white shadow-md rounded-lg p-8 w-full max-w-md" x-data="loginForm()">

        <div class="flex items-center justify-center gap-3 mb-4">
            <img src="img/sweet-bakes-icon.png" alt="icon" class="h-14 w-auto">
            <img src="img/name.png" alt="name" class="h-12 w-auto mt-3">
        </div>

        <hr>
        <h2 class="text-center text-2xl font-semibold text-[#3B1E54] my-4">Login Here!</h2>

        <form class="space-y-4" @submit.prevent="submitLoginForm()">
            <div>
                <label for="username" class="block text-md font-semibold mb-1">Username:</label>
                <input type="text" class="w-full border border-gray-300 rounded-md px-3 py-2" x-model="username"/>
            </div>
        
            <div>
                <label for="password" class="block text-md font-semibold mb-1">Password:</label>
                <input type="password" class="w-full border border-gray-300 rounded-md px-3 py-2" x-model="password"/>
            </div>

            <button class="w-full bg-[#9B7EBD] hover:bg-[#3B1E54] text-white font-bold py-2 rounded-md transition">Log In</button>
        </form>

    </div>

    <script>
        function loginForm() {
            return {
                username: '',
                password: '',

                async submitLoginForm() {
                    if (!this.username || !this.password) {
                        Swal.fire('Error', 'All fields are required.', 'error');
                        return;
                    }

                    try {
                        const res = await fetch('api.php', {
                            method: 'POST',
                            headers: { 'Content-Type':'application/json'},
                            body: JSON.stringify({
                                action: 'loginUser', 
                                username: this.username, 
                                password: this.password
                            })
                        });

                        const data = await res.json();

                        if (data.success) {
                            Swal.fire('Success', data.message, 'success')
                                .then(() => window.location.href = 'index.php');
                        } else {
                            Swal.fire('Error', data.message, 'error');
                        }

                    } catch(err) {
                        console.error(err);
                        Swal.fire('Error','Something went wrong.','error');
                    }
                }
            }
        }
    </script>
    
</body>
</html>
