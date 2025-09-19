<?php
require_once '../config/db.php';
check_role('admin');
$page_title = 'Admin Dashboard';

// Get statistics
try {
    $stats = [];
    
    // Total users by type
    $stmt = $pdo->query("SELECT user_type, COUNT(*) as count FROM users GROUP BY user_type");
    while ($row = $stmt->fetch()) {
        $stats[$row['user_type']] = $row['count'];
    }
    
    // Total pets by status
    $stmt = $pdo->query("SELECT status, COUNT(*) as count FROM pets GROUP BY status");
    $pet_stats = [];
    while ($row = $stmt->fetch()) {
        $pet_stats[$row['status']] = $row['count'];
    }
    
    // Recent adoptions
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM adoptions WHERE status = 'completed'");
    $total_adoptions = $stmt->fetch()['count'];
    
    // Pending adoption requests
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM adoptions WHERE status = 'pending'");
    $pending_adoptions = $stmt->fetch()['count'];
    
    // Recent activity
    $stmt = $pdo->query("SELECT u.first_name, u.last_name, u.user_type, u.created_at 
                        FROM users u 
                        WHERE u.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) 
                        ORDER BY u.created_at DESC LIMIT 5");
    $recent_users = $stmt->fetchAll();
    
    // Contact messages
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'unread'");
    $unread_messages = $stmt->fetch()['count'];
    
} catch(PDOException $e) {
    $stats = [];
    $pet_stats = [];
    $total_adoptions = $pending_adoptions = $unread_messages = 0;
    $recent_users = [];
}

include '../common/header.php';
include '../common/navbar_admin.php';
?>

<main class="main-content">
    <div class="container">
        <h1 class="page-title">Admin Dashboard</h1>
        
        <!-- Statistics Cards -->
        <div class="grid grid-cols-4 mb-6">
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="font-size: 2rem; color: #3b82f6; margin-bottom: 0.5rem;">
                        <?php echo isset($stats['adopter']) ? $stats['adopter'] : 0; ?>
                    </h3>
                    <p style="color: #6b7280;">Adopters</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="font-size: 2rem; color: #059669; margin-bottom: 0.5rem;">
                        <?php echo isset($stats['shelter']) ? $stats['shelter'] : 0; ?>
                    </h3>
                    <p style="color: #6b7280;">Shelters</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="font-size: 2rem; color: #f59e0b; margin-bottom: 0.5rem;">
                        <?php echo isset($pet_stats['available']) ? $pet_stats['available'] : 0; ?>
                    </h3>
                    <p style="color: #6b7280;">Available Pets</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="font-size: 2rem; color: #10b981; margin-bottom: 0.5rem;">
                        <?php echo $total_adoptions; ?>
                    </h3>
                    <p style="color: #6b7280;">Completed Adoptions</p>
                </div>
            </div>
        </div>

        <!-- Action Cards -->
        <div class="grid grid-cols-3 mb-6">
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="color: #dc2626; font-size: 1.5rem; margin-bottom: 1rem;">
                        <?php echo $pending_adoptions; ?>
                    </h3>
                    <p style="margin-bottom: 1rem; color: #6b7280;">Pending Adoption Requests</p>
                    <a href="/admin/manageAdoptions.php" class="btn" style="width: 100%;">Review Requests</a>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="color: #dc2626; font-size: 1.5rem; margin-bottom: 1rem;">
                        <?php echo $unread_messages; ?>
                    </h3>
                    <p style="margin-bottom: 1rem; color: #6b7280;">Unread Messages</p>
                    <a href="/admin/reports.php#messages" class="btn" style="width: 100%;">View Messages</a>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="color: #059669; font-size: 1.5rem; margin-bottom: 1rem;">
                        <?php echo isset($pet_stats['medical_hold']) ? $pet_stats['medical_hold'] : 0; ?>
                    </h3>
                    <p style="margin-bottom: 1rem; color: #6b7280;">Pets on Medical Hold</p>
                    <a href="/admin/managePets.php?status=medical_hold" class="btn" style="width: 100%;">View Pets</a>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-2">
            <div class="card">
                <div class="card-header">
                    <h2 style="font-size: 1.25rem; color: #1f2937;">Quick Actions</h2>
                </div>
                <div class="card-body">
                    <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                        <a href="/admin/manageUsers.php" class="btn" style="width: 100%;">
                            👥 Manage Users
                        </a>
                        <a href="/admin/managePets.php" class="btn" style="width: 100%;">
                            🐕 Manage Pets
                        </a>
                        <a href="/admin/manageAdoptions.php" class="btn" style="width: 100%;">
                            📋 Review Adoptions
                        </a>
                        <a href="/admin/manageVaccinations.php" class="btn" style="width: 100%;">
                            💉 Vaccination Tracker
                        </a>
                        <a href="/admin/reports.php" class="btn" style="width: 100%;">
                            📈 View Reports
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h2 style="font-size: 1.25rem; color: #1f2937;">Recent User Registrations</h2>
                </div>
                <div class="card-body">
                    <?php if (!empty($recent_users)): ?>
                        <div style="max-height: 300px; overflow-y: auto;">
                            <?php foreach ($recent_users as $user): ?>
                                <div style="display: flex; justify-content: between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0;">
                                    <div>
                                        <div style="font-weight: 500;">
                                            <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                                        </div>
                                        <div style="font-size: 0.875rem; color: #6b7280;">
                                            <?php echo ucfirst($user['user_type']); ?> • 
                                            <?php echo date('M j, Y', strtotime($user['created_at'])); ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p style="color: #6b7280; text-align: center; padding: 2rem;">No recent registrations</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include '../common/footer.php'; ?>