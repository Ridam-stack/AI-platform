<?php
$page_title = 'API Documentation';
require_once 'config.php';
require_once 'includes/header.php';
?>

<section class="page-section">
    <div class="container">
        <div class="page-header">
            <h1>API Documentation</h1>
            <p>Integrate AI Platform into your applications</p>
        </div>

        <div class="api-content">
            <h2>Getting Started</h2>
            <p>Our REST API allows you to integrate AI generation capabilities into your own applications.</p>

            <h2>Authentication</h2>
            <p>All API requests require authentication using your API key. Include your API key in the Authorization header:</p>
            <pre><code>Authorization: Bearer YOUR_API_KEY</code></pre>

            <h2>Endpoints</h2>
            <div class="endpoint-list">
                <div class="endpoint">
                    <h3>Generate Code</h3>
                    <code>POST /api/v1/generate/code</code>
                </div>
                <div class="endpoint">
                    <h3>Generate Image</h3>
                    <code>POST /api/v1/generate/image</code>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
