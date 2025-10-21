<!DOCTYPE html>
<html lang="en">
<head>
<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>U-GREEN</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-image: url('/images/home.jpg');
            background-size: cover;
            background-position: center;
            font-family: Arial, sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .content {
            background-color: rgba(0,0,0,0.6);
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            color: white;
        }
        h1 {
            font-size: 2.5rem;
        }
        h2 {
            font-size: 2rem;
            color: #90ee90;
            margin-bottom: 10px;
        }
        p {
            margin-bottom: 20px;
        }
        a.button {
            display: inline-block;
            padding: 12px 25px;
            background-color: #5f7844;
            color: white;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.1rem;
        }
        a.button:hover {
            background-color: #4a6136;
        }
    </style>
</head>
<body>
    <div class="content">
        <h1>Selamat Datang di</h1>
        <h2>U-GREEN</h2>
        <p>Pembangunan Berkelanjutan Nilam Aceh</p>
        <a href="{{ route('login') }}" class="button">Selanjutnya &raquo;</a>
    </div>
</body>
</html>
