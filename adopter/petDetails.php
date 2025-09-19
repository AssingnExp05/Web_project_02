<?php
require_once '../config/db.php';
check_role('adopter');
$page_title = 'Pet Details';

$success_message = '';
$error_message = '';

// Get pet ID
$pet_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$pet_id) {
    redirect('/adopter/browsePets.php');
}

// Handle adoption application
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $experience_level = sanitize_input($_POST['experience_level']);
    $housing_type = sanitize_input($_POST['housing_type']);
    $has_yard = isset($_POST['has_yard']) ? 1 : 0;
    $other_pets = sanitize_input($_POST['other_pets']);
    $reason_for_adoption = sanitize_input($_POST['reason_for_adoption']);
    $references = sanitize_input($_POST['references']);
    
    if (empty($experience_level) || empty($housing_type) || empty($reason_for_adoption)) {
        $error_message = "Please fill in all required fields.";
    } else {
        try {
            // Check if user already applied for this pet
            $stmt = $pdo->prepare("SELECT id FROM adoptions WHERE pet_id = ? AND adopter_id = ?");
            $stmt->execute([$pet_id, $_SESSION['user_id']]);
            if ($stmt->fetch()) {
                $error_message = "You have already submitted an application for this pet.";
            } else {
                $stmt = $pdo->prepare("INSERT INTO adoptions (pet_id, adopter_id, experience_level, housing_type, has_yard, other_pets, reason_for_adoption, references) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$pet_id, $_SESSION['user_id'], $experience_level, $housing_type, $has_yard, $other_pets, $reason_for_adoption, $references]);
                
                $success_message = "Your adoption application has been submitted successfully! The shelter will review your application and contact you soon.";
            }
        } catch(PDOException $e) {
            $error_message = "Error submitting application: " . $e->getMessage();
        }
    }
}

