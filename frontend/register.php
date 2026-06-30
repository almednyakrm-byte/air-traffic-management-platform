<!-- register.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 h-screen">
    <div class="container mx-auto p-4 h-full">
        <div class="max-w-md mx-auto p-8 bg-white rounded-lg shadow-md">
            <h2 class="text-2xl font-bold text-slate-900 mb-4">Register</h2>
            <form id="register-form">
                <div class="mb-4">
                    <label for="username" class="block text-sm font-bold text-slate-900">Username</label>
                    <input type="text" id="username" name="username" class="block w-full px-4 py-2 mt-2 text-sm text-gray-700 placeholder-gray-500 border rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Username" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" required>
                    <div id="username-error" class="text-red-500 text-sm mt-1"></div>
                </div>
                <div class="mb-4">
                    <label for="email" class="block text-sm font-bold text-slate-900">Email</label>
                    <input type="email" id="email" name="email" class="block w-full px-4 py-2 mt-2 text-sm text-gray-700 placeholder-gray-500 border rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Email" required>
                    <div id="email-error" class="text-red-500 text-sm mt-1"></div>
                </div>
                <div class="mb-4">
                    <label for="password" class="block text-sm font-bold text-slate-900">Password</label>
                    <input type="password" id="password" name="password" class="block w-full px-4 py-2 mt-2 text-sm text-gray-700 placeholder-gray-500 border rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Password" required>
                    <div id="password-error" class="text-red-500 text-sm mt-1"></div>
                </div>
                <button type="submit" class="w-full px-4 py-2 text-sm font-bold text-white bg-indigo-500 rounded-lg hover:bg-indigo-700 focus:ring-indigo-500 focus:border-indigo-500">Register</button>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#register-form').submit(function(e) {
                e.preventDefault();
                var username = $('#username').val();
                var email = $('#email').val();
                var password = $('#password').val();

                if (username === '') {
                    $('#username-error').text('Username is required');
                    return;
                } else if (!username.match(pattern)) {
                    $('#username-error').text('Invalid username');
                    return;
                } else {
                    $('#username-error').text('');
                }

                if (email === '') {
                    $('#email-error').text('Email is required');
                    return;
                } else if (!email.match(/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/)) {
                    $('#email-error').text('Invalid email');
                    return;
                } else {
                    $('#email-error').text('');
                }

                if (password === '') {
                    $('#password-error').text('Password is required');
                    return;
                } else if (password.length < 8) {
                    $('#password-error').text('Password must be at least 8 characters');
                    return;
                } else {
                    $('#password-error').text('');
                }

                $.ajax({
                    type: 'POST',
                    url: '../backend/auth.php?action=register',
                    data: {
                        username: username,
                        email: email,
                        password: password
                    },
                    success: function(response) {
                        if (response === 'success') {
                            alert('Registration successful');
                            window.location.href = '../login.php';
                        } else {
                            alert('Registration failed');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


This code uses Tailwind CSS to create a premium-looking registration form. It includes validation rules for the username, email, and password fields, and sends the form data to the `auth.php` file via AJAX. The response from the server is then displayed to the user.