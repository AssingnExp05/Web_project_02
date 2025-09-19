<?php
require_once '../config/db.php';
check_role('shelter');
$page_title = 'My Pets';

$success_message = '';
$error_message = '';

// Get shelter info
try {
    $stmt = $pdo->prepare("SELECT * FROM shelters WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $shelter = $stmt->fetch();
    
    if (!$shelter) {
        redirect('../auth/login.php');
    }
} catch(PDOException $e) {
    redirect('../auth/login.php');
}

// Handle pet actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $pet_id = (int)$_POST['pet_id'];
        $action = $_POST['action'];
        
        try {
            // Verify pet belongs to this shelter
            $stmt = $pdo->prepare("SELECT id FROM pets WHERE id = ? AND shelter_id = ?");
            $stmt->execute([$pet_id, $shelter['id']]);
            if (!$stmt->fetch()) {
                $error_message = "Pet not found or access denied.";
            } else {
                switch ($action) {
                    case 'available':
                        $stmt = $pdo->prepare("UPDATE pets SET status = 'available' WHERE id = ?");
                        $stmt->execute([$pet_id]);
                        $success_message = "Pet marked as available for adoption.";
                        break;
                        
                    case 'medical_hold':
                        $stmt = $pdo->prepare("UPDATE pets SET status = 'medical_hold' WHERE id = ?");
                        $stmt->execute([$pet_id]);
                        $success_message = "Pet placed on medical hold.";
                        break;
                        
                    case 'delete':
                        $stmt = $pdo->prepare("DELETE FROM pets WHERE id = ?");
                        $stmt->execute([$pet_id]);
                        $success_message = "Pet record deleted successfully.";
                        break;
                }
            }
        } catch(PDOException $e) {
            $error_message = "Error performing action: " . $e->getMessage();
        }
    }
}

