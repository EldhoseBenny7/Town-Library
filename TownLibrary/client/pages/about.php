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
    <title>About Us - TownLibrary</title>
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
            position: relative;
            background: linear-gradient(rgba(30, 58, 138, 0.8), rgba(59, 130, 246, 0.8)), 
                        url('https://images.unsplash.com/photo-1521587760476-6c12a4b040da?q=80&w=2070') no-repeat center center;
            background-size: cover;
            background-attachment: fixed;
            color: white;
            padding: 120px 0 80px;
            text-align: center;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="rgba(251,191,36,0.1)"><polygon points="0,0 1000,100 1000,0"/></svg>');
            background-size: cover;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.4);
        }

        .hero-subtitle {
            font-size: 1.4rem;
            opacity: 0.95;
            max-width: 700px;
            margin: 0 auto;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
        }

        .accent-bar {
            height: 4px;
            background: linear-gradient(90deg, var(--accent-yellow) 0%, var(--hover-yellow) 100%);
            width: 120px;
            margin: 2rem auto;
            border-radius: 2px;
        }

        .content-section {
            padding: 80px 0;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 3rem;
            position: relative;
            text-align: center;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, var(--accent-yellow) 0%, var(--hover-yellow) 100%);
            border-radius: 2px;
        }

        .mission-card {
            background: white;
            border-radius: 25px;
            padding: 3rem;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            border: 3px solid transparent;
            background-clip: padding-box;
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
        }

        .mission-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, var(--accent-yellow) 0%, var(--hover-yellow) 100%);
        }

        .mission-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        }

        .mission-text {
            font-size: 1.2rem;
            line-height: 1.8;
            color: var(--text-black);
        }

        .mission-image {
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
            transition: all 0.4s ease;
            border: 4px solid var(--accent-yellow);
        }

        .mission-image:hover {
            transform: scale(1.05);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }

        .team-section {
            background: white;
            padding: 80px 0;
        }

        .team-member {
            margin-bottom: 2rem;
        }

        .team-card {
            background: linear-gradient(135deg, #f8fafc 0%, white 100%);
            border: none;
            border-radius: 25px;
            overflow: hidden;
            transition: all 0.4s ease;
            height: 100%;
            position: relative;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .team-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--primary-blue) 0%, var(--light-blue) 100%);
        }

        .team-card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
        }

        .team-card-body {
            padding: 3rem 2rem;
            text-align: center;
        }

        .team-icon {
            background: linear-gradient(135deg, var(--accent-yellow) 0%, var(--hover-yellow) 100%);
            width: 100px;
            height: 100px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem auto;
            box-shadow: 0 10px 25px rgba(251, 191, 36, 0.4);
            transition: all 0.3s ease;
        }

        .team-card:hover .team-icon {
            transform: rotateY(180deg);
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
        }

        .team-icon i {
            font-size: 2.5rem;
            color: var(--primary-blue);
            transition: all 0.3s ease;
        }

        .team-card:hover .team-icon i {
            color: white;
        }

        .team-name {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 0.5rem;
        }

        .team-role {
            color: var(--accent-yellow);
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }

        .team-description {
            color: var(--text-black);
            line-height: 1.6;
        }

        .visit-section {
            padding: 80px 0;
            background: linear-gradient(135deg, var(--bg-light) 0%, #e2e8f0 100%);
        }

        .map-card {
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            border: 4px solid var(--accent-yellow);
        }

        .map-container {
            position: relative;
            overflow: hidden;
            padding-top: 56.25%;
        }

        .map-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        .hours-card {
            background: white;
            border-radius: 25px;
            padding: 2.5rem;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            height: 100%;
            position: relative;
        }

        .hours-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--primary-blue) 0%, var(--light-blue) 100%);
            border-radius: 25px 25px 0 0;
        }

        .hours-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 2rem;
            text-align: center;
        }

        .hours-list {
            background: transparent;
            border-radius: 0;
        }

        .hours-item {
            padding: 1rem 0;
            border-bottom: 2px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
            border-left: none;
            border-right: none;
            border-top: none;
            background: transparent;
        }

        .hours-item:last-child {
            border-bottom: none;
        }

        .hours-item:hover {
            background: linear-gradient(90deg, var(--accent-yellow), var(--hover-yellow));
            color: var(--primary-blue);
            font-weight: 600;
            padding-left: 1rem;
            border-radius: 10px;
            border-bottom: 2px solid transparent;
        }

        .decorative-element {
            position: absolute;
            border-radius: 50%;
            opacity: 0.1;
        }

        .decorative-1 {
            width: 150px;
            height: 150px;
            background: linear-gradient(45deg, var(--accent-yellow), var(--hover-yellow));
            top: 10%;
            right: 5%;
            animation: float 8s ease-in-out infinite;
        }

        .decorative-2 {
            width: 100px;
            height: 100px;
            background: linear-gradient(45deg, var(--primary-blue), var(--light-blue));
            bottom: 15%;
            left: 8%;
            animation: float 6s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-30px) rotate(10deg); }
        }

        .stats-section {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
            padding: 60px 0;
            color: white;
            margin: 60px 0;
            position: relative;
            overflow: hidden;
        }

        .stat-item {
            text-align: center;
            margin-bottom: 2rem;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            color: var(--accent-yellow);
        }

        .stat-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.8rem;
            }
            
            .mission-card {
                padding: 2rem;
            }
            
            .team-card-body {
                padding: 2rem 1.5rem;
            }
            
            .hours-card {
                padding: 2rem;
                margin-top: 2rem;
            }
        }

        /* Smooth scroll behavior */
        html {
            scroll-behavior: smooth;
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
        <div class="decorative-element decorative-1"></div>
        <div class="decorative-element decorative-2"></div>
        <div class="container">
            <div class="hero-content" data-aos="fade-up">
                <h1 class="hero-title">About TownLibrary</h1>
                <div class="accent-bar"></div>
                <p class="hero-subtitle">Your Community Hub for Knowledge, Discovery, and Connection.</p>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="content-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="mission-card">
                        <h2 class="section-title" style="text-align: left; margin-bottom: 2rem;">Our Mission</h2>
                        <p class="mission-text">
                            To provide a welcoming space where all members of our community can access resources to learn, grow, and connect with one another. We are committed to fostering a love of reading and lifelong learning.
                        </p>
                        <p class="mission-text">
                            We believe that knowledge should be accessible to everyone, and we strive to create an inclusive environment that celebrates diversity and promotes intellectual curiosity.
                        </p>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <img src="https://images.unsplash.com/photo-1531988042231-d39a9cc12a9a?q=80&w=1887" 
                         class="img-fluid mission-image" 
                         alt="Library Interior">
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section" data-aos="fade-up">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">50K+</div>
                        <div class="stat-label">Books Available</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">5K+</div>
                        <div class="stat-label">Active Members</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">100+</div>
                        <div class="stat-label">Weekly Events</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">25+</div>
                        <div class="stat-label">Years Serving</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">Meet Our Team</h2>
            <p class="text-center text-muted mb-5" data-aos="fade-up" data-aos-delay="200">
                The dedicated professionals committed to helping you on your literary journey.
            </p>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6 team-member" data-aos="fade-up" data-aos-delay="300">
                    <div class="team-card">
                        <div class="team-card-body">
                            <div class="team-icon">
                                <i class="bi bi-book-fill"></i>
                            </div>
                            <h5 class="team-name">Jane Doe</h5>
                            <p class="team-role">Head Librarian</p>
                            <p class="team-description">
                                With over 20 years of experience, Jane is passionate about connecting people with the perfect book and fostering a love of reading in our community.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 team-member" data-aos="fade-up" data-aos-delay="400">
                    <div class="team-card">
                        <div class="team-card-body">
                            <div class="team-icon">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <h5 class="team-name">John Smith</h5>
                            <p class="team-role">Community Outreach</p>
                            <p class="team-description">
                                John organizes all of our community events, from author readings to children's story time, ensuring our library remains the heart of our neighborhood.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 team-member" data-aos="fade-up" data-aos-delay="500">
                    <div class="team-card">
                        <div class="team-card-body">
                            <div class="team-icon">
                                <i class="bi bi-laptop-fill"></i>
                            </div>
                            <h5 class="team-name">Emily White</h5>
                            <p class="team-role">Digital Resources</p>
                            <p class="team-description">
                                Emily manages our online catalog, e-books, and digital resources. She's your go-to person for any technology questions or digital literacy support.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Visit Section -->
    <section class="visit-section">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">Visit Us</h2>
            
            <div class="row g-5">
                <div class="col-lg-8" data-aos="fade-right">
                    <div class="map-card">
                        <div class="map-container">
                            <iframe 
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.610234731442!2d-73.98825078459375!3d40.74844097932785!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c259a9b3117469%3A0xd134e199a405a163!2sNew%20York%20Public%20Library!5e0!3m2!1sen!2sus!4v1678886400000!5m2!1sen!2sus" 
                                allowfullscreen="" 
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4" data-aos="fade-left">
                    <div class="hours-card">
                        <h3 class="hours-title">Opening Hours</h3>
                        <div class="hours-list">
                            <div class="hours-item">
                                <span>Monday</span>
                                <strong>9 AM - 8 PM</strong>
                            </div>
                            <div class="hours-item">
                                <span>Tuesday</span>
                                <strong>9 AM - 8 PM</strong>
                            </div>
                            <div class="hours-item">
                                <span>Wednesday</span>
                                <strong>9 AM - 8 PM</strong>
                            </div>
                            <div class="hours-item">
                                <span>Thursday</span>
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
    </section>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    
    <script>
        // Initialize AOS animations
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 100
        });

        // Counter animation for stats
        function animateCounter(element, target) {
            let current = 0;
            const increment = target / 100;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    element.textContent = target.toLocaleString() + '+';
                    clearInterval(timer);
                } else {
                    element.textContent = Math.floor(current).toLocaleString() + '+';
                }
            }, 20);
        }

        // Trigger counter animation when stats section is visible
        const observerOptions = {
            threshold: 0.5,
            rootMargin: '0px 0px -100px 0px'
        };

        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counters = entry.target.querySelectorAll('.stat-number');
                    counters.forEach(counter => {
                        const target = parseInt(counter.textContent.replace(/\D/g, ''));
                        animateCounter(counter, target);
                    });
                    statsObserver.unobserve(entry.target);
                }
            });
        }, observerOptions);

        const statsSection = document.querySelector('.stats-section');
        if (statsSection) {
            statsObserver.observe(statsSection);
        }

        // Parallax effect for hero section
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const parallax = document.querySelector('.hero-section');
            if (parallax) {
                const speed = scrolled * 0.5;
                parallax.style.transform = `translateY(${speed}px)`;
            }
        });

        // Enhanced hover effects for team cards
        document.querySelectorAll('.team-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-15px) scale(1.02)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Smooth scroll for internal links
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
    </script>
</body>
</html>