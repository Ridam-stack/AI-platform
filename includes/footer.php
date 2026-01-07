<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <div class="footer-brand">
                    <i class="fas fa-robot"></i>
                    <span>AI Platform</span>
                </div>
                <p>Generate Code, Images & Ideas with One AI Platform. Unlock your creative potential with our comprehensive AI suite.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-github"></i></a>
                </div>
            </div>
            
            <div class="footer-section">
                <h4>Product</h4>
                <ul>
                    <li><a href="features.php">Features</a></li>
                    <li><a href="pricing.php">Pricing</a></li>
                    <li><a href="api.php">API</a></li>
                    <li><a href="integrations.php">Integrations</a></li>
                    <li><a href="changelog.php">Changelog</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Company</h4>
                <ul>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="careers.php">Careers</a></li>
                    <li><a href="blog.php">Blog</a></li>
                    <li><a href="press.php">Press</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Resources</h4>
                <ul>
                    <li><a href="documentation.php">Documentation</a></li>
                    <li><a href="tutorials.php">Tutorials</a></li>
                    <li><a href="help.php">Help Center</a></li>
                    <li><a href="community.php">Community</a></li>
                    <li><a href="status.php">Status</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Legal</h4>
                <ul>
                    <li><a href="privacy.php">Privacy Policy</a></li>
                    <li><a href="terms.php">Terms of Service</a></li>
                    <li><a href="cookies.php">Cookie Policy</a></li>
                    <li><a href="gdpr.php">GDPR</a></li>
                    <li><a href="security.php">Security</a></li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="footer-bottom-content">
                <p>&copy; <?php echo date('Y'); ?> AI Platform. All rights reserved.</p>
                <div class="footer-bottom-links">
                    <a href="privacy.php">Privacy</a>
                    <a href="terms.php">Terms</a>
                    <a href="cookies.php">Cookies</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Back to Top Button -->
<button class="back-to-top" id="backToTop">
    <i class="fas fa-arrow-up"></i>
</button>

<!-- JavaScript -->
<script src="assets/js/main.js"></script>
<script src="assets/js/animations.js"></script>
<script src="assets/js/notifications.js"></script>

<?php if (basename($_SERVER['PHP_SELF']) === 'dashboard.php'): ?>
<script src="assets/js/dashboard.js"></script>
<?php endif; ?>

<?php if (in_array(basename($_SERVER['PHP_SELF']), ['code-generator.php', 'image-generator.php', 'text-generator.php', 'blueprint-generator.php', 'prompt-generator.php'])): ?>
<script src="assets/js/generators.js"></script>
<?php endif; ?>

<?php if (basename($_SERVER['PHP_SELF']) === 'admin/index.php'): ?>
<script src="assets/js/admin.js"></script>
<?php endif; ?>

</body>
</html>
