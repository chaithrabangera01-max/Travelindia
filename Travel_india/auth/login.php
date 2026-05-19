<?php
require_once '../config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['full_name'] = $row['full_name'];
            $_SESSION['role'] = isset($row['role']) ? $row['role'] : 'user';

            if ($_SESSION['role'] === 'admin') {
                header("Location: ../admin/dashboard.php?login=success");
            } else {
                header("Location: ../index.php?login=success");
            }
            exit();
        } else {
            $error = "Invalid email or password.";
        }
    } else {
        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TravelIndia</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
</head>
<body class="bg-gray-50 font-sans">
    <?php include '../components/header.php'; ?>

    <main style="min-height: calc(100vh - 200px); display: flex; align-items: center; justify-content: center; padding: 3rem 1rem;">
        <div style="max-width: 450px; width: 100%; background: white; padding: 3rem; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.05); border: 1px solid #f0f0f0;">
            <div style="text-align: center; margin-bottom: 2rem;">
                <h2 style="font-size: 2rem; font-weight: 800; color: var(--brand-blue); margin-bottom: 0.5rem;">Welcome Back</h2>
                <p style="font-size: 0.85rem; color: var(--text-gray);">
                    Don't have an account? 
                    <a href="register.php" style="color: var(--brand-orange); font-weight: 700;">Create one here</a>
                </p>
            </div>
            
            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'please_login'): ?>
                <div style="background: #ebf8ff; color: #2b6cb0; padding: 1rem; border-radius: 8px; font-size: 0.8rem; text-align: center; margin-bottom: 1.5rem; border: 1px solid #bee3f8;">
                    <i class="fas fa-info-circle mr-2"></i> Please login to access your account.
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div style="background: #fff5f5; color: #e53e3e; padding: 1rem; border-radius: 8px; font-size: 0.8rem; text-align: center; margin-bottom: 1.5rem; border: 1px solid #fed7d7;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST" style="display: flex; flex-direction: column; gap: 1.5rem;">
                <div>
                    <label style="font-size: 0.75rem; font-weight: 700; color: var(--brand-blue); display: block; margin-bottom: 0.5rem;">Email Address</label>
                    <input type="email" name="email" id="login_email" placeholder="Enter your email" required style="width: 100%; padding: 0.8rem; border-radius: 8px; border: 1px solid #ddd; font-size: 0.9rem;">
                </div>
                <div>
                    <label style="font-size: 0.75rem; font-weight: 700; color: var(--brand-blue); display: block; margin-bottom: 0.5rem;">Password</label>
                    <input type="password" name="password" id="login_password" placeholder="Enter your password" required style="width: 100%; padding: 0.8rem; border-radius: 8px; border: 1px solid #ddd; font-size: 0.9rem;">
                </div>

                <div style="display: flex; justify-content: flex-end; margin-top: -0.5rem;">
                    <a href="#" style="font-size: 0.75rem; color: var(--text-gray); font-weight: 600;">Forgot Password?</a>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; border-radius: 8px; font-size: 0.9rem; font-weight: 800;">
                    Sign In
                </button>
            </form>

            <!-- Demo Credentials Helper -->
            <div style="margin-top: 2rem; padding: 1.5rem; background: #f8f9fa; border-radius: 12px; border: 1px solid #eee; text-align: left;">
                <p style="font-size: 0.75rem; font-weight: 800; color: var(--brand-blue); margin-bottom: 1rem; text-transform: uppercase; letter-spacing: 0.5px; text-align: center;"><i class="fas fa-key text-brand-orange" style="margin-right: 5px;"></i> Demo Credentials</p>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <button type="button" onclick="autofillLogin('customer@travelindia.com', 'Customer@123')" class="btn btn-outline" style="font-size: 0.75rem; padding: 0.6rem; border-radius: 6px; width: 100%; display: flex; justify-content: space-between; align-items: center; text-transform: none; font-weight: 700; background: white; transition: 0.3s;">
                        <span style="color: var(--brand-blue);"><i class="fas fa-user-circle text-brand-orange" style="margin-right: 6px;"></i> Customer Account</span>
                        <span style="font-size: 0.65rem; color: var(--brand-orange);">Click to Autofill</span>
                    </button>
                    <button type="button" onclick="autofillLogin('admin@travelindia.com', 'Admin@123')" class="btn btn-outline" style="font-size: 0.75rem; padding: 0.6rem; border-radius: 6px; width: 100%; display: flex; justify-content: space-between; align-items: center; text-transform: none; font-weight: 700; background: white; transition: 0.3s;">
                        <span style="color: var(--brand-blue);"><i class="fas fa-user-shield text-brand-orange" style="margin-right: 6px;"></i> Admin Dashboard</span>
                        <span style="font-size: 0.65rem; color: var(--brand-orange);">Click to Autofill</span>
                    </button>
                </div>
            </div>

            <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #f0f0f0; text-align: center;">
                <p style="font-size: 10px; color: #999; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;">
                    Secure Login Protected by TravelIndia
                </p>
            </div>
        </div>
    </main>

    <script>
        function autofillLogin(email, password) {
            document.getElementById('login_email').value = email;
            document.getElementById('login_password').value = password;
        }
    </script>

    <?php include '../components/footer.php'; ?>
</body>
</html>