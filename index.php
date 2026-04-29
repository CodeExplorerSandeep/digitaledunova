<?php
require_once 'includes/auth.php';

require_once 'includes/db.php';

// Get logo
$logo_url = DEFAULT_LOGO;
try {
    $stmt = $db->prepare("SELECT setting_value FROM settings WHERE setting_key = 'site_logo'");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($result && !empty($result['setting_value'])) {
        $logo_url = $result['setting_value'];
    }
} catch (PDOException $e) {
    // Use default
}

// Get active courses
$courses = $db->query("SELECT course_id, title, description, class_code, overview, learning_outcomes, requirements FROM courses WHERE status = 'active' ORDER BY class_code")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - DIGITAL EDUNOVA</title>
    <link rel="stylesheet" href="includes/assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

        /* Animated Background */
        .animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: linear-gradient(135deg, #8B0000 0%, #4A0000 50%, #8B0000 100%);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
        }

        body.light-mode .animated-bg {
            background: linear-gradient(135deg, #87CEEB 0%, #B0E0E6 50%, #87CEEB 100%);
            background-size: 400% 400%;
        }

        body.dark-theme .animated-bg {
            background: linear-gradient(135deg, #8B0000 0%, #4A0000 50%, #8B0000 100%);
            background-size: 400% 400%;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Premium Wave Effect */
        .animated-bg::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 80% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
            animation: pulseWave 8s ease-in-out infinite;
        }

        body.light-mode .animated-bg::before {
            background: radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.3) 0%, transparent 50%),
                        radial-gradient(circle at 80% 50%, rgba(255, 255, 255, 0.3) 0%, transparent 50%);
        }

        @keyframes pulseWave {
            0%, 100% { opacity: 0.5; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.1); }
        }

        /* Floating Particles */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .particle {
            position: absolute;
            width: 10px;
            height: 10px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 20s infinite;
        }

        body.light-mode .particle {
            background: rgba(255, 255, 255, 0.5);
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh) rotate(720deg);
                opacity: 0;
            }
        }

        /* Premium Navigation */
        .premium-nav {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding: 15px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            animation: slideDown 1s ease;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .nav-logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .nav-logo img {
            height: 50px;
            width: auto;
        }

        .nav-logo h1 {
            color: white;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 2px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .nav-center {
            display: flex;
            align-items: center;
            flex: 1;
            justify-content: center;
            max-width: 500px;
            margin: 0 30px;
        }

        .search-container {
            position: relative;
            width: 100%;
        }

        .search-input {
            width: 100%;
            padding: 12px 50px 12px 20px;
            border-radius: 50px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.15);
            color: white;
            font-size: 14px;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .search-input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary-red);
            background: rgba(255, 255, 255, 0.25);
            box-shadow: 0 0 20px rgba(220, 38, 38, 0.3);
        }

        .search-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.7);
            pointer-events: none;
        }

        .search-results {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border-radius: 15px;
            margin-top: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            max-height: 300px;
            overflow-y: auto;
            display: none;
            z-index: 1001;
        }

        .search-results.active {
            display: block;
        }

        .search-result-item {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .search-result-item:hover {
            background: #f5f5f5;
        }

        .search-result-item:last-child {
            border-bottom: none;
        }

        .search-result-item h4 {
            color: var(--primary-red);
            margin-bottom: 5px;
            font-size: 16px;
        }

        .search-result-item p {
            color: #666;
            font-size: 14px;
            margin: 0;
        }

        .search-result-item .type {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .theme-toggle {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            font-size: 18px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .theme-toggle:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: rotate(180deg);
        }

        .nav-buttons {
            display: flex;
            gap: 15px;
        }

        .nav-buttons a {
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .nav-buttons .btn-primary {
            background: var(--primary-red);
            color: white;
            box-shadow: 0 4px 15px rgba(220, 38, 38, 0.4);
        }

        .nav-buttons .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(220, 38, 38, 0.6);
        }

        .nav-buttons .btn-secondary {
            background: transparent;
            color: white;
            border-color: white;
        }

        .nav-buttons .btn-secondary:hover {
            background: white;
            color: var(--primary-red);
        }

        /* Educational Icons in Hero */
        .hero-icon {
            position: absolute;
            font-size: 40px;
            color: rgba(255, 255, 255, 0.3);
            opacity: 0.6;
            transition: all 0.3s ease;
            z-index: 1;
        }

        body.light-mode .hero-icon {
            color: #1a1a1a;
            opacity: 0.7;
        }

        .hero-icon:hover {
            color: var(--primary-red);
            opacity: 1;
            transform: scale(1.2) rotate(10deg);
        }

        .hero-icon-1 {
            top: 10%;
            left: 5%;
            font-size: 35px;
        }

        .hero-icon-2 {
            top: 15%;
            right: 8%;
            font-size: 45px;
        }

        .hero-icon-3 {
            top: 40%;
            left: 3%;
            font-size: 38px;
        }

        .hero-icon-4 {
            top: 35%;
            right: 5%;
            font-size: 42px;
        }

        .hero-icon-5 {
            bottom: 20%;
            left: 8%;
            font-size: 36px;
        }

        .hero-icon-6 {
            bottom: 25%;
            right: 7%;
            font-size: 40px;
        }

        .hero-icon-7 {
            top: 25%;
            left: 15%;
            font-size: 32px;
        }

        .hero-icon-8 {
            top: 30%;
            right: 15%;
            font-size: 34px;
        }

        /* Educational Icons - Moving Upwards */
        .hero-icon-up {
            position: absolute;
            font-size: 30px;
            color: rgba(255, 255, 255, 0.25);
            opacity: 0.5;
            z-index: 1;
        }

        body.light-mode .hero-icon-up {
            color: #1a1a1a;
            opacity: 0.6;
        }

        .hero-icon-up:hover {
            color: var(--primary-red);
            opacity: 1;
            transform: scale(1.3);
        }

        .hero-icon-up-1 {
            bottom: 5%;
            left: 10%;
            font-size: 28px;
        }

        .hero-icon-up-2 {
            bottom: 8%;
            left: 20%;
            font-size: 32px;
        }

        .hero-icon-up-3 {
            bottom: 3%;
            left: 35%;
            font-size: 26px;
        }

        .hero-icon-up-4 {
            bottom: 10%;
            right: 20%;
            font-size: 30px;
        }

        .hero-icon-up-5 {
            bottom: 6%;
            right: 30%;
            font-size: 28px;
        }

        .hero-icon-up-6 {
            bottom: 12%;
            right: 10%;
            font-size: 34px;
        }

        .hero-icon-up-7 {
            bottom: 4%;
            left: 50%;
            font-size: 27px;
        }

        .hero-icon-up-8 {
            bottom: 9%;
            right: 40%;
            font-size: 29px;
        }

        .hero-icon-up-9 {
            bottom: 7%;
            left: 60%;
            font-size: 31px;
        }

        .hero-icon-up-10 {
            bottom: 11%;
            left: 45%;
            font-size: 25px;
        }

        .hero-icon-up-11 {
            bottom: 5%;
            right: 25%;
            font-size: 33px;
        }

        .hero-icon-up-12 {
            bottom: 8%;
            left: 70%;
            font-size: 28px;
        }

        @keyframes moveUp {
            0% {
                transform: translateY(100vh);
                opacity: 0;
            }
            10% {
                opacity: 0.5;
            }
            90% {
                opacity: 0.5;
            }
            100% {
                transform: translateY(-100vh);
                opacity: 0;
            }
        }

        .move-up {
            animation: moveUp 25s linear infinite;
        }

        @media (max-width: 768px) {
            .hero-icon {
                font-size: 25px;
            }
            .hero-icon-up {
                font-size: 20px;
            }
        }

        /* Premium Hero Section */
        .premium-hero {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 100px 20px;
            position: relative;
        }

        .hero-content {
            max-width: 900px;
            animation: fadeInUp 1s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-title {
            font-size: 72px;
            font-weight: 800;
            color: white;
            margin-bottom: 20px;
            text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.4);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.02);
            }
        }

        .hero-subtitle {
            font-size: 28px;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 15px;
            font-weight: 300;
        }

        .hero-description {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 40px;
            line-height: 1.6;
        }

        .hero-button {
            padding: 18px 50px;
            font-size: 20px;
            border-radius: 50px;
            background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
            color: white;
            text-decoration: none;
            font-weight: 700;
            box-shadow: 0 10px 30px rgba(220, 38, 38, 0.4);
            transition: all 0.3s ease;
            display: inline-block;
            border: none;
            cursor: pointer;
        }

        .hero-button:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 40px rgba(220, 38, 38, 0.6);
        }

        /* Scroll Reveal Animation */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Tilt Effect for Cards */
        .tilt-card {
            transform-style: preserve-3d;
            transform: perspective(1000px);
            transition: transform 0.3s ease;
        }

        .tilt-card:hover {
            transform: perspective(1000px) rotateX(5deg) rotateY(5deg);
        }

        /* Glow Effect */
        .glow {
            box-shadow: 0 0 20px rgba(220, 38, 38, 0.3);
            transition: all 0.3s ease;
        }

        .glow:hover {
            box-shadow: 0 0 40px rgba(220, 38, 38, 0.6), 0 0 60px rgba(220, 38, 38, 0.4);
        }

        /* Text Gradient Animation */
        .gradient-text {
            background: linear-gradient(45deg, #FF1744, #FF5252, #FF1744);
            background-size: 200% 200%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradientText 3s ease infinite;
        }

        @keyframes gradientText {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Floating Animation */
        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        /* Shine Effect */
        .shine {
            position: relative;
            overflow: hidden;
        }

        .shine::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .shine:hover::before {
            left: 100%;
        }

        /* Ripple Effect */
        .ripple {
            position: relative;
            overflow: hidden;
        }

        .ripple::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.6s ease, height 0.6s ease;
        }

        .ripple:hover::after {
            width: 300px;
            height: 300px;
        }

        /* Parallax Scroll Effect */
        .parallax {
            transition: transform 0.1s ease-out;
        }

        /* Slide In Animations */
        .slide-in-left {
            opacity: 0;
            transform: translateX(-50px);
            transition: all 0.6s ease;
        }

        .slide-in-right {
            opacity: 0;
            transform: translateX(50px);
            transition: all 0.6s ease;
        }

        .slide-in-left.active,
        .slide-in-right.active {
            opacity: 1;
            transform: translateX(0);
        }

        /* Scale In Animation */
        .scale-in {
            opacity: 0;
            transform: scale(0.8);
            transition: all 0.5s ease;
        }

        .scale-in.active {
            opacity: 1;
            transform: scale(1);
        }

        /* Rotate In Animation */
        .rotate-in {
            opacity: 0;
            transform: rotate(-180deg) scale(0);
            transition: all 0.8s ease;
        }

        .rotate-in.active {
            opacity: 1;
            transform: rotate(0deg) scale(1);
        }

        /* Bounce Animation */
        .bounce {
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-30px);
            }
            60% {
                transform: translateY(-15px);
            }
        }

        /* Shake Animation */
        .shake:hover {
            animation: shake 0.5s ease;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }

        /* Morph Animation */
        .morph {
            animation: morph 8s ease-in-out infinite;
        }

        @keyframes morph {
            0%, 100% { border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%; }
            50% { border-radius: 30% 60% 70% 40% / 50% 60% 30% 60%; }
        }

        /* Typewriter Effect */
        .typewriter {
            overflow: hidden;
            border-right: 3px solid var(--primary-red);
            white-space: nowrap;
            animation: typing 3.5s steps(40, end), blink-caret 0.75s step-end infinite;
        }

        @keyframes typing {
            from { width: 0; }
            to { width: 100%; }
        }

        @keyframes blink-caret {
            from, to { border-color: transparent; }
            50% { border-color: var(--primary-red); }
        }

        /* Scroll Indicator */
        .scroll-indicator {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            color: white;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateX(-50%) translateY(0);
            }
            40% {
                transform: translateX(-50%) translateY(-20px);
            }
            60% {
                transform: translateX(-50%) translateY(-10px);
            }
        }

        /* Premium Features Section */
        .premium-features {
            padding: 100px 20px;
            background: var(--bg-card);
        }

        .section-title {
            text-align: center;
            font-size: 48px;
            font-weight: 800;
            color: var(--primary-red);
            margin-bottom: 20px;
            position: relative;
            animation: fadeInUp 1s ease;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-red), var(--primary-blue));
            margin: 20px auto;
            border-radius: 2px;
        }

        .section-subtitle {
            text-align: center;
            font-size: 18px;
            color: var(--text-secondary);
            margin-bottom: 60px;
        }

        .features-grid-premium {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .feature-card-premium {
            background: white;
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.4s ease;
            opacity: 0;
            transform: translateY(50px);
            animation: fadeInUp 0.8s ease forwards;
        }

        .feature-card-premium:nth-child(1) { animation-delay: 0.1s; }
        .feature-card-premium:nth-child(2) { animation-delay: 0.2s; }
        .feature-card-premium:nth-child(3) { animation-delay: 0.3s; }
        .feature-card-premium:nth-child(4) { animation-delay: 0.4s; }
        .feature-card-premium:nth-child(5) { animation-delay: 0.5s; }
        .feature-card-premium:nth-child(6) { animation-delay: 0.6s; }

        .feature-card-premium:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }

        .feature-icon-premium {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-red), var(--primary-blue));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 32px;
            color: white;
            transition: all 0.3s ease;
        }

        body.dark-theme .feature-icon-premium,
        body.dark-mode .feature-icon-premium {
            color: white;
        }

        body.light-theme .feature-icon-premium,
        body.light-mode .feature-icon-premium {
            background: linear-gradient(135deg, #FF1744, #764ba2);
            color: white;
        }

        .feature-card-premium:hover .feature-icon-premium {
            transform: rotate(360deg) scale(1.1);
        }

        .feature-card-premium h3 {
            font-size: 24px;
            color: var(--primary-red);
            margin-bottom: 15px;
            font-weight: 700;
        }

        .feature-card-premium p {
            color: var(--text-secondary);
            line-height: 1.6;
        }

        /* Premium Courses Section */
        .premium-courses {
            padding: 100px 20px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }

        .course-card-premium {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.4s ease;
            opacity: 0;
            transform: translateY(50px);
            animation: fadeInUp 0.8s ease forwards;
        }

        .course-card-premium:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }

        .course-card-premium .card-body {
            padding: 30px;
        }

        .course-card-premium h3 {
            font-size: 22px;
            color: var(--primary-red);
            margin-bottom: 15px;
            font-weight: 700;
        }

        .course-card-premium p {
            color: var(--text-secondary);
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .course-card-premium .btn {
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .course-card-premium .btn:hover {
            transform: scale(1.05);
        }

        
        /* Responsive */
        @media (max-width: 1200px) {
            .hero-title {
                font-size: 60px;
            }
            
            .features-grid-premium {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            }
        }

        @media (max-width: 992px) {
            .hero-title {
                font-size: 52px;
            }
            
            .hero-subtitle {
                font-size: 24px;
            }
            
            .hero-description {
                font-size: 16px;
            }
            
            .premium-nav {
                padding: 15px 30px;
            }
            
            .nav-logo h1 {
                font-size: 20px;
            }
            
            .nav-center {
                margin: 0 20px;
                max-width: 300px;
            }
            
            .nav-buttons a {
                padding: 10px 20px;
                font-size: 14px;
            }
            
            .theme-toggle {
                width: 40px;
                height: 40px;
                font-size: 16px;
            }
            
            .footer-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 42px;
            }
            
            .hero-subtitle {
                font-size: 20px;
            }
            
            .hero-description {
                font-size: 15px;
            }
            
            .hero-button {
                padding: 15px 35px;
                font-size: 18px;
            }
            
            .premium-nav {
                padding: 15px 20px;
                flex-wrap: wrap;
            }
            
            .nav-logo {
                gap: 10px;
            }
            
            .nav-logo img {
                height: 40px;
            }
            
            .nav-logo h1 {
                font-size: 16px;
            }
            
            .nav-center {
                order: 3;
                width: 100%;
                margin: 15px 0 0 0;
                max-width: 100%;
            }
            
            .nav-right {
                gap: 10px;
            }
            
            .theme-toggle {
                width: 35px;
                height: 35px;
                font-size: 14px;
            }
            
            .nav-buttons {
                gap: 10px;
            }
            
            .nav-buttons a {
                padding: 8px 15px;
                font-size: 13px;
                width: auto;
            }
            
            .premium-hero {
                padding: 80px 20px 60px;
            }
            
            .section-title {
                font-size: 36px;
            }
            
            .section-subtitle {
                font-size: 16px;
            }
            
            .features-grid-premium {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .feature-card-premium {
                padding: 30px;
            }
            
            .feature-icon-premium {
                width: 70px;
                height: 70px;
                font-size: 28px;
            }
            
            .feature-card-premium h3 {
                font-size: 20px;
            }
            
            .course-card-premium .card-body {
                padding: 25px;
            }
            
            .course-card-premium h3 {
                font-size: 20px;
            }
            
            .footer-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            
            .social-icons {
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .hero-title {
                font-size: 32px;
            }
            
            .hero-subtitle {
                font-size: 18px;
            }
            
            .hero-description {
                font-size: 14px;
            }
            
            .hero-button {
                padding: 12px 30px;
                font-size: 16px;
            }
            
            .premium-nav {
                padding: 10px 15px;
                flex-direction: column;
                gap: 10px;
            }
            
            .nav-logo {
                justify-content: center;
                width: 100%;
            }
            
            .nav-logo h1 {
                font-size: 18px;
            }
            
            .nav-center {
                order: 2;
                width: 100%;
                margin: 0;
            }
            
            .nav-right {
                order: 3;
                width: 100%;
                justify-content: center;
                flex-direction: column-reverse;
                gap: 10px;
            }
            
            .nav-buttons {
                width: 100%;
                flex-direction: row;
                justify-content: center;
            }
            
            .nav-buttons a {
                padding: 8px 20px;
                font-size: 13px;
            }
            
            .theme-toggle {
                width: 40px;
                height: 40px;
                font-size: 18px;
            }
            
            .premium-hero {
                padding: 60px 15px 40px;
            }
            
            .section-title {
                font-size: 28px;
            }
            
            .section-subtitle {
                font-size: 14px;
            }
            
            .premium-features,
            .premium-courses {
                padding: 60px 15px;
            }
            
            .feature-card-premium {
                padding: 25px 20px;
            }
            
            .feature-icon-premium {
                width: 60px;
                height: 60px;
                font-size: 24px;
            }
            
            .feature-card-premium h3 {
                font-size: 18px;
            }
            
            .feature-card-premium p {
                font-size: 14px;
            }
            
            .course-card-premium .card-body {
                padding: 20px;
            }
            
            .course-card-premium h3 {
                font-size: 18px;
            }
            
            .course-card-premium p {
                font-size: 14px;
            }
            
            .course-card-premium .btn {
                padding: 10px 25px;
                font-size: 14px;
            }
        }

        @media (max-width: 400px) {
            .hero-title {
                font-size: 28px;
            }
            
            .hero-subtitle {
                font-size: 16px;
            }
            
            .nav-buttons {
                flex-direction: column;
            }
            
            .nav-buttons a {
                width: 100%;
            }
        }

        /* Landscape orientation for mobile */
        @media (max-height: 500px) and (orientation: landscape) {
            .premium-hero {
                padding: 60px 20px 40px;
                min-height: auto;
            }
            
            .hero-title {
                font-size: 36px;
            }
            
            .hero-subtitle {
                font-size: 18px;
            }
        }

        /* Dark Theme Styles */
        body.dark-theme {
            --bg-primary: #0f0f23;
            --bg-card: #1a1a2e;
            --text-primary: #ffffff;
            --text-secondary: #b8b8d4;
            --primary-red: #ef4444;
            --primary-blue: #3b82f6;
        }

        body.dark-theme .animated-bg {
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 100%);
            background-size: 400% 400%;
        }

        body.dark-theme .premium-features,
        body.dark-theme .premium-courses {
            background: #0f0f23;
        }

        body.dark-theme .feature-card-premium,
        body.dark-theme .course-card-premium {
            background: #1a1a2e;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        body.dark-theme .feature-card-premium h3,
        body.dark-theme .course-card-premium h3 {
            color: #ef4444;
        }

        body.dark-theme .feature-card-premium p,
        body.dark-theme .course-card-premium p {
            color: #b8b8d4;
        }

        body.dark-theme .section-title {
            color: #ef4444;
        }

        body.dark-theme .section-subtitle {
            color: #b8b8d4;
        }

        body.dark-theme .search-results {
            background: #1a1a2e;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        body.dark-theme .search-result-item {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        body.dark-theme .search-result-item:hover {
            background: #252542;
        }

        body.dark-theme .search-result-item h4 {
            color: #ef4444;
        }

        body.dark-theme .search-result-item p {
            color: #b8b8d4;
        }

        body.dark-theme .search-result-item .type {
            color: #6b7280;
        }
    </style>
</head>
<body>

<!-- Animated Background -->
<div class="animated-bg"></div>

<!-- Floating Particles -->
<div class="particles" id="particles"></div>

<!-- Premium Navigation -->
<nav class="premium-nav">
    <div class="nav-logo">
        <?php if ($logo_url): ?>
            <img src="<?php echo htmlspecialchars($logo_url); ?>" alt="Logo">
        <?php endif; ?>
        <h1><span class="brand-digital">DIGITAL</span> <span class="brand-edunova">EDUNOVA</span></h1>
    </div>
    <div class="nav-center">
        <div class="search-container">
            <input type="text" class="search-input" placeholder="Search courses, materials..." id="searchInput">
            <i class="fas fa-search search-icon"></i>
            <div class="search-results" id="searchResults"></div>
        </div>
    </div>
    <div class="nav-right">
        <button class="theme-toggle" id="themeToggle" title="Toggle Theme">
            <i class="fas fa-moon" id="themeIcon"></i>
        </button>
        <div class="nav-buttons">
            <a href="login.php" class="btn-secondary">Login</a>
            <a href="visitor/register.php" class="btn-primary">Register</a>
        </div>
    </div>
</nav>

<!-- Premium Hero Section -->
<section class="premium-hero">
    <!-- Educational Icons - Floating -->
    <div class="hero-icon hero-icon-1 floating" style="animation-delay: 0s;">
        <i class="fas fa-book"></i>
    </div>
    <div class="hero-icon hero-icon-2 floating" style="animation-delay: 1s;">
        <i class="fas fa-graduation-cap"></i>
    </div>
    <div class="hero-icon hero-icon-3 floating" style="animation-delay: 2s;">
        <i class="fas fa-chalkboard-teacher"></i>
    </div>
    <div class="hero-icon hero-icon-4 floating" style="animation-delay: 3s;">
        <i class="fas fa-laptop-code"></i>
    </div>
    <div class="hero-icon hero-icon-5 floating" style="animation-delay: 4s;">
        <i class="fas fa-certificate"></i>
    </div>
    <div class="hero-icon hero-icon-6 floating" style="animation-delay: 5s;">
        <i class="fas fa-lightbulb"></i>
    </div>
    <div class="hero-icon hero-icon-7 floating" style="animation-delay: 6s;">
        <i class="fas fa-globe"></i>
    </div>
    <div class="hero-icon hero-icon-8 floating" style="animation-delay: 7s;">
        <i class="fas fa-pencil-alt"></i>
    </div>

    <!-- Educational Icons - Moving Upwards -->
    <div class="hero-icon-up hero-icon-up-1 move-up" style="animation-delay: 0s;">
        <i class="fas fa-book-open"></i>
    </div>
    <div class="hero-icon-up hero-icon-up-2 move-up" style="animation-delay: 2s;">
        <i class="fas fa-user-graduate"></i>
    </div>
    <div class="hero-icon-up hero-icon-up-3 move-up" style="animation-delay: 4s;">
        <i class="fas fa-school"></i>
    </div>
    <div class="hero-icon-up hero-icon-up-4 move-up" style="animation-delay: 6s;">
        <i class="fas fa-atom"></i>
    </div>
    <div class="hero-icon-up hero-icon-up-5 move-up" style="animation-delay: 8s;">
        <i class="fas fa-flask"></i>
    </div>
    <div class="hero-icon-up hero-icon-up-6 move-up" style="animation-delay: 10s;">
        <i class="fas fa-microscope"></i>
    </div>
    <div class="hero-icon-up hero-icon-up-7 move-up" style="animation-delay: 12s;">
        <i class="fas fa-calculator"></i>
    </div>
    <div class="hero-icon-up hero-icon-up-8 move-up" style="animation-delay: 14s;">
        <i class="fas fa-music"></i>
    </div>
    <div class="hero-icon-up hero-icon-up-9 move-up" style="animation-delay: 16s;">
        <i class="fas fa-palette"></i>
    </div>
    <div class="hero-icon-up hero-icon-up-10 move-up" style="animation-delay: 18s;">
        <i class="fas fa-futbol"></i>
    </div>
    <div class="hero-icon-up hero-icon-up-11 move-up" style="animation-delay: 20s;">
        <i class="fas fa-dna"></i>
    </div>
    <div class="hero-icon-up hero-icon-up-12 move-up" style="animation-delay: 22s;">
        <i class="fas fa-robot"></i>
    </div>

    <div class="hero-content">
        <h2 class="hero-subtitle">Welcome to</h2>
        <h1 class="hero-title"><span class="brand-digital">DIGITAL</span> <span class="brand-edunova">EDUNOVA</span></h1>
        <h2 class="hero-subtitle">Virtual Classroom Management System</h2>
        <p class="hero-description">A Web-Based Application for Online Teaching, Learning, Assessment and Academic Management</p>
        <div style="margin-top: 30px;">
            <?php if (isLoggedIn()): ?>
                <?php
                $role = $_SESSION['role'];
                $dashboard_url = '';
                switch ($role) {
                    case 'admin':
                        $dashboard_url = 'admin/dashboard.php';
                        break;
                    case 'teacher':
                        $dashboard_url = 'teacher/dashboard.php';
                        break;
                    case 'student':
                        $dashboard_url = 'student/dashboard.php';
                        break;
                    case 'parent':
                        $dashboard_url = 'parent/dashboard.php';
                        break;
                    default:
                        $dashboard_url = 'index.php';
                }
                ?>
                <a href="<?php echo $dashboard_url; ?>" class="hero-button">Go to Dashboard</a>
            <?php else: ?>
                <a href="visitor/register.php" class="hero-button">Get Started</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="scroll-indicator">
        <i class="fas fa-chevron-down" style="font-size: 24px;"></i>
    </div>
</section>

<!-- Premium Features Section -->
<section class="premium-features">
    <h2 class="section-title">Our Features</h2>
    <p class="section-subtitle">Discover the powerful features that make DIGITAL EDUNOVA the perfect learning platform</p>
    <div class="features-grid-premium">
        <div class="feature-card-premium">
            <div class="feature-icon-premium">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <h3>Online Teaching</h3>
            <p>Teachers can upload study materials, create assignments, and conduct tests online.</p>
        </div>
        
        <div class="feature-card-premium">
            <div class="feature-icon-premium">
                <i class="fas fa-user-graduate"></i>
            </div>
            <h3>E-Learning</h3>
            <p>Students can access materials, submit assignments, and attempt tests from anywhere.</p>
        </div>
        
        <div class="feature-card-premium">
            <div class="feature-icon-premium">
                <i class="fas fa-calendar-check"></i>
            </div>
            <h3>Attendance Tracking</h3>
            <p>Automated attendance system with real-time tracking and reports.</p>
        </div>
        
        <div class="feature-card-premium">
            <div class="feature-icon-premium">
                <i class="fas fa-tasks"></i>
            </div>
            <h3>Assignment Management</h3>
            <p>Create, submit, and evaluate assignments with file upload support.</p>
        </div>
        
        <div class="feature-card-premium">
            <div class="feature-icon-premium">
                <i class="fas fa-clipboard-list"></i>
            </div>
            <h3>Online Tests</h3>
            <p>Conduct online tests with automatic result calculation and grading.</p>
        </div>
        
        <div class="feature-card-premium">
            <div class="feature-icon-premium">
                <i class="fas fa-credit-card"></i>
            </div>
            <h3>Payment System</h3>
            <p>Online fee payment with invoice generation and payment tracking.</p>
        </div>
    </div>
</section>

<!-- Premium Courses Section -->
<section class="premium-courses">
    <h2 class="section-title">Available Courses</h2>
    <p class="section-subtitle">Explore our wide range of courses designed to help you achieve your goals</p>
    <div class="features-grid-premium">
        <?php foreach ($courses as $course): ?>
            <div class="course-card-premium">
                <div class="card-body">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                        <h3><?php echo htmlspecialchars($course['title'] ?? ''); ?></h3>
                        <span style="background: var(--primary-red); color: white; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;"><?php echo htmlspecialchars($course['class_code'] ?? ''); ?></span>
                    </div>
                    <p><?php echo htmlspecialchars(substr($course['description'] ?? 'No description available', 0, 150)); ?></p>
                    <?php if (!empty($course['overview'])): ?>
                        <p style="font-size: 14px; color: var(--text-secondary); margin-top: 10px;"><strong>Overview:</strong> <?php echo htmlspecialchars(substr($course['overview'], 0, 100)); ?>...</p>
                    <?php endif; ?>
                    <?php if (!empty($course['learning_outcomes'])): ?>
                        <p style="font-size: 14px; color: var(--text-secondary); margin-top: 5px;"><strong>Learning:</strong> <?php echo htmlspecialchars(substr($course['learning_outcomes'], 0, 100)); ?>...</p>
                    <?php endif; ?>
                    <a href="visitor/register.php" class="btn btn-primary">Enroll Now</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Footer -->
<footer class="dashboard-footer">
    <div class="footer-content">
        <div class="footer-section">
            <h3 class="footer-brand"><span class="brand-digital">DIGITAL</span> <span class="brand-edunova">EDUNOVA</span></h3>
            <p class="footer-description">Virtual Classroom Management System</p>
            <p class="footer-tagline">Empowering education through technology.</p>
        </div>
        
        <div class="footer-section">
            <h4 class="footer-heading">Contact Us</h4>
            <ul class="footer-contact">
                <li><i class="fas fa-phone"></i> <a href="tel:+919876543210">+91 98765 43210</a></li>
                <li><i class="fas fa-envelope"></i> <a href="mailto:info@digitaledunova.com">info@digitaledunova.com</a></li>
                <li><i class="fas fa-map-marker-alt"></i> <a href="https://maps.google.com/?q=Connaught+Place,New+Delhi-110001" target="_blank">Connaught Place, New Delhi - 110001</a></li>
            </ul>
        </div>
        
        <div class="footer-section">
            <h4 class="footer-heading">Follow Us</h4>
            <div class="footer-social">
                <a href="https://facebook.com/digitaledunova" target="_blank" title="Facebook"><i class="fab fa-facebook"></i></a>
                <a href="https://twitter.com/digitaledunova" target="_blank" title="Twitter"><i class="fab fa-twitter"></i></a>
                <a href="https://linkedin.com/company/digitaledunova" target="_blank" title="LinkedIn"><i class="fab fa-linkedin"></i></a>
                <a href="https://instagram.com/digitaledunova" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="https://youtube.com/digitaledunova" target="_blank" title="YouTube"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
        
        <div class="footer-section">
            <h4 class="footer-heading">Quick Links</h4>
            <ul class="footer-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="visitor/register.php">Register</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="admin_login.php">Admin Login</a></li>
            </ul>
        </div>
        
        <div class="footer-section">
            <h4 class="footer-heading">Feedback</h4>
            <form id="feedbackForm" class="footer-feedback">
                <input type="email" placeholder="Your Email" required>
                <textarea placeholder="Your Feedback" required></textarea>
                <button type="submit" class="btn btn-primary">Submit Feedback</button>
            </form>
        </div>
    </div>
    
    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> DIGITAL EDUNOVA. All rights reserved.</p>
    </div>
</footer>

<script src="includes/assets/js/theme.js"></script>
<script>
// Create floating particles
function createParticles() {
    const particlesContainer = document.getElementById('particles');
    const particleCount = 50;
    
    for (let i = 0; i < particleCount; i++) {
        const particle = document.createElement('div');
        particle.className = 'particle';
        particle.style.left = Math.random() * 100 + '%';
        particle.style.animationDuration = (Math.random() * 20 + 10) + 's';
        particle.style.animationDelay = (Math.random() * 10) + 's';
        particle.style.width = (Math.random() * 10 + 5) + 'px';
        particle.style.height = particle.style.width;
        particlesContainer.appendChild(particle);
    }
}

// Initialize particles on page load
document.addEventListener('DOMContentLoaded', function() {
    createParticles();
    
    // Theme toggle functionality
    const themeToggle = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');
    
    // Check for saved theme preference
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark') {
        document.body.classList.add('dark-theme');
        themeIcon.classList.remove('fa-moon');
        themeIcon.classList.add('fa-sun');
    }
    
    themeToggle.addEventListener('click', function() {
        document.body.classList.toggle('dark-theme');
        const isDark = document.body.classList.contains('dark-theme');
        
        if (isDark) {
            themeIcon.classList.remove('fa-moon');
            themeIcon.classList.add('fa-sun');
            localStorage.setItem('theme', 'dark');
        } else {
            themeIcon.classList.remove('fa-sun');
            themeIcon.classList.add('fa-moon');
            localStorage.setItem('theme', 'light');
        }
    });
    
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const searchResults = document.getElementById('searchResults');
    let searchTimeout;
    
    searchInput.addEventListener('input', function() {
        const query = this.value.trim();
        
        clearTimeout(searchTimeout);
        
        if (query.length < 2) {
            searchResults.classList.remove('active');
            return;
        }
        
        searchTimeout = setTimeout(function() {
            performSearch(query);
        }, 300);
    });
    
    // Hide search results when clicking outside
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.classList.remove('active');
        }
    });
});

