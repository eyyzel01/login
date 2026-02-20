<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <style>
        /* Reset default styles */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .auth-container {
            background: #fff;
            padding: 30px 25px;
            width: 320px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
            color: #555;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            transition: border 0.2s;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: #5320c9;
            outline: none;
        }

        .error-messages {
            color: #d9534f;
            font-size: 13px;
            margin-top: -10px;
            margin-bottom: 10px;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #5320c9;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.2s;
        }

        button:hover {
            background-color: #5c17a5;
        }

        p {
            margin-top: 15px;
            font-size: 13px;
            text-align: center;
            color: #555;
        }

        p a {
            color: #5320c9;
            text-decoration: none;
            font-weight: bold;
        }

        p a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="auth-container">
    <h2>Create Account</h2>

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" placeholder="Enter your full name" value="{{ old('name') }}">
        @error('name') <div class="error-messages">{{ $message }}</div> @enderror

        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" value="{{ old('email') }}">
        @error('email') <div class="error-messages">{{ $message }}</div> @enderror

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password">
        @error('password') <div class="error-messages">{{ $message }}</div> @enderror

        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="{{ route('login') }}">Login here</a></p>
</div>

</body>
</html>
