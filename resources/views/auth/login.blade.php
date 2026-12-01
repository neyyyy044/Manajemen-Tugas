<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Manajemen Tugas</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #fff;
            display: flex;
        }

        .login-container {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* BAGIAN KIRI */
        .left-panel {
            width: 52%;
            min-height: 100vh;
            padding: 65px 8%;
            color: white;
            background:
                radial-gradient(circle at top left, #e50914, transparent 35%),
                linear-gradient(145deg, #111111, #250000 65%, #b00008);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .left-panel::before {
            content: "";
            position: absolute;
            width: 450px;
            height: 450px;
            border: 35px solid rgba(229, 9, 20, 0.35);
            border-radius: 50%;
            right: -250px;
            top: -100px;
        }

        .left-panel::after {
            content: "";
            position: absolute;
            width: 500px;
            height: 500px;
            background: rgba(229, 9, 20, 0.13);
            border-radius: 50%;
            bottom: -350px;
            left: -100px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 65px;
            position: relative;
            z-index: 1;
        }

        .brand-icon {
            font-size: 55px;
            color: #ff2525;
        }

        .brand h2 {
            font-size: 32px;
            line-height: 1.2;
        }

        .brand span {
            color: #ff2525;
        }

        .left-panel h1 {
            font-size: 48px;
            line-height: 1.2;
            margin-bottom: 25px;
            position: relative;
            z-index: 1;
        }

        .left-panel h1 span {
            color: #ed1c24;
        }

        .left-panel p {
            font-size: 19px;
            color: #cccccc;
            line-height: 1.6;
            max-width: 450px;
            position: relative;
            z-index: 1;
        }

        .red-line {
            width: 90px;
            height: 6px;
            background: #ed1c24;
            border-radius: 10px;
            margin-top: 25px;
            position: relative;
            z-index: 1;
        }

        .illustration {
            margin-top: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            position: relative;
            z-index: 1;
        }

        .laptop {
            background: #292929;
            border: 5px solid #555;
            border-radius: 14px;
            width: 180px;
            height: 115px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 55px;
        }

        .checklist {
            background: white;
            color: #222;
            padding: 22px;
            border-radius: 15px;
            width: 190px;
            box-shadow: 0 10px 30px #0005;
        }

        .checklist h3 {
            color: #e50914;
            margin-bottom: 15px;
        }

        .check-item {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 12px 0;
            color: #555;
        }

        .check {
            background: #e50914;
            color: white;
            border-radius: 5px;
            padding: 4px 7px;
        }

        .clock {
            font-size: 55px;
            position: relative;
            margin-left: -35px;
            margin-top: 100px;
        }

        /* BAGIAN KANAN */
        .right-panel {
            width: 48%;
            min-height: 100vh;
            background: #fffafa;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            position: relative;
            overflow: hidden;
        }

        .right-panel::before {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            background: #ffe5e5;
            border-radius: 50%;
            top: -130px;
            right: -90px;
        }

        .login-card {
            width: 100%;
            max-width: 620px;
            background: white;
            padding: 65px 55px;
            border-radius: 30px;
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.09);
            position: relative;
            z-index: 1;
        }

        .login-card h1 {
            font-size: 43px;
            text-align: center;
            color: #111;
            margin-bottom: 18px;
        }

        .subtitle {
            text-align: center;
            color: #555;
            font-size: 18px;
            line-height: 1.6;
            margin-bottom: 45px;
        }

        .input-group {
            margin-bottom: 25px;
        }

        .input-group input {
            width: 100%;
            padding: 19px 20px;
            border: 2px solid #dddddd;
            border-radius: 15px;
            font-size: 17px;
            outline: none;
            transition: 0.3s;
        }

        .input-group input:focus {
            border-color: #e50914;
        }

        .login-button {
            width: 100%;
            padding: 19px;
            border: none;
            border-radius: 15px;
            background: linear-gradient(90deg, #ed1c24, #a50000);
            color: white;
            font-size: 20px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px #e5091440;
        }

        .register {
            margin-top: 35px;
            padding-top: 28px;
            border-top: 1px solid #ddd;
            text-align: center;
            color: #444;
            font-size: 17px;
        }

        .register a {
            color: #e50914;
            font-weight: bold;
            text-decoration: none;
        }

        .register a:hover {
            text-decoration: underline;
        }

        /* TAMPILAN HP */
        @media (max-width: 850px) {
            .login-container {
                flex-direction: column;
            }

            .left-panel,
            .right-panel {
                width: 100%;
            }

            .left-panel {
                min-height: 450px;
                padding: 45px 8%;
            }

            .brand {
                margin-bottom: 35px;
            }

            .left-panel h1 {
                font-size: 35px;
            }

            .illustration {
                display: none;
            }

            .right-panel {
                min-height: 600px;
                padding: 25px;
            }

            .login-card {
                padding: 40px 25px;
            }

            .login-card h1 {
                font-size: 32px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <!-- BAGIAN KIRI -->
    <section class="left-panel">

        <div class="brand">
            <div class="brand-icon">☑</div>
            <h2>Manajemen<br><span>Tugas</span></h2>
        </div>

        <h1>
            Kelola Tugasmu<br>
            dengan <span>Mudah!</span>
        </h1>

        <p>
            Atur, pantau, dan selesaikan tugas
            kapan saja, di mana saja.
        </p>

        <div class="red-line"></div>

        <div class="illustration">

            <div class="laptop">💻</div>

            <div class="checklist">
                <h3>Daftar Tugas</h3>

                <div class="check-item">
                    <span class="check">✓</span>
                    <span>Tugas selesai</span>
                </div>

                <div class="check-item">
                    <span class="check">✓</span>
                    <span>Atur jadwal</span>
                </div>

                <div class="check-item">
                    <span class="check">✓</span>
                    <span>Kelola tugas</span>
                </div>
            </div>

            <div class="clock">🕒</div>

        </div>
    </section>


    <!-- BAGIAN KANAN -->
    <section class="right-panel">

        <div class="login-card">

            <h1>Selamat Datang!</h1>

            <p class="subtitle">
                Silakan login untuk melanjutkan
                ke Manajemen Tugas
            </p>

            <form action="#" method="POST">

                <div class="input-group">
                    <input
                        type="email"
                        placeholder="✉  Email"
                        required
                    >
                </div>

                <div class="input-group">
                    <input
                        type="password"
                        placeholder="🔒  Password"
                        required
                    >
                </div>

                <button type="submit" class="login-button">
                    Login &nbsp; →
                </button>

            </form>

            <div class="register">
                Belum punya akun?
                <a href="#">Daftar sekarang</a>
            </div>

        </div>

    </section>

</div>

</body>
</html>