function performSearch(query) {
    const searchResults = document.getElementById('searchResults');
    
    fetch('search.php?q=' + encodeURIComponent(query))
        .then(response => response.json())
        .then(data => {
            if (data.length === 0) {
                searchResults.innerHTML = '<div class="search-result-item"><p>No results found</p></div>';
            } else {
                let html = '';
                data.forEach(item => {
                    html += '<div class="search-result-item" onclick="handleSearchClick(\'' + item.type + '\', ' + item.id + ')">';
                    html += '<h4>' + item.title + '</h4>';
                    html += '<p>' + item.description + '</p>';
                    html += '<span class="type">' + item.type + '</span>';
                    html += '</div>';
                });
                searchResults.innerHTML = html;
            }
            searchResults.classList.add('active');
        })
        .catch(error => {
            console.error('Search error:', error);
        });
}

function handleSearchClick(type, id) {
    const searchResults = document.getElementById('searchResults');
    searchResults.classList.remove('active');
    document.getElementById('searchInput').value = '';
    
    // Redirect based on type
    switch(type) {
        case 'course':
            window.location.href = 'visitor/register.php';
            break;
        case 'material':
            window.location.href = 'login.php';
            break;
        case 'batch':
            window.location.href = 'login.php';
            break;
        default:
            window.location.href = 'index.php';
    }
}

