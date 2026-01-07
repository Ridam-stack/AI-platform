<?php
$page_title = 'Security';
require_once 'config.php';
require_once 'includes/header.php';
?>

<section class="page-section">
    <div class="container">
        <div class="page-header">
            <h1>Security</h1>
            <p>How we protect your data and privacy</p>
        </div>

        <div class="security-content">
            <h2>Data Encryption</h2>
            <p>All data transmitted to and from our servers is encrypted using industry-standard SSL/TLS protocols.</p>

            <h2>Secure Authentication</h2>
            <p>We use secure password hashing and JWT tokens to protect your account access.</p>

            <h2>Regular Security Audits</h2>
            <p>Our systems undergo regular security audits to identify and address potential vulnerabilities.</p>

            <h2>Responsible Disclosure</h2>
            <p>If you discover a security vulnerability, please report it to security@aiplatform.com</p>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
