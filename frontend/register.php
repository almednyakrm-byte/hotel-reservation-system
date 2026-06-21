<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 h-screen">
    <div class="container mx-auto p-4 pt-6 md:p-12 lg:p-24 h-full">
        <div class="max-w-md mx-auto p-8 bg-white rounded-lg shadow-md lg:shadow-lg">
            <h2 class="text-lg font-bold text-gray-700 mb-4">Register</h2>
            <form id="register-form">
                <div class="mb-4">
                    <label for="username" class="block text-gray-700 text-sm font-bold mb-2">Username</label>
                    <input type="text" id="username" name="username" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" required>
                    <div id="username-error" class="text-red-500 text-xs italic"></div>
                </div>
                <div class="mb-4">
                    <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                    <input type="email" id="email" name="email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                    <div id="email-error" class="text-red-500 text-xs italic"></div>
                </div>
                <div class="mb-4">
                    <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                    <input type="password" id="password" name="password" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" required>
                    <div id="password-error" class="text-red-500 text-xs italic"></div>
                </div>
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Register</button>
            </form>
        </div>
    </div>

    <script>
        const form = document.getElementById('register-form');
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            const usernameError = document.getElementById('username-error');
            const emailError = document.getElementById('email-error');
            const passwordError = document.getElementById('password-error');

            if (username === '') {
                usernameError.textContent = 'Username is required';
                usernameError.style.display = 'block';
                return;
            } else {
                usernameError.style.display = 'none';
            }

            if (email === '') {
                emailError.textContent = 'Email is required';
                emailError.style.display = 'block';
                return;
            } else {
                emailError.style.display = 'none';
            }

            if (password === '') {
                passwordError.textContent = 'Password is required';
                passwordError.style.display = 'block';
                return;
            } else {
                passwordError.style.display = 'none';
            }

            const data = new FormData();
            data.append('username', username);
            data.append('email', email);
            data.append('password', password);

            fetch('../backend/auth.php?action=register', {
                method: 'POST',
                body: data
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Registration successful');
                    window.location.href = '../login.php';
                } else {
                    alert(data.message);
                }
            })
            .catch(error => console.error('Error:', error));
        });
    </script>
</body>
</html>


This code uses Tailwind CSS to create a premium-looking registration form. It includes validation rules for the username, email, and password fields. When the form is submitted, it sends an AJAX request to the `../backend/auth.php?action=register` endpoint with the form data. The response from the server is then parsed and displayed to the user. If the registration is successful, the user is redirected to the login page.