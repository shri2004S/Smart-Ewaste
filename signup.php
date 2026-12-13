<?php
require_once 'cofig.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    
    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
        $error = "All fields except phone are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long!";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        // Check if username or email already exists
        $check_sql = "SELECT id FROM users WHERE username = ? OR email = ?";
        $stmt = $conn->prepare($check_sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = "Username or email already exists!";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert user
            $insert_sql = "INSERT INTO users (username, email, password, full_name, phone) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($insert_sql);
            $stmt->bind_param("sssss", $username, $email, $hashed_password, $full_name, $phone);
            
            if ($stmt->execute()) {
                $success = "Registration successful! Redirecting to login...";
                header("refresh:2;url=login.php");
            } else {
                $error = "Registration failed. Please try again!";
            }
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - E-waste Management</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: #f0f2f5;
            padding: 40px 20px;
        }
        
        .signup-container {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 50px;
            width: 100%;
            max-width: 1100px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 60px;
        }
        
        .signup-form {
            flex: 1;
            max-width: 500px;
        }
        
        .signup-title {
            color: #6b7fd7;
            font-size: 18px;
            font-weight: 500;
            margin-bottom: 5px;
        }
        
        .signup-heading {
            font-size: 32px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 15px;
        }
        
        .signup-subtitle {
            color: #666;
            font-size: 14px;
            margin-bottom: 30px;
        }
        
        .signup-subtitle a {
            color: #6b7fd7;
            text-decoration: none;
            font-weight: 500;
        }
        
        .signup-subtitle a:hover {
            text-decoration: underline;
        }
        
        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .alert-error {
            background: #fee;
            color: #c33;
            border-left: 4px solid #c33;
        }
        
        .alert-success {
            background: #efe;
            color: #3c3;
            border-left: 4px solid #3c3;
        }
        
        .input-group {
            margin-bottom: 20px;
        }
        
        .input-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .input-group label {
            display: block;
            color: #333;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
        }
        
        .input-group input {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            color: #333;
            transition: all 0.3s;
            outline: none;
        }
        
        .input-group input:focus {
            border-color: #6b7fd7;
            box-shadow: 0 0 0 3px rgba(107, 127, 215, 0.1);
        }
        
        .input-group input::placeholder {
            color: #999;
        }
        
        .signup-btn {
            width: 100%;
            padding: 14px;
            background: #6b7fd7;
            color: #fff;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }
        
        .signup-btn:hover {
            background: #5a6ec7;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(107, 127, 215, 0.3);
        }
        
        .signup-btn:active {
            transform: translateY(0);
        }
        
        .signup-illustration {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        
        .icon-box {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 180px;
            height: 180px;
            background: #f8f9fc;
            border-radius: 50%;
            border: 3px solid #6b7fd7;
            margin-bottom: 20px;
            position: relative;
        }
        
        .signup-icon {
            font-size: 80px;
            color: #2c3e7f;
        }
        
        .illustration-text {
            font-size: 42px;
            font-weight: 700;
            color: #2c3e7f;
            letter-spacing: 2px;
        }
        
        @media (max-width: 900px) {
            .signup-container {
                flex-direction: column;
                padding: 40px 30px;
            }
            
            .signup-illustration {
                order: -1;
            }
            
            .icon-box {
                width: 150px;
                height: 150px;
            }
            
            .signup-icon {
                font-size: 60px;
            }
            
            .illustration-text {
                font-size: 36px;
            }
            
            .input-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
        }
    </style>
</head>
<body>
    <div class="signup-container">
        <div class="signup-form">
            <div class="signup-title">E-waste Management System</div>
            <h1 class="signup-heading">CREATE ACCOUNT</h1>
            <p class="signup-subtitle">Already have an account? <a href="login.php">Sign in</a></p>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="input-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" 
                           placeholder="Enter your full name"
                           value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>" 
                           required autofocus>
                </div>
                
                <div class="input-row">
                    <div class="input-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" 
                               placeholder="Choose a username"
                               value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="input-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" 
                               placeholder="Enter phone number"
                               value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                    </div>
                </div>
                
                <div class="input-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" 
                           placeholder="Enter your email"
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                           required>
                </div>
                
                <div class="input-row">
                    <div class="input-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" 
                               placeholder="••••••••" required>
                    </div>
                    
                    <div class="input-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" 
                               placeholder="••••••••" required>
                    </div>
                </div>
                
                <button type="submit" class="signup-btn">Sign Up</button>
            </form>
        </div>
        
        <div class="signup-illustration">
            <div class="icon-box">
                <div class="signup-icon">✍️</div>
            </div>
            <div class="illustration-text">SIGN UP</div>
        </div>
    </div>
</body>
</html>