<?php
require_once '../config/db.php';
check_role('adopter');
$page_title = 'Adopter Dashboard';

// Get user info and statistics
try {
    $user_id = $_SESSION['user_id'];
    
    // Get adoption applications
    $stmt = $pdo->prepare("SELECT a.*, p.name as pet_name, p.species, p.breed, s.shelter_name
                          FROM adoptions a 
                          JOIN pets p ON a.pet_id = p.id 
                          JOIN shelters sh ON p.shelter_id = sh.id
                          JOIN users s ON sh.user_id = s.id
                          WHERE a.adopter_id = ? 
                          ORDER BY a.application_date DESC");
    $stmt->execute([$user_id]);
    $applications = $stmt->fetchAll();
    
    // Count applications by status
    $app_stats = [];
    foreach ($applications as $app) {
        $status = $app['status'];
        $app_stats[$status] = isset($app_stats[$status]) ? $app_stats[$status] + 1 : 1;
    }
    
    // Get available pets count
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM pets WHERE status = 'available'");
    $available_pets = $stmt->fetch()['count'];
    
    // Get recent pets (for recommendations)
    $stmt = $pdo->query("SELECT p.*, s.shelter_name FROM pets p 
                        JOIN shelters sh ON p.shelter_id = sh.id 
                        JOIN users s ON sh.user_id = s.id 
                        WHERE p.status = 'available' 
                        ORDER BY p.created_at DESC LIMIT 3");
    $recent_pets = $stmt->fetchAll();
    
} catch(PDOException $e) {
    $applications = [];
    $app_stats = [];
    $available_pets = 0;
    $recent_pets = [];
}

include '../common/header.php';
include '../common/navbar_adopter.php';
?>

<main class="main-content">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 class="page-title">Welcome, <?php echo htmlspecialchars($_SESSION['first_name']); ?>!</h1>
                <p style="color: #6b7280;">Find your perfect companion today</p>
            </div>
            <a href="/adopter/browsePets.php" class="btn">🔍 Browse Pets</a>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-4 mb-6">
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="font-size: 2rem; color: #059669; margin-bottom: 0.5rem;">
                        <?php echo $available_pets; ?>
                    </h3>
                    <p style="color: #6b7280;">Available Pets</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="font-size: 2rem; color: #f59e0b; margin-bottom: 0.5rem;">
                        <?php echo isset($app_stats['pending']) ? $app_stats['pending'] : 0; ?>
                    </h3>
                    <p style="color: #6b7280;">Pending Applications</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="font-size: 2rem; color: #10b981; margin-bottom: 0.5rem;">
                        <?php echo isset($app_stats['approved']) ? $app_stats['approved'] : 0; ?>
                    </h3>
                    <p style="color: #6b7280;">Approved Applications</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="font-size: 2rem; color: #3b82f6; margin-bottom: 0.5rem;">
                        <?php echo isset($app_stats['completed']) ? $app_stats['completed'] : 0; ?>
                    </h3>
                    <p style="color: #6b7280;">Adopted Pets</p>
                </div>
            </div>
        </div>

        <!-- Action Cards -->
        <div class="grid grid-cols-3 mb-6">
            <div class="card">
                <div class="card-body text-center">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">🔍</div>
                    <h3 style="margin-bottom: 1rem; color: #1f2937;">Find Your Pet</h3>
                    <p style="color: #6b7280; margin-bottom: 1rem;">Browse <?php echo $available_pets; ?> available pets</p>
                    <a href="/adopter/browsePets.php" class="btn" style="width: 100%;">Browse Now</a>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body text-center">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">❤️</div>
                    <h3 style="margin-bottom: 1rem; color: #1f2937;">My Applications</h3>
                    <p style="color: #6b7280; margin-bottom: 1rem;">
                        Track your adoption progress
                    </p>
                    <a href="/adopter/myAdoptions.php" class="btn" style="width: 100%;">View Applications</a>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body text-center">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">📚</div>
                    <h3 style="margin-bottom: 1rem; color: #1f2937;">Pet Care Guides</h3>
                    <p style="color: #6b7280; margin-bottom: 1rem;">Learn how to care for your pet</p>
                    <a href="/adopter/careGuides.php" class="btn" style="width: 100%;">Read Guides</a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2">
            <!-- Recent Applications -->
            <div class="card">
                <div class="card-header">
                    <h2 style="font-size: 1.25rem; color: #1f2937;">Recent Applications</h2>
                </div>
                <div class="card-body">
                    <?php if (!empty($applications)): ?>
                        <div style="max-height: 300px; overflow-y: auto;">
                            <?php foreach (array_slice($applications, 0, 5) as $app): ?>
                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0;">
                                    <div>
                                        <div style="font-weight: 500;">
                                            <?php echo htmlspecialchars($app['pet_name']); ?>
                                        </div>
                                        <div style="font-size: 0.875rem; color: #6b7280;">
                                            <?php echo ucfirst($app['species']); ?> • 
                                            <?php echo htmlspecialchars($app['shelter_name']); ?>
                                        </div>
                                        <div style="font-size: 0.75rem; color: #9ca3af;">
                                            <?php echo date('M j, Y', strtotime($app['application_date'])); ?>
                                        </div>
                                    </div>
                                    <span class="status-badge status-<?php echo $app['status']; ?>">
                                        <?php echo ucfirst($app['status']); ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div style="text-align: center; margin-top: 1rem;">
                            <a href="/adopter/myAdoptions.php" class="btn btn-secondary">View All Applications</a>
                        </div>
                    <?php else: ?>
                        <div style="text-align: center; padding: 2rem;">
                            <div style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;">📝</div>
                            <p style="color: #6b7280; margin-bottom: 1rem;">No applications yet</p>
                            <a href="/adopter/browsePets.php" class="btn">Start Browsing Pets</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Pet Recommendations -->
            <div class="card">
                <div class="card-header">
                    <h2 style="font-size: 1.25rem; color: #1f2937;">Featured Pets</h2>
                </div>
                <div class="card-body">
                    <?php if (!empty($recent_pets)): ?>
                        <div style="display: flex; flex-direction: column; gap: 1rem;">
                            <?php foreach ($recent_pets as $pet): ?>
                                <div style="display: flex; align-items: center; gap: 1rem; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 0.5rem;">
                                    <div style="font-size: 2rem;">
                                        <?php echo $pet['species'] === 'dog' ? '🐕' : ($pet['species'] === 'cat' ? '🐱' : '🐾'); ?>
                                    </div>
                                    <div style="flex: 1;">
                                        <div style="font-weight: 500; margin-bottom: 0.25rem;">
                                            <?php echo htmlspecialchars($pet['name']); ?>
                                        </div>
                                        <div style="font-size: 0.875rem; color: #6b7280;">
                                            <?php echo ucfirst($pet['species']); ?> • <?php echo $pet['age']; ?> years
                                        </div>
                                        <div style="font-size: 0.75rem; color: #9ca3af;">
                                            <?php echo htmlspecialchars($pet['shelter_name']); ?>
                                        </div>
                                    </div>
                                    <a href="/adopter/petDetails.php?id=<?php echo $pet['id']; ?>" class="btn" style="font-size: 0.875rem;">
                                        View
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div style="text-align: center; margin-top: 1rem;">
                            <a href="/adopter/browsePets.php" class="btn btn-secondary">View All Pets</a>
                        </div>
                    <?php else: ?>
                        <p style="color: #6b7280; text-align: center; padding: 2rem;">No pets available at the moment</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
.status-badge {
    padding: 0.25rem 0.75rem;
    font-size: 0.75rem;
    border-radius: 9999px;
    font-weight: 500;
}
.status-pending { background: #fef3c7; color: #92400e; }
.status-approved { background: #d1fae5; color: #065f46; }
.status-rejected { background: #fee2e2; color: #991b1b; }
.status-completed { background: #dbeafe; color: #1e40af; }
</style>

<?php include '../common/footer.php'; ?>