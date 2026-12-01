    <!-- Global Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="row">
                <!-- Column 1: Company Logo & Branding -->
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <div class="d-flex align-items-center mb-3">
                        <img src="assets/img/logo.png" alt="ArcusCAD Logo" class="footer-logo" style="height: 48px; width: auto; margin-right: 10px; margin-bottom: 0;">
                        <span class="brand-text fw-bold text-white" style="font-family: 'Outfit', sans-serif; font-size: 24px; letter-spacing: 0.5px;">Arcus<span style="color: var(--accent-orange);">CAD</span></span>
                    </div>
                    <p class="small text-muted mt-3">
                        Professional, high-precision CAD drafting support, GIS data mapping, ALTA surveys, and geospatial solutions tailored to US land surveyors.
                    </p>
                    <div class="footer-social-icons">
                        <a href="https://www.linkedin.com/company/arcuscad" class="footer-social-icon" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                        <a href="https://facebook.com/arcuscad" class="footer-social-icon" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://instagram.com/arcuscad" class="footer-social-icon" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="mailto:info@arcuscad.com" class="footer-social-icon" target="_blank" aria-label="Email ArcusCAD"><i class="fas fa-envelope"></i></a>
                    </div>
                </div>
                
                <!-- Column 2: Drafting Services -->
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <h4>Drafting Services</h4>
                    <ul class="footer-links">
                        <li><a href="services.php#land-surveying">Land Survey Drafting</a></li>
                        <li><a href="service-site.php">Land Development</a></li>
                        <li><a href="service-piping.php">Piping Network Design</a></li>
                        <li><a href="service-architectural.php">Architectural Drafting</a></li>
                        <li><a href="service-mechanical.php">Mechanical Object Design</a></li>
                    </ul>
                </div>
                
                <!-- Column 3: Quick Links -->
                <div class="col-lg-2 col-md-6 mb-4 mb-md-0">
                    <h4>Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="team.php">Meet Our Team</a></li>
                        <li><a href="projects.php">Projects Gallery</a></li>
                        <li><a href="blog.php">Industry Blog</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                    </ul>
                </div>
                
                <!-- Column 4: Contact & Newsletter -->
                <div class="col-lg-4 col-md-6">
                    <h4>Get In Touch</h4>
                    <div class="footer-contact-info">
                        <i class="fas fa-map-marker-alt"></i> Mumbai, Maharashtra, India - 400001
                    </div>
                    <div class="footer-contact-info">
                        <i class="fas fa-phone-alt"></i> +91 8766504113
                    </div>
                    <div class="footer-contact-info">
                        <i class="fas fa-envelope"></i> info@arcuscad.com
                    </div>
                    <div class="footer-contact-info">
                        <i class="fas fa-envelope"></i> services@arcuscad.com
                    </div>
                    
                    <!-- Newsletter Signup -->
                    <div class="mt-4">
                        <h5 class="text-white font-weight-bold" style="font-size: 14px;">Subscribe to Newsletter</h5>
                        <form action="contact-submit.php" method="POST" class="d-flex mt-2">
                            <input type="hidden" name="action" value="newsletter">
                            <input type="email" name="newsletter_email" class="form-control rounded-start bg-dark border-secondary text-white text-small" placeholder="Your Email" required style="font-size: 13px;">
                            <button type="submit" class="btn btn-primary text-white rounded-end py-1 px-3" style="font-size: 13px;"><i class="fas fa-paper-plane"></i></button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Bottom Copyright Section -->
            <div class="footer-bottom">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center flex-wrap">
                    <div class="py-1">
                        <p class="mb-0">&copy; <?php echo date('Y'); ?> ArcusCAD. All rights reserved. Designed to US Surveying Standards by <a href="https://invensoftsolutions.com/" target="_blank" style="color: var(--accent-orange); text-decoration: underline;">Invensoft Solutions</a>.</p>
                    </div>
                    <div class="footer-bottom-links py-1 text-center text-md-end mt-2 mt-md-0">
                        <a href="privacy.php">Privacy Policy</a>
                        <a href="terms.php">Terms &amp; Conditions</a>
                        <a href="sitemap.xml" class="ms-3">Sitemap</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating Email Widget -->
    <div class="whatsapp-widget">
        <a href="mailto:info@arcuscad.com" class="email-btn" aria-label="Email ArcusCAD">
            <i class="fas fa-envelope"></i>
        </a>
    </div>

    <!-- Interactive Chatbot Assistant Widget -->
    <div class="chatbot-widget">
        <button class="chatbot-toggle" id="chat-toggle" aria-label="Open support chat">
            <i class="fas fa-crosshairs"></i>
        </button>
        <div class="chatbot-panel" id="chat-panel">
            <div class="chatbot-header">
                <div>
                    <h5 class="chatbot-header-title">ArcusCAD Asssitant</h5>
                    <div class="chatbot-header-status">Online</div>
                </div>
                <button class="chatbot-close" id="chat-close"><i class="fas fa-times"></i></button>
            </div>
            <div class="chatbot-messages" id="chat-messages">
                <div class="chat-message bot">
                    Hello! I'm your ArcusCAD assistant. How can I help you stream-line your land surveying drafting workflow today?
                </div>
            </div>
            <div class="chatbot-quick-replies">
                <button class="quick-reply-btn">Drafting Services</button>
                <button class="quick-reply-btn">Turnaround Times</button>
                <button class="quick-reply-btn">Free Trial</button>
                <button class="quick-reply-btn">Get Pricing</button>
            </div>
            <div class="chatbot-input-area">
                <input type="text" class="chatbot-input" id="chat-input" placeholder="Type a message...">
                <button class="chatbot-send" id="chat-send"><i class="fas fa-paper-plane"></i></button>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
