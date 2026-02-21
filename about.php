<?php
// Start session if needed
session_start();

// Current year for footer
$current_year = date('Y');

// Current page for active link
$current_page = basename($_SERVER['PHP_SELF']);

// Features array
$features = [
    ['Task Creation', 'Easily add new tasks with titles and descriptions'],
    ['Task Management', 'Edit, delete, and organize your tasks efficiently'],
    ['Reminders', 'Set reminders for important deadlines and events'],
    ['Task Tracking', 'Monitor your progress with task status indicators'],
    ['Simple Interface', 'Clean, intuitive design focused on usability'],
    ['Accessibility', 'Access your tasks from any device with our responsive design']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - About Us</title>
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
        }
        
        .nav-links li a {
            color: white;
            text-decoration: none;
            font-size: 16px;
            padding: 5px 10px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        
        .nav-links li a:hover,
        .nav-links li a.active {
            background-color: #32CD32;
        }
        
        .main-content {
            padding: 50px 30px;
            max-width: 900px;
            margin: 0 auto;
        }
        
        h1 {
            color: #006400;
            font-size: 42px;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .about-section {
            background-color: #f0f8f0;
            border-radius: 10px;
            padding: 40px;
            border: 2px solid #32CD32;
            margin-bottom: 30px;
        }
        
        .about-section h2 {
            color: #006400;
            font-size: 28px;
            margin-bottom: 20px;
        }
        
        .about-section p {
            color: #333;
            font-size: 18px;
            line-height: 1.8;
            margin-bottom: 20px;
        }
        
        .features-list {
            list-style: none;
            margin-top: 30px;
        }
        
        .features-list li {
            padding: 15px;
            margin-bottom: 10px;
            background-color: white;
            border-radius: 5px;
            border-left: 4px solid #32CD32;
            color: #333;
            font-size: 16px;
        }
        
        .features-list li strong {
            color: #006400;
        }
        
        .mission-box {
            background-color: #006400;
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-top: 30px;
            text-align: center;
        }
        
        .mission-box h3 {
            font-size: 24px;
            margin-bottom: 15px;
        }
        
        .mission-box p {
            font-size: 18px;
            line-height: 1.6;
            opacity: 0.9;
        }
        
        .back-link {
            text-align: center;
            margin-top: 30px;
        }
        
        .back-link a {
            color: #006400;
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
            padding: 10px 20px;
            border: 2px solid #006400;
            border-radius: 5px;
            transition: all 0.3s;
        }
        
        .back-link a:hover {
            background-color: #32CD32;
            border-color: #32CD32;
            color: white;
        }
        
        footer {
            background-color: #006400;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 30px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
            }
            
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            h1 {
                font-size: 32px;
            }
            
            .about-section {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Navigation Bar -->
        <nav class="navbar">
            <div class="logo">TaskFlow</div>
            <ul class="nav-links">
                <li><a href="homepage.php" <?php echo ($current_page == 'homepage.php') ? 'class="active"' : ''; ?>>Home</a></li>
                <li><a href="about.php" <?php echo ($current_page == 'about.php') ? 'class="active"' : ''; ?>>About</a></li>
                <li><a href="help.php" <?php echo ($current_page == 'help.php') ? 'class="active"' : ''; ?>>Help</a></li>
                <li><a href="privacy.php" <?php echo ($current_page == 'privacy.php') ? 'class="active"' : ''; ?>>Privacy</a></li>
                <li><a href="login.php" <?php echo ($current_page == 'login.php') ? 'class="active"' : ''; ?>>Login</a></li>
            </ul>
        </nav>
        
        <!-- Main Content -->
        <div class="main-content">
            <h1>About TaskFlow</h1>
            
            <div class="about-section">
                <h2>Our Story</h2>
                <p>
                    TaskFlow was created by students, for students. We understand the challenges 
                    of managing multiple assignments, projects, and deadlines while trying to 
                    maintain a healthy work-life balance. Our mission is to provide a simple, 
                    intuitive task management solution that helps you stay organized and productive.
                </p>
                
                <h2 style="margin-top: 30px;">Purpose</h2>
                <p>
                    The purpose of TaskFlow is to help users effectively manage their daily tasks 
                    and responsibilities. Whether you're a student juggling multiple courses, a 
                    professional managing work projects, or anyone looking to improve their 
                    productivity, TaskFlow provides the tools you need to succeed.
                </p>
                
                <h2 style="margin-top: 30px;">Key Features</h2>
                <ul class="features-list">
                    <?php
                    // Loop through features array
                    foreach ($features as $feature) {
                        echo '<li><strong>' . $feature[0] . ':</strong> ' . $feature[1] . '</li>';
                    }
                    ?>
                </ul>
                
                <div class="mission-box">
                    <h3>Our Mission</h3>
                    <p>
                        To empower students and professionals with simple yet powerful tools 
                        that enhance productivity and reduce stress through effective task management.
                    </p>
                </div>
            </div>
            
            <div class="back-link">
                <a href="homepage.php">← Back to Homepage</a>
            </div>
        </div>
        
        <!-- Footer -->
        <footer>
            <p>&copy; <?php echo $current_year; ?> TaskFlow. All rights reserved.</p>
        </footer>
    </div>

    <?php
    // PHP configuration (optional)
    // You can add database connection or other PHP logic here
    /*
    // Database configuration example (commented out)
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'taskflow');
    
    // Database connection example
    try {
        $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch(PDOException $e) {
        error_log("Connection failed: " . $e->getMessage());
    }
    */
    ?>
</body>
</html>