<?php
session_start();
include __DIR__ . '/config/config.php';
require_once BASE_PATH . '/config/db.php';
require_once BASE_PATH . '/includes/header.php';

// Admin redirect
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: ' . BASE_URL . '/admin/dashboard.php');
    exit;
}

// User (Donor or Normal) redirect
if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
    $redirectPath = (!empty($_SESSION['is_donor']) && $_SESSION['is_donor'] == 1)
        ? '/user/dashboard.php'
        : '/user/dashboard.php';
    header('Location: ' . BASE_URL . $redirectPath);
    exit;
}

$activeDonorsCount = 0;
$query = $conn->query("SELECT COUNT(*) as total FROM donors WHERE status = 'Active'");
if ($query && $row = $query->fetch_assoc()) {
    $activeDonorsCount = $row['total'];
}
?>

<head>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        /* Custom CSS for City University Blood Donation System */
        :root {
            --primary: #c0392b;
            --primary-dark: #922b21;
            --primary-light: #f1948a;
            --secondary: #2c3e50;
            --light: #f8f9fa;
            --white: #ffffff;
            --text: #2c3e50;
        }

        .landing-page {
            font-family: 'Poppins', sans-serif;
            color: var(--text);
            overflow-x: hidden;
        }

        /* Hero Section with University Branding */
        .hero {
            display: flex;
            align-items: center;
            min-height: 80vh;
            padding: 60px 5%;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            color: var(--white);
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '🏛️';
            position: absolute;
            top: -50px;
            right: -50px;
            font-size: 300px;
            opacity: 0.05;
        }

        .hero::after {
            content: '🩸';
            position: absolute;
            bottom: -30px;
            left: -30px;
            font-size: 200px;
            opacity: 0.05;
        }

        .hero-content {
            flex: 1;
            max-width: 600px;
            position: relative;
            z-index: 1;
        }

        .hero-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.15);
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 20px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .hero-badge i {
            margin-right: 8px;
            color: #f1948a;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .hero h1 .highlight {
            color: #f1948a;
            position: relative;
        }

        .hero h1 .highlight::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 3px;
            background: #f1948a;
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.5s ease;
        }

        .hero:hover .highlight::after {
            transform: scaleX(1);
            transform-origin: left;
        }

        .hero-subtitle {
            font-size: 1.1rem;
            margin-bottom: 10px;
            opacity: 0.9;
        }

        .hero-text {
            font-size: 1.2rem;
            margin-bottom: 30px;
            line-height: 1.8;
            opacity: 0.9;
        }

        .hero-stats-mini {
            display: flex;
            gap: 30px;
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .hero-stats-mini .stat-item {
            display: flex;
            flex-direction: column;
        }

        .hero-stats-mini .stat-number {
            font-size: 1.5rem;
            font-weight: 700;
            color: #f1948a;
        }

        .hero-stats-mini .stat-label {
            font-size: 0.8rem;
            opacity: 0.7;
        }

        .hero-image {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .hero-image img {
            max-width: 65%;
            height: auto;
            filter: drop-shadow(0 10px 30px rgba(0,0,0,0.3));
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(2deg); }
        }

        .cta-container {
            display: flex;
            gap: 20px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .cta-button {
            background: var(--white);
            color: var(--primary-dark);
            padding: 15px 35px;
            font-weight: 600;
            text-decoration: none;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.3);
            background: #f1948a;
        }

        .cta-secondary {
            color: var(--white);
            background: transparent;
            border: 2px solid var(--white);
            padding: 15px 35px;
            font-weight: 600;
            text-decoration: none;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }

        .cta-secondary:hover {
            background: rgba(255,255,255,0.1);
            transform: translateY(-3px);
        }

        /* Section Styles */
        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-header h2 {
            font-size: 2.5rem;
            color: var(--primary-dark);
            margin-bottom: 15px;
        }

        .section-header .section-subtitle {
            font-size: 1.2rem;
            color: var(--secondary);
            max-width: 700px;
            margin: 0 auto;
            opacity: 0.8;
        }

        /* Info Section */
        .info {
            padding: 100px 5%;
            background: var(--white);
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .benefit-card {
            background: var(--light);
            border-radius: 15px;
            padding: 40px 30px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid #e8e8e8;
        }

        .benefit-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        }

        .benefit-icon {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 20px;
        }

        .benefit-card h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: var(--secondary);
        }

        .benefit-card p {
            color: var(--text);
            line-height: 1.6;
            opacity: 0.8;
        }

        /* How It Works */
        .how-it-works {
            padding: 100px 5%;
            background: var(--light);
        }

        .user-flow-tabs {
            max-width: 1000px;
            margin: 0 auto;
            background: var(--white);
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .tab-buttons {
            display: flex;
            border-bottom: 2px solid #f1948a;
        }

        .tab-button {
            flex: 1;
            padding: 18px 20px;
            background: transparent;
            border: none;
            font-family: 'Poppins', sans-serif;
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--secondary);
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }

        .tab-button.active {
            color: var(--primary-dark);
        }

        .tab-button.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--primary);
        }

        .tab-button:hover:not(.active) {
            background: rgba(192, 57, 43, 0.05);
        }

        .tab-content {
            padding: 30px;
        }

        .flow-steps {
            display: none;
            animation: fadeIn 0.5s ease-out;
        }

        .flow-steps.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .step {
            display: flex;
            align-items: center;
            padding: 25px 0;
            position: relative;
        }

        .step:not(:last-child)::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 30px;
            right: 30px;
            height: 1px;
            background: rgba(0,0,0,0.08);
        }

        .step-number {
            width: 40px;
            height: 40px;
            background: var(--primary);
            color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin-right: 20px;
            flex-shrink: 0;
        }

        .step-content {
            flex: 1;
        }

        .step-content h3 {
            font-size: 1.3rem;
            color: var(--primary-dark);
            margin-bottom: 8px;
        }

        .step-content p {
            color: var(--secondary);
            line-height: 1.6;
            opacity: 0.8;
        }

        .step-icon {
            width: 50px;
            height: 50px;
            background: #f1948a;
            color: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-left: 20px;
            flex-shrink: 0;
        }

        /* Stats Section */
        .stats {
            display: flex;
            justify-content: space-around;
            padding: 80px 5%;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: var(--white);
            text-align: center;
        }

        .stat-item {
            padding: 0 20px;
        }

        .stat-number {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        /* Join Us */
        .join-us {
            padding: 100px 5%;
            background: linear-gradient(rgba(0,0,0,0.85), rgba(0,0,0,0.85)), 
                        url('<?= BASE_URL ?>/assets/images/donation-bg.jpg');
            background-size: cover;
            background-position: center;
            color: var(--white);
            text-align: center;
            background-attachment: fixed;
        }

        .join-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .join-us h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .join-us h2 i {
            color: #f1948a;
        }

        .join-us p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            line-height: 1.6;
            opacity: 0.9;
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

        /* Responsive */
        @media (max-width: 992px) {
            .hero {
                flex-direction: column;
                text-align: center;
                padding-top: 100px;
                min-height: auto;
            }

            .hero-content {
                margin-bottom: 50px;
            }

            .hero h1 {
                font-size: 2.8rem;
            }

            .cta-container {
                justify-content: center;
            }

            .hero-stats-mini {
                justify-content: center;
            }
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.2rem;
            }

            .section-header h2 {
                font-size: 2rem;
            }

            .stats {
                flex-direction: column;
                gap: 40px;
            }

            .step {
                flex-direction: column;
                text-align: center;
                padding: 30px 0;
            }

            .step-number {
                margin-right: 0;
                margin-bottom: 15px;
            }

            .step-icon {
                margin-left: 0;
                margin-top: 15px;
            }

            .tab-buttons {
                flex-direction: column;
            }
        }

        @media (max-width: 576px) {
            .cta-container {
                flex-direction: column;
            }

            .cta-button, .cta-secondary {
                width: 100%;
                justify-content: center;
            }

            .hero-stats-mini {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
</head>

<main class="content">
    <div class="landing-page">
        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content">
                <div class="hero-badge">
                    <i class="fas fa-university"></i> 
                    City University Initiative
                </div>
                <h1>
                    Donate Blood, 
                    <span class="highlight">Save Lives</span>
                </h1>
                <p class="hero-subtitle">🏛️ City University Blood Donation System</p>
                <p class="hero-text">
                    One donation can save up to three lives. Join our community of heroes 
                    and make a difference in someone's life today.
                </p>
                <div class="cta-container">
                    <a href="<?= BASE_URL ?>/user/signup.php" class="cta-button">
                        <i class="fas fa-hand-holding-heart"></i> Become a Donor
                    </a>
                    <a href="<?= BASE_URL ?>/user/login.php" class="cta-secondary">
                        <i class="fas fa-sign-in-alt"></i> Already a Donor?
                    </a>
                </div>
                <div class="hero-stats-mini">
                    <div class="stat-item">
                        <span class="stat-number"><?= $activeDonorsCount ?></span>
                        <span class="stat-label">Active Donors</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">130+</span>
                        <span class="stat-label">Lives Saved</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">3</span>
                        <span class="stat-label">Centers</span>
                    </div>
                </div>
            </div>
            <div class="hero-image">
                <img src="<?= BASE_URL ?>/assets/images/hero-donation.jpg" alt="Blood donation illustration">
            </div>
        </section>

        <!-- Info Section -->
        <section class="info">
            <div class="section-header">
                <h2>Why Donate Blood?</h2>
                <p class="section-subtitle">Your donation makes a life-saving difference in our community</p>
            </div>
            <div class="benefits-grid">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <h3>Saves Lives</h3>
                    <p>Your blood can help patients in surgeries, cancer treatments, and emergency situations.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Strengthens Community</h3>
                    <p>Join thousands of City University students and staff helping neighbors in need.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Health Benefits</h3>
                    <p>Donating blood helps reduce iron overload and stimulates new blood cell production.</p>
                </div>
            </div>
        </section>

        <!-- How It Works -->
        <section class="how-it-works">
            <div class="section-header">
                <h2>How Our System Works</h2>
                <p class="section-subtitle">Connecting City University blood donors with those in need</p>
            </div>

            <div class="user-flow-tabs">
                <div class="tab-buttons">
                    <button class="tab-button active" data-tab="donor-flow">
                        <i class="fas fa-hand-holding-heart"></i> I'm a Donor
                    </button>
                    <button class="tab-button" data-tab="receiver-flow">
                        <i class="fas fa-ambulance"></i> I Need Blood
                    </button>
                </div>

                <div class="tab-content">
                    <!-- Donor Flow -->
                    <div id="donor-flow" class="flow-steps active">
                        <div class="step">
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <h3>Register as Donor</h3>
                                <p>Sign up with your details, blood type, and location to join our donor network.</p>
                            </div>
                            <div class="step-icon">
                                <i class="fas fa-user-plus"></i>
                            </div>
                        </div>
                        <div class="step">
                            <div class="step-number">2</div>
                            <div class="step-content">
                                <h3>Get Donation Requests</h3>
                                <p>Receive notifications when patients in your city need your blood type.</p>
                            </div>
                            <div class="step-icon">
                                <i class="fas fa-bell"></i>
                            </div>
                        </div>
                        <div class="step">
                            <div class="step-number">3</div>
                            <div class="step-content">
                                <h3>Respond & Donate</h3>
                                <p>Confirm availability and donate at a nearby blood bank or hospital.</p>
                            </div>
                            <div class="step-icon">
                                <i class="fas fa-hand-holding-heart"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Receiver Flow -->
                    <div id="receiver-flow" class="flow-steps">
                        <div class="step">
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <h3>Register Your Need</h3>
                                <p>Create an account and verify your blood requirement details.</p>
                            </div>
                            <div class="step-icon">
                                <i class="fas fa-clipboard-list"></i>
                            </div>
                        </div>
                        <div class="step">
                            <div class="step-number">2</div>
                            <div class="step-content">
                                <h3>Search Donors</h3>
                                <p>Find compatible donors in your city using our search system.</p>
                            </div>
                            <div class="step-icon">
                                <i class="fas fa-search-location"></i>
                            </div>
                        </div>
                        <div class="step">
                            <div class="step-number">3</div>
                            <div class="step-content">
                                <h3>Contact & Arrange</h3>
                                <p>View donor contact details and coordinate the blood donation.</p>
                            </div>
                            <div class="step-icon">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats -->
        <section class="stats">
            <div class="stat-item">
                <div class="stat-number"><?= $activeDonorsCount ?></div>
                <div class="stat-label">Active Donors</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">130</div>
                <div class="stat-label">Lives Saved</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">3</div>
                <div class="stat-label">Donation Centers</div>
            </div>
        </section>

        <!-- Join Us -->
        <section class="join-us">
            <div class="join-content">
                <h2><i class="fas fa-university"></i> Ready to Make a Difference?</h2>
                <p>Join the City University Blood Donation System and help ensure no patient goes without life-saving blood when they need it most.</p>
                <div class="cta-container" style="justify-content: center;">
                    <a href="<?= BASE_URL ?>/user/signup.php" class="cta-button">
                        <i class="fas fa-hand-holding-heart"></i> Join Now
                    </a>
                    <a href="<?= BASE_URL ?>/about_us.php" class="cta-secondary">
                        <i class="fas fa-info-circle"></i> Learn More
                    </a>
                </div>
            </div>
        </section>

        <!-- University Footer Banner -->
        <div class="university-footer-banner">
            <h4><i class="fas fa-university"></i> City University Blood Donation System</h4>
            <p>Building a healthier community, one donation at a time.</p>
        </div>
    </div>
</main>

<script>
    $(document).ready(function() {
        $('.tab-button').on('click', function() {
            $('.tab-button').removeClass('active');
            $('.flow-steps').removeClass('active');

            $(this).addClass('active');
            const tabId = $(this).data('tab');
            $('#' + tabId).addClass('active');
        });
    });
</script>

<?php
require_once BASE_PATH . '/includes/footer.php';
?>