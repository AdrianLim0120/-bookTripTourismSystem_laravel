<x-admin-header></x-admin-header>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Sign Up</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background-color: #d3d3d3;
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            display: flex;
            justify-content: center;
            padding-top: 30px;
        }

        .card {
            background-color: #f9f9f9;
            width: 400px;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        button {
            width: 100%;
            padding: 10px;
            margin: 8px 0 2px;
            border-radius: 5px;
            font-size: 14px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            border: 1px solid #ccc;
        }

        button {
            background-color: #5a9bcf;
            color: white;
            border: none;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #4a90e2;
        }

        .toggle-link {
            text-align: center;
            margin-top: 10px;
            font-size: 14px;
        }

        .toggle-link a {
            color: #5a9bcf;
            text-decoration: none;
            font-weight: bold;
        }

        .error {
            color: #cc0000;
            font-size: 13px;
            font-family: 'Arial', sans-serif;
            margin-bottom: 5px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="card">
            <form method="POST" action="{{ route('admin.createAdmin') }}">
                @csrf
                <h2>ADD ADMIN</h2>

                <input type="text" name="name" placeholder="Name" value="{{ old('name') }}" required>
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror

                <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror

                <input type="text" name="contact_number" placeholder="Contact Number"
                    value="{{ old('contact_number') }}" required>
                @error('contact_number')
                    <div class="error">{{ $message }}</div>
                @enderror

                <input type="password" name="password" placeholder="Password" required>
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror

                <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
                @error('password_confirmation')
                    <div class="error">{{ $message }}</div>
                @enderror

                <button type="submit">SIGN UP</button>
                <!-- 
                <div class="toggle-link">Already a user? <a href="{{ route('login') }}">LOGIN</a></div> -->
            </form>
        </div>
    </div>
</body>

</html>