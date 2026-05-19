<?php
require_once '../config/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = mysqli_real_escape_string($conn, trim($_POST['full_name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // 1. Name Validation
    if (!preg_match("/^[a-zA-Z\s]+$/", $full_name)) {
        $error = "Full Name should only contain letters and spaces.";
    } 
    // 2. Email Validation
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a genuine email address.";
    }
    // 3. Password Complexity
    elseif (!preg_match("/^(?=.*[A-Z])(?=.*[0-9])(?=.*[!@#$%^&*])(?=.{6,})/", $password)) {
        $error = "Password must be 6+ characters with at least one Uppercase, one Number, and one Special character.";
    }
    // 4. Match Passwords
    elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        $check_query = "SELECT * FROM users WHERE email = '$email'";
        $check_result = mysqli_query($conn, $check_query);

        if (mysqli_num_rows($check_result) > 0) {
            $error = "Email is already registered.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $role = isset($_POST['role']) && $_POST['role'] === 'admin' ? 'admin' : 'user';

            $insert_query = "INSERT INTO users (full_name, email, password, role) VALUES ('$full_name', '$email', '$hashed_password', '$role')";
            
            if (mysqli_query($conn, $insert_query)) {
                $success = "Registration successful! You can now login.";
            } else {
                $error = "Error: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - TravelIndia</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <style>
        .password-criteria {
            display: none;
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            margin-top: 0.5rem;
            font-size: 0.7rem;
            border: 1px solid #eee;
        }
        .criteria-item { color: #999; margin-bottom: 3px; }
        .criteria-item.valid { color: #2f855a; }
        .criteria-item.valid i { color: #48bb78; }
        
        .field-container { position: relative; }
        .eye-icon {
            position: absolute;
            right: 15px;
            top: 42px;
            color: #999;
            cursor: pointer;
            transition: 0.3s;
            z-index: 10;
        }
        .eye-icon:hover { color: var(--brand-orange); }
    </style>
</head>
<body class="bg-gray-50 font-sans">
    <?php include '../components/header.php'; ?>

    <main style="min-height: calc(100vh - 200px); display: flex; align-items: center; justify-content: center; padding: 3rem 1rem;">
        <div style="max-width: 500px; width: 100%; background: white; padding: 3rem; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.05); border: 1px solid #f0f0f0;">
            <div style="text-align: center; margin-bottom: 2rem;">
                <h2 style="font-size: 2rem; font-weight: 800; color: var(--brand-blue); margin-bottom: 0.5rem;">Join TravelIndia</h2>
                <p style="font-size: 0.85rem; color: var(--text-gray);">
                    Already have an account? 
                    <a href="login.php" style="color: var(--brand-orange); font-weight: 700;">Sign in here</a>
                </p>
            </div>
            
            <?php if ($error): ?>
                <div style="background: #fff5f5; color: #e53e3e; padding: 1rem; border-radius: 8px; font-size: 0.8rem; text-align: center; margin-bottom: 1.5rem; border: 1px solid #fed7d7;">
                    <i class="fas fa-exclamation-circle mr-2"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div style="background: #f0fff4; color: #2f855a; padding: 1.5rem; border-radius: 8px; font-size: 0.85rem; text-align: center; margin-bottom: 1.5rem; border: 1px solid #c6f6d5;">
                    <p style="margin-bottom: 0.5rem; font-weight: 700;"><?php echo $success; ?></p>
                    <a href="login.php" class="btn btn-primary" style="padding: 0.5rem 1.5rem; font-size: 0.75rem;">Login Now</a>
                </div>
            <?php endif; ?>

            <form action="register.php" method="POST" id="regForm" style="display: flex; flex-direction: column; gap: 1.25rem;">
                <div class="field-container">
                    <label style="font-size: 0.75rem; font-weight: 700; color: var(--brand-blue); display: block; margin-bottom: 0.4rem;">Full Name</label>
                    <input type="text" name="full_name" id="full_name" placeholder="Enter letters only" required style="width: 100%; padding: 0.8rem; border-radius: 8px; border: 1px solid #ddd; font-size: 0.9rem;">
                </div>

                <div class="field-container">
                    <label style="font-size: 0.75rem; font-weight: 700; color: var(--brand-blue); display: block; margin-bottom: 0.4rem;">Email Address</label>
                    <input type="email" name="email" placeholder="e.g. name@example.com" required style="width: 100%; padding: 0.8rem; border-radius: 8px; border: 1px solid #ddd; font-size: 0.9rem;">
                </div>
                <div class="grid grid-md-2 gap-4">
                    <div class="field-container">
                        <label style="font-size: 0.75rem; font-weight: 700; color: var(--brand-blue); display: block; margin-bottom: 0.4rem;">Password</label>
                        <input type="password" name="password" id="psw" placeholder="Create password" required style="width: 100%; padding: 0.8rem; border-radius: 8px; border: 1px solid #ddd; font-size: 0.9rem;">
                        <i class="fas fa-eye eye-icon" id="togglePassword"></i>
                        
                        <div id="psw-msg" class="password-criteria">
                            <p style="font-weight: 800; margin-bottom: 8px; color: var(--brand-blue);">Password Must Contain:</p>
                            <p id="length" class="criteria-item"><i class="fas fa-circle" style="font-size: 6px; vertical-align: middle; margin-right: 5px;"></i> At least 6 characters</p>
                            <p id="capital" class="criteria-item"><i class="fas fa-circle" style="font-size: 6px; vertical-align: middle; margin-right: 5px;"></i> One uppercase letter</p>
                            <p id="number" class="criteria-item"><i class="fas fa-circle" style="font-size: 6px; vertical-align: middle; margin-right: 5px;"></i> One number</p>
                            <p id="special" class="criteria-item"><i class="fas fa-circle" style="font-size: 6px; vertical-align: middle; margin-right: 5px;"></i> One special character</p>
                        </div>
                    </div>
                    <div class="field-container">
                        <label style="font-size: 0.75rem; font-weight: 700; color: var(--brand-blue); display: block; margin-bottom: 0.4rem;">Confirm</label>
                        <input type="password" name="confirm_password" id="cpsw" placeholder="Confirm password" required style="width: 100%; padding: 0.8rem; border-radius: 8px; border: 1px solid #ddd; font-size: 0.9rem;">
                        <i class="fas fa-eye eye-icon" id="toggleConfirmPassword"></i>
                    </div>
                </div>

                <div style="display: flex; align-items: flex-start; gap: 10px; margin: 0.5rem 0;">
                    <input type="checkbox" required style="margin-top: 3px;">
                    <p style="font-size: 0.7rem; color: var(--text-gray); line-height: 1.4;">
                        I agree to the <a href="#" style="color: var(--brand-orange); font-weight: 700;">Terms</a> and <a href="#" style="color: var(--brand-orange); font-weight: 700;">Privacy</a>.
                    </p>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; border-radius: 8px; font-size: 0.9rem; font-weight: 800;">
                    Create Account
                </button>
            </form>
        </div>
    </main>

    <script>
        // Password Visibility Toggles
        function setupToggle(toggleId, inputId) {
            const toggle = document.getElementById(toggleId);
            const input = document.getElementById(inputId);
            toggle.addEventListener('click', function() {
                const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                input.setAttribute('type', type);
                this.classList.toggle('fa-eye-slash');
            });
        }
        setupToggle('togglePassword', 'psw');
        setupToggle('toggleConfirmPassword', 'cpsw');

        // Existing Password Criteria logic
        const pswInput = document.getElementById("psw");
        const pswMsg = document.getElementById("psw-msg");
        pswInput.onfocus = function() { pswMsg.style.display = "block"; }
        pswInput.onblur = function() { pswMsg.style.display = "none"; }
        pswInput.onkeyup = function() {
            if(pswInput.value.length >= 6) document.getElementById("length").classList.add("valid");
            else document.getElementById("length").classList.remove("valid");
            if(pswInput.value.match(/[A-Z]/g)) document.getElementById("capital").classList.add("valid");
            else document.getElementById("capital").classList.remove("valid");
            if(pswInput.value.match(/[0-9]/g)) document.getElementById("number").classList.add("valid");
            else document.getElementById("number").classList.remove("valid");
            if(pswInput.value.match(/[!@#$%^&*]/g)) document.getElementById("special").classList.add("valid");
            else document.getElementById("special").classList.remove("valid");
        }

        // Name Validation
        document.getElementById("full_name").oninput = function() {
            this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
        }
    </script>

    <?php include '../components/footer.php'; ?>
</body>
</html>