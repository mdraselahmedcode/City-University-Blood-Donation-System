<?php
session_start();
include __DIR__ . '/config/config.php';
require_once BASE_PATH . '/includes/header.php';
?>

<head>
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/contact.css' ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* Contact Page Styles - City University Blood Donation System */
        :root {
            --primary: #c0392b;
            --primary-dark: #922b21;
            --primary-light: #f1948a;
            --secondary: #2c3e50;
            --light: #f8f9fa;
            --white: #ffffff;
            --text: #2c3e50;
        }

        .contact-page {
            font-family: 'Poppins', sans-serif;
            color: var(--text);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Hero Section - City University Branded */
        .contact-hero {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            color: var(--white);
            padding: 100px 5% 80px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .contact-hero::before {
            content: '🏛️';
            position: absolute;
            top: -80px;
            right: -80px;
            font-size: 300px;
            opacity: 0.05;
        }

        .contact-hero::after {
            content: '📬';
            position: absolute;
            bottom: -50px;
            left: -50px;
            font-size: 200px;
            opacity: 0.05;
        }

        .contact-hero .hero-badge {
            display: inline-block;
            background: rgba(255,255,255,0.1);
            padding: 8px 25px;
            border-radius: 50px;
            font-size: 0.9rem;
            margin-bottom: 25px;
            border: 1px solid rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
        }

        .contact-hero .hero-badge i {
            color: #f1948a;
            margin-right: 8px;
        }

        .contact-hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .contact-hero h1 i {
            color: #f1948a;
        }

        .contact-hero .hero-subtitle {
            font-size: 1.3rem;
            opacity: 0.9;
            max-width: 700px;
            margin: 0 auto 10px;
            line-height: 1.6;
        }

        .contact-hero .hero-description {
            font-size: 1.1rem;
            opacity: 0.8;
            max-width: 650px;
            margin: 0 auto;
            line-height: 1.8;
        }

        /* Contact Content */
        .contact-content {
            padding: 80px 5%;
            background: var(--white);
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 60px;
            align-items: start;
        }

        /* Contact Form */
        .contact-form-container h2 {
            font-size: 2rem;
            color: var(--primary-dark);
            margin-bottom: 10px;
        }

        .contact-form-container .form-subtitle {
            color: var(--secondary);
            opacity: 0.7;
            margin-bottom: 30px;
            font-size: 1rem;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: var(--secondary);
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        .form-group label .required {
            color: var(--primary);
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            background: var(--light);
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(192, 57, 43, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .submit-btn {
            background: var(--primary);
            color: var(--white);
            padding: 14px 35px;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-family: 'Poppins', sans-serif;
        }

        .submit-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(192, 57, 43, 0.3);
        }

        .submit-btn i {
            font-size: 1rem;
        }

        /* Contact Info */
        .contact-info h2 {
            font-size: 2rem;
            color: var(--primary-dark);
            margin-bottom: 10px;
        }

        .contact-info .info-subtitle {
            color: var(--secondary);
            opacity: 0.7;
            margin-bottom: 30px;
            font-size: 1rem;
        }

        .info-card {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            padding: 20px;
            background: var(--light);
            border-radius: 12px;
            margin-bottom: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .info-icon {
            width: 50px;
            height: 50px;
            background: var(--primary-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: var(--primary);
            flex-shrink: 0;
        }

        .info-content h3 {
            font-size: 1.1rem;
            color: var(--secondary);
            margin-bottom: 5px;
        }

        .info-content a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .info-content a:hover {
            color: var(--primary-dark);
        }

        .info-content p {
            opacity: 0.7;
            font-size: 0.9rem;
            margin-top: 5px;
        }

        .social-links {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #e0e0e0;
        }

        .social-links h3 {
            font-size: 1.1rem;
            color: var(--secondary);
            margin-bottom: 15px;
        }

        .social-icons {
            display: flex;
            gap: 15px;
        }

        .social-icons a {
            width: 45px;
            height: 45px;
            background: var(--light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--secondary);
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 1.1rem;
        }

        .social-icons a:hover {
            background: var(--primary);
            color: var(--white);
            transform: translateY(-3px);
        }

        /* Map Section */
        .map-section {
            padding: 0;
            margin: 0;
        }

        .map-section iframe {
            display: block;
            width: 100%;
            height: 450px;
        }

        /* University Footer Banner */
        .university-footer-banner {
            background: var(--secondary);
            color: var(--white);
            padding: 30px 5%;
            text-align: center;
            border-top: 4px solid var(--primary);
        }

        .university-footer-banner h4 {
            font-size: 1.2rem;
            margin-bottom: 10px;
        }

        .university-footer-banner h4 i {
            color: #f1948a;
        }

        .university-footer-banner p {
            opacity: 0.7;
            font-size: 0.95rem;
        }

        /* Success/Error Messages */
        .form-message {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: none;
        }

        .form-message.success {
            display: block;
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .form-message.error {
            display: block;
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .contact-grid {
                grid-template-columns: 1fr;
                gap: 50px;
            }

            .contact-hero h1 {
                font-size: 2.8rem;
            }
        }

        @media (max-width: 768px) {
            .contact-hero h1 {
                font-size: 2.2rem;
            }

            .contact-hero .hero-subtitle {
                font-size: 1.1rem;
            }

            .info-card {
                padding: 15px;
            }

            .map-section iframe {
                height: 300px;
            }
        }

        @media (max-width: 576px) {
            .contact-hero h1 {
                font-size: 1.8rem;
            }

            .submit-btn {
                width: 100%;
                justify-content: center;
            }

            .social-icons {
                justify-content: center;
            }
        }
    </style>
</head>

<main class="contact-page">
    <!-- Hero Section - City University Branded -->
    <section class="contact-hero">
        <div class="container">
            <div class="hero-badge">
                <i class="fas fa-university"></i> City University Initiative
            </div>
            <h1><i class="fas fa-envelope"></i> Contact Us</h1>
            <p class="hero-subtitle">🏛️ City University Blood Donation System</p>
            <p class="hero-description">
                Have questions or feedback about our blood donation system? 
                We'd love to hear from you. Reach out to us anytime.
            </p>
        </div>
    </section>

    <section class="contact-content">
        <div class="container">
            <div class="contact-grid">
                <!-- Contact Form -->
                <div class="contact-form-container">
                    <h2>Send Us a Message</h2>
                    <p class="form-subtitle">
                        Fill out the form below and we'll get back to you as soon as possible.
                    </p>
                    
                    <div id="formMessage" class="form-message"></div>
                    
                    <form id="contactForm" action="<?= BASE_URL ?>/includes/send_contact_email.php" method="POST">
                        <div class="form-group">
                            <label for="name">Your Name <span class="required">*</span></label>
                            <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email Address <span class="required">*</span></label>
                            <input type="email" id="email" name="email" placeholder="Enter your email address" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="subject">Subject <span class="required">*</span></label>
                            <select id="subject" name="subject" required>
                                <option value="" disabled selected>Select a subject</option>
                                <option value="General Inquiry">General Inquiry</option>
                                <option value="Donation Question">Donation Question</option>
                                <option value="Partnership">Partnership</option>
                                <option value="Technical Support">Technical Support</option>
                                <option value="Feedback">Feedback</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Your Message <span class="required">*</span></label>
                            <textarea id="message" name="message" rows="6" placeholder="Write your message here..." required></textarea>
                        </div>
                        
                        <button type="submit" class="submit-btn">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>

                <!-- Contact Info -->
                <div class="contact-info">
                    <h2>Other Ways to Reach Us</h2>
                    <p class="info-subtitle">
                        Connect with the City University Blood Donation System team.
                    </p>
                    
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="info-content">
                            <h3>Email Us</h3>
                            <a href="mailto:mdraselahmed.code@gmail.com">mdraselahmed.code@gmail.com</a>
                            <p>Typically responds within 24 hours</p>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div class="info-content">
                            <h3>Call Us</h3>
                            <a href="tel:+01929951023">+01929951023</a>
                            <p>Monday-Friday, 9am-5pm</p>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="info-content">
                            <h3>Visit Us</h3>
                            <p>City University Campus<br>123 University Road, City</p>
                        </div>
                    </div>
                    
                    <div class="social-links">
                        <h3>Follow City University</h3>
                        <div class="social-icons">
                            <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map-section">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3651.793841925877!2d90.4066373153856!3d23.7509690845878!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b8b33cffc3fb%3A0x4a826f475fd312af!2sDhaka!5e0!3m2!1sen!2sbd!4v1620000000000!5m2!1sen!2sbd" 
                width="100%" 
                height="450" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy"
                title="City University Location Map">
        </iframe>
    </section>

    <!-- University Footer Banner -->
    <div class="university-footer-banner">
        <h4><i class="fas fa-university"></i> City University Blood Donation System</h4>
        <p>Building a healthier community, one donation at a time.</p>
    </div>
</main>

<?php
require_once BASE_PATH . '/includes/footer.php';
?>

<script>
    // Form validation and submission handling
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('contactForm');
        const messageDiv = document.getElementById('formMessage');

        form.addEventListener('submit', function(e) {
            // Basic validation
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const subject = document.getElementById('subject').value;
            const message = document.getElementById('message').value.trim();

            if (!name || !email || !subject || !message) {
                e.preventDefault();
                showMessage('Please fill in all required fields.', 'error');
                return;
            }

            // Email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                showMessage('Please enter a valid email address.', 'error');
                return;
            }

            // Show success message if validation passes
            // (The actual form submission will be handled by the action URL)
            showMessage('Your message has been sent successfully! We\'ll get back to you soon.', 'success');
        });

        function showMessage(text, type) {
            messageDiv.textContent = text;
            messageDiv.className = 'form-message ' + type;
            messageDiv.style.display = 'block';

            // Hide message after 5 seconds
            setTimeout(function() {
                messageDiv.style.display = 'none';
            }, 5000);
        }
    });
</script>