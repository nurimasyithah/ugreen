<!DOCTYPE html>
<html lang="id">
<head>
<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Keluar</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(#e8f0e8, #a3b89a);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .card {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
            width: 320px;
        }
        .icon {
            font-size: 50px;
            color: #5d8150;
            margin-bottom: 15px;
        }
        .card p {
            margin: 15px 0;
            font-size: 16px;
            color: #333;
        }
        .btn {
            display: block;
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }
        .btn-confirm {
            background: #5d8150;
            color: white;
        }
        .btn-back {
            background: #99a989;
            color: white;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">🔓</div>
        <p>Apakah anda yakin ingin keluar?</p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-confirm">Iya, Saya Yakin</button>
        </form>

        <a href="{{ url()->previous() }}">
            <button type="button" class="btn btn-back">Kembali</button>
        </a>
    </div>
</body>
</html>
