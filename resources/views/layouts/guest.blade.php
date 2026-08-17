<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authentication - Creamy Cakes</title>
    <!-- Link to your main shop style file directly -->
    <link rel="stylesheet" href="{{ asset('styles.css') }}" />
    <style>
        body {
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            font-family: sans-serif;
        }
        .auth-card {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            width: 100%;
            max-width: 400px;
        }
        .auth-card h2 {
            margin-top: 0;
            margin-bottom: 20px;
            color: #222;
            text-align: center;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #555;
            font-size: 14px;
        }
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .btn-primary {
            width: 100%;
            padding: 12px;
            background: #ff4d4d;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }
        .btn-primary:hover {
            background: #e04343;
        }
        .auth-links {
            margin-top: 15px;
            text-align: center;
            font-size: 13px;
        }
        .auth-links a {
            color: #ff4d4d;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <div class="auth-card">
        <!-- 🌟 This slot tag injects your actual login/register form fields inside the card -->
        {{ $slot }}
    </div>

</body>
</html>