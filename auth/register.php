<?php
require_once '../config/db.php';
$page_title = 'Register';

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize_input($_POST['username']);
    $email = sanitize_input($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $first_name = sanitize_input($_POST['first_name']);
    $last_name = sanitize_input($_POST['last_name']);
    $phone = sanitize_input($_POST['phone']);
    $user_type = sanitize_input($_POST['user_type']);
    
    // Shelter-specific fields
    $shelter_name = isset($_POST['shelter_name']) ? sanitize_input($_POST['shelter_name']) : '';
    $license_number = isset($_POST['license_number']) ? sanitize_input($_POST['license_number']) : '';
    $capacity = isset($_POST['capacity']) ? (int)$_POST['capacity'] : 50;
    $website = isset($_POST['website']) ? sanitize_input($_POST['website']) : '';
    $description = isset($_POST['description']) ? sanitize_input($_POST['description']) : '';
    
    if (empty($username) || empty($email) || empty($password) || empty($first_name) || empty($last_name) || empty($user_type)) {
        $error_message = "Please fill in all required fields.";
    } elseif ($password !== $confirm_password) {
        $error_message = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error_message = "Password must be at least 6 characters long.";
    } elseif ($user_type === 'shelter' && empty($shelter_name)) {
        $error_message = "Shelter name is required for shelter accounts.";
    } else {
        try {
            // Check if username or email already exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            if ($stmt->fetch()) {
                $error_message = "Username or email already exists.";
            } else {
                // Create user account
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (username, email, password, first_name, last_name, phone, user_type) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$username, $email, $hashed_password, $first_name, $last_name, $phone, $user_type]);
                
                $user_id = $pdo->lastInsertId();
                
                // If shelter, create shelter record
                if ($user_type === 'shelter') {
                    $stmt = $pdo->prepare("INSERT INTO shelters (user_id, shelter_name, license_number, capacity, website, description) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$user_id, $shelter_name, $license_number, $capacity, $website, $description]);
                }
                
                $success_message = "Account created successfully! You can now log in.";
            }
        } catch(PDOException $e) {
            $error_message = "Database error. Please try again.";
        }
    }
}

include '../common/header.php';
?>

<main class="main-content">
    <div class="container">
        <div style="max-width: 600px; margin: 0 auto;">
            <div class="card">
                <div class="card-header text-center">
                    <h1 style="font-size: 1.75rem; color: #1f2937;">Create Account</h1>
                    <p style="color: #6b7280; margin-top: 0.5rem;">Join our pet adoption community</p>
                </div>
                <div class="card-body">
                    <?php if ($success_message): ?>
                        <div class="alert alert-success">
                            <?php echo $success_message; ?>
                            <div style="margin-top: 1rem;">
                                <a href="/auth/login.php" class="btn">Go to Login</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php if ($error_message): ?>
                            <div class="alert alert-error"><?php echo $error_message; ?></div>
                        <?php endif; ?>

                        <form method="POST" id="registerForm">
                            <div class="form-group">
                                <label for="user_type" class="form-label">Account Type *</label>
                                <select id="user_type" name="user_type" class="form-input form-select" required onchange="toggleShelterFields()">
                                    <option value="">Select account type</option>
                                    <option value="adopter" <?php echo (isset($_POST['user_type']) && $_POST['user_type'] === 'adopter') ? 'selected' : ''; ?>>Pet Adopter</option>
                                    <option value="shelter" <?php echo (isset($_POST['user_type']) && $_POST['user_type'] === 'shelter') ? 'selected' : ''; ?>>Animal Shelter</option>
                                </select>
                            </div>

                            <div class="grid grid-cols-2">
                                <div class="form-group">
                                    <label for="first_name" class="form-label">First Name *</label>
                                    <input type="text" id="first_name" name="first_name" class="form-input" required
                                           value="<?php echo isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name']) : ''; ?>">
                                </div>

                                <div class="form-group">
                                    <label for="last_name" class="form-label">Last Name *</label>
                                    <input type="text" id="last_name" name="last_name" class="form-input" required
                                           value="<?php echo isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name']) : ''; ?>">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="username" class="form-label">Username *</label>
                                <input type="text" id="username" name="username" class="form-input" required
                                       value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                            </div>

                            <div class="form-group">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" id="email" name="email" class="form-input" required
                                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                            </div>

                            <div class="form-group">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" id="phone" name="phone" class="form-input"
                                       value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                            </div>

                            <div class="grid grid-cols-2">
                                <div class="form-group">
                                    <label for="password" class="form-label">Password *</label>
                                    <input type="password" id="password" name="password" class="form-input" required
                                           placeholder="At least 6 characters">
                                </div>

                                <div class="form-group">
                                    <label for="confirm_password" class="form-label">Confirm Password *</label>
                                    <input type="password" id="confirm_password" name="confirm_password" class="form-input" required
                                           placeholder="Repeat password">
                                </div>
                            </div>

                            <!-- Shelter-specific fields -->
                            <div id="shelterFields" style="display: none;">
                                <h3 style="color: #059669; margin: 2rem 0 1rem 0; font-size: 1.25rem;">Shelter Information</h3>
                                
                                <div class="form-group">
                                    <label for="shelter_name" class="form-label">Shelter Name *</label>
                                    <input type="text" id="shelter_name" name="shelter_name" class="form-input"
                                           value="<?php echo isset($_POST['shelter_name']) ? htmlspecialchars($_POST['shelter_name']) : ''; ?>">
                                </div>

                                <div class="grid grid-cols-2">
                                    <div class="form-group">
                                        <label for="license_number" class="form-label">License Number</label>
                                        <input type="text" id="license_number" name="license_number" class="form-input"
                                               value="<?php echo isset($_POST['license_number']) ? htmlspecialchars($_POST['license_number']) : ''; ?>">
                                    </div>

                                    <div class="form-group">
                                        <label for="capacity" class="form-label">Capacity</label>
                                        <input type="number" id="capacity" name="capacity" class="form-input" min="1" value="50">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="website" class="form-label">Website</label>
                                    <input type="url" id="website" name="website" class="form-input"
                                           value="<?php echo isset($_POST['website']) ? htmlspecialchars($_POST['website']) : ''; ?>"
                                           placeholder="https://www.example.com">
                                </div>

                                <div class="form-group">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea id="description" name="description" class="form-input form-textarea"
                                              placeholder="Brief description of your shelter..."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                                </div>
                            </div>

                            <button type="submit" class="btn" style="width: 100%;" onclick="handleRegister(this)">
                                Create Account
                            </button>
                        </form>

                        <div style="text-align: center; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0;">
                            <p style="color: #6b7280;">Already have an account?</p>
                            <a href="/auth/login.php" class="btn btn-secondary" style="margin-top: 0.5rem;">
                                Sign In
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
function toggleShelterFields() {
    const userType = document.getElementById('user_type').value;
    const shelterFields = document.getElementById('shelterFields');
    const shelterNameField = document.getElementById('shelter_name');
    
    if (userType === 'shelter') {
        shelterFields.style.display = 'block';
        shelterNameField.setAttribute('required', 'required');
    } else {
        shelterFields.style.display = 'none';
        shelterNameField.removeAttribute('required');
    }
}

function handleRegister(button) {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    
    if (password !== confirmPassword) {
        showAlert('Passwords do not match!', 'error');
        return;
    }
    
    if (password.length < 6) {
        showAlert('Password must be at least 6 characters long!', 'error');
        return;
    }
    
    if (validateForm('registerForm')) {
        showLoading(button);
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    toggleShelterFields();
});
</script>

<?php include '../common/footer.php'; ?>