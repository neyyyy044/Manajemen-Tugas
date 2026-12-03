<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Manajemen Tugas</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f8f5f5;
            color: #171717;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 270px;
            min-height: 100vh;
            padding: 30px 22px;
            background: linear-gradient(160deg, #080808, #210000 65%, #a50008);
            color: white;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 10px 5px 30px;
            border-bottom: 1px solid #ffffff20;
            margin-bottom: 28px;
        }

        .logo-icon {
            font-size: 45px;
            color: #ed1c24;
        }

        .logo h2 {
            font-size: 21px;
            line-height: 1.3;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px;
            margin-bottom: 10px;
            color: white;
            text-decoration: none;
            border-radius: 13px;
            font-size: 16px;
            transition: 0.3s;
        }

        .menu a:hover,
        .menu a.active {
            background: #d9000b;
        }

        .menu-icon {
            font-size: 23px;
            width: 28px;
            text-align: center;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 25px 10px;
            text-align: center;
            border-radius: 18px;
            background: linear-gradient(145deg, #360000, #a50008);
        }

        .sidebar-bottom .illustration {
            font-size: 65px;
            margin-bottom: 15px;
        }

        .sidebar-bottom p {
            line-height: 1.6;
            font-size: 14px;
        }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            min-width: 0;
            padding: 25px 30px;
        }

        /* TOPBAR */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 20px;
        }

        .search-box {
            width: 45%;
            background: #f0e9eb;
            padding: 15px 22px;
            border-radius: 30px;
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .search-box input {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            font-size: 15px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .notification {
            font-size: 23px;
            position: relative;
            margin-right: 10px;
        }

        .notification span {
            position: absolute;
            top: -8px;
            right: -9px;
            background: #e50914;
            color: white;
            font-size: 11px;
            padding: 4px 7px;
            border-radius: 50%;
        }

        .profile-icon {
            width: 45px;
            height: 45px;
            background: #a90009;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .profile strong {
            font-size: 16px;
        }

        /* WELCOME BANNER */
        .welcome {
            min-height: 185px;
            padding: 35px 40px;
            border-radius: 20px;
            background: linear-gradient(110deg, #ffe2e5, #ed1c24 65%, #190000);
            display: flex;
            align-items: center;
            justify-content: space-between;
            overflow: hidden;
            margin-bottom: 25px;
            color: #111;
        }

        .welcome h1 {
            font-size: 38px;
            margin-bottom: 12px;
        }

        .welcome h1 span {
            color: #a50008;
        }

        .welcome p {
            font-size: 18px;
        }

        .welcome-art {
            font-size: 95px;
            padding-right: 30px;
        }

        /* STATISTICS */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 22px 18px;
            border-radius: 17px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 4px 12px #0000000d;
            border: 1px solid #f2dfe1;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            background: #b00009;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            flex-shrink: 0;
        }

        .stat-card p {
            color: #555;
            font-size: 14px;
            margin-bottom: 7px;
        }

        .stat-card h2 {
            font-size: 25px;
        }

        /* CONTENT GRID */
        .content-grid {
            display: grid;
            grid-template-columns: 1.6fr 1fr;
            gap: 20px;
        }

        .left-content,
        .right-content {
            display: flex;
            flex-direction: column;
            gap: 20px;
            min-width: 0;
        }

        .card {
            background: white;
            border-radius: 18px;
            padding: 23px;
            box-shadow: 0 4px 12px #0000000d;
            border: 1px solid #f1dfe1;
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
            gap: 10px;
        }

        .card-header h2 {
            font-size: 21px;
        }

        .card-header a {
            color: #c9000b;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        /* TASK LIST */
        .task-item {
            display: grid;
            grid-template-columns: 35px minmax(0, 1fr) auto auto;
            align-items: center;
            gap: 12px;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .task-item:last-child {
            border-bottom: none;
        }

        .task-check {
            width: 23px;
            height: 23px;
            border: 2px solid #ccc;
            border-radius: 50%;
        }

        .task-name {
            font-size: 14px;
        }

        .priority {
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            white-space: nowrap;
        }

        .high {
            background: #ffe0e2;
            color: #c00008;
        }

        .medium {
            background: #f8e6e9;
            color: #90000a;
        }

        .low {
            background: #e9e9ed;
            color: #333;
        }

        .task-date {
            font-size: 12px;
            color: #555;
            white-space: nowrap;
        }

        /* PROGRESS */
        .progress-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .progress-bar {
            height: 17px;
            background: #f4dadd;
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-fill {
            width: 60%;
            height: 100%;
            background: linear-gradient(90deg, #850000, #ed1c24);
            border-radius: 20px;
        }

        /* CALENDAR */
        .calendar-title {
            text-align: center;
            font-weight: bold;
            margin-bottom: 18px;
            font-size: 18px;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            text-align: center;
            gap: 12px 5px;
        }

        .calendar-grid div {
            padding: 8px 2px;
            font-size: 14px;
        }

        .calendar-grid .day-name {
            background: #ffe0e3;
            font-weight: bold;
            border-radius: 8px;
        }

        .calendar-grid .selected {
            background: #c9000b;
            color: white;
            border-radius: 50%;
        }

        .calendar-grid .muted {
            color: #aaa;
        }

        /* QUOTE */
        .quote {
            background: linear-gradient(110deg, #ffe1e5, #f8c6cc);
            border-radius: 18px;
            padding: 25px;
            text-align: center;
            color: #570008;
            font-style: italic;
            line-height: 1.6;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .sidebar {
                width: 220px;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                min-height: auto;
                padding: 15px;
            }

            .logo {
                padding-bottom: 15px;
                margin-bottom: 10px;
            }

            .menu {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 5px;
            }

            .menu a {
                padding: 12px 8px;
                font-size: 13px;
                margin: 0;
            }

            .sidebar-bottom {
                display: none;
            }

            .main-content {
                padding: 18px 12px;
            }

            .search-box {
                width: 65%;
            }

            .welcome {
                padding: 25px;
            }

            .welcome h1 {
                font-size: 26px;
            }

            .welcome p {
                font-size: 14px;
            }

            .welcome-art {
                font-size: 55px;
                padding: 0;
            }

            .stats {
                gap: 10px;
            }

            .stat-card {
                padding: 15px 10px;
                gap: 9px;
            }

            .stat-icon {
                width: 42px;
                height: 42px;
                font-size: 18px;
            }

            .stat-card p {
                font-size: 11px;
            }

            .stat-card h2 {
                font-size: 20px;
            }

            .task-item {
                grid-template-columns: 25px minmax(0, 1fr);
            }

            .priority,
            .task-date {
                grid-column: 2;
                justify-self: start;
            }

            .profile strong {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
            <div class="logo-icon">☑️</div>
            <h2>Manajemen<br>Tugas</h2>
        </div>

        <nav class="menu">
            <a href="/dashboard" class="active">
                <span class="menu-icon">⌂</span>
                Dashboard
            </a>

            <a href="#">
                <span class="menu-icon">▤</span>
                Tugas Saya
            </a>

            <a href="#">
                <span class="menu-icon">＋</span>
                Tambah Tugas
            </a>

            <a href="#">
                <span class="menu-icon">▦</span>
                Kalender
            </a>

            <a href="#">
                <span class="menu-icon">⚙️</span>
                Pengaturan
            </a>

            <a href="/">
                <span class="menu-icon">⇥</span>
                Logout
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="illustration">📋</div>
            <h3>Tetap Produktif!</h3>
            <p>Kelola tugasmu dengan mudah dan selesaikan tepat waktu.</p>
        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">

            <div class="search-box">
                <span>🔍</span>
                <input type="text" placeholder="Cari tugas...">
            </div>

            <div class="profile">
                <div class="notification">
                    🔔
                    <span>2</span>
                </div>

                <div class="profile-icon">👤</div>
                <strong>Zahra</strong>
                <span>⌄</span>
            </div>

        </header>


        <!-- WELCOME -->
        <section class="welcome">

            <div>
                <h1>Halo, <span>Zahra!</span></h1>
                <p>Semangat mengelola tugas hari ini!</p>
                <div style="width: 90px; height: 6px; background: #c9000b; border-radius: 10px; margin-top: 20px;"></div>
            </div>

            <div class="welcome-art">📋 🕒</div>

        </section>


        <!-- STATISTICS -->
        <section class="stats">

            <div class="stat-card">
                <div class="stat-icon">✓</div>
                <div>
                    <p>Total Tugas</p>
                    <h2>12</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">▦</div>
                <div>
                    <p>Tugas Pending</p>
                    <h2>7</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">✓</div>
                <div>
                    <p>Tugas Selesai</p>
                    <h2>5</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">⌛</div>
                <div>
                    <p>Hari Ini</p>
                    <h2>3</h2>
                </div>
            </div>

        </section>


        <!-- CONTENT GRID -->
        <section class="content-grid">

            <div class="left-content">

                <!-- TASK LIST -->
                <div class="card">

                    <div class="card-header">
                        <h2>☷ Tugas Terbaru</h2>
                        <a href="#">Lihat Semua →</a>
                    </div>

                    <div class="task-item">
                        <div class="task-check"></div>
                        <div class="task-name">Mengerjakan laporan akhir</div>
                        <span class="priority high">Prioritas Tinggi</span>
                        <span class="task-date">▦ Hari Ini</span>
                    </div>

                    <div class="task-item">
                        <div class="task-check"></div>
                        <div class="task-name">Belajar untuk ujian</div>
                        <span class="priority medium">Prioritas Sedang</span>
                        <span class="task-date">▦ Besok</span>
                    </div>

                    <div class="task-item">
                        <div class="task-check"></div>
                        <div class="task-name">Membuat presentasi</div>
                        <span class="priority low">Prioritas Rendah</span>
                        <span class="task-date">▦ 4 Des</span>
                    </div>

                    <div class="task-item">
                        <div class="task-check"></div>
                        <div class="task-name">Membaca materi AI</div>
                        <span class="priority medium">Prioritas Sedang</span>
                        <span class="task-date">▦ 5 Des</span>
                    </div>

                </div>


                <!-- PROGRESS -->
                <div class="card">

                    <div class="progress-info">
                        <h2>▥ Progress Tugas</h2>
                        <strong>60%</strong>
                    </div>

                    <div class="progress-bar">
                        <div class="progress-fill"></div>
                    </div>

                </div>

            </div>


            <!-- RIGHT CONTENT -->
            <div class="right-content">

                <!-- CALENDAR -->
                <div class="card">

                    <div class="card-header">
                        <h2>▦ Kalender</h2>
                        <a href="#">Lihat Kalender →</a>
                    </div>

                    <div class="calendar-title">Desember 2026</div>

                    <div class="calendar-grid">

                        <div class="day-name">Sen</div>
                        <div class="day-name">Sel</div>
                        <div class="day-name">Rab</div>
                        <div class="day-name">Kam</div>
                        <div class="day-name">Jum</div>
                        <div class="day-name">Sab</div>
                        <div class="day-name">Min</div>

                        <div class="muted">30</div>
                        <div>1</div>
                        <div class="selected">2</div>
                        <div>3</div>
                        <div>4</div>
                        <div>5</div>
                        <div>6</div>

                        <div>7</div>
                        <div>8</div>
                        <div>9</div>
                        <div>10</div>
                        <div>11</div>
                        <div>12</div>
                        <div>13</div>

                        <div>14</div>
                        <div>15</div>
                        <div>16</div>
                        <div>17</div>
                        <div>18</div>
                        <div>19</div>
                        <div>20</div>

                        <div>21</div>
                        <div>22</div>
                        <div>23</div>
                        <div>24</div>
                        <div>25</div>
                        <div>26</div>
                        <div>27</div>

                        <div>28</div>
                        <div>29</div>
                        <div>30</div>
                        <div>31</div>

                    </div>

                </div>


                <!-- QUOTE -->
                <div class="quote">
                    <h2>❝</h2>
                    <p>
                        "Disiplin hari ini,<br>
                        untuk hasil yang lebih baik nanti."
                    </p>
                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>
