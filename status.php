<?php
$page_title = 'System Status';
require_once 'config.php';
require_once 'includes/header.php';
?>

<section class="page-section">
    <div class="container">
        <div class="page-header">
            <h1>System Status</h1>
            <p>Real-time status of AI Platform services</p>
        </div>

        <div class="status-content">
            <div class="status-overall">
                <div class="status-indicator online">
                    <i class="fas fa-check-circle"></i>
                    <span>All Systems Operational</span>
                </div>
            </div>

            <div class="status-services">
                <h2>Service Status</h2>
                <div class="service-list">
                    <div class="service-item">
                        <h3>Code Generation</h3>
                        <span class="status-badge operational">Operational</span>
                    </div>
                    <div class="service-item">
                        <h3>Image Generation</h3>
                        <span class="status-badge operational">Operational</span>
                    </div>
                    <div class="service-item">
                        <h3>API</h3>
                        <span class="status-badge operational">Operational</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
