<?php
require_once 'config/db.php';
$page_title = 'Home';

// Get some statistics for the homepage
try {
    $stmt = $pdo->query("SELECT COUNT(*) as total_pets FROM pets WHERE status = 'available'");
    $available_pets = $stmt->fetch()['total_pets'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total_adopted FROM pets WHERE status = 'adopted'");
    $adopted_pets = $stmt->fetch()['total_adopted'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total_shelters FROM shelters");
    $total_shelters = $stmt->fetch()['total_shelters'];
} catch(PDOException $e) {
    $available_pets = $adopted_pets = $total_shelters = 0;
}

include 'common/header.php';
?>

<main class="main-content">
    <div class="container">
        <!-- Hero Section -->
        <section class="text-center mb-6" style="background: linear-gradient(135deg, #3b82f6, #8b5cf6); color: white; padding: 4rem 2rem; border-radius: 1rem; margin-bottom: 3rem;">
            <h1 style="font-size: 3rem; font-weight: bold; margin-bottom: 1rem;">
                🐾 Find Your Perfect Companion
            </h1>
            <p style="font-size: 1.25rem; margin-bottom: 2rem; opacity: 0.9;">
                Connect loving pets with caring families through our comprehensive adoption platform
            </p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['user_type'] === 'adopter'): ?>
                        <a href="/adopter/browsePets.php" class="btn" style="background: white; color: #3b82f6; font-size: 1.1rem; padding: 1rem 2rem;">
                            Browse Available Pets
                        </a>
                    <?php elseif ($_SESSION['user_type'] === 'shelter'): ?>
                        <a href="/shelter/addPet.php" class="btn" style="background: white; color: #3b82f6; font-size: 1.1rem; padding: 1rem 2rem;">
                            Add New Pet
                        </a>
                    <?php elseif ($_SESSION['user_type'] === 'admin'): ?>
                        <a href="/admin/dashboard.php" class="btn" style="background: white; color: #3b82f6; font-size: 1.1rem; padding: 1rem 2rem;">
                            Admin Dashboard
                        </a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="/auth/register.php" class="btn" style="background: white; color: #3b82f6; font-size: 1.1rem; padding: 1rem 2rem;">
                        Get Started
                    </a>
                    <a href="/adopter/browsePets.php" class="btn btn-secondary" style="font-size: 1.1rem; padding: 1rem 2rem;">
                        Browse Pets
                    </a>
                <?php endif; ?>
            </div>
        </section>

        <!-- Statistics -->
        <section class="mb-6">
            <div class="grid grid-cols-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 style="font-size: 2.5rem; color: #059669; font-weight: bold; margin-bottom: 0.5rem;">
                            <?php echo $available_pets; ?>
                        </h3>
                        <p style="color: #6b7280; font-size: 1.1rem;">Pets Available</p>
                    </div>
                </div>
                <div class="card text-center">
                    <div class="card-body">
                        <h3 style="font-size: 2.5rem; color: #f59e0b; font-weight: bold; margin-bottom: 0.5rem;">
                            <?php echo $adopted_pets; ?>
                        </h3>
                        <p style="color: #6b7280; font-size: 1.1rem;">Happy Adoptions</p>
                    </div>
                </div>
                <div class="card text-center">
                    <div class="card-body">
                        <h3 style="font-size: 2.5rem; color: #3b82f6; font-weight: bold; margin-bottom: 0.5rem;">
                            <?php echo $total_shelters; ?>
                        </h3>
                        <p style="color: #6b7280; font-size: 1.1rem;">Partner Shelters</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features -->
        <section class="mb-6">
            <h2 class="page-title text-center">Why Choose Our Platform?</h2>
            <div class="grid grid-cols-3">
                <div class="card">
                    <div class="card-body text-center">
                        <div style="font-size: 3rem; margin-bottom: 1rem;">🔒</div>
                        <h3 style="font-size: 1.25rem; font-weight: bold; margin-bottom: 1rem; color: #1f2937;">
                            Verified Shelters
                        </h3>
                        <p style="color: #6b7280;">
                            All our partner shelters are verified and committed to animal welfare standards.
                        </p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body text-center">
                        <div style="font-size: 3rem; margin-bottom: 1rem;">💉</div>
                        <h3 style="font-size: 1.25rem; font-weight: bold; margin-bottom: 1rem; color: #1f2937;">
                            Health Tracking
                        </h3>
                        <p style="color: #6b7280;">
                            Complete vaccination and medical history tracking for all pets.
                        </p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body text-center">
                        <div style="font-size: 3rem; margin-bottom: 1rem;">📚</div>
                        <h3 style="font-size: 1.25rem; font-weight: bold; margin-bottom: 1rem; color: #1f2937;">
                            Care Guides
                        </h3>
                        <p style="color: #6b7280;">
                            Access comprehensive care guides to ensure your pet's well-being.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Featured Pets (if any available) -->
        <?php
        try {
            $stmt = $pdo->query("SELECT p.*, s.shelter_name FROM pets p 
                                JOIN shelters sh ON p.shelter_id = sh.id 
                                JOIN users s ON sh.user_id = s.id 
                                WHERE p.status = 'available' 
                                ORDER BY p.created_at DESC LIMIT 3");
            $featured_pets = $stmt->fetchAll();
        } catch(PDOException $e) {
            $featured_pets = [];
        }
        ?>

        <?php if (!empty($featured_pets)): ?>
        <section class="mb-6">
            <h2 class="page-title text-center">Featured Pets</h2>
            <div class="grid grid-cols-3">
                <?php foreach ($featured_pets as $pet): ?>
                <div class="card">
                    <div style="height: 200px; background: #f3f4f6; display: flex; align-items: center; justify-content: center; font-size: 4rem;">
                        <?php echo $pet['species'] === 'dog' ? '🐕' : ($pet['species'] === 'cat' ? '🐱' : '🐾'); ?>
                    </div>
                    <div class="card-body">
                        <h3 style="font-size: 1.25rem; font-weight: bold; margin-bottom: 0.5rem;">
                            <?php echo htmlspecialchars($pet['name']); ?>
                        </h3>
                        <p style="color: #6b7280; margin-bottom: 0.5rem;">
                            <?php echo ucfirst($pet['species']); ?> • <?php echo $pet['age']; ?> years old
                        </p>
                        <p style="color: #6b7280; margin-bottom: 1rem; font-size: 0.875rem;">
                            <?php echo htmlspecialchars($pet['shelter_name']); ?>
                        </p>
                        <?php if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'adopter'): ?>
                            <a href="/adopter/petDetails.php?id=<?php echo $pet['id']; ?>" class="btn" style="width: 100%;">
                                View Details
                            </a>
                        <?php else: ?>
                            <a href="/auth/login.php" class="btn" style="width: 100%;">
                                Login to Adopt
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Call to Action -->
        <section class="text-center">
            <div class="card" style="background: linear-gradient(135deg, #059669, #10b981); color: white;">
                <div class="card-body" style="padding: 3rem;">
                    <h2 style="font-size: 2rem; margin-bottom: 1rem;">Ready to Make a Difference?</h2>
                    <p style="font-size: 1.1rem; margin-bottom: 2rem; opacity: 0.9;">
                        Whether you're looking to adopt a loving pet or help animals find homes, we're here to help.
                    </p>
                    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                        <a href="/auth/register.php" class="btn" style="background: white; color: #059669; font-size: 1.1rem; padding: 1rem 2rem;">
                            Join Our Community
                        </a>
                        <a href="/about.php" class="btn btn-secondary" style="font-size: 1.1rem; padding: 1rem 2rem;">
                            Learn More
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>

<?php include 'common/footer.php'; ?>