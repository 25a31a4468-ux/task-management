<?php
require_once 'config.php';

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$username = $isLoggedIn ? $_SESSION['username'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - Home</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        
        body {
            background-color: #f0f8f0;
            display: flex;
            justify-content: center;
            min-height: 100vh;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            background-color: white;
            box-shadow: 0 0 20px rgba(0, 51, 0, 0.1);
            margin: 20px;
            border-radius: 10px;
            overflow: hidden;
        }
        
        /* Navigation Bar */
        .navbar {
            background-color: #006400;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            color: white;
            font-size: 24px;
            font-weight: bold;
        }
        
        .nav-links {
            list-style: none;
            display: flex;
            gap: 25px;
            align-items: center;
        }
        
        .nav-links li a {
            color: white;
            text-decoration: none;
            font-size: 16px;
            padding: 5px 10px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        
        .nav-links li a:hover {
            background-color: #32CD32;
        }
        
        .welcome-text {
            color: white;
            margin-right: 10px;
        }
        
        .logout-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
        
        .logout-btn:hover {
            background-color: #c82333;
        }
        
        /* Main Content */
        .main-content {
            padding: 50px 30px;
            text-align: center;
        }
        
        h1 {
            color: #006400;
            font-size: 42px;
            margin-bottom: 20px;
        }
        
        .description {
            color: #333;
            font-size: 18px;
            line-height: 1.6;
            max-width: 800px;
            margin: 0 auto 40px;
        }
        
        .button-group {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 12px 30px;
            font-size: 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }
        
        .btn-green {
            background-color: #32CD32;
            color: white;
        }
        
        .btn-green:hover {
            background-color: #006400;
            transform: translateY(-2px);
        }
        
        .btn-dark {
            background-color: #006400;
            color: white;
        }
        
        .btn-dark:hover {
            background-color: #32CD32;
            transform: translateY(-2px);
        }
        
        .btn-outline {
            background-color: transparent;
            border: 2px solid #006400;
            color: #006400;
        }
        
        .btn-outline:hover {
            background-color: #32CD32;
            border-color: #32CD32;
            color: white;
        }
        
        /* Features Section */
        .features {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 50px;
            flex-wrap: wrap;
        }
        
        .feature-card {
            background-color: #f0f8f0;
            padding: 25px;
            border-radius: 10px;
            width: 250px;
            border: 1px solid #32CD32;
        }
        
        .feature-card h3 {
            color: #006400;
            margin-bottom: 15px;
        }
        
        .feature-card p {
            color: #333;
            line-height: 1.5;
        }
        
        footer {
            background-color: #006400;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Navigation Bar -->
        <nav class="navbar">
            <div class="logo">TaskFlow</div>
            <ul class="nav-links">
                <li><a href="homepage.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="help.php">Help</a></li>
                <li><a href="privacy.php">Privacy</a></li>
                <?php if ($isLoggedIn): ?>
                    <li><span class="welcome-text">Welcome, <?php echo htmlspecialchars($username); ?>!</span></li>
                    <li><a href="logout.php" class="logout-btn">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
        
        <!-- Main Content -->
        <div class="main-content">
            <h1>Welcome to TaskFlow<?php echo $isLoggedIn ? ', ' . htmlspecialchars($username) : ''; ?>!</h1>
            <p class="description">
                TaskFlow is your simple and effective task management solution. 
                Organize your daily tasks, set reminders, and boost your productivity 
                with our easy-to-use platform. Perfect for students and professionals alike!
            </p>
            
            <div class="button-group">
                <?php if ($isLoggedIn): ?>
                    <a href="dashboard.php" class="btn btn-green">Go to Dashboard</a>
                    <a href="tasks.php" class="btn btn-dark">My Tasks</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-green">Login</a>
                    <a href="register.php" class="btn btn-outline">Register</a>
                <?php endif; ?>
                <a href="about.php" class="btn btn-outline">About</a>
                <a href="help.php" class="btn btn-dark">Help</a>
            </div>
            
            <!-- Features Section -->
            <div class="features">
                <div class="feature-card">
                    <h3>Task Organization</h3>
                    <p>Keep all your tasks organized in one place with our simple interface</p>
                </div>
                <div class="feature-card">
                    <h3>Smart Reminders</h3>
                    <p>Never miss important deadlines with our reminder system</p>
                </div>
                <div class="feature-card">
                    <h3>Easy Management</h3>
                    <p>Add, edit, and delete tasks with just a few clicks</p>
                </div>
            </div>
        </div>
        
        <footer>
            <p>&copy; 2024 TaskFlow. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>