<?php
// Start session at the very beginning
session_start();

require_once 'cofig.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password!";
    } else {
        // Check user credentials
        $sql = "SELECT id, username, email, password, full_name FROM users WHERE username = ? OR email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                // Password is correct, start session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['full_name'] = $user['full_name'];
                
                // Update last login
                $update_sql = "UPDATE users SET last_login = NOW() WHERE id = ?";
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->bind_param("i", $user['id']);
                $update_stmt->execute();
                
                // Redirect to dashboard
                header("Location: indexx.php");
                exit();
            } else {
                $error = "Invalid username or password!";
            }
        } else {
            $error = "Invalid username or password!";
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
    <title>Login - E-waste Management</title>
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
        }
        
        .login-container {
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
        
        .login-form {
            flex: 1;
            max-width: 450px;
        }
        
        .login-title {
            color: #6b7fd7;
            font-size: 18px;
            font-weight: 500;
            margin-bottom: 5px;
        }
        
        .login-heading {
            font-size: 32px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 15px;
        }
        
        .login-subtitle {
            color: #666;
            font-size: 14px;
            margin-bottom: 30px;
        }
        
        .login-subtitle a {
            color: #6b7fd7;
            text-decoration: none;
            font-weight: 500;
        }
        
        .login-subtitle a:hover {
            text-decoration: underline;
        }
        
        .error-message {
            background: #fee;
            color: #c33;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            border-left: 4px solid #c33;
        }
        
        .input-group {
            margin-bottom: 20px;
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
        
        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            font-size: 14px;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            color: #333;
            cursor: pointer;
        }
        
        .remember-me input {
            margin-right: 8px;
            cursor: pointer;
        }
        
        .forgot-link {
            color: #6b7fd7;
            text-decoration: none;
            font-size: 14px;
        }
        
        .forgot-link:hover {
            text-decoration: underline;
        }
        
        .login-btn {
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
        }
        
        .login-btn:hover {
            background: #5a6ec7;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(107, 127, 215, 0.3);
        }
        
        .login-btn:active {
            transform: translateY(0);
        }
        
        .login-illustration {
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
        }
        
        .icon-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }
        
        .user-icon {
            width: 50px;
            height: 50px;
            background: #2c3e7f;
            border-radius: 50%;
            position: relative;
        }
        
        .lock-icon {
            width: 45px;
            height: 50px;
            background: #2c3e7f;
            border-radius: 8px;
            position: relative;
        }
        
        .lock-icon::before {
            content: '';
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 30px;
            height: 20px;
            border: 4px solid #2c3e7f;
            border-bottom: none;
            border-radius: 15px 15px 0 0;
        }
        
        .illustration-text {
            font-size: 42px;
            font-weight: 700;
            color: #2c3e7f;
            letter-spacing: 2px;
        }
        
        @media (max-width: 900px) {
            .login-container {
                flex-direction: column;
                padding: 40px 30px;
            }
            
            .login-illustration {
                order: -1;
            }
            
            .icon-box {
                width: 150px;
                height: 150px;
            }
            
            .illustration-text {
                font-size: 36px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-form">
            <div class="login-title">E-waste Management System</div>
            <h1 class="login-heading">WELCOME BACK!</h1>
            <p class="login-subtitle">Don't have an account? <a href="signup.php">Sign up</a></p>
            
            <?php if ($error): ?>
                <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="input-group">
                    <label for="username">Email</label>
                    <input type="text" id="username" name="username" 
                           placeholder="Enter your email"
                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" 
                           required autofocus>
                </div>
                
                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" 
                           placeholder="••••••••" required>
                </div>
                
                <div class="remember-forgot">
                    <label class="remember-me">
                        <input type="checkbox" name="remember"> Remember me
                    </label>
                    <a href="forgot-password.php" class="forgot-link">Forgot password?</a>
                </div>
                
                <button type="submit" class="login-btn">Sign In</button>
            </form>
        </div>
        
        <div class="login-illustration">
            <div class="icon-box">
                <div class="icon-content">
                    <div class="user-icon"></div>
                    <div class="lock-icon"></div>
                </div>
            </div>
            <div class="illustration-text">LOGIN</div>
        </div>
    </div>
</body>
</html>