try {
    // Get pet details
    $stmt = $pdo->prepare("SELECT p.*, s.shelter_name, u.first_name, u.last_name, u.email, u.phone, sh.description as shelter_description, sh.website 
                          FROM pets p 
                          JOIN shelters sh ON p.shelter_id = sh.id 
                          JOIN users u ON sh.user_id = u.id 
                          JOIN users s ON sh.user_id = s.id 
                          WHERE p.id = ? AND p.status = 'available'");
    $stmt->execute([$pet_id]);
    $pet = $stmt->fetch();
    
    if (!$pet) {
        redirect('/adopter/browsePets.php');
    }
    
    // Check if user already applied
    $stmt = $pdo->prepare("SELECT status FROM adoptions WHERE pet_id = ? AND adopter_id = ?");
    $stmt->execute([$pet_id, $_SESSION['user_id']]);
    $existing_application = $stmt->fetch();
    
    // Get vaccination records
    $stmt = $pdo->prepare("SELECT * FROM vaccinations WHERE pet_id = ? ORDER BY vaccination_date DESC");
    $stmt->execute([$pet_id]);
    $vaccinations = $stmt->fetchAll();
    
} catch(PDOException $e) {
    redirect('/adopter/browsePets.php');
}

$page_title = $pet['name'] . ' - Pet Details';

include '../common/header.php';
include '../common/navbar_adopter.php';
?>

<main class="main-content">
    <div class="container">
        <div style="margin-bottom: 2rem;">
            <a href="/adopter/browsePets.php" style="color: #3b82f6; text-decoration: none; font-size: 0.875rem;">
                ← Back to Browse Pets
            </a>
        </div>

        <?php if ($success_message): ?>
            <div class="alert alert-success">
                <?php echo $success_message; ?>
                <div style="margin-top: 1rem;">
                    <a href="/adopter/myAdoptions.php" class="btn">View My Applications</a>
                    <a href="/adopter/browsePets.php" class="btn btn-secondary">Browse More Pets</a>
                </div>
            </div>
        <?php else: ?>
            <?php if ($error_message): ?>
                <div class="alert alert-error"><?php echo $error_message; ?></div>
            <?php endif; ?>

            <div class="grid grid-cols-3" style="gap: 2rem;">
                <!-- Pet Information -->
                <div style="grid-column: span 2;">
                    <div class="card mb-6">
                        <div style="height: 300px; background: #f3f4f6; display: flex; align-items: center; justify-content: center; font-size: 8rem;">
                            <?php echo $pet['species'] === 'dog' ? '🐕' : ($pet['species'] === 'cat' ? '🐱' : ($pet['species'] === 'bird' ? '🐦' : ($pet['species'] === 'rabbit' ? '🐰' : '🐾'))); ?>
                        </div>
                        <div class="card-body">
                            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1.5rem;">
                                <div>
                                    <h1 style="font-size: 2rem; font-weight: bold; margin-bottom: 0.5rem; color: #1f2937;">
                                        <?php echo htmlspecialchars($pet['name']); ?>
                                    </h1>
                                    <p style="color: #6b7280; font-size: 1.1rem; margin-bottom: 0.5rem;">
                                        <?php echo ucfirst($pet['species']); ?> • <?php echo $pet['age']; ?> years old • <?php echo ucfirst($pet['gender']); ?>
                                    </p>
                                    <?php if ($pet['breed']): ?>
                                        <p style="color: #6b7280; font-size: 1rem;">
                                            Breed: <?php echo htmlspecialchars($pet['breed']); ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                                <div style="text-align: right;">
                                    <div style="font-size: 1.5rem; font-weight: bold; color: #059669; margin-bottom: 0.5rem;">
                                        $<?php echo number_format($pet['adoption_fee'], 2); ?>
                                    </div>
                                    <div style="font-size: 0.875rem; color: #9ca3af;">
                                        Adoption Fee
                                    </div>
                                </div>
                            </div>

                            <!-- Pet Details Grid -->
                            <div class="grid grid-cols-2" style="gap: 1.5rem; margin-bottom: 2rem;">
                                <div>
                                    <h3 style="font-size: 1.1rem; font-weight: 600; color: #374151; margin-bottom: 1rem;">Physical Details</h3>
                                    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                                        <div style="display: flex; justify-content: space-between;">
                                            <span style="color: #6b7280;">Size:</span>
                                            <span style="font-weight: 500;"><?php echo ucfirst($pet['size']); ?></span>
                                        </div>
                                        <?php if ($pet['color']): ?>
                                            <div style="display: flex; justify-content: space-between;">
                                                <span style="color: #6b7280;">Color:</span>
                                                <span style="font-weight: 500;"><?php echo htmlspecialchars($pet['color']); ?></span>
                                            </div>
                                        <?php endif; ?>
                                        <div style="display: flex; justify-content: space-between;">
                                            <span style="color: #6b7280;">Gender:</span>
                                            <span style="font-weight: 500;"><?php echo ucfirst($pet['gender']); ?></span>
                                        </div>
                                        <div style="display: flex; justify-content: space-between;">
                                            <span style="color: #6b7280;">Age:</span>
                                            <span style="font-weight: 500;"><?php echo $pet['age']; ?> years</span>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <h3 style="font-size: 1.1rem; font-weight: 600; color: #374151; margin-bottom: 1rem;">Shelter Information</h3>
                                    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                                        <div>
                                            <span style="color: #6b7280;">Shelter:</span>
                                            <div style="font-weight: 500; color: #059669;">
                                                <?php echo htmlspecialchars($pet['shelter_name']); ?>
                                            </div>
                                        </div>
                                        <div>
                                            <span style="color: #6b7280;">Contact:</span>
                                            <div style="font-weight: 500;">
                                                <?php echo htmlspecialchars($pet['first_name'] . ' ' . $pet['last_name']); ?>
                                            </div>
                                        </div>
                                        <div>
                                            <span style="color: #6b7280;">Added:</span>
                                            <div style="font-weight: 500;">
                                                <?php echo date('F j, Y', strtotime($pet['created_at'])); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php if ($pet['description']): ?>
                                <div style="margin-bottom: 2rem;">
                                    <h3 style="font-size: 1.1rem; font-weight: 600; color: #374151; margin-bottom: 1rem;">About <?php echo htmlspecialchars($pet['name']); ?></h3>
                                    <p style="color: #6b7280; line-height: 1.6;">
                                        <?php echo nl2br(htmlspecialchars($pet['description'])); ?>
                                    </p>
                                </div>
                            <?php endif; ?>

                            <?php if ($pet['medical_history']): ?>
                                <div style="margin-bottom: 2rem;">
                                    <h3 style="font-size: 1.1rem; font-weight: 600; color: #374151; margin-bottom: 1rem;">Medical History</h3>
                                    <p style="color: #6b7280; line-height: 1.6;">
                                        <?php echo nl2br(htmlspecialchars($pet['medical_history'])); ?>
                                    </p>
                                </div>
                            <?php endif; ?>

                            <?php if ($pet['special_needs']): ?>
                                <div style="margin-bottom: 2rem; padding: 1rem; background: #fef3c7; border-radius: 0.5rem; border-left: 4px solid #f59e0b;">
                                    <h3 style="font-size: 1.1rem; font-weight: 600; color: #92400e; margin-bottom: 1rem;">⚠️ Special Needs</h3>
                                    <p style="color: #92400e; line-height: 1.6;">
                                        <?php echo nl2br(htmlspecialchars($pet['special_needs'])); ?>
                                    </p>
                                </div>
                            <?php endif; ?>

                            <!-- Vaccination Records -->
                            <?php if (!empty($vaccinations)): ?>
                                <div style="margin-bottom: 2rem;">
                                    <h3 style="font-size: 1.1rem; font-weight: 600; color: #374151; margin-bottom: 1rem;">💉 Vaccination Records</h3>
                                    <div style="background: #f8fafc; border-radius: 0.5rem; padding: 1rem;">
                                        <?php foreach ($vaccinations as $vaccination): ?>
                                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px solid #e2e8f0;">
                                                <div>
                                                    <div style="font-weight: 500; color: #1f2937;">
                                                        <?php echo htmlspecialchars($vaccination['vaccine_name']); ?>
                                                    </div>
                                                    <?php if ($vaccination['veterinarian']): ?>
                                                        <div style="font-size: 0.875rem; color: #6b7280;">
                                                            by <?php echo htmlspecialchars($vaccination['veterinarian']); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div style="text-align: right;">
                                                    <div style="font-size: 0.875rem; color: #6b7280;">
                                                        <?php echo date('M j, Y', strtotime($vaccination['vaccination_date'])); ?>
                                                    </div>
                                                    <?php if ($vaccination['next_due_date']): ?>
                                                        <div style="font-size: 0.75rem; color: #9ca3af;">
                                                            Next: <?php echo date('M j, Y', strtotime($vaccination['next_due_date'])); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Application Form -->
                <div>
                    <?php if ($existing_application): ?>
                        <div class="card">
                            <div class="card-header text-center">
                                <h2 style="font-size: 1.25rem; color: #1f2937;">Application Status</h2>
                            </div>
                            <div class="card-body text-center">
                                <div style="font-size: 3rem; margin-bottom: 1rem;">
                                    <?php echo $existing_application['status'] === 'pending' ? '⏳' : ($existing_application['status'] === 'approved' ? '✅' : ($existing_application['status'] === 'rejected' ? '❌' : '🎉')); ?>
                                </div>
                                <h3 style="margin-bottom: 1rem; color: #1f2937;">
                                    <?php echo ucfirst($existing_application['status']); ?>
                                </h3>
                                <p style="color: #6b7280; margin-bottom: 2rem;">
                                    <?php 
                                    switch($existing_application['status']) {
                                        case 'pending':
                                            echo "Your application is being reviewed by the shelter.";
                                            break;
                                        case 'approved':
                                            echo "Congratulations! Your application has been approved.";
                                            break;
                                        case 'rejected':
                                            echo "Unfortunately, your application was not approved this time.";
                                            break;
                                        case 'completed':
                                            echo "Congratulations! You have successfully adopted " . htmlspecialchars($pet['name']) . "!";
                                            break;
                                    }
                                    ?>
                                </p>
                                <a href="/adopter/myAdoptions.php" class="btn" style="width: 100%;">
                                    View My Applications
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="card">
                            <div class="card-header">
                                <h2 style="font-size: 1.25rem; color: #1f2937;">Apply for Adoption</h2>
                                <p style="color: #6b7280; margin-top: 0.5rem; font-size: 0.875rem;">
                                    Fill out this form to apply for <?php echo htmlspecialchars($pet['name']); ?>
                                </p>
                            </div>
                            <div class="card-body">
                                <form method="POST" id="adoptionForm">
                                    <div class="form-group">
                                        <label for="experience_level" class="form-label">Experience Level *</label>
                                        <select id="experience_level" name="experience_level" class="form-input form-select" required>
                                            <option value="">Select experience level</option>
                                            <option value="beginner">Beginner</option>
                                            <option value="intermediate">Intermediate</option>
                                            <option value="experienced">Experienced</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label for="housing_type" class="form-label">Housing Type *</label>
                                        <select id="housing_type" name="housing_type" class="form-input form-select" required>
                                            <option value="">Select housing type</option>
                                            <option value="apartment">Apartment</option>
                                            <option value="house">House</option>
                                            <option value="farm">Farm</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                                            <input type="checkbox" id="has_yard" name="has_yard" style="margin: 0;">
                                            <span class="form-label" style="margin: 0;">I have a yard</span>
                                        </label>
                                    </div>

                                    <div class="form-group">
                                        <label for="other_pets" class="form-label">Other Pets</label>
                                        <textarea id="other_pets" name="other_pets" class="form-input form-textarea"
                                                  placeholder="Do you have other pets? Please describe them..."></textarea>
                                    </div>

                                    <div class="form-group">
                                        <label for="reason_for_adoption" class="form-label">Why do you want to adopt <?php echo htmlspecialchars($pet['name']); ?>? *</label>
                                        <textarea id="reason_for_adoption" name="reason_for_adoption" class="form-input form-textarea" required
                                                  placeholder="Please explain why you want to adopt this pet and how you plan to care for them..."></textarea>
                                    </div>

                                    <div class="form-group">
                                        <label for="references" class="form-label">References</label>
                                        <textarea id="references" name="references" class="form-input form-textarea"
                                                  placeholder="Please provide contact information for references (veterinarian, previous pet experience, etc.)..."></textarea>
                                    </div>

                                    <button type="submit" class="btn" style="width: 100%;" onclick="handleSubmit(this)">
                                        Submit Application
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Shelter Contact -->
                    <div class="card" style="margin-top: 1rem;">
                        <div class="card-header">
                            <h3 style="font-size: 1.1rem; color: #1f2937;">Contact Shelter</h3>
                        </div>
                        <div class="card-body">
                            <div style="margin-bottom: 1rem;">
                                <h4 style="font-weight: 600; color: #059669; margin-bottom: 0.5rem;">
                                    <?php echo htmlspecialchars($pet['shelter_name']); ?>
                                </h4>
                                <p style="color: #6b7280; font-size: 0.875rem; margin-bottom: 0.5rem;">
                                    Contact: <?php echo htmlspecialchars($pet['first_name'] . ' ' . $pet['last_name']); ?>
                                </p>
                                <p style="color: #6b7280; font-size: 0.875rem; margin-bottom: 0.5rem;">
                                    Email: <?php echo htmlspecialchars($pet['email']); ?>
                                </p>
                                <?php if ($pet['phone']): ?>
                                    <p style="color: #6b7280; font-size: 0.875rem; margin-bottom: 0.5rem;">
                                        Phone: <?php echo htmlspecialchars($pet['phone']); ?>
                                    </p>
                                <?php endif; ?>
                                <?php if ($pet['website']): ?>
                                    <p style="color: #6b7280; font-size: 0.875rem;">
                                        Website: <a href="<?php echo htmlspecialchars($pet['website']); ?>" target="_blank" style="color: #3b82f6;">
                                            <?php echo htmlspecialchars($pet['website']); ?>
                                        </a>
                                    </p>
                                <?php endif; ?>
                            </div>
                            
                            <?php if ($pet['shelter_description']): ?>
                                <p style="color: #6b7280; font-size: 0.875rem; line-height: 1.4;">
                                    <?php echo htmlspecialchars($pet['shelter_description']); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<script>
function handleSubmit(button) {
    if (validateForm('adoptionForm')) {
        if (confirm('Are you sure you want to submit this adoption application?')) {
            showLoading(button);
        } else {
            return false;
        }
    }
}
</script>

<?php include '../common/footer.php'; ?>