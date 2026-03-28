<?php
include "includes/db.php";
include "includes/header.php";

$success = "";
if (isset($_POST['send_message'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);
    
    if ($stmt->execute()) {
        $success = "success";
    }
}
?>

<section class="section">
    <div class="container">
        <h2>Get in Touch</h2>
        <p style="text-align: center; color: var(--gray); margin-bottom: 2rem;">
            Have questions about our felt products? We'd love to hear from you!
        </p>
        
        <div class="contact-container">
            <div class="contact-info">
                <div class="info-card">
                    <div class="info-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h3>Visit Our Studio</h3>
                    <p>Kathmandu, Nepal</p>
                    <p>Handmade Felt Crafts Studio</p>
                </div>
                
                <div class="info-card">
                    <div class="info-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <h3>Call Us</h3>
                    <p>+977 9800000000</p>
                    <p>Mon-Fri, 9AM-6PM</p>
                </div>
                
                <div class="info-card">
                    <div class="info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h3>Email Us</h3>
                    <p>info@feltstore.com</p>
                    <p>We reply within 24 hours</p>
                </div>
            </div>
            
            <div class="contact-form-container">
                <?php if ($success === "success"): ?>
                    <div class="alert alert-success" style="animation: slideDown 0.3s ease;">
                        <i class="fas fa-check-circle"></i>
                        <div>
                            <strong>Message Sent!</strong> Thank you for contacting us. We'll get back to you soon.
                        </div>
                    </div>
                <?php endif; ?>
                
                <div class="form-card">
                    <h3>Send us a Message</h3>
                    <form method="POST" class="contact-form">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <div class="input-with-icon">
                                <i class="fas fa-user"></i>
                                <input type="text" id="name" name="name" 
                                       placeholder="Enter your full name" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <div class="input-with-icon">
                                <i class="fas fa-envelope"></i>
                                <input type="email" id="email" name="email" 
                                       placeholder="Enter your email address" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Your Message *</label>
                            <div class="textarea-with-icon">
                                <i class="fas fa-comment-alt"></i>
                                <textarea id="message" name="message" 
                                          placeholder="Tell us about your inquiry, custom order, or feedback..." 
                                          rows="6" required></textarea>
                            </div>
                        </div>
                        
                        <button type="submit" name="send_message" class="btn submit-btn">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="faq-section" style="margin-top: 4rem;">
            <h3 style="text-align: center; margin-bottom: 2rem;">Frequently Asked Questions</h3>
            <div class="faq-grid">
                <div class="faq-item">
                    <h4><i class="fas fa-question-circle"></i> Are your products handmade?</h4>
                    <p>Yes! Every felt product in our store is handmade with care and attention to detail by skilled artisans.</p>
                </div>
                
                <div class="faq-item">
                    <h4><i class="fas fa-question-circle"></i> What payment methods do you accept?</h4>
                    <p>We accept Cash on Delivery, eSewa, and Khalti for online payments.</p>
                </div>
                
                <div class="faq-item">
                    <h4><i class="fas fa-question-circle"></i> Do you offer custom orders?</h4>
                    <p>Absolutely! We love creating custom felt products. Contact us with your ideas and requirements.</p>
                </div>
                
                <div class="faq-item">
                    <h4><i class="fas fa-question-circle"></i> What is your shipping policy?</h4>
                    <p>We offer free shipping within Kathmandu valley. For other locations, shipping costs vary.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.contact-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3rem;
    margin-bottom: 3rem;
}

.contact-info {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.info-card {
    background: white;
    border-radius: var(--radius);
    padding: 1.5rem;
    box-shadow: var(--shadow-sm);
    transition: var(--transition);
    border-left: 4px solid var(--primary);
}

.info-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow);
}

.info-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1rem;
    color: white;
    font-size: 1.2rem;
}

.info-card h3 {
    font-size: 1.2rem;
    margin-bottom: 0.5rem;
    color: var(--dark);
}

.info-card p {
    color: var(--gray);
    margin: 0.3rem 0;
    font-size: 0.95rem;
}

.contact-form-container {
    background: white;
    border-radius: var(--radius);
    padding: 2rem;
    box-shadow: var(--shadow);
}

.form-card h3 {
    font-size: 1.5rem;
    margin-bottom: 1.5rem;
    color: var(--dark);
    text-align: center;
}

.contact-form .form-group {
    margin-bottom: 1.5rem;
}

.contact-form label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: var(--dark);
    font-size: 0.95rem;
}

.input-with-icon {
    position: relative;
}

