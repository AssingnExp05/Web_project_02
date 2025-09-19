<?php
require_once '../config/db.php';
$page_title = 'Login';

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize_input($_POST['username']);
    $password = $_POST['password'];
    
    if (!empty($username) && !empty($password)) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $username]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                if ($user['status'] === 'active') {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['first_name'] = $user['first_name'];
                    $_SESSION['user_type'] = $user['user_type'];
                    
                    // Redirect based on user type
                    switch ($user['user_type']) {
                        case 'admin':
                            redirect('../admin/dashboard.php');
                            break;
                        case 'shelter':
                            redirect('../shelter/dashboard.php');
                            break;
                        case 'adopter':
                            redirect('../adopter/dashboard.php');
                            break;
                        default:
                            redirect('../index.php');
                    }
                } else {
                    $error_message = "Your account is not active. Please contact support.";
                }
            } else {
                $error_message = "Invalid username/email or password.";
            }
        } catch(PDOException $e) {
            $error_message = "Database error. Please try again.";
        }
    } else {
        $error_message = "Please fill in all fields.";
    }
}

include '../common/header.php';
?>

<main class="main-content">
    <div class="container">
        <div style="max-width: 400px; margin: 0 auto;">
            <div class="card">
                <div class="card-header text-center">
                    <h1 style="font-size: 1.75rem; color: #1f2937;">Welcome Back</h1>
                    <p style="color: #6b7280; margin-top: 0.5rem;">Sign in to your account</p>
                </div>
                <div class="card-body">
                    <?php if ($error_message): ?>
                        <div class="alert alert-error"><?php echo $error_message; ?></div>
                    <?php endif; ?>

                    <form method="POST" id="loginForm">
                        <div class="form-group">
                            <label for="username" class="form-label">Username or Email</label>
                            <input type="text" id="username" name="username" class="form-input" required
                                   value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                                   placeholder="Enter your username or email">
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password" class="form-input" required
                                   placeholder="Enter your password">
                        </div>

                        <button type="submit" class="btn" style="width: 100%;" onclick="handleLogin(this)">
                            Sign In
                        </button>
                    </form>

                    <div style="text-align: center; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0;">
                        <p style="color: #6b7280; margin-bottom: 1rem;">Don't have an account?</p>
                        <a href="/auth/register.php" class="btn btn-secondary" style="width: 100%;">
                            Create New Account
                        </a>
                    </div>

                    <!-- Demo Accounts -->
                    <div style="margin-top: 2rem; padding: 1rem; background: #f8fafc; border-radius: 0.5rem;">
                        <h3 style="font-size: 0.875rem; color: #374151; margin-bottom: 0.75rem; text-align: center; font-weight: 600;">
                            Demo Accounts
                        </h3>
                        <div style="font-size: 0.75rem; color: #6b7280; line-height: 1.5;">
                            <div style="margin-bottom: 0.5rem;">
                                <strong>Admin:</strong> admin / password
                            </div>
                            <div style="margin-bottom: 0.5rem;">
                                <strong>Shelter:</strong> happypaws / password
                            </div>
                            <div>
                                <strong>Adopter:</strong> john_doe / password
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
function handleLogin(button) {
    if (validateForm('loginForm')) {
        showLoading(button);
        setTimeout(() => {
            document.getElementById('loginForm').submit();
        }, 100);
    }
}

// Auto-fill demo account on click
document.addEventListener('DOMContentLoaded', function() {
    const demoSection = document.querySelector('[style*="background: #f8fafc"]');
    if (demoSection) {
        demoSection.addEventListener('click', function(e) {
            if (e.target.textContent.includes('admin')) {
                document.getElementById('username').value = 'admin';
                document.getElementById('password').value = 'password';
            } else if (e.target.textContent.includes('happypaws')) {
                document.getElementById('username').value = 'happypaws';
                document.getElementById('password').value = 'password';
            } else if (e.target.textContent.includes('john_doe')) {
                document.getElementById('username').value = 'john_doe';
                document.getElementById('password').value = 'password';
            }
        });
    }
});
</script>

<?php include '../common/footer.php'; ?>