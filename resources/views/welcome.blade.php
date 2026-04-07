<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="PT INKA Multi Solusi - Platform Kerja Sama Vendor untuk Industri Perkeretaapian">
    <meta name="keywords" content="INKA, vendor registration, partnership, railway, manufacturing, kerja sama">
    
    <title>PT INKA Multi Solusi - Vendor Partnership Platform</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900&display=swap" rel="stylesheet" />
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        /* Reset & Base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #ffffff;
            color: #1e1e1e;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #dc2626, #000000);
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #b91c1c, #1f2937);
        }
        
        /* Navigation */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            z-index: 1000;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.05);
            border-bottom: 1px solid rgba(220, 38, 38, 0.1);
        }
        
        .nav-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 80px;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* logo image */
        .logo-img {
            height: 42px;
            width: auto;
        }

        .nav-links {
            display: flex;
            gap: 32px;
        }
        
        .nav-links a {
            text-decoration: none;
            color: #4b5563;
            font-weight: 500;
            font-size: 15px;
            transition: color 0.3s ease;
            position: relative;
        }
        
        .nav-links a:hover {
            color: #dc2626;
        }
        
        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(to right, #dc2626, #000000);
            transition: width 0.3s ease;
        }
        
        .nav-links a:hover::after {
            width: 100%;
        }
        
        .nav-buttons {
            display: flex;
            gap: 12px;
        }
        
        .btn-login {
            padding: 10px 24px;
            border: 1px solid #e5e7eb;
            border-radius: 50px;
            color: #4b5563;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-login:hover {
            border-color: #dc2626;
            color: #dc2626;
            transform: translateY(-2px);
        }
        
        .btn-register {
            padding: 10px 24px;
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            border-radius: 50px;
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(220, 38, 38, 0.4);
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            margin-top: 80px;
        }
        
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 60px 24px;
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #f9fafb, #ffffff);
            padding: 60px 0;
        }
        
        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }
        
        .hero-badge {
            display: inline-flex;
            align-items: center;
            background: rgba(220, 38, 38, 0.1);
            padding: 8px 16px;
            border-radius: 50px;
            margin-bottom: 24px;
            border: 1px solid rgba(220, 38, 38, 0.2);
        }
        
        .hero-badge span {
            width: 8px;
            height: 8px;
            background: #dc2626;
            border-radius: 50%;
            margin-right: 8px;
            animation: pulse 2s infinite;
        }
        
        .hero-badge p {
            color: #dc2626;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .hero h1 {
            font-size: 48px;
            font-weight: 900;
            line-height: 1.2;
            margin-bottom: 24px;
            color: #111827;
        }
        
        .hero h1 span {
            background: linear-gradient(135deg, #dc2626, #000000);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: block;
        }
        
        .hero p {
            font-size: 18px;
            color: #6b7280;
            margin-bottom: 32px;
            line-height: 1.7;
        }
        
        .hero-stats {
            display: flex;
            gap: 48px;
        }
        
        .stat-item {
            text-align: left;
        }
        
        .stat-number {
            font-size: 36px;
            font-weight: 800;
            color: #dc2626;
            line-height: 1;
        }
        
        .stat-label {
            font-size: 14px;
            color: #6b7280;
            margin-top: 4px;
        }
        
        .hero-image {
            position: relative;
            text-align: center;
        }
        
        .hero-image img {
            width: 100%;
            max-width: 260px;
            height: auto;
            border-radius: 0;
            box-shadow: none;
            border: none;
            background: transparent;
        }

        
        /* Section Headers */
        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .section-subtitle {
            color: #dc2626;
            font-size: 16px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }
        
        .section-title {
            font-size: 42px;
            font-weight: 800;
            color: #111827;
            margin-bottom: 16px;
        }
        
        .section-title span {
            background: linear-gradient(135deg, #dc2626, #000000);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .section-divider {
            width: 80px;
            height: 4px;
            background: linear-gradient(to right, #dc2626, #000000);
            margin: 0 auto;
            border-radius: 2px;
        }
        
        /* Company Profile */
        .profile-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 60px;
            align-items: start;
        }
        
        .profile-text {
            background: #f9fafb;
            padding: 40px;
            border-radius: 24px;
            border: 1px solid #e5e7eb;
            position: relative;
            overflow: hidden;
        }
        
        .profile-text::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(to bottom, #dc2626, #000000);
        }
        
        .profile-text p {
            font-size: 18px;
            line-height: 1.8;
            color: #374151;
            margin-bottom: 24px;
        }
        
        .profile-highlight {
            background: linear-gradient(135deg, #fee2e2, #fff5f5);
            padding: 24px;
            border-radius: 16px;
            border-left: 4px solid #dc2626;
        }
        
        .profile-highlight p {
            margin: 0;
            color: #7f1d1d;
            font-weight: 500;
            font-style: italic;
        }
        
        .profile-facts {
            background: white;
            padding: 40px;
            border-radius: 24px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.1);
        }
        
        .fact-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .fact-item:last-child {
            border-bottom: none;
        }
        
        .fact-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #fee2e2, #ffffff);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #fecaca;
        }
        
        .fact-icon i {
            font-size: 20px;
            color: #dc2626;
        }
        
        .fact-content h4 {
            font-size: 18px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 4px;
        }
        
        .fact-content p {
            font-size: 14px;
            color: #6b7280;
        }
        
        /* Vision Mission */
        .vm-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
        
        .vm-card {
            background: white;
            padding: 40px;
            border-radius: 24px;
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .vm-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px -15px rgba(220, 38, 38, 0.2);
            border-color: #dc2626;
        }
        
        .vm-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(to right, #dc2626, #000000);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }
        
        .vm-card:hover::before {
            transform: scaleX(1);
        }
        
        .vm-icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #fee2e2, #ffffff);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
            border: 1px solid #fecaca;
        }
        
        .vm-icon i {
            font-size: 28px;
            color: #dc2626;
        }
        
        .vm-card h3 {
            font-size: 28px;
            font-weight: 800;
            color: #111827;
            margin-bottom: 20px;
        }
        
        .vm-card p {
            font-size: 18px;
            line-height: 1.8;
            color: #4b5563;
        }
        
        .mission-list {
            list-style: none;
            margin-top: 24px;
        }
        
        .mission-item {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 20px;
            padding: 12px;
            background: #f9fafb;
            border-radius: 12px;
            transition: all 0.3s ease;
        }
        
        .mission-item:hover {
            background: #fee2e2;
            transform: translateX(5px);
        }
        
        .mission-bullet {
            width: 28px;
            height: 28px;
            background: #dc2626;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .mission-bullet i {
            color: white;
            font-size: 14px;
        }
        
        .mission-item p {
            font-size: 16px;
            color: #374151;
            line-height: 1.6;
            margin: 0;
        }
        
        /* Partnership Steps */
        .partnership {
            background: linear-gradient(135deg, #f9fafb, #ffffff);
            padding: 60px 0;
        }
        
        .steps-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 20px;
            margin-top: 40px;
            position: relative;
        }
        
        .steps-grid::before {
            content: '';
            position: absolute;
            top: 60px;
            left: 10%;
            right: 10%;
            height: 2px;
            background: linear-gradient(to right, #dc2626, #000000);
            z-index: 0;
        }
        
        .step-card {
            background: white;
            padding: 30px 20px;
            border-radius: 20px;
            border: 1px solid #e5e7eb;
            position: relative;
            z-index: 1;
            transition: all 0.3s ease;
            text-align: center;
        }
        
        .step-card:hover {
            transform: translateY(-10px);
            border-color: #dc2626;
            box-shadow: 0 20px 40px -15px rgba(220, 38, 38, 0.2);
        }
        
        .step-number {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-weight: 800;
            font-size: 20px;
            border: 3px solid white;
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
        }
        
        .step-icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #fee2e2, #ffffff);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            border: 1px solid #fecaca;
        }
        
        .step-icon i {
            font-size: 24px;
            color: #dc2626;
        }
        
        .step-card h3 {
            font-size: 18px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 12px;
        }
        
        .step-card p {
            font-size: 14px;
            color: #6b7280;
            line-height: 1.6;
        }
        
        .step-status {
            margin-top: 15px;
            padding: 6px 12px;
            background: #f0fdf4;
            color: #166534;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        
        /* Benefits */
        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-top: 40px;
        }
        
        .benefit-card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
        }
        
        .benefit-card:hover {
            transform: translateY(-5px);
            border-color: #dc2626;
            box-shadow: 0 20px 40px -15px rgba(220, 38, 38, 0.2);
        }
        
        .benefit-icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #fee2e2, #ffffff);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            border: 1px solid #fecaca;
        }
        
        .benefit-icon i {
            font-size: 28px;
            color: #dc2626;
        }
        
        .benefit-card h3 {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 12px;
        }
        
        .benefit-card p {
            font-size: 15px;
            color: #6b7280;
            line-height: 1.6;
        }
        
        /* FAQ Section */
        .faq-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-top: 40px;
        }
        
        .faq-item {
            background: white;
            padding: 24px;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
        }
        
        .faq-item:hover {
            border-color: #dc2626;
        }
        
        .faq-question {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }
        
        .faq-question i {
            color: #dc2626;
            font-size: 20px;
        }
        
        .faq-question h4 {
            font-size: 16px;
            font-weight: 700;
            color: #111827;
        }
        
        .faq-item p {
            font-size: 14px;
            color: #6b7280;
            line-height: 1.6;
            margin-left: 32px;
        }
        
        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, #000000, #1f2937);
            border-radius: 24px;
            padding: 60px;
            text-align: center;
            color: white;
        }
        
        .cta-section h2 {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 16px;
        }
        
        .cta-section h2 span {
            color: #dc2626;
        }
        
        .cta-section p {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 32px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .cta-buttons {
            display: flex;
            gap: 16px;
            justify-content: center;
        }
        
        .btn-primary {
            padding: 16px 32px;
            background: #dc2626;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 2px solid #dc2626;
        }
        
        .btn-primary:hover {
            background: #b91c1c;
            border-color: #b91c1c;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(220, 38, 38, 0.4);
        }
        
        .btn-outline {
            padding: 16px 32px;
            border: 2px solid white;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-outline:hover {
            background: white;
            color: #000000;
            transform: translateY(-2px);
        }
        
        /* Footer */
        .footer {
            background: #111827;
            color: white;
            padding: 60px 0 30px;
            margin-top: 60px;
        }
        
        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 40px;
            margin-bottom: 40px;
        }
        
        .footer-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }
        
        .footer-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .footer-logo-img {
            width: 48px;
            height: 48px;
            object-fit: contain;
            
            background: white;
            padding: 6px;
            border-radius: 10px;

            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .footer-logo-text h3 {
            font-size: 18px;
            font-weight: 700;
            color: white;
            margin: 0;
        }

        .footer-logo-text p {
            font-size: 12px;
            color: #9ca3af;
            margin: 0;
        }

        
        .footer-logo-text h3 {
            font-size: 18px;
            font-weight: 800;
            color: white;
        }
        
        .footer-logo-text p {
            font-size: 11px;
            color: #9ca3af;
        }
        
        .footer-about {
            color: #9ca3af;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 20px;
        }
        
        .footer-social {
            display: flex;
            gap: 12px;
        }
        
        .footer-social a {
            width: 36px;
            height: 36px;
            background: #1f2937;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9ca3af;
            transition: all 0.3s ease;
        }
        
        .footer-social a:hover {
            background: #dc2626;
            color: white;
            transform: translateY(-3px);
        }
        
        .footer h4 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 20px;
            color: white;
        }
        
        .footer-links {
            list-style: none;
        }
        
        .footer-links li {
            margin-bottom: 12px;
        }
        
        .footer-links a {
            color: #9ca3af;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s ease;
        }
        
        .footer-links a:hover {
            color: #dc2626;
        }
        
        .footer-contact li {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
            color: #9ca3af;
            font-size: 14px;
        }
        
        .footer-contact i {
            color: #dc2626;
            width: 20px;
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid #1f2937;
            color: #9ca3af;
            font-size: 13px;
        }
        
        /* Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .hero-grid,
            .profile-grid {
                grid-template-columns: 1fr;
            }
            
            .steps-grid {
                grid-template-columns: repeat(3, 1fr);
            }
            
            .steps-grid::before {
                display: none;
            }
            
            .benefits-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .footer-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            
            .hero h1 {
                font-size: 36px;
            }
            
            .section-title {
                font-size: 32px;
            }
            
            .vm-grid,
            .steps-grid,
            .benefits-grid,
            .faq-grid {
                grid-template-columns: 1fr;
            }
            
            .cta-buttons {
                flex-direction: column;
            }
            
            .footer-grid {
                grid-template-columns: 1fr;
            }
            
            .cta-section {
                padding: 40px 20px;
            }
            
            .cta-section h2 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">
                <img src="/images/iconims.png" alt="IMS Logo" class="logo-img">
            </div>

            
            <div class="nav-links">
                <a href="#home">Home</a>
                <a href="#profile">Profile</a>
                <a href="#vision">Vision & Misi</a>
                <a href="#steps">Panduan</a>
                <a href="#contact">Kontak</a>
            </div>
            
            <div class="nav-buttons">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-register">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-login">
                        <i class="fas fa-sign-in-alt"></i> Log in
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-register">
                            <i class="fas fa-user-plus"></i> Register
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        
        <!-- Hero Section -->
        <section id="home" class="hero">
            <div class="container">
                <div class="hero-grid">
                    <div data-aos="fade-right">
                        <h1>
                            Mitra Strategis
                            <span>Industri Perkeretaapian</span>
                        </h1>
                        <p>Platform kerja sama vendor resmi PT INKA Multi Solusi - Anak perusahaan PT Industri Kereta Api (Persero)</p>
                        
                        <div class="hero-stats">
                            <div class="stat-item">
                                <div class="stat-number">25+</div>
                                <div class="stat-label">Tahun Pengalaman</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">100+</div>
                                <div class="stat-label">Mitra Vendor</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">500+</div>
                                <div class="stat-label">Proyek</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="hero-image" data-aos="fade-left">
                        <img src="{{ asset('images/iconims.png') }}" alt="INKA Multi Solusi">
                    </div>
                </div>
            </div>
        </section>

        <!-- Company Profile -->
        <section id="profile" class="container">
            <div class="section-header" data-aos="fade-up">
                <div class="section-subtitle">Company Profile</div>
                <h2 class="section-title">Tentang <span>INKA Multi Solusi</span></h2>
                <div class="section-divider"></div>
            </div>
            
            <div class="profile-grid">
                <div class="profile-text" data-aos="fade-right">
                    <p><strong>PT INKA Multi Solusi</strong> adalah anak perusahaan PT Industri Kereta Api (Persero) yang bergerak di bidang jasa manufaktur produk perkeretaapian dan transportasi darat. Didukung dengan sumberdaya yang memiliki kompetensi sesuai bidangnya, PT INKA Multi Solusi telah menunjukkan kontribusinya dan siap untuk bersaing di pasar industri produk perkeretaapian dan transportasi darat.</p>
                    
                    <p>Sebagai bagian dari INKA Group, kami berkomitmen untuk memberikan solusi manufaktur terbaik dengan standar kualitas internasional, inovasi teknologi, dan pelayanan purna jual yang responsif. Kami membuka kesempatan kerja sama dengan vendor-vendor terpercaya untuk bersama-sama memajukan industri perkeretaapian Indonesia.</p>
                    
                    <div class="profile-highlight">
                        <p>"Berkomitmen pada keunggulan dalam manufaktur komponen kereta api dengan jaminan kualitas dan layanan purna jual yang responsif."</p>
                    </div>
                </div>
                
                <div class="profile-facts" data-aos="fade-left">
                    <h3 style="font-size: 24px; font-weight: 800; margin-bottom: 24px; color: #111827;">Fakta Perusahaan</h3>
                    
                    <div class="fact-item">
                        <div class="fact-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="fact-content"> 
                            <h4>Tahun Berdiri</h4>
                            <p>---</p>
                        </div>
                    </div>
                    
                    <div class="fact-item">
                        <div class="fact-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="fact-content">
                            <h4>Perusahaan Induk</h4>
                            <p>PT INKA (Persero)</p>
                        </div>
                    </div>
                    
                    <div class="fact-item">
                        <div class="fact-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <div class="fact-content">
                            <h4>Sertifikasi</h4>
                            <p>---</p>
                        </div>
                    </div>
                    
                    <div class="fact-item">
                        <div class="fact-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <div class="fact-content">
                            <h4>Status</h4>
                            <p>--</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Vision & Mission -->
        <section id="vision" class="container">
            <div class="section-header" data-aos="fade-up">
                <div class="section-subtitle">Our Direction</div>
                <h2 class="section-title">Visi & <span>Misi</span></h2>
                <div class="section-divider"></div>
            </div>
            
            <div class="vm-grid">
                <!-- Vision Card -->
                <div class="vm-card" data-aos="fade-right">
                    <div class="vm-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3>Visi</h3>
                    <p>Menjadi Perusahaan Manufaktur Komponen Kereta Api yang Unggul di Indonesia</p>
                </div>
                
                <!-- Mission Card -->
                <div class="vm-card" data-aos="fade-left">
                    <div class="vm-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3>Misi</h3>
                    <ul class="mission-list">
                        <li class="mission-item">
                            <div class="mission-bullet">
                                <i class="fas fa-check"></i>
                            </div>
                            <p>Mengembangkan industri komponen kereta api yang berkualitas dan kompetitif dengan jaminan purna jual yang responsif.</p>
                        </li>
                        <li class="mission-item">
                            <div class="mission-bullet">
                                <i class="fas fa-check"></i>
                            </div>
                            <p>Menjadi mitra strategis bagi para pelaku industri komponen kereta api di Indonesia.</p>
                        </li>
                        <li class="mission-item">
                            <div class="mission-bullet">
                                <i class="fas fa-check"></i>
                            </div>
                            <p>Membangun sumber daya yang berorientasi pada perkembangan teknologi.</p>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Partnership Steps -->
        <section id="steps" class="partnership">
            <div class="container">
                <div class="section-header" data-aos="fade-up">
                    <div class="section-subtitle">Panduan Kerja Sama</div>
                    <h2 class="section-title">Langkah <span>Menjadi Mitra</span></h2>
                    <div class="section-divider"></div>
                    <p style="margin-top: 20px; color: #6b7280; max-width: 600px; margin-left: auto; margin-right: auto;">
                        Ikuti langkah-langkah berikut untuk memulai kerja sama dengan PT INKA Multi Solusi
                    </p>
                </div>
                
                <div class="steps-grid">
                    <!-- Step 1 -->
                    <div class="step-card" data-aos="fade-up" data-aos-delay="100">
                        <div class="step-number">1</div>
                        <div class="step-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h3>Registrasi Akun</h3>
                        <p>Buat akun vendor dengan mengisi data diri dan email aktif</p>
                        <div class="step-status">
                            <i class="fas fa-clock"></i> 5 Menit
                        </div>
                    </div>
                    
                    <!-- Step 2 -->
                    <div class="step-card" data-aos="fade-up" data-aos-delay="200">
                        <div class="step-number">2</div>
                        <div class="step-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <h3>Isi Profil Vendor</h3>
                        <p>Lengkapi profil perusahaan, NPWP, dan dokumen pendukung</p>
                        <div class="step-status">
                            <i class="fas fa-clock"></i> 15 Menit
                        </div>
                    </div>
                    
                    <!-- Step 3 -->
                    <div class="step-card" data-aos="fade-up" data-aos-delay="300">
                        <div class="step-number">3</div>
                        <div class="step-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h3>Verifikasi oleh Staff</h3>
                        <p>Tim kami akan memverifikasi kelengkapan dan keabsahan data</p>
                        <div class="step-status">
                            <i class="fas fa-calendar"></i> 1-2 Hari
                        </div>
                    </div>
                    
                    <!-- Step 4 -->
                    <div class="step-card" data-aos="fade-up" data-aos-delay="400">
                        <div class="step-number">4</div>
                        <div class="step-icon">
                            <i class="fas fa-file-signature"></i>
                        </div>
                        <h3>Ajukan Kerja Sama</h3>
                        <p>Buat pengajuan kerja sama dengan melampirkan dokumen proposal</p>
                        <div class="step-status">
                            <i class="fas fa-clock"></i> 20 Menit
                        </div>
                    </div>
                    
                    <!-- Step 5 -->
                    <div class="step-card" data-aos="fade-up" data-aos-delay="500">
                        <div class="step-number">5</div>
                        <div class="step-icon">
                            <i class="fas fa-file-contract"></i>
                        </div>
                        <h3>Verifikasi Surat</h3>
                        <p>Staff akan mereview dan menyetujui pengajuan kerja sama</p>
                        <div class="step-status">
                            <i class="fas fa-calendar"></i> 2-3 Hari
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Benefits -->
        <section class="container">
            <div class="section-header" data-aos="fade-up">
                <div class="section-subtitle">Keuntungan</div>
                <h2 class="section-title">Mengapa <span>Bermitra?</span></h2>
                <div class="section-divider"></div>
            </div>
            
            <div class="benefits-grid">
                <div class="benefit-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="benefit-icon">
                        <i class="fas fa-network-wired"></i>
                    </div>
                    <h3>Jaringan Luas</h3>
                    <p>Terhubung dengan ekosistem BUMN dan industri perkeretaapian nasional</p>
                </div>
                
                <div class="benefit-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="benefit-icon">
                        <i class="fas fa-file-contract"></i>
                    </div>
                    <h3>Kontrak Jangka Panjang</h3>
                    <p>Peluang kerja sama berkelanjutan dengan proyek-proyek strategis</p>
                </div>
                
                <div class="benefit-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="benefit-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Pertumbuhan Bisnis</h3>
                    <p>Meningkatkan kapabilitas dan portofolio perusahaan Anda</p>
                </div>
            </div>
        </section>

        <!-- FAQ -->
        <section class="container">
            <div class="section-header" data-aos="fade-up">
                <div class="section-subtitle">FAQ</div>
                <h2 class="section-title">Pertanyaan <span>Umum</span></h2>
                <div class="section-divider"></div>
            </div>
            
            <div class="faq-grid">
                <div class="faq-item" data-aos="fade-up" data-aos-delay="100">
                    <div class="faq-question">
                        <i class="fas fa-question-circle"></i>
                        <h4>Apa saja persyaratan menjadi vendor?</h4>
                    </div>
                    <p>NPWP, akta perusahaan, SIUP, TDP, dan dokumen pendukung lainnya sesuai bidang usaha.</p>
                </div>
                
                <div class="faq-item" data-aos="fade-up" data-aos-delay="200">
                    <div class="faq-question">
                        <i class="fas fa-question-circle"></i>
                        <h4>Berapa lama proses verifikasi?</h4>
                    </div>
                    <p>Verifikasi profil vendor memakan waktu 1-2 hari kerja setelah dokumen lengkap.</p>
                </div>
                
                <div class="faq-item" data-aos="fade-up" data-aos-delay="300">
                    <div class="faq-question">
                        <i class="fas fa-question-circle"></i>
                        <h4>Apakah ada biaya pendaftaran?</h4>
                    </div>
                    <p>Tidak, pendaftaran vendor di PT INKA Multi Solusi GRATIS dan tanpa biaya apapun.</p>
                </div>
                
                <div class="faq-item" data-aos="fade-up" data-aos-delay="400">
                    <div class="faq-question">
                        <i class="fas fa-question-circle"></i>
                        <h4>Bagaimana cara melacak pengajuan?</h4>
                    </div>
                    <p>Anda dapat melacak status pengajuan melalui dashboard vendor setelah login.</p>
                </div>
            </div>
        </section>

        <!-- Call to Action -->
        <section class="container">
            <div class="cta-section" data-aos="zoom-in">
                <h2>Siap Menjadi <span>Mitra Kami?</span></h2>
                <p>Bergabunglah dengan jaringan vendor terpercaya PT INKA Multi Solusi dan bersama-sama memajukan industri perkeretaapian Indonesia.</p>
                <div class="cta-buttons">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn-primary">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn-primary">
                            <i class="fas fa-user-plus"></i> Daftar Sekarang
                        </a>
                        <a href="{{ route('login') }}" class="btn-outline">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    @endauth
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer" id="contact">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <div class="footer-logo">
                        <img src="{{ asset('images/iconims.png') }}" alt="INKA Multi Solusi Logo" class="footer-logo-img">
                        <div class="footer-logo-text">
                            <h3>INKA Multi Solusi</h3>
                            <p>Vendor Partnership Platform</p>
                        </div>
                    </div>
                    <p class="footer-about">
                        Anak perusahaan PT Industri Kereta Api (Persero) yang bergerak di bidang jasa manufaktur produk perkeretaapian dan transportasi darat.
                    </p>
                    <div class="footer-social">
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                
                <div>
                    <h4>Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#profile">Profile</a></li>
                        <li><a href="#vision">Visi & Misi</a></li>
                        <li><a href="#steps">Panduan</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4>Informasi</h4>
                    <ul class="footer-links">
                        <li><a href="#">Syarat & Ketentuan</a></li>
                        <li><a href="#">Kebijakan Privasi</a></li>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Bantuan</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4>Kontak</h4>
                    <ul class="footer-contact">
                        <li><i class="fas fa-map-marker-alt"></i> Jl. Teknologi No. 123, Jakarta Selatan</li>
                        <li><i class="fas fa-phone"></i> (021) 1234-5678</li>
                        <li><i class="fas fa-envelope"></i> vendor@inkamultisolusi.co.id</li>
                        <li><i class="fas fa-clock"></i> Senin - Jumat, 08:00 - 17:00</li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} PT INKA Multi Solusi. All rights reserved. | Platform Kerja Sama Vendor v1.0</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });
    </script>
</body>
</html>