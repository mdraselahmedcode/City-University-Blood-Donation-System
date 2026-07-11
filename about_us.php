<?php
session_start();
include __DIR__ . '/config/config.php';
require_once BASE_PATH . '/includes/header.php';
require_once BASE_PATH . '/config/db.php';

$donorCount = 0;
$result = $conn->query("SELECT COUNT(*) as total FROM donors WHERE status = 'Active'");
if ($result && $row = $result->fetch_assoc()) {
    $donorCount = $row['total'];
}
?>

<head>
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/about_us.css' ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* About Page Styles - City University Blood Donation System */
        :root {
            --primary: #c0392b;
            --primary-dark: #922b21;
            --primary-light: #f1948a;
            --secondary: #2c3e50;
            --light: #f8f9fa;
            --white: #ffffff;
            --text: #2c3e50;
        }

        .about-page {
            font-family: 'Poppins', sans-serif;
            color: var(--text);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Hero Section - City University Branded */
        .about-hero {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            color: var(--white);
            padding: 100px 5% 80px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .about-hero::before {
            content: '🏛️';
            position: absolute;
            top: -80px;
            right: -80px;
            font-size: 300px;
            opacity: 0.05;
        }

        .about-hero::after {
            content: '🩸';
            position: absolute;
            bottom: -50px;
            left: -50px;
            font-size: 200px;
            opacity: 0.05;
        }

        .about-hero .hero-badge {
            display: inline-block;
            background: rgba(255,255,255,0.1);
            padding: 8px 25px;
            border-radius: 50px;
            font-size: 0.9rem;
            margin-bottom: 25px;
            border: 1px solid rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
        }

        .about-hero .hero-badge i {
            color: #f1948a;
            margin-right: 8px;
        }

        .about-hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .about-hero h1 i {
            color: #f1948a;
        }

        .about-hero .hero-subtitle {
            font-size: 1.3rem;
            opacity: 0.9;
            max-width: 700px;
            margin: 0 auto 10px;
            line-height: 1.6;
        }

        .about-hero .hero-description {
            font-size: 1.1rem;
            opacity: 0.8;
            max-width: 650px;
            margin: 0 auto;
            line-height: 1.8;
        }

        /* Mission Section */
        .mission-section {
            padding: 80px 5%;
            background: var(--white);
        }

        .mission-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .mission-text h2 {
            font-size: 2.2rem;
            color: var(--primary-dark);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .mission-text h2 i {
            color: var(--primary);
        }

        .mission-text p {
            line-height: 1.8;
            margin-bottom: 15px;
            opacity: 0.9;
            font-size: 1.05rem;
        }

        .mission-text .university-highlight {
            background: var(--light);
            padding: 20px 25px;
            border-radius: 10px;
            border-left: 4px solid var(--primary);
            margin: 20px 0;
        }

        .mission-text .university-highlight strong {
            color: var(--primary-dark);
        }

        .mission-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 30px;
        }

        .mission-stats .stat-item {
            background: var(--light);
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            transition: transform 0.3s ease;
        }

        .mission-stats .stat-item:hover {
            transform: translateY(-5px);
        }

        .mission-stats .stat-number {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--primary);
            display: block;
        }

        .mission-stats .stat-label {
            font-size: 0.9rem;
            opacity: 0.7;
            margin-top: 5px;
        }

        .mission-image {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .mission-image img {
            max-width: 100%;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }

        /* Help Section */
        .help-section {
            padding: 80px 5%;
            background: var(--light);
        }

        .help-section h2 {
            text-align: center;
            font-size: 2.2rem;
            color: var(--primary-dark);
            margin-bottom: 15px;
        }

        .help-section .section-subtitle {
            text-align: center;
            opacity: 0.7;
            max-width: 600px;
            margin: 0 auto 50px;
            font-size: 1.1rem;
        }

        .help-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .help-card {
            background: var(--white);
            padding: 40px 30px;
            border-radius: 15px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .help-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        }

        .help-icon {
            width: 70px;
            height: 70px;
            background: var(--primary-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 1.8rem;
            color: var(--primary);
        }

        .help-card h3 {
            font-size: 1.4rem;
            color: var(--secondary);
            margin-bottom: 15px;
        }

        .help-card ul {
            list-style: none;
            padding: 0;
            text-align: left;
        }

        .help-card ul li {
            padding: 8px 0;
            padding-left: 30px;
            position: relative;
            line-height: 1.6;
            opacity: 0.8;
        }

        .help-card ul li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: var(--primary);
            font-weight: 700;
        }

        /* Team Section */
        .team-section {
            padding: 80px 5%;
            background: var(--white);
        }

        .team-section h2 {
            text-align: center;
            font-size: 2.2rem;
            color: var(--primary-dark);
            margin-bottom: 10px;
        }

        .team-section .team-subtitle {
            text-align: center;
            opacity: 0.7;
            margin-bottom: 50px;
            font-size: 1.1rem;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 40px;
        }

        .team-member {
            background: var(--light);
            border-radius: 15px;
            padding: 30px 25px;
            text-align: center;
            transition: transform 0.3s ease;
        }

        .team-member:hover {
            transform: translateY(-5px);
        }

        .member-image {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            overflow: hidden;
            margin: 0 auto 20px;
            border: 4px solid var(--primary-light);
        }

        .member-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .team-member h3 {
            font-size: 1.2rem;
            color: var(--secondary);
            margin-bottom: 5px;
        }

        .team-member .position {
            color: var(--primary);
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }

        .team-member .bio {
            font-size: 0.95rem;
            opacity: 0.8;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            background: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--secondary);
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .social-links a:hover {
            background: var(--primary);
            color: var(--white);
            transform: translateY(-3px);
        }

        /* CTA Section */
        .about-cta {
            padding: 80px 5%;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: var(--white);
            text-align: center;
        }

        .about-cta h2 {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .about-cta h2 i {
            color: #f1948a;
        }

        .about-cta p {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-bottom: 30px;
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .cta-button {
            background: var(--white);
            color: var(--primary-dark);
            padding: 15px 35px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.3);
            background: #f1948a;
        }

        .cta-secondary {
            background: transparent;
            color: var(--white);
            padding: 15px 35px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            border: 2px solid var(--white);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .cta-secondary:hover {
            background: rgba(255,255,255,0.1);
            transform: translateY(-3px);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .mission-content {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .about-hero h1 {
                font-size: 2.8rem;
            }
        }

        @media (max-width: 768px) {
            .about-hero h1 {
                font-size: 2.2rem;
            }

            .about-hero .hero-subtitle {
                font-size: 1.1rem;
            }

            .mission-stats {
                grid-template-columns: 1fr 1fr;
            }

            .help-grid {
                grid-template-columns: 1fr;
            }

            .team-grid {
                grid-template-columns: 1fr 1fr;
            }

            .about-cta h2 {
                font-size: 2rem;
            }
        }

        @media (max-width: 576px) {
            .mission-stats {
                grid-template-columns: 1fr;
            }

            .team-grid {
                grid-template-columns: 1fr;
            }

            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }

            .cta-button, .cta-secondary {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>

<main class="about-page">
    <!-- Hero Section - City University Branded -->
    <section class="about-hero">
        <div class="container">
            <div class="hero-badge">
                <i class="fas fa-university"></i> City University Initiative
            </div>
            <h1><i class="fas fa-droplet"></i> About Our Blood Donation System</h1>
            <p class="hero-subtitle">🏛️ City University Blood Donation System</p>
            <p class="hero-description">
                Connecting the City University community with those in need, 
                saving lives one donation at a time.
            </p>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="mission-section">
        <div class="container">
            <div class="mission-content">
                <div class="mission-text">
                    <h2><i class="fas fa-bullseye"></i> Our Mission</h2>
                    <p>
                        At <strong>City University Blood Donation System</strong>, we're dedicated to creating 
                        a reliable network between blood donors and recipients across our university community 
                        and beyond.
                    </p>
                    
                    <div class="university-highlight">
                        <strong>🏛️ City University</strong> — Building a healthier community, 
                        one donation at a time. Our platform bridges the gap between voluntary donors 
                        and patients in critical need of blood transfusions.
                    </div>

                    <p>
                        Every day, countless lives are saved through blood donations. We make this process 
                        simpler, faster, and more efficient through our technology-driven solution, 
                        serving the entire City University community.
                    </p>

                    <div class="mission-stats">
                        <div class="stat-item">
                            <span class="stat-number" data-count="130">0</span>
                            <span class="stat-label">Lives Saved</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number" data-count="<?= $donorCount ?>">0</span>
                            <span class="stat-label">Active Donors</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number" data-count="3">0</span>
                            <span class="stat-label">Partner Centers</span>
                        </div>
                    </div>
                </div>
                <div class="mission-image">
                    <img src="<?= BASE_URL ?>/assets/images/heart.jpg" alt="City University Blood Donation">
                </div>
            </div>
        </div>
    </section>

    <!-- How We Help Section -->
    <section class="help-section">
        <div class="container">
            <h2>How We Help The Community</h2>
            <p class="section-subtitle">
                Serving City University students, staff, and the wider community
            </p>
            <div class="help-grid">
                <div class="help-card">
                    <div class="help-icon">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <h3>For Donors</h3>
                    <ul>
                        <li>Easy registration process</li>
                        <li>Notifications when your blood type is needed</li>
                        <li>Track your donation history</li>
                        <li>Receive health tips and updates</li>
                    </ul>
                </div>

                <div class="help-card">
                    <div class="help-icon">
                        <i class="fas fa-user-injured"></i>
                    </div>
                    <h3>For Patients</h3>
                    <ul>
                        <li>Quick access to compatible donors</li>
                        <li>Search by location and blood type</li>
                        <li>Direct contact with donors</li>
                        <li>Emergency request system</li>
                    </ul>
                </div>

                <div class="help-card">
                    <div class="help-icon">
                        <i class="fas fa-hospital"></i>
                    </div>
                    <h3>For Hospitals</h3>
                    <ul>
                        <li>Verified donor database</li>
                        <li>Real-time availability status</li>
                        <li>Reduced shortage situations</li>
                        <li>Streamlined coordination</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section">
        <div class="container">
            <h2>Our Team</h2>
            <p class="team-subtitle">The passionate individuals behind City University Blood Donation System</p>

            <div class="team-grid">
                <div class="team-member">
                    <div class="member-image">
                        <img src="<?= BASE_URL ?>/assets/images/her.jpg" alt="Team member">
                    </div>
                    <h3>Farhana Islam</h3>
                    <p class="position">Medical Director</p>
                    <p class="bio">Hematology specialist with 15 years experience in blood bank management at City University Medical Center.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>

                <div class="team-member">
                    <div class="member-image">
                        <img src="<?= BASE_URL ?>/assets/images/team-member2.jpeg" alt="Team member">
                    </div>
                    <h3>Shariful Islam (Hiyan)</h3>
                    <p class="position">Founder & Developer</p>
                    <p class="bio">Software engineer passionate about creating life-saving solutions for the City University community.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="https://github.com/mdraselahmedcode"><i class="fab fa-github"></i></a>
                    </div>
                </div>

                <div class="team-member">
                    <div class="member-image">
                        <img src="<?= BASE_URL ?>/assets/images/girl_2.jpg" alt="Team member">
                    </div>
                    <h3>Fatima Khan</h3>
                    <p class="position">Community Manager</p>
                    <p class="bio">Organizes donor drives and community awareness programs across City University campuses.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="about-cta">
        <div class="container">
            <h2><i class="fas fa-university"></i> Ready to Make a Difference?</h2>
            <p>Join the City University community of life-savers today</p>
            <div class="cta-buttons">
                <a href="<?= BASE_URL ?>/user/signup.php" class="cta-button">
                    <i class="fas fa-hand-holding-heart"></i> Become a Donor
                </a>
                <a href="<?= BASE_URL ?>/contact.php" class="cta-secondary">
                    <i class="fas fa-envelope"></i> Contact Us
                </a>
            </div>
        </div>
    </section>
</main>

<?php
require_once BASE_PATH . '/includes/footer.php';
?>

<script>
    // Animate statistics counting
    document.addEventListener('DOMContentLoaded', function() {
        const statNumbers = document.querySelectorAll('.stat-number');
        const speed = 200;

        statNumbers.forEach(stat => {
            const target = parseInt(stat.getAttribute('data-count'));
            const count = parseInt(stat.innerText);
            const increment = target / speed;

            if (count < target) {
                stat.innerText = Math.floor(count + increment);
                setTimeout(updateCount, 1);
            } else {
                stat.innerText = target;
            }

            function updateCount() {
                const current = parseInt(stat.innerText);
                if (current < target) {
                    stat.innerText = Math.floor(current + increment);
                    setTimeout(updateCount, 1);
                } else {
                    stat.innerText = target + '+';
                }
            }
        });
    });

    $(document).ready(function () {
        $('.stat-number').each(function () {
            const $this = $(this);
            const countTo = parseInt($this.attr('data-count'), 10);

            $({ countNum: 0 }).animate({ countNum: countTo }, {
                duration: 1500,
                easing: 'swing',
                step: function () {
                    $this.text(Math.floor(this.countNum));
                },
                complete: function () {
                    $this.text(this.countNum);
                }
            });
        });
    });
</script>