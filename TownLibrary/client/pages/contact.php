<?php
session_start();
// The header file should handle session start and DB connection if needed
include __DIR__ . '/partials/header.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - TownLibrary</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #1e3a8a;
            --accent-yellow: #fbbf24;
            --text-black: #1f2937;
            --light-blue: #3b82f6;
            --hover-yellow: #f59e0b;
            --bg-light: #f8fafc;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: var(--text-black);
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        }

        .hero-section {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
            padding: 80px 0 60px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="rgba(255,255,255,0.05)"><polygon points="0,0 1000,100 1000,0"/></svg>');
            background-size: cover;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .hero-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            max-width: 800px;
            margin: 0 auto;
        }

        .accent-bar {
            height: 4px;
            background: linear-gradient(90deg, var(--accent-yellow) 0%, var(--hover-yellow) 100%);
            width: 100px;
            margin: 2rem auto;
            border-radius: 2px;
        }

        .contact-section {
            padding: 80px 0;
        }

        .contact-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            border: none;
            overflow: hidden;
            transition: all 0.3s ease;
            position: relative;
        }

        .contact-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--accent-yellow) 0%, var(--hover-yellow) 100%);
        }

        .contact-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        }

        .card-body {
            padding: 3rem;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 2rem;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--accent-yellow);
            border-radius: 2px;
        }

        .form-control {
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #fafbfc;
        }

        .form-control:focus {
            border-color: var(--light-blue);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            background: white;
        }

        .form-label {
            font-weight: 600;
            color: var(--text-black);
            margin-bottom: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
            border: none;
            padding: 14px 30px;
            font-weight: 600;
            font-size: 1.1rem;
            border-radius: 50px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(30, 58, 138, 0.4);
        }

        .contact-info-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            border-radius: 15px;
            transition: all 0.3s ease;
        }

        .contact-info-item:hover {
            transform: translateX(5px);
            background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
        }

        .contact-info-icon {
            background: linear-gradient(135deg, var(--accent-yellow) 0%, var(--hover-yellow) 100%);
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1.5rem;
            flex-shrink: 0;
            box-shadow: 0 5px 15px rgba(251, 191, 36, 0.4);
        }

        .contact-info-icon i {
            font-size: 1.5rem;
            color: var(--primary-blue);
        }

        .contact-info-text strong {
            color: var(--primary-blue);
            font-weight: 700;
        }

        .contact-info-text a {
            color: var(--light-blue);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .contact-info-text a:hover {
            color: var(--accent-yellow);
            text-decoration: underline;
        }

        .hours-list {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .hours-item {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }

        .hours-item:last-child {
            border-bottom: none;
        }

        .hours-item:hover {
            background: linear-gradient(90deg, var(--accent-yellow), var(--hover-yellow));
            color: var(--primary-blue);
            font-weight: 600;
        }

        .map-section {
            padding: 60px 0;
            background: white;
        }

        .map-container {
            position: relative;
            overflow: hidden;
            padding-top: 45%;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            border: 5px solid var(--accent-yellow);
        }

        .map-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        .decorative-element {
            position: absolute;
            width: 100px;
            height: 100px;
            background: linear-gradient(45deg, var(--accent-yellow), var(--hover-yellow));
            border-radius: 50%;
            opacity: 0.1;
        }

        .decorative-element:nth-child(1) {
            top: 10%;
            right: 5%;
            animation: float 6s ease-in-out infinite;
        }

        .decorative-element:nth-child(2) {
            bottom: 15%;
            left: 8%;
            animation: float 6s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .card-body {
                padding: 2rem;
            }
            
            .contact-info-icon {
                width: 50px;
                height: 50px;
                margin-right: 1rem;
            }
            
            .contact-info-icon i {
                font-size: 1.2rem;
            }
        }

        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="decorative-element"></div>
        <div class="decorative-element"></div>
        <div class="container">
            <div class="hero-content text-center" data-aos="fade-up">
                <h1 class="hero-title">Get In Touch</h1>
                <div class="accent-bar"></div>
                <p class="hero-subtitle">We'd love to hear from you. Whether you have a question about books, events, or anything else, our team is ready to answer all your questions.</p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <div class="row g-5">
                <!-- Contact Form -->
                <div class="col-lg-7" data-aos="fade-right">
                    <div class="contact-card">
                        <div class="card-body">
                            <h3 class="section-title">Send Us a Message</h3>
                            <form action="/TownLibrary/server/controllers/contact_process.php" method="POST">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label">Full Name</label>
                                        <input type="text" class="form-control" id="name" name="name" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email Address</label>
                                        <input type="email" class="form-control" id="email" name="email" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="subject" class="form-label">Subject</label>
                                    <input type="text" class="form-control" id="subject" name="subject" required>
                                </div>
                                <div class="mb-4">
                                    <label for="message" class="form-label">Message</label>
                                    <textarea class="form-control" id="message" name="message" rows="6" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-send me-2"></i>Send Message
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-5" data-aos="fade-left">
                    <div class="contact-card">
                        <div class="card-body">
                            <h3 class="section-title">Contact Information</h3>
                            
                            <div class="contact-info-item">
                                <div class="contact-info-icon">
                                    <i class="bi bi-geo-alt-fill"></i>
                                </div>
                                <div class="contact-info-text">
                                    <strong>Address</strong><br>
                                    123 Library Lane<br>
                                    Reading Town, BK 45678
                                </div>
                            </div>

                            <div class="contact-info-item">
                                <div class="contact-info-icon">
                                    <i class="bi bi-telephone-fill"></i>
                                </div>
                                <div class="contact-info-text">
                                    <strong>Phone</strong><br>
                                    <a href="tel:+1234567890">(123) 456-7890</a>
                                </div>
                            </div>

                            <div class="contact-info-item">
                                <div class="contact-info-icon">
                                    <i class="bi bi-envelope-fill"></i>
                                </div>
                                <div class="contact-info-text">
                                    <strong>Email</strong><br>
                                    <a href="mailto:contact@townlibrary.com">contact@townlibrary.com</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Opening Hours -->
                    <div class="contact-card mt-4">
                        <div class="card-body">
                            <h3 class="section-title">Opening Hours</h3>
                            <div class="hours-list">
                                <div class="hours-item">
                                    <span>Monday - Thursday</span>
                                    <strong>9 AM - 8 PM</strong>
                                </div>
                                <div class="hours-item">
                                    <span>Friday</span>
                                    <strong>10 AM - 6 PM</strong>
                                </div>
                                <div class="hours-item">
                                    <span>Saturday</span>
                                    <strong>10 AM - 5 PM</strong>
                                </div>
                                <div class="hours-item">
                                    <span>Sunday</span>
                                    <strong>Closed</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map-section">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h3 class="section-title" style="text-align: center;">Our Location</h3>
                <p class="lead text-muted">Visit us at our convenient downtown location</p>
            </div>
            
            <div class="map-container" data-aos="zoom-in">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.610234731442!2d-73.98825078459375!3d40.74844097932785!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c259a9b3117469%3A0xd134e199a405a163!2sNew%20York%20Public%20Library!5e0!3m2!1sen!2sus!4v1678886400000!5m2!1sen!2sus" 
                    allowfullscreen="" 
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </section>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    
    <script>
        // Initialize AOS animations
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Form validation and enhancement
        document.querySelector('form').addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Sending...';
            submitBtn.disabled = true;
            
            // Re-enable button after 3 seconds (for demo purposes)
            setTimeout(() => {
                submitBtn.innerHTML = '<i class="bi bi-send me-2"></i>Send Message';
                submitBtn.disabled = false;
            }, 3000);
        });

        // Add smooth scrolling for any anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add focus effects to form inputs
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });
    </script>
</body>
</html>