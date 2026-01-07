<?php
$page_title = 'Contact Us';
require_once 'config.php';
require_once 'includes/header.php';
?>

<section class="page-section">
    <div class="container">
        <div class="page-header">
            <h1>Contact Us</h1>
            <p>Get in touch with our team</p>
        </div>

        <div class="contact-content">
            <div class="contact-info">
                <div class="contact-card">
                    <h3><i class="fas fa-envelope"></i> Email</h3>
                    <p>support@aiplatform.com</p>
                </div>
                <div class="contact-card">
                    <h3><i class="fas fa-clock"></i> Support Hours</h3>
                    <p>Monday - Friday: 9AM - 6PM EST<br>Weekend: 10AM - 4PM EST</p>
                </div>
            </div>

            <div class="contact-form">
                <h2>Send us a Message</h2>
                <form>
                    <div class="form-group">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Subject</label>
                        <input type="text" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" rows="6" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
