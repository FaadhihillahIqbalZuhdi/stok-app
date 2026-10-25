<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    @vite('resources/css/app.css')

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="h-screen bg-gray-100">
    <div class="flex h-full">
        <!-- LEFT -->
        <div class="w-1/2 flex items-center justify-center bg-white relative">
            <div class="absolute top-6 left-1/2 transform -translate-x-1/2">
                <span class="font-semibold text-lg">Kulon Kota</span>
            </div>

            <div class="w-[400px] mt-10">
                <div class="text-center mb-8">
                    <h2 class="text-2xl font-bold mb-2">Welcome Back</h2>
                    <p class="text-gray-400 text-sm">
                        Welcome Back, Please enter Your details
                    </p>
                </div>
                <div class="flex mb-6 bg-gray-100 rounded-full p-2">
                    <div class="w-full bg-white rounded-full py-2 text-sm font-medium shadow text-center text-[#2b4031] cursor-default select-none">
                        Sign In
                    </div>
                </div>

                <!-- SIGN IN FORM -->
                <form id="formSignIn" method="POST" action="{{ route('login.post') }}">
                    @csrf

                    <div class="mb-4">
                        <input type="username" name="username"
                            class="w-full border rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Username" required>
                    </div>

                    <div class="mb-4">
                        <input type="password" name="password"
                            class="w-full border rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Password" required>
                    </div>

                    <button id="btnLogin"
                        class="w-full bg-[#99AD7A] text-white py-3 rounded-lg font-medium transition-all duration-300 hover:bg-[#546B41]">
                        Sign In
                    </button>
                </form>
            </div>

            <!-- FOOTER -->
            <div class="absolute bottom-6 left-1/2 transform -translate-x-1/2 text-center">
                <p class="text-sm text-gray-400">
                    &copy; {{ date('Y') }} Kulon Kota. Crafted with passion and coffee. <br>
                    All rights reserved.
                </p>
            </div>
        </div>

        <!-- RIGHT -->
        <div class="w-1/2 bg-gradient-to-br from-[#9FCB98] to-[#546B41] flex items-center justify-center">
            <span class="text-white text-5xl font-semibold">LOGO</span>
        </div>
    </div>

    <!-- SCRIPT -->
    <script>
        const btnSignIn = document.getElementById('btnSignIn');
        const formSignIn = document.getElementById('formSignIn');

        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });

        document.getElementById('formSignIn').addEventListener('submit', async function(e) {
            e.preventDefault();

            const form = e.target;
            const button = document.getElementById('btnLogin');

            button.disabled = true;
            button.innerText = 'Loading...';

            const formData = new FormData(form);
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: formData
                });

                const data = await response.json();

                if (!response.ok || !data.status) {
                    let message = data.message || 'Login gagal';

                    if (data.errors) {
                        const firstError = Object.values(data.errors)[0];
                        message = Array.isArray(firstError) ? firstError[0] : firstError;
                    }

                    Toast.fire({
                        icon: 'error',
                        title: message
                    });

                    button.disabled = false;
                    button.innerText = 'Sign In';
                    return;
                }

                Toast.fire({
                    icon: 'success',
                    title: 'Login Success!' 
                });

                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 1000);

            } catch (error) {
                Toast.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan sistem'
                });

                button.disabled = false;
                button.innerText = 'Sign In';
            }
        });
    </script>
</body>
</html>