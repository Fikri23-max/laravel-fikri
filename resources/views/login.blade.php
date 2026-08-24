<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - FIKRI</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;

            font-family: Arial, sans-serif;

            background:
                radial-gradient(circle at top left, #4f46e5, transparent 35%),
                radial-gradient(circle at bottom right, #7c3aed, transparent 35%),
                #080b18;

            color: white;
        }

        .login-box {
            width: 400px;
            padding: 45px;

            background: rgba(255, 255, 255, 0.08);

            border: 1px solid rgba(255, 255, 255, 0.2);

            border-radius: 25px;

            backdrop-filter: blur(15px);

            box-shadow: 0 0 40px rgba(99, 102, 241, 0.4);
        }

        h1 {
            text-align: center;
            font-size: 45px;
            letter-spacing: 8px;

            text-shadow:
                0 0 15px #818cf8,
                0 0 30px #6366f1;
        }

        .subtitle {
            text-align: center;
            margin-top: 10px;
            margin-bottom: 35px;
            color: #c7d2fe;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #e0e7ff;
        }

        input {
            width: 100%;
            padding: 13px;
            margin-bottom: 20px;

            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 10px;

            background: rgba(0,0,0,0.25);

            color: white;
            outline: none;
        }

        input:focus {
            border-color: #818cf8;
            box-shadow: 0 0 10px rgba(129,140,248,0.5);
        }

        button {
            width: 100%;
            padding: 13px;

            border: none;
            border-radius: 50px;

            background: #6366f1;
            color: white;

            font-weight: bold;

            cursor: pointer;

            transition: 0.3s;
        }

        button:hover {
            background: #818cf8;
            transform: scale(1.03);

            box-shadow:
                0 0 20px #818cf8,
                0 0 40px #6366f1;
        }

        .back {
            display: block;
            text-align: center;

            margin-top: 20px;

            color: #a5b4fc;
            text-decoration: none;
        }

        .back:hover {
            color: white;
        }
    </style>
</head>

<body>

    <div class="login-box">

        <h1>kelompok 7</h1>

        <p class="subtitle">Silakan masuk</p>

        <form action="/tampilan" method="GET">

            <label>Email</label>
            <input type="email" placeholder="Masukkan email">

            <label>Password</label>
            <input type="password" placeholder="Masukkan password">

            <button type="submit">
                LOGIN
            </button>

        </form>

        <a href="/" class="back">
            ← Kembali
        </a>

    </div>

</body>
</html>