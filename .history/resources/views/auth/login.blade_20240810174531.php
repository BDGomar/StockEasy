<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: rgba(55, 55, 55);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .photo {
            margin-bottom: 20px;
        }
        .container {
            background: rgb(179, 176, 172);
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 350px;
            text-align: center;
            border: 2px solid #333;
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
        }
        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: bold;
        }
        input[type="email"],
        input[type="password"] {
            width: 90%;
            padding: 10px;
            margin-bottom: 5px;
            border: 1px solid #ccc;
            border-radius: 3px;
        }
        .checkbox-group {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        .checkbox-group input {
            margin-right: 5px;
        }
        .btn {
            display: flex;
            padding: 10px 20px;
            color: #fff;
            background-color: #007bff;
            border: none;
            border-radius: 3px;
            text-align: center;
            cursor: pointer;
            transition: background-color 0.3s;
            font-size: 20px;
            font-weight: bold;
        }
        .btn:hover {
            background-color: #3bdd3b;
        }
        .link {
            display: block;
            margin-top: 10px;
            color: #007bff;
            text-decoration: none;
            text-align: right;
        }
        .link:hover {
            text-decoration: underline;
        }
        .photo{
            margin-top: -80px;
            width: 400px;
            height:200px;
        }
        .password{
            width: 300px;
            height: 30px;
        }
    </style>
</head>
<body>
    <img src="images/easy.jpg" alt="Logo" class="photo">
    <div class="container">
        <h2>Login</h2>
        <form method="POST" action="/login">
            <!-- CSRF Token -->
            <input type="hidden" name="_token" value="{{ csrf_token() }}">

            <!-- Email Address -->
            <div class="form-group">
                <label for="username">username</label>
                <input class="password" type="text" name="username" required autofocus placeholder="Enter your username">
                <input class="password" type="hidden" id="email" name="email">
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
            </div>

            <!-- Remember Me -->
            <div class="checkbox-group">
                <input id="remember_me" type="checkbox" name="remember">
                <label for="remember_me">Remember me</label>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn">Log in</button>

            <!-- Forgot Password -->
            <a href="/password/reset" class="link">Forgot your password?</a>
        </form>
    </div>
    <script>
        document.getElementById('username').addEventListener('input', function() {
            var username = this.value;
            var email = username + '@gmail.com';
            document.getElementById('email').value = email;
        });
    </script>
</body>
</html>