// Get pets with filters
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';
$filter_species = isset($_GET['species']) ? $_GET['species'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$where_conditions = ["p.shelter_id = ?"];
$params = [$shelter['id']];

if ($filter_status) {
    $where_conditions[] = "p.status = ?";
    $params[] = $filter_status;
}

if ($filter_species) {
    $where_conditions[] = "p.species = ?";
    $params[] = $filter_species;
}

if ($search) {
    $where_conditions[] = "(p.name LIKE ? OR p.breed LIKE ?)";
    $search_param = "%$search%";
    $params = array_merge($params, [$search_param, $search_param]);
}

$where_clause = "WHERE " . implode(" AND ", $where_conditions);

try {
    $sql = "SELECT p.*, 
            COUNT(a.id) as application_count,
            COUNT(CASE WHEN a.status = 'pending' THEN 1 END) as pending_applications
            FROM pets p 
            LEFT JOIN adoptions a ON p.id = a.pet_id 
            $where_clause 
            GROUP BY p.id 
            ORDER BY p.created_at DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $pets = $stmt->fetchAll();
    
    // Get statistics
    $stmt = $pdo->prepare("SELECT status, COUNT(*) as count FROM pets WHERE shelter_id = ? GROUP BY status");
    $stmt->execute([$shelter['id']]);
    $stats = [];
    while ($row = $stmt->fetch()) {
        $stats[$row['status']] = $row['count'];
    }
    
} catch(PDOException $e) {
    $pets = [];
    $stats = [];
    $error_message = "Error fetching pets: " . $e->getMessage();
}

include '../common/header.php';
include '../common/navbar_shelter.php';
?>

<main class="main-content">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h1 class="page-title">My Pets</h1>
                <p style="color: #6b7280;">Manage your shelter's pet listings</p>
            </div>
            <a href="/shelter/addPet.php" class="btn">➕ Add New Pet</a>
        </div>

        <?php if ($success_message): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="alert alert-error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <!-- Statistics -->
        <div class="grid grid-cols-4 mb-6">
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="font-size: 2rem; color: #059669; margin-bottom: 0.5rem;">
                        <?php echo $stats['available'] ?? 0; ?>
                    </h3>
                    <p style="color: #6b7280;">Available</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="font-size: 2rem; color: #f59e0b; margin-bottom: 0.5rem;">
                        <?php echo $stats['pending'] ?? 0; ?>
                    </h3>
                    <p style="color: #6b7280;">Pending</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="font-size: 2rem; color: #10b981; margin-bottom: 0.5rem;">
                        <?php echo $stats['adopted'] ?? 0; ?>
                    </h3>
                    <p style="color: #6b7280;">Adopted</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body text-center">
                    <h3 style="font-size: 2rem; color: #3b82f6; margin-bottom: 0.5rem;">
                        <?php echo array_sum($stats); ?>
                    </h3>
                    <p style="color: #6b7280;">Total Pets</p>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="card mb-6">
            <div class="card-body">
                <form method="GET" style="display: flex; gap: 1rem; align-items: end; flex-wrap: wrap;">
                    <div class="form-group" style="margin-bottom: 0; min-width: 200px;">
                        <label for="search" class="form-label">Search</label>
                        <input type="text" id="search" name="search" class="form-input" 
                               value="<?php echo htmlspecialchars($search); ?>" 
                               placeholder="Pet name or breed">
                    </div>
                    
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-input form-select">
                            <option value="">All Status</option>
                            <option value="available" <?php echo $filter_status === 'available' ? 'selected' : ''; ?>>Available</option>
                            <option value="adopted" <?php echo $filter_status === 'adopted' ? 'selected' : ''; ?>>Adopted</option>
                            <option value="pending" <?php echo $filter_status === 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="medical_hold" <?php echo $filter_status === 'medical_hold' ? 'selected' : ''; ?>>Medical Hold</option>
                        </select>
                    </div>
                    
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="species" class="form-label">Species</label>
                        <select id="species" name="species" class="form-input form-select">
                            <option value="">All Species</option>
                            <option value="dog" <?php echo $filter_species === 'dog' ? 'selected' : ''; ?>>Dog</option>
                            <option value="cat" <?php echo $filter_species === 'cat' ? 'selected' : ''; ?>>Cat</option>
                            <option value="bird" <?php echo $filter_species === 'bird' ? 'selected' : ''; ?>>Bird</option>
                            <option value="rabbit" <?php echo $filter_species === 'rabbit' ? 'selected' : ''; ?>>Rabbit</option>
                            <option value="other" <?php echo $filter_species === 'other' ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn">Filter</button>
                    <a href="/shelter/viewPets.php" class="btn btn-secondary">Clear</a>
                </form>
            </div>
        </div>

        <!-- Pets Grid -->
        <div class="grid grid-cols-3">
            <?php if (!empty($pets)): ?>
                <?php foreach ($pets as $pet): ?>
                    <div class="card">
                        <div style="height: 200px; background: #f3f4f6; display: flex; align-items: center; justify-content: center; font-size: 4rem; position: relative;">
                            <?php echo $pet['species'] === 'dog' ? '🐕' : ($pet['species'] === 'cat' ? '🐱' : ($pet['species'] === 'bird' ? '🐦' : ($pet['species'] === 'rabbit' ? '🐰' : '🐾'))); ?>
                            
                            <?php if ($pet['pending_applications'] > 0): ?>
                                <div style="position: absolute; top: 0.5rem; right: 0.5rem; background: #dc2626; color: white; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.75rem; font-weight: 500;">
                                    <?php echo $pet['pending_applications']; ?> pending
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                                <div>
                                    <h3 style="font-size: 1.25rem; font-weight: bold; margin-bottom: 0.25rem;">
                                        <?php echo htmlspecialchars($pet['name']); ?>
                                    </h3>
                                    <p style="color: #6b7280; font-size: 0.875rem;">
                                        <?php echo ucfirst($pet['species']); ?> • <?php echo $pet['age']; ?> years • <?php echo ucfirst($pet['gender']); ?>
                                    </p>
                                    <?php if ($pet['breed']): ?>
                                        <p style="color: #6b7280; font-size: 0.75rem;">
                                            <?php echo htmlspecialchars($pet['breed']); ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                                <span style="padding: 0.25rem 0.5rem; font-size: 0.75rem; border-radius: 9999px; font-weight: 500; 
                                             background: <?php echo $pet['status'] === 'available' ? '#d1fae5' : ($pet['status'] === 'adopted' ? '#dbeafe' : ($pet['status'] === 'medical_hold' ? '#fef3c7' : '#fee2e2')); ?>; 
                                             color: <?php echo $pet['status'] === 'available' ? '#065f46' : ($pet['status'] === 'adopted' ? '#1e40af' : ($pet['status'] === 'medical_hold' ? '#92400e' : '#991b1b')); ?>;">
                                    <?php echo ucfirst(str_replace('_', ' ', $pet['status'])); ?>
                                </span>
                            </div>
                            
                            <div style="margin-bottom: 1rem;">
                                <p style="color: #6b7280; font-size: 0.875rem; margin-bottom: 0.25rem;">
                                    💰 Adoption Fee: $<?php echo number_format($pet['adoption_fee'], 2); ?>
                                </p>
                                <p style="color: #9ca3af; font-size: 0.75rem;">
                                    Added <?php echo date('M j, Y', strtotime($pet['created_at'])); ?>
                                </p>
                                <?php if ($pet['application_count'] > 0): ?>
                                    <p style="color: #059669; font-size: 0.75rem; font-weight: 500;">
                                        📝 <?php echo $pet['application_count']; ?> application(s)
                                    </p>
                                <?php endif; ?>
                            </div>
                            
                            <?php if ($pet['description']): ?>
                                <p style="color: #6b7280; font-size: 0.875rem; margin-bottom: 1rem; line-height: 1.4;">
                                    <?php echo htmlspecialchars(substr($pet['description'], 0, 100)) . (strlen($pet['description']) > 100 ? '...' : ''); ?>
                                </p>
                            <?php endif; ?>
                            
                            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 1rem;">
                                <?php if ($pet['status'] !== 'available'): ?>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="pet_id" value="<?php echo $pet['id']; ?>">
                                        <input type="hidden" name="action" value="available">
                                        <button type="submit" style="padding: 0.25rem 0.5rem; font-size: 0.75rem; background: #059669; color: white; border: none; border-radius: 0.25rem; cursor: pointer;">
                                            Make Available
                                        </button>
                                    </form>
                                <?php endif; ?>
                                
                                <?php if ($pet['status'] !== 'medical_hold'): ?>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Place this pet on medical hold?')">
                                        <input type="hidden" name="pet_id" value="<?php echo $pet['id']; ?>">
                                        <input type="hidden" name="action" value="medical_hold">
                                        <button type="submit" style="padding: 0.25rem 0.5rem; font-size: 0.75rem; background: #f59e0b; color: white; border: none; border-radius: 0.25rem; cursor: pointer;">
                                            Medical Hold
                                        </button>
                                    </form>
                                <?php endif; ?>
                                
                                <a href="/shelter/editPet.php?id=<?php echo $pet['id']; ?>" 
                                   style="padding: 0.25rem 0.5rem; font-size: 0.75rem; background: #3b82f6; color: white; text-decoration: none; border-radius: 0.25rem;">
                                    Edit
                                </a>
                            </div>
                            
                            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                <?php if ($pet['pending_applications'] > 0): ?>
                                    <a href="/shelter/adoptionRequests.php?pet_id=<?php echo $pet['id']; ?>" 
                                       style="padding: 0.25rem 0.5rem; font-size: 0.75rem; background: #dc2626; color: white; text-decoration: none; border-radius: 0.25rem;">
                                        View Applications (<?php echo $pet['pending_applications']; ?>)
                                    </a>
                                <?php endif; ?>
                                
                                <a href="/shelter/vaccinationTracker.php?pet_id=<?php echo $pet['id']; ?>" 
                                   style="padding: 0.25rem 0.5rem; font-size: 0.75rem; background: #10b981; color: white; text-decoration: none; border-radius: 0.25rem;">
                                    Health Records
                                </a>
                                
                                <?php if ($pet['status'] !== 'adopted'): ?>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Delete this pet record? This action cannot be undone.')">
                                        <input type="hidden" name="pet_id" value="<?php echo $pet['id']; ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <button type="submit" style="padding: 0.25rem 0.5rem; font-size: 0.75rem; background: #6b7280; color: white; border: none; border-radius: 0.25rem; cursor: pointer;">
                                            Delete
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; color: #6b7280;">
                    <div style="font-size: 4rem; margin-bottom: 1rem; opacity: 0.5;">🐾</div>
                    <p style="margin-bottom: 1rem;">No pets found matching your criteria.</p>
                    <a href="/shelter/addPet.php" class="btn">Add Your First Pet</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include '../common/footer.php'; ?>