<?php
require_once '../config/db.php';
check_role('shelter');
$page_title = 'Shelter Dashboard';

// Get shelter info
try {
    $stmt = $pdo->prepare("SELECT s.*, u.first_name, u.last_name FROM shelters s 
                          JOIN users u ON s.user_id = u.id 
                          WHERE s.user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $shelter = $stmt->fetch();
    
    if (!$shelter) {
        redirect('/auth/login.php');
    }
    
    // Get statistics
    $shelter_id = $shelter['id'];
    
    $stmt = $pdo->prepare("SELECT status, COUNT(*) as count FROM pets WHERE shelter_id = ? GROUP BY status");
    $stmt->execute([$shelter_id]);
    $pet_stats = [];
    while ($row = $stmt->fetch()) {
        $pet_stats[$row['status']] = $row['count'];
    }
    
    // Pending adoption requests
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM adoptions a 
                          JOIN pets p ON a.pet_id = p.id 
                          WHERE p.shelter_id = ? AND a.status = 'pending'");
    $stmt->execute([$shelter_id]);
    $pending_requests = $stmt->fetch()['count'];
    
    // Recent adoption applications
    $stmt = $pdo->prepare("SELECT a.*, p.name as pet_name, u.first_name, u.last_name, u.email 
                          FROM adoptions a 
                          JOIN pets p ON a.pet_id = p.id 
                          JOIN users u ON a.adopter_id = u.id 
                          WHERE p.shelter_id = ? 
                          ORDER BY a.application_date DESC LIMIT 5");
    $stmt->execute([$shelter_id]);
    $recent_applications = $stmt->fetchAll();
    
} catch(PDOException $e) {
    redirect('/auth/login.php');
}

include '../common/header.php';
include '../common/navbar_shelter.php';
?>

<main class="main-content">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 class="page-title">Welcome, <?php echo htmlspecialchars($shelter['shelter_name']); ?></h1>
                <p style="color: #6b7280;">Manage your pets and adoption requests</p>
            </div>
            <a href="/shelter/addPet.php" class="btn">➕ Add New Pet</a>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-4 mb-6">
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="font-size: 2rem; color: #059669; margin-bottom: 0.5rem;">
                        <?php echo isset($pet_stats['available']) ? $pet_stats['available'] : 0; ?>
                    </h3>
                    <p style="color: #6b7280;">Available Pets</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="font-size: 2rem; color: #f59e0b; margin-bottom: 0.5rem;">
                        <?php echo $pending_requests; ?>
                    </h3>
                    <p style="color: #6b7280;">Pending Requests</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="font-size: 2rem; color: #10b981; margin-bottom: 0.5rem;">
                        <?php echo isset($pet_stats['adopted']) ? $pet_stats['adopted'] : 0; ?>
                    </h3>
                    <p style="color: #6b7280;">Adopted Pets</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="font-size: 2rem; color: #3b82f6; margin-bottom: 0.5rem;">
                        <?php echo array_sum($pet_stats); ?>
                    </h3>
                    <p style="color: #6b7280;">Total Pets</p>
                </div>
            </div>
        </div>

        <!-- Action Cards -->
        <div class="grid grid-cols-3 mb-6">
            <div class="card">
                <div class="card-body text-center">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">➕</div>
                    <h3 style="margin-bottom: 1rem; color: #1f2937;">Add New Pet</h3>
                    <p style="color: #6b7280; margin-bottom: 1rem;">Register a new pet for adoption</p>
                    <a href="/shelter/addPet.php" class="btn" style="width: 100%;">Add Pet</a>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body text-center">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">📝</div>
                    <h3 style="margin-bottom: 1rem; color: #1f2937;">Review Applications</h3>
                    <p style="color: #6b7280; margin-bottom: 1rem;">
                        <?php echo $pending_requests; ?> applications waiting
                    </p>
                    <a href="/shelter/adoptionRequests.php" class="btn" style="width: 100%;">Review Now</a>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body text-center">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">💉</div>
                    <h3 style="margin-bottom: 1rem; color: #1f2937;">Vaccination Tracker</h3>
                    <p style="color: #6b7280; margin-bottom: 1rem;">Track pet health records</p>
                    <a href="/shelter/vaccinationTracker.php" class="btn" style="width: 100%;">View Tracker</a>
                </div>
            </div>
        </div>

        <!-- Recent Applications -->
        <div class="grid grid-cols-2">
            <div class="card">
                <div class="card-header">
                    <h2 style="font-size: 1.25rem; color: #1f2937;">Quick Actions</h2>
                </div>
                <div class="card-body">
                    <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                        <a href="/shelter/viewPets.php" class="btn" style="width: 100%;">
                            🐾 View All Pets
                        </a>
                        <a href="/shelter/adoptionRequests.php" class="btn" style="width: 100%;">
                            📋 Adoption Requests
                        </a>
                        <a href="/shelter/vaccinationTracker.php" class="btn" style="width: 100%;">
                            💉 Health Records
                        </a>
                        <a href="/shelter/addPet.php" class="btn" style="width: 100%;">
                            ➕ Add New Pet
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h2 style="font-size: 1.25rem; color: #1f2937;">Recent Adoption Applications</h2>
                </div>
                <div class="card-body">
                    <?php if (!empty($recent_applications)): ?>
                        <div style="max-height: 300px; overflow-y: auto;">
                            <?php foreach ($recent_applications as $app): ?>
                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0;">
                                    <div>
                                        <div style="font-weight: 500;">
                                            <?php echo htmlspecialchars($app['first_name'] . ' ' . $app['last_name']); ?>
                                        </div>
                                        <div style="font-size: 0.875rem; color: #6b7280;">
                                            Applied for <?php echo htmlspecialchars($app['pet_name']); ?> •
                                            <?php echo date('M j', strtotime($app['application_date'])); ?>
                                        </div>
                                    </div>
                                    <span class="status-badge status-<?php echo $app['status']; ?>">
                                        <?php echo ucfirst($app['status']); ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div style="text-align: center; margin-top: 1rem;">
                            <a href="/shelter/adoptionRequests.php" class="btn btn-secondary">View All Applications</a>
                        </div>
                    <?php else: ?>
                        <p style="color: #6b7280; text-align: center; padding: 2rem;">No recent applications</p>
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