.input-with-icon i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--gray);
}

.input-with-icon input {
    width: 100%;
    padding: 12px 15px 12px 45px;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.input-with-icon input:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(138, 79, 255, 0.1);
}

.textarea-with-icon {
    position: relative;
}

.textarea-with-icon i {
    position: absolute;
    left: 15px;
    top: 20px;
    color: var(--gray);
}

.textarea-with-icon textarea {
    width: 100%;
    padding: 12px 15px 12px 45px;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.3s ease;
    font-family: inherit;
}

.textarea-with-icon textarea:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(138, 79, 255, 0.1);
}

.submit-btn {
    width: 100%;
    padding: 1rem;
    font-size: 1.1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-top: 1rem;
}

.faq-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
}

.faq-item {
    background: white;
    border-radius: var(--radius);
    padding: 1.5rem;
    box-shadow: var(--shadow-sm);
    transition: var(--transition);
}

.faq-item:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow);
}

.faq-item h4 {
    font-size: 1.1rem;
    margin-bottom: 0.8rem;
    color: var(--dark);
    display: flex;
    align-items: center;
    gap: 10px;
}

.faq-item h4 i {
    color: var(--primary);
}

.faq-item p {
    color: var(--gray);
    line-height: 1.6;
    font-size: 0.95rem;
}

.alert {
    padding: 1rem 1.5rem;
    border-radius: 8px;
    margin-bottom: 2rem;
    display: flex;
    align-items: center;
    gap: 12px;
    animation: slideDown 0.3s ease;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.alert-success {
    background: #c6f6d5;
    color: #22543d;
    border: 1px solid #9ae6b4;
}

.alert-success i {
    color: #38a169;
}

@media (max-width: 768px) {
    .contact-container {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .contact-info {
        order: 2;
    }
    
    .contact-form-container {
        order: 1;
    }
    
    .faq-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
// Form validation and focus effects
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.contact-form');
    const inputs = form.querySelectorAll('input, textarea');
    
    inputs.forEach(input => {
        // Focus effect
        input.addEventListener('focus', function() {
            this.style.borderColor = 'var(--primary)';
            this.style.boxShadow = '0 0 0 3px rgba(138, 79, 255, 0.1)';
            
            // Animate the icon
            const icon = this.parentElement.querySelector('i');
            if (icon) {
                icon.style.color = 'var(--primary)';
                icon.style.transform = 'translateY(-50%) scale(1.1)';
            }
        });
        
        // Blur effect
        input.addEventListener('blur', function() {
            this.style.borderColor = '#e2e8f0';
            this.style.boxShadow = 'none';
            
            // Reset icon
            const icon = this.parentElement.querySelector('i');
            if (icon) {
                icon.style.color = 'var(--gray)';
                icon.style.transform = 'translateY(-50%) scale(1)';
            }
        });
        
        // Input validation
        input.addEventListener('input', function() {
            if (this.checkValidity()) {
                this.style.borderColor = '#9ae6b4';
            } else if (this.value.trim() === '') {
                this.style.borderColor = '#e2e8f0';
            } else {
                this.style.borderColor = '#fc8181';
            }
        });
    });
    
    // Form submission animation
    form.addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('.submit-btn');
        const originalText = submitBtn.innerHTML;
        
        // Check form validity
        if (!this.checkValidity()) {
            e.preventDefault();
            
            // Show validation errors
            inputs.forEach(input => {
                if (!input.checkValidity() && input.value.trim() === '') {
                    input.style.borderColor = '#fc8181';
                    input.style.animation = 'shake 0.3s ease';
                    
                    setTimeout(() => {
                        input.style.animation = '';
                    }, 300);
                }
            });
            
            return;
        }
        
        // Loading animation
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
        submitBtn.disabled = true;
        
        // Reset after 5 seconds (in case of error)
        setTimeout(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }, 5000);
    });
    
    // Shake animation for invalid fields
    const style = document.createElement('style');
    style.textContent = `
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
    `;
    document.head.appendChild(style);
});

// Auto-resize textarea
const textarea = document.getElementById('message');
textarea.addEventListener('input', function() {
    this.style.height = 'auto';
    this.style.height = (this.scrollHeight) + 'px';
});

// Clear form on success message
<?php if ($success === "success"): ?>
setTimeout(() => {
    document.querySelector('.contact-form').reset();
    
    // Reset textarea height
    const textarea = document.getElementById('message');
    textarea.style.height = 'auto';
}, 100);
<?php endif; ?>
</script>

<?php include "includes/footer.php"; ?>