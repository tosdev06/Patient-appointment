<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Landing Page</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            color: #333;
        }

        /* Header Styling */
        header {
            position: fixed;
            top: 0;
            color:#fff;
            left: 0;
            width: 100%;
            padding: 15px 0;
            box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            background: transparent;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;

            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
        }

        nav ul {
            list-style: none;
            display: flex;
        }

        nav ul li {
            margin: 0 15px;
        }

        nav ul li a {
            color: #fff;

            text-decoration: none;
            font-size: 18px;
            transition: 0.3s;
        }

        nav ul li a:hover {
            text-decoration: underline;
        }

        /* Hero Section */
        .hero {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            width: 100%;
            padding: 20px;
            position: relative;
            background: url('pp1.webp') no-repeat center center;
            background-size: cover;
        }

        .hero::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 1;
        }

        .hero-content {
            max-width: 600px;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: 36px;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 18px;
            margin-bottom: 20px;
        }

        /* Button */
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #ffcc00;
            color: #333;
            font-size: 18px;
            text-decoration: none;
            border-radius: 5px;
            transition: 0.3s;
        }

        .btn:hover {
            background: #e6b800;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 20px;
            background: #222;
            color: white;
         
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            nav {
                flex-direction: column;
            }
            
            nav ul {
                flex-direction: column;
                text-align: center;
                padding-top: 10px;
            }
            
            nav ul li {
                margin: 10px 0;
            }

            .hero h1 {
                font-size: 28px;
            }

            .hero p {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>

    <header>
        <nav>
            <div class="logo">Appointment System</div>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="admin/auth/login.php">Admin</a></li>
                <li><a href="doctor/auth/login.php">Doctor</a></li>
                <li><a href="registry/auth/login.php">Registry</a></li>
                <li><a href="#">Receptionist</a></li>
                <li><a href="#">Contact</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-content">
            <h1>Book Appointments with Ease</h1>
            <p>Seamless scheduling for doctors, admins, and registry staff.</p>
            <a href="#" class="btn">Get Started</a>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Tosdev</p>
        <div class="social-icons">
            <a href="https://x.com/OlawuyiOluwat19" target="_blank"><img src="x.png" alt="Twitter"></a>
            <a href="https://www.linkedin.com/in/olawuyi-oluwatofunmi-407846307" target="_blank"><img src="in.png" alt="LinkedIn"></a>
            <a href="https://github.com/tosdev06" target="_blank"><img src="git.png" alt="GitHub"></a>
        </div>
    </footer>

</body>
</html>
