<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Professional VAT Tax Management System - Streamline your tax compliance and financial operations">

        <title>VAT Pro - Professional Tax Management System</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
        
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <style>
            /* Custom VAT Pro Styles */
            :root {
                --primary-color: #059669;
                --primary-dark: #047857;
                --primary-light: #10b981;
                --secondary-color: #1e293b;
                --accent-color: #7c3aed;
                --background-light: #f8fafc;
                --background-dark: #0f172a;
                --text-dark: #1e293b;
                --text-light: #64748b;
                --white: #ffffff;
                --border-color: #e2e8f0;
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Instrument Sans', sans-serif;
                background: linear-gradient(135deg, var(--background-light) 0%, #f1f5f9 100%);
                color: var(--text-dark);
                min-height: 100vh;
                line-height: 1.6;
            }

            .dark-mode {
                background: linear-gradient(135deg, var(--background-dark) 0%, #1e293b 100%);
                color: var(--white);
            }

            .container {
                max-width: 1200px;
                margin: 0 auto;
                padding: 0 20px;
            }

            /* Header & Navigation */
            .header {
                padding: 1.5rem 0;
                background: rgba(255, 255, 255, 0.8);
                backdrop-filter: blur(10px);
                border-bottom: 1px solid var(--border-color);
                position: sticky;
                top: 0;
                z-index: 100;
            }

            .dark-mode .header {
                background: rgba(15, 23, 42, 0.8);
                border-bottom-color: #334155;
            }

            .nav {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .logo {
                display: flex;
                align-items: center;
                gap: 12px;
                font-size: 1.5rem;
                font-weight: 700;
                color: var(--primary-color);
                text-decoration: none;
            }

            .logo-icon {
                width: 40px;
                height: 40px;
                background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 1.2rem;
            }

            .nav-links {
                display: flex;
                gap: 2rem;
                align-items: center;
            }

            .nav-link {
                color: var(--text-dark);
                text-decoration: none;
                font-weight: 500;
                transition: color 0.3s ease;
                position: relative;
            }

            .dark-mode .nav-link {
                color: var(--white);
            }

            .nav-link:hover {
                color: var(--primary-color);
            }

            .nav-link::after {
                content: '';
                position: absolute;
                bottom: -5px;
                left: 0;
                width: 0;
                height: 2px;
                background: var(--primary-color);
                transition: width 0.3s ease;
            }

            .nav-link:hover::after {
                width: 100%;
            }

            .auth-buttons {
                display: flex;
                gap: 1rem;
            }

            .btn {
                padding: 0.75rem 1.5rem;
                border-radius: 8px;
                font-weight: 600;
                text-decoration: none;
                transition: all 0.3s ease;
                border: none;
                cursor: pointer;
                font-size: 0.9rem;
            }

            .btn-outline {
                border: 2px solid var(--primary-color);
                color: var(--primary-color);
                background: transparent;
            }

            .btn-outline:hover {
                background: var(--primary-color);
                color: white;
                transform: translateY(-2px);
            }

            .btn-primary {
                background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
                color: white;
                box-shadow: 0 4px 15px rgba(5, 150, 105, 0.3);
            }

            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(5, 150, 105, 0.4);
            }

            /* Hero Section */
            .hero {
                padding: 6rem 0;
                text-align: center;
            }

            .hero-content {
                max-width: 800px;
                margin: 0 auto;
            }

            .hero-badge {
                display: inline-block;
                background: rgba(5, 150, 105, 0.1);
                color: var(--primary-color);
                padding: 0.5rem 1rem;
                border-radius: 50px;
                font-size: 0.9rem;
                font-weight: 600;
                margin-bottom: 1.5rem;
                border: 1px solid rgba(5, 150, 105, 0.2);
            }

            .dark-mode .hero-badge {
                background: rgba(5, 150, 105, 0.2);
                border-color: rgba(5, 150, 105, 0.3);
            }

            .hero-title {
                font-size: 3.5rem;
                font-weight: 700;
                line-height: 1.2;
                margin-bottom: 1.5rem;
                background: linear-gradient(135deg, var(--text-dark), var(--primary-color));
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .dark-mode .hero-title {
                background: linear-gradient(135deg, var(--white), var(--primary-light));
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }

            .hero-subtitle {
                font-size: 1.25rem;
                color: var(--text-light);
                margin-bottom: 2.5rem;
                max-width: 600px;
                margin-left: auto;
                margin-right: auto;
            }

            .dark-mode .hero-subtitle {
                color: #cbd5e1;
            }

            .hero-buttons {
                display: flex;
                gap: 1rem;
                justify-content: center;
                margin-bottom: 3rem;
            }

            .hero-stats {
                display: flex;
                justify-content: center;
                gap: 3rem;
                margin-top: 3rem;
            }

            .stat {
                text-align: center;
            }

            .stat-number {
                font-size: 2rem;
                font-weight: 700;
                color: var(--primary-color);
                display: block;
            }

            .stat-label {
                color: var(--text-light);
                font-size: 0.9rem;
            }

            .dark-mode .stat-label {
                color: #cbd5e1;
            }

            /* Features Section */
            .features {
                padding: 5rem 0;
                background: var(--white);
            }

            .dark-mode .features {
                background: #1e293b;
            }

            .section-title {
                text-align: center;
                font-size: 2.5rem;
                font-weight: 700;
                margin-bottom: 3rem;
                color: var(--text-dark);
            }

            .dark-mode .section-title {
                color: var(--white);
            }

            .features-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                gap: 2rem;
            }

            .feature-card {
                background: var(--white);
                padding: 2rem;
                border-radius: 12px;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                border: 1px solid var(--border-color);
            }

            .dark-mode .feature-card {
                background: #334155;
                border-color: #475569;
            }

            .feature-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            }

            .feature-icon {
                width: 60px;
                height: 60px;
                background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 1.5rem;
                margin-bottom: 1.5rem;
            }

            .feature-title {
                font-size: 1.25rem;
                font-weight: 600;
                margin-bottom: 1rem;
                color: var(--text-dark);
            }

            .dark-mode .feature-title {
                color: var(--white);
            }

            .feature-description {
                color: var(--text-light);
                line-height: 1.6;
            }

            .dark-mode .feature-description {
                color: #cbd5e1;
            }

            /* CTA Section */
            .cta {
                padding: 5rem 0;
                background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
                color: white;
                text-align: center;
            }

            .cta-title {
                font-size: 2.5rem;
                font-weight: 700;
                margin-bottom: 1rem;
            }

            .cta-subtitle {
                font-size: 1.1rem;
                margin-bottom: 2rem;
                opacity: 0.9;
                max-width: 600px;
                margin-left: auto;
                margin-right: auto;
            }

            .cta-button {
                background: white;
                color: var(--primary-color);
                padding: 1rem 2rem;
                border-radius: 8px;
                text-decoration: none;
                font-weight: 600;
                display: inline-block;
                transition: transform 0.3s ease;
            }

            .cta-button:hover {
                transform: translateY(-2px);
            }

            /* Footer */
            .footer {
                background: var(--secondary-color);
                color: white;
                padding: 3rem 0;
                text-align: center;
            }

            .footer-content {
                max-width: 600px;
                margin: 0 auto;
            }

            .footer-links {
                display: flex;
                justify-content: center;
                gap: 2rem;
                margin: 2rem 0;
            }

            .footer-link {
                color: #cbd5e1;
                text-decoration: none;
                transition: color 0.3s ease;
            }

            .footer-link:hover {
                color: white;
            }

            .copyright {
                color: #94a3b8;
                font-size: 0.9rem;
            }

            /* Responsive Design */
            @media (max-width: 768px) {
                .nav-links {
                    display: none;
                }

                .hero-title {
                    font-size: 2.5rem;
                }

                .hero-buttons {
                    flex-direction: column;
                    align-items: center;
                }

                .hero-stats {
                    flex-direction: column;
                    gap: 1.5rem;
                }

                .features-grid {
                    grid-template-columns: 1fr;
                }
            }

            /* Theme Toggle */
            .theme-toggle {
                background: none;
                border: none;
                color: var(--text-dark);
                cursor: pointer;
                font-size: 1.2rem;
                padding: 0.5rem;
                border-radius: 50%;
                transition: background-color 0.3s ease;
            }

            .dark-mode .theme-toggle {
                color: var(--white);
            }

            .theme-toggle:hover {
                background: rgba(0, 0, 0, 0.1);
            }

            .dark-mode .theme-toggle:hover {
                background: rgba(255, 255, 255, 0.1);
            }
        </style>
    </head>
    <body>
        <!-- Header -->
        <header class="header">
            <div class="container">
                <nav class="nav">
                    <a href="#" class="logo">
                        <div class="logo-icon">
                            <i class="fas fa-receipt"></i>
                        </div>
                        Mini VAT System

                    </a>
                    
                    <div class="nav-links">
                        <a href="#features" class="nav-link">Features</a>
                        <a href="#solutions" class="nav-link">Solutions</a>
                        <a href="#pricing" class="nav-link">Pricing</a>
                        <a href="#about" class="nav-link">About</a>
                    </div>

                    <div class="auth-buttons">
                        <button class="theme-toggle" id="themeToggle">
                            <i class="fas fa-moon"></i>
                        </button>
                        <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">Get Started</a>
                    </div>
                </nav>
            </div>
        </header>

        <!-- Hero Section -->
        <section class="hero">
            <div class="container">
                <div class="hero-content">
                    <div class="hero-badge">
                        <i class="fas fa-shield-alt"></i> Trusted by 10,000+ Businesses
                    </div>
                    
                    <h1 class="hero-title">
                        Professional VAT & Tax Management Made Simple
                    </h1>
                    
                    <p class="hero-subtitle">
                        Streamline your tax compliance, automate calculations, and focus on growing your business with our comprehensive VAT management platform.
                    </p>

                    <div class="hero-buttons">
                        <a href="{{ route('register') }}" class="btn btn-primary">
                            <i class="fas fa-rocket"></i> Start Free Trial
                        </a>
                        <a href="#features" class="btn btn-outline">
                            <i class="fas fa-play-circle"></i> Watch Demo
                        </a>
                    </div>

                    <div class="hero-stats">
                        <div class="stat">
                            <span class="stat-number">99.9%</span>
                            <span class="stat-label">Accuracy Rate</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">50%</span>
                            <span class="stat-label">Faster Processing</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">24/7</span>
                            <span class="stat-label">Support</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section
        <section class="features" id="features">
            <div class="container">
                <h2 class="section-title">Powerful Features for Modern Businesses</h2>
                
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-calculator"></i>
                        </div>
                        <h3 class="feature-title">Automated VAT Calculations</h3>
                        <p class="feature-description">
                            Automatically calculate VAT for all your transactions with precision and compliance to local tax regulations.
                        </p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-file-invoice"></i>
                        </div>
                        <h3 class="feature-title">Smart Invoicing</h3>
                        <p class="feature-description">
                            Generate professional invoices with automatic VAT breakdown and compliance with tax authority requirements.
                        </p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3 class="feature-title">Real-time Analytics</h3>
                        <p class="feature-description">
                            Get insights into your tax liabilities, refunds, and compliance status with comprehensive dashboards.
                        </p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-sync-alt"></i>
                        </div>
                        <h3 class="feature-title">Auto Reconciliation</h3>
                        <p class="feature-description">
                            Automatically reconcile purchases, sales, and VAT returns with bank statements and accounting records.
                        </p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-shield-check"></i>
                        </div>
                        <h3 class="feature-title">Audit Trail</h3>
                        <p class="feature-description">
                            Maintain complete audit trails with version history and compliance documentation for tax authorities.
                        </p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h3 class="feature-title">Mobile Access</h3>
                        <p class="feature-description">
                            Manage your VAT operations on the go with our fully responsive mobile-friendly interface.
                        </p>
                    </div>
                </div>
            </div>
        </section> -->

        <!-- CTA Section -->
        <section class="cta">
            <div class="container">
                <h2 class="cta-title">Ready to Simplify Your VAT Management?</h2>
                <p class="cta-subtitle">
                    Join thousands of businesses that trust VAT Pro for their tax compliance needs. Start your free 14-day trial today.
                </p>
                <a href="{{ route('register') }}" class="cta-button">
                    <i class="fas fa-play"></i> Start Free Trial
                </a>
            </div>
        </section>

        <!-- Footer -->
        <!-- <footer class="footer">
            <div class="container">
                <div class="footer-content">
                    <a href="#" class="logo" style="color: white; margin-bottom: 1rem; display: inline-block;">
                        <div class="logo-icon">
                            <i class="fas fa-receipt"></i>
                        </div>
                        VAT Pro
                    </a>
                    
                    <div class="footer-links">
                        <a href="#" class="footer-link">Privacy Policy</a>
                        <a href="#" class="footer-link">Terms of Service</a>
                        <a href="#" class="footer-link">Support</a>
                        <a href="#" class="footer-link">Contact</a>
                    </div>
                    
                    <p class="copyright">
                        &copy; 2024 VAT Pro. All rights reserved. Made with <i class="fas fa-heart" style="color: #ef4444;"></i> for businesses worldwide.
                    </p>
                </div>
            </div>
        </footer>

        <script>
            // Theme Toggle Functionality
            const themeToggle = document.getElementById('themeToggle');
            const themeIcon = themeToggle.querySelector('i');
            
            // Check for saved theme or prefer-color-scheme
            const savedTheme = localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            
            if (savedTheme === 'dark') {
                document.body.classList.add('dark-mode');
                themeIcon.className = 'fas fa-sun';
            }

            themeToggle.addEventListener('click', () => {
                document.body.classList.toggle('dark-mode');
                
                if (document.body.classList.contains('dark-mode')) {
                    localStorage.setItem('theme', 'dark');
                    themeIcon.className = 'fas fa-sun';
                } else {
                    localStorage.setItem('theme', 'light');
                    themeIcon.className = 'fas fa-moon';
                }
            });

            // Smooth scrolling for navigation links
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

            // Add scroll animation to feature cards
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            // Observe feature cards
            document.querySelectorAll('.feature-card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(card);
            });
        </script> -->
    </body>
</html>