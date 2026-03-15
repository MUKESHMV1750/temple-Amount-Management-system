<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amount Management System</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php $css_path = file_exists('assets/css/style.css') ? 'assets/css/style.css' : '../assets/css/style.css'; ?>
    <link rel="stylesheet" href="<?= $css_path ?>">
    <style>
        /* WhatsApp Theme Overrides */
        :root {
            --primary-color: #128c7e;
            --secondary-color: #075e54;
            --success-color: #25d366;
            --light-bg: #e5ddd5;
        }
        body {
            background-color: var(--light-bg);
        }
        .navbar {
            background: linear-gradient(135deg, #ffffff, #feffff);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .nav-brand {
            font-size: 22px;
            font-weight: 600;
            color: #130202;
            display: flex;
            align-items: center;
        }
        .nav-brand i {
            color: #25d366;
        }
        .nav-user {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .nav-role {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            padding: 8px 16px;
            border-radius: 50px;
            font-weight: 500;
            font-size: 14px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(5px);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-logout {
            background: #fff0f0;
            color: #d32f2f;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
            border: 1px solid #ffcdd2;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-logout:hover {
            background: #ffebee;
            box-shadow: 0 4px 10px rgba(211, 47, 47, 0.1);
            transform: translateY(-2px);
        }
        @media (max-width: 600px) {
            .navbar {
                flex-direction: column;
                padding: 10px 15px;
                gap: 10px;
            }
            .nav-user {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
                gap: 10px;
            }
            .nav-role, .btn-logout {
                margin: 0 !important;
                font-size: 13px;
                padding: 6px 12px;
            }
        }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="nav-brand">
            <i class="fas fa-wallet" style="margin-right: 8px;"></i> Amount Management
        </div>
        <?php 
        $link_prefix = file_exists('login.php') ? '' : '../'; 
        if(isset($_SESSION['role'])): 
        ?>
            <div class="nav-user">
                <span class="nav-role" style="font-weight: 500; margin-right: 15px;">
                    <i class="fas fa-user-circle"></i> <?= ucfirst($_SESSION['role']) ?>
                </span>
                <a href="<?= $link_prefix ?>logout.php" class="btn-logout" style="position: relative; z-index: 1000;"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        <?php else: ?>
            <div class="nav-user">
                <a href="<?= $link_prefix ?>login.php" style="background: #4361ee; color: white; padding: 8px 16px; border-radius: 4px; text-decoration: none; font-weight: 500; margin-right: 10px;">Login</a>
                <a href="<?= $link_prefix ?>register.php" style="background: #4361ee; color: white; padding: 8px 16px; border-radius: 4px; text-decoration: none; font-weight: 500;">Register</a>
            </div>
        <?php endif; ?>
    </header>
    <div class="container">
