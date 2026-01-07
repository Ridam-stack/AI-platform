<?php
$page_title = 'Usage History';
require_once 'config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    $_SESSION['redirect'] = $_SERVER['REQUEST_URI'];
    header('Location: login.php');
    exit();
}

$user = getCurrentUser();

// Get user's generation history
$history_sql = "SELECT g.*, DATE_FORMAT(g.created_at, '%M %d, %Y %h:%i %p') as formatted_date 
                FROM generations g 
                WHERE g.user_id = " . $user['id'] . " 
                ORDER BY g.created_at DESC 
                LIMIT 50";
$history_result = $conn->query($history_sql);
?>

<?php require_once 'includes/header.php'; ?>

<section class="usage-section">
    <div class="container">
        <div class="usage-header">
            <h1>Usage History</h1>
            <p>Track your AI generation activity and credit usage</p>
        </div>

        <div class="usage-stats">
            <div class="stat-card">
                <h3>Total Generations</h3>
                <p><?php echo $history_result->num_rows; ?></p>
            </div>
            <div class="stat-card">
                <h3>Credits Used</h3>
                <p><?php 
                    $total_credits = 0;
                    $history_result->data_seek(0);
                    while ($row = $history_result->fetch_assoc()) {
                        $total_credits += $row['credits_used'];
                    }
                    echo $total_credits;
                ?></p>
            </div>
        </div>

        <div class="usage-table">
            <h2>Generation History</h2>
            <?php if ($history_result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Prompt</th>
                            <th>Credits Used</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $history_result->data_seek(0);
                        while ($generation = $history_result->fetch_assoc()): 
                        ?>
                        <tr>
                            <td><?php echo $generation['formatted_date']; ?></td>
                            <td>
                                <span class="type-badge <?php echo $generation['type']; ?>">
                                    <?php echo ucfirst($generation['type']); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars(substr($generation['prompt'], 0, 100)) . '...'; ?></td>
                            <td><?php echo $generation['credits_used']; ?></td>
                            <td>
                                <button class="btn btn-small btn-outline">View</button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="no-usage">No usage history available</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
