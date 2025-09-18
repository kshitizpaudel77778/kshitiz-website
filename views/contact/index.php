<?php include 'views/layouts/header.php'; ?>

<main style="padding-top: 100px;">
    <section class="section">
        <div class="container" style="max-width: 800px;">
            <div class="text-center mb-4">
                <h1>Contact Me</h1>
                <p>Get in touch for web development projects or technical support</p>
            </div>
            
            <?php if (!empty($message)): ?>
                <div class="alert alert-<?php echo $messageType; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <div class="grid grid-2" style="gap: 3rem;">
                <!-- Contact Information -->
                <div>
                    <h2>Let's Work Together</h2>
                    <p>I'm always excited to work on new projects and help bring your ideas to life. Whether you need a new website, technical support, or have any questions, feel free to reach out!</p>
                    
                    <div style="margin: 2rem 0;">
                        <div style="display: flex; align-items: center; margin-bottom: 1rem;">
                            <span style="font-size: 1.5rem; margin-right: 1rem;">📧</span>
                            <div>
                                <strong>Email:</strong><br>
                                <a href="mailto:kshitiz.com.np@gmail.com">kshitiz.com.np@gmail.com</a>
                            </div>
                        </div>
                        
                        <div style="display: flex; align-items: center; margin-bottom: 1rem;">
                            <span style="font-size: 1.5rem; margin-right: 1rem;">📱</span>
                            <div>
                                <strong>Phone:</strong><br>
                                <a href="tel:+9779876543210">+977 98-76543210</a>
                            </div>
                        </div>
                        
                        <div style="display: flex; align-items: center; margin-bottom: 1rem;">
                            <span style="font-size: 1.5rem; margin-right: 1rem;">📍</span>
                            <div>
                                <strong>Location:</strong><br>
                                Kathmandu, Nepal
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <h3>Connect With Me</h3>
                        <div class="social-links" style="justify-content: flex-start;">
                            <a href="https://facebook.com/kshitizpaudel" target="_blank" title="Facebook">📘</a>
                            <a href="https://youtube.com/@kshitizpaudel" target="_blank" title="YouTube">📺</a>
                            <a href="https://linkedin.com/in/kshitizpaudel" target="_blank" title="LinkedIn">💼</a>
                            <a href="https://wa.me/9779876543210" target="_blank" title="WhatsApp">💬</a>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Form -->
                <div>
                    <form id="contact-form" method="POST" class="card">
                        <div class="form-group">
                            <label for="name" class="form-label">Full Name *</label>
                            <input type="text" id="name" name="name" class="form-input" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" id="email" name="email" class="form-input" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" id="subject" name="subject" class="form-input">
                        </div>
                        
                        <div class="form-group">
                            <label for="message" class="form-label">Message *</label>
                            <textarea id="message" name="message" class="form-input form-textarea" rows="6" required></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" style="width: 100%;">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'views/layouts/footer.php'; ?>