// Feedback form handler
document.getElementById('feedbackForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    alert('Thank you for your feedback!');
    this.reset();
});

// Smooth scroll for scroll indicator
document.querySelector('.scroll-indicator')?.addEventListener('click', function() {
    window.scrollTo({
        top: window.innerHeight,
        behavior: 'smooth'
    });
});

// Scroll Reveal Animation
function reveal() {
    var reveals = document.querySelectorAll('.reveal, .slide-in-left, .slide-in-right, .scale-in, .rotate-in');
    
    for (var i = 0; i < reveals.length; i++) {
        var windowHeight = window.innerHeight;
        var elementTop = reveals[i].getBoundingClientRect().top;
        var elementVisible = 150;
        
        if (elementTop < windowHeight - elementVisible) {
            reveals[i].classList.add('active');
        }
    }
}

window.addEventListener('scroll', reveal);
reveal(); // Trigger on load

// Parallax Effect
document.addEventListener('mousemove', function(e) {
    const parallaxElements = document.querySelectorAll('.parallax');
    const mouseX = e.clientX / window.innerWidth;
    const mouseY = e.clientY / window.innerHeight;
    
    parallaxElements.forEach(function(element) {
        const speed = element.getAttribute('data-speed') || 20;
        const x = (window.innerWidth - e.pageX * speed) / 100;
        const y = (window.innerHeight - e.pageY * speed) / 100;
        element.style.transform = `translateX(${x}px) translateY(${y}px)`;
    });
});

// Tilt Effect on Cards
document.querySelectorAll('.tilt-card').forEach(function(card) {
    card.addEventListener('mousemove', function(e) {
        const rect = card.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        const centerX = rect.width / 2;
        const centerY = rect.height / 2;
        const rotateX = (y - centerY) / 10;
        const rotateY = (centerX - x) / 10;
        
        card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
    });
    
    card.addEventListener('mouseleave', function() {
        card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0)';
    });
});

// Add animation classes to elements
document.addEventListener('DOMContentLoaded', function() {
    // Add reveal class to sections
    document.querySelectorAll('.premium-features, .premium-courses').forEach(function(section) {
        section.classList.add('reveal');
    });
    
    // Add tilt effect to cards
    document.querySelectorAll('.feature-card-premium, .course-card-premium').forEach(function(card) {
        card.classList.add('tilt-card');
    });
    
    // Add glow effect to buttons
    document.querySelectorAll('.hero-button, .btn-primary').forEach(function(btn) {
        btn.classList.add('glow', 'shine');
    });
    
    // Add floating animation to icons
    document.querySelectorAll('.feature-icon-premium').forEach(function(icon) {
        icon.classList.add('floating');
    });
});
</script>
</body>
</html>
