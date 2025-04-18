<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

        input[type="email"],
        input[type="password"],
        button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
            font-size: 14px;
        }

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

        .remember{
            display: flex;
            align-items: center;
            font-size: 14px;
            margin: 5px 0;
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
            color: red;
            font-size: 14px;
            margin-top: 5px;
        }
    </style>
    
</head>

<body>
    <x-user-header />
    <div class="container">
        <div class="card">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <h2>LOGIN</h2>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>

                <label class="remember">
                    <input type="checkbox" name="remember" style="margin-right: 8px;"> Remember Me
                </label>

                <button type="submit">LOGIN</button>

                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror

                <div class="toggle-link">No account? <a href="{{ route('register') }}">SIGN UP</a></div>
            </form>
        </div>
    </div>
</body>

</html>


@php
    $noLogin = session('noLogin');
@endphp

@isset($noLogin)
    <script>
        Swal.fire({
            icon:  @json($noLogin['type']),   // success / error
            title: @json($noLogin['message']),
            confirmButtonColor: '#3085d6'
        });
    </script>
@endisset