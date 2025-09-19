<?php
require_once '../config/db.php';
check_role('admin');
$page_title = 'Reports & Analytics';

try {
    // Get comprehensive statistics
    $stats = [];
    
    // User statistics
    $stmt = $pdo->query("SELECT user_type, COUNT(*) as count FROM users GROUP BY user_type");
    while ($row = $stmt->fetch()) {
        $stats['users'][$row['user_type']] = $row['count'];
    }
    
    // Pet statistics
    $stmt = $pdo->query("SELECT status, COUNT(*) as count FROM pets GROUP BY status");
    while ($row = $stmt->fetch()) {
        $stats['pets'][$row['status']] = $row['count'];
    }
    
    $stmt = $pdo->query("SELECT species, COUNT(*) as count FROM pets GROUP BY species");
    while ($row = $stmt->fetch()) {
        $stats['species'][$row['species']] = $row['count'];
    }
    
    // Adoption statistics
    $stmt = $pdo->query("SELECT status, COUNT(*) as count FROM adoptions GROUP BY status");
    while ($row = $stmt->fetch()) {
        $stats['adoptions'][$row['status']] = $row['count'];
    }
    
    // Monthly adoption trends (last 12 months)
    $stmt = $pdo->query("SELECT DATE_FORMAT(application_date, '%Y-%m') as month, 
                        COUNT(*) as applications,
                        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed
                        FROM adoptions 
                        WHERE application_date >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
                        GROUP BY DATE_FORMAT(application_date, '%Y-%m')
                        ORDER BY month");
    $monthly_data = $stmt->fetchAll();
    
    // Top performing shelters
    $stmt = $pdo->query("SELECT s.shelter_name, 
                        COUNT(p.id) as total_pets,
                        SUM(CASE WHEN p.status = 'adopted' THEN 1 ELSE 0 END) as adopted_pets,
                        ROUND(SUM(CASE WHEN p.status = 'adopted' THEN 1 ELSE 0 END) * 100.0 / COUNT(p.id), 1) as adoption_rate
                        FROM shelters s 
                        JOIN users u ON s.user_id = u.id 
                        LEFT JOIN pets p ON s.id = p.shelter_id 
                        GROUP BY s.id, s.shelter_name 
                        HAVING total_pets > 0
                        ORDER BY adoption_rate DESC, adopted_pets DESC 
                        LIMIT 10");
    $top_shelters = $stmt->fetchAll();
    
    // Recent activity
    $stmt = $pdo->query("SELECT 'user_registration' as type, CONCAT(first_name, ' ', last_name) as description, created_at as date
                        FROM users 
                        WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                        UNION ALL
                        SELECT 'pet_added' as type, CONCAT('New pet: ', p.name, ' (', s.shelter_name, ')') as description, p.created_at as date
                        FROM pets p 
                        JOIN shelters sh ON p.shelter_id = sh.id 
                        JOIN users s ON sh.user_id = s.id
                        WHERE p.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                        UNION ALL
                        SELECT 'adoption_application' as type, CONCAT(u.first_name, ' ', u.last_name, ' applied for ', p.name) as description, a.application_date as date
                        FROM adoptions a 
                        JOIN users u ON a.adopter_id = u.id 
                        JOIN pets p ON a.pet_id = p.id
                        WHERE a.application_date >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                        ORDER BY date DESC 
                        LIMIT 20");
    $recent_activity = $stmt->fetchAll();
    
    // Contact messages
    $stmt = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 10");
    $contact_messages = $stmt->fetchAll();
    
    // Mark messages as read if viewing
    if (isset($_GET['mark_read'])) {
        $message_id = (int)$_GET['mark_read'];
        $stmt = $pdo->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ?");
        $stmt->execute([$message_id]);
        header("Location: /admin/reports.php#messages");
        exit;
    }
    
} catch(PDOException $e) {
    $stats = [];
    $monthly_data = [];
    $top_shelters = [];
    $recent_activity = [];
    $contact_messages = [];
}

include '../common/header.php';
include '../common/navbar_admin.php';
?>

<main class="main-content">
    <div class="container">
        <h1 class="page-title">Reports & Analytics</h1>

        <!-- Overview Statistics -->
        <div class="grid grid-cols-4 mb-6">
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="font-size: 2rem; color: #3b82f6; margin-bottom: 0.5rem;">
                        <?php echo array_sum($stats['users'] ?? []); ?>
                    </h3>
                    <p style="color: #6b7280;">Total Users</p>
                    <div style="font-size: 0.75rem; color: #9ca3af; margin-top: 0.5rem;">
                        <?php echo ($stats['users']['admin'] ?? 0); ?> Admin • 
                        <?php echo ($stats['users']['shelter'] ?? 0); ?> Shelters • 
                        <?php echo ($stats['users']['adopter'] ?? 0); ?> Adopters
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="font-size: 2rem; color: #059669; margin-bottom: 0.5rem;">
                        <?php echo array_sum($stats['pets'] ?? []); ?>
                    </h3>
                    <p style="color: #6b7280;">Total Pets</p>
                    <div style="font-size: 0.75rem; color: #9ca3af; margin-top: 0.5rem;">
                        <?php echo ($stats['pets']['available'] ?? 0); ?> Available • 
                        <?php echo ($stats['pets']['adopted'] ?? 0); ?> Adopted
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="font-size: 2rem; color: #f59e0b; margin-bottom: 0.5rem;">
                        <?php echo array_sum($stats['adoptions'] ?? []); ?>
                    </h3>
                    <p style="color: #6b7280;">Total Applications</p>
                    <div style="font-size: 0.75rem; color: #9ca3af; margin-top: 0.5rem;">
                        <?php echo ($stats['adoptions']['completed'] ?? 0); ?> Completed • 
                        <?php echo ($stats['adoptions']['pending'] ?? 0); ?> Pending
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="font-size: 2rem; color: #10b981; margin-bottom: 0.5rem;">
                        <?php 
                        $total_pets = array_sum($stats['pets'] ?? []);
                        $adopted_pets = $stats['pets']['adopted'] ?? 0;
                        $adoption_rate = $total_pets > 0 ? round(($adopted_pets / $total_pets) * 100, 1) : 0;
                        echo $adoption_rate; 
                        ?>%
                    </h3>
                    <p style="color: #6b7280;">Adoption Rate</p>
                    <div style="font-size: 0.75rem; color: #9ca3af; margin-top: 0.5rem;">
                        <?php echo $adopted_pets; ?> of <?php echo $total_pets; ?> pets adopted
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 mb-6">
            <!-- Species Distribution -->
            <div class="card">
                <div class="card-header">
                    <h2 style="font-size: 1.25rem; color: #1f2937;">Pet Species Distribution</h2>
                </div>
                <div class="card-body">
                    <?php if (!empty($stats['species'])): ?>
                        <?php foreach ($stats['species'] as $species => $count): ?>
                            <?php 
                            $total_species = array_sum($stats['species']);
                            $percentage = $total_species > 0 ? round(($count / $total_species) * 100, 1) : 0;
                            ?>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                                <div style="display: flex; align-items: center; gap: 0.5rem;">
                                    <span style="font-size: 1.5rem;">
                                        <?php echo $species === 'dog' ? '🐕' : ($species === 'cat' ? '🐱' : ($species === 'bird' ? '🐦' : ($species === 'rabbit' ? '🐰' : '🐾'))); ?>
                                    </span>
                                    <span style="font-weight: 500; text-transform: capitalize;"><?php echo $species; ?></span>
                                </div>
                                <div style="display: flex; align-items: center; gap: 1rem;">
                                    <div style="width: 100px; height: 8px; background: #e2e8f0; border-radius: 4px; overflow: hidden;">
                                        <div style="width: <?php echo $percentage; ?>%; height: 100%; background: #3b82f6;"></div>
                                    </div>
                                    <span style="font-weight: 500; min-width: 60px; text-align: right;"><?php echo $count; ?> (<?php echo $percentage; ?>%)</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="color: #6b7280; text-align: center; padding: 2rem;">No pet data available</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Top Performing Shelters -->
            <div class="card">
                <div class="card-header">
                    <h2 style="font-size: 1.25rem; color: #1f2937;">Top Performing Shelters</h2>
                </div>
                <div class="card-body">
                    <?php if (!empty($top_shelters)): ?>
                        <div style="max-height: 300px; overflow-y: auto;">
                            <?php foreach ($top_shelters as $index => $shelter): ?>
                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0;">
                                    <div>
                                        <div style="font-weight: 500; color: #1f2937;">
                                            #<?php echo $index + 1; ?> <?php echo htmlspecialchars($shelter['shelter_name']); ?>
                                        </div>
                                        <div style="font-size: 0.875rem; color: #6b7280;">
                                            <?php echo $shelter['adopted_pets']; ?> adopted of <?php echo $shelter['total_pets']; ?> total
                                        </div>
                                    </div>
                                    <div style="text-align: right;">
                                        <div style="font-weight: 500; color: #059669;">
                                            <?php echo $shelter['adoption_rate']; ?>%
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p style="color: #6b7280; text-align: center; padding: 2rem;">No shelter data available</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Monthly Trends -->
        <?php if (!empty($monthly_data)): ?>
        <div class="card mb-6">
            <div class="card-header">
                <h2 style="font-size: 1.25rem; color: #1f2937;">Monthly Adoption Trends (Last 12 Months)</h2>
            </div>
            <div class="card-body">
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                            <tr>
                                <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #374151;">Month</th>
                                <th style="padding: 0.75rem; text-align: center; font-weight: 600; color: #374151;">Applications</th>
                                <th style="padding: 0.75rem; text-align: center; font-weight: 600; color: #374151;">Completed</th>
                                <th style="padding: 0.75rem; text-align: center; font-weight: 600; color: #374151;">Success Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($monthly_data as $data): ?>
                                <?php $success_rate = $data['applications'] > 0 ? round(($data['completed'] / $data['applications']) * 100, 1) : 0; ?>
                                <tr style="border-bottom: 1px solid #e2e8f0;">
                                    <td style="padding: 0.75rem; font-weight: 500;">
                                        <?php echo date('F Y', strtotime($data['month'] . '-01')); ?>
                                    </td>
                                    <td style="padding: 0.75rem; text-align: center; color: #6b7280;">
                                        <?php echo $data['applications']; ?>
                                    </td>
                                    <td style="padding: 0.75rem; text-align: center; color: #059669; font-weight: 500;">
                                        <?php echo $data['completed']; ?>
                                    </td>
                                    <td style="padding: 0.75rem; text-align: center;">
                                        <span style="padding: 0.25rem 0.5rem; background: <?php echo $success_rate >= 70 ? '#d1fae5' : ($success_rate >= 50 ? '#fef3c7' : '#fee2e2'); ?>; 
                                                     color: <?php echo $success_rate >= 70 ? '#065f46' : ($success_rate >= 50 ? '#92400e' : '#991b1b'); ?>; 
                                                     border-radius: 0.25rem; font-size: 0.75rem; font-weight: 500;">
                                            <?php echo $success_rate; ?>%
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="grid grid-cols-2">
            <!-- Recent Activity -->
            <div class="card">
                <div class="card-header">
                    <h2 style="font-size: 1.25rem; color: #1f2937;">Recent Activity (Last 7 Days)</h2>
                </div>
                <div class="card-body">
                    <?php if (!empty($recent_activity)): ?>
                        <div style="max-height: 400px; overflow-y: auto;">
                            <?php foreach ($recent_activity as $activity): ?>
                                <div style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 0; border-bottom: 1px solid #e2e8f0;">
                                    <div style="font-size: 1.25rem;">
                                        <?php 
                                        echo $activity['type'] === 'user_registration' ? '👤' : 
                                             ($activity['type'] === 'pet_added' ? '🐾' : '📝'); 
                                        ?>
                                    </div>
                                    <div style="flex: 1;">
                                        <div style="font-size: 0.875rem; color: #1f2937;">
                                            <?php echo htmlspecialchars($activity['description']); ?>
                                        </div>
                                        <div style="font-size: 0.75rem; color: #9ca3af;">
                                            <?php echo date('M j, Y g:i A', strtotime($activity['date'])); ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p style="color: #6b7280; text-align: center; padding: 2rem;">No recent activity</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Contact Messages -->
            <div class="card" id="messages">
                <div class="card-header">
                    <h2 style="font-size: 1.25rem; color: #1f2937;">Recent Contact Messages</h2>
                </div>
                <div class="card-body">
                    <?php if (!empty($contact_messages)): ?>
                        <div style="max-height: 400px; overflow-y: auto;">
                            <?php foreach ($contact_messages as $message): ?>
                                <div style="padding: 1rem 0; border-bottom: 1px solid #e2e8f0; <?php echo $message['status'] === 'unread' ? 'background: #fef3c7; margin: 0 -1rem; padding: 1rem;' : ''; ?>">
                                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.5rem;">
                                        <div>
                                            <div style="font-weight: 500; color: #1f2937;">
                                                <?php echo htmlspecialchars($message['name']); ?>
                                            </div>
                                            <div style="font-size: 0.875rem; color: #6b7280;">
                                                <?php echo htmlspecialchars($message['email']); ?>
                                            </div>
                                        </div>
                                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                                            <?php if ($message['status'] === 'unread'): ?>
                                                <span style="padding: 0.25rem 0.5rem; background: #dc2626; color: white; border-radius: 0.25rem; font-size: 0.75rem;">
                                                    NEW
                                                </span>
                                            <?php endif; ?>
                                            <span style="font-size: 0.75rem; color: #9ca3af;">
                                                <?php echo date('M j', strtotime($message['created_at'])); ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div style="font-weight: 500; color: #374151; margin-bottom: 0.5rem;">
                                        <?php echo htmlspecialchars($message['subject']); ?>
                                    </div>
                                    <div style="font-size: 0.875rem; color: #6b7280; line-height: 1.4; margin-bottom: 0.5rem;">
                                        <?php echo htmlspecialchars(substr($message['message'], 0, 150)) . (strlen($message['message']) > 150 ? '...' : ''); ?>
                                    </div>
                                    <?php if ($message['status'] === 'unread'): ?>
                                        <a href="?mark_read=<?php echo $message['id']; ?>" 
                                           style="font-size: 0.75rem; color: #3b82f6; text-decoration: none;">
                                            Mark as Read
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p style="color: #6b7280; text-align: center; padding: 2rem;">No contact messages</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include '../common/footer.php'; ?>