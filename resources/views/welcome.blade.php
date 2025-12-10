<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BowerGeem - نظام إدارة الصالة الرياضية</title>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f9fafb;
            color: #111827;
            line-height: 1.6;
            transition: background-color 0.3s, color 0.3s;
        }

        body.dark {
            background: #111827;
            color: #f9fafb;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Header */
        header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 50;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid #e5e7eb;
        }

        body.dark header {
            background: rgba(17, 24, 39, 0.8);
            border-bottom-color: #374151;
        }

        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
            padding: 0 1.5rem;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .logo-text {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(to right, #d97706, #f59e0b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-buttons {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .dark-toggle {
            padding: 0.5rem;
            border-radius: 8px;
            background: transparent;
            border: none;
            cursor: pointer;
            transition: background 0.2s;
        }

        .dark-toggle:hover {
            background: rgba(0, 0, 0, 0.05);
        }

        body.dark .dark-toggle:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        .btn {
            padding: 0.625rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
            display: inline-block;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(to right, #d97706, #f59e0b);
            color: white;
        }

        .btn-primary:hover {
            box-shadow: 0 10px 25px rgba(217, 119, 6, 0.3);
            transform: scale(1.05);
        }

        .btn-secondary {
            color: #4b5563;
            background: transparent;
        }

        body.dark .btn-secondary {
            color: #d1d5db;
        }

        .btn-secondary:hover {
            color: #d97706;
        }

        /* Hero Section */
        .hero {
            padding: 8rem 0 5rem;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, #fffbeb 0%, #fed7aa 100%);
            opacity: 0.5;
        }

        body.dark .hero::before {
            background: linear-gradient(135deg, #111827 0%, #1f2937 100%);
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 3rem;
            align-items: center;
            position: relative;
        }

        @media (min-width: 1024px) {
            .hero-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        .hero-content {
            text-align: center;
        }

        @media (min-width: 1024px) {
            .hero-content {
                text-align: right;
            }
        }

        .hero-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }

        @media (min-width: 768px) {
            .hero-title {
                font-size: 3rem;
            }
        }

        .hero-subtitle {
            font-size: 1.25rem;
            color: #6b7280;
            margin-bottom: 2rem;
        }

        body.dark .hero-subtitle {
            color: #d1d5db;
        }

        .hero-buttons {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            justify-content: center;
        }

        @media (min-width: 640px) {
            .hero-buttons {
                flex-direction: row;
            }
        }

        @media (min-width: 1024px) {
            .hero-buttons {
                justify-content: flex-end;
            }
        }

        .btn-large {
            padding: 1rem 2rem;
            border-radius: 12px;
            font-size: 1.125rem;
            font-weight: 700;
        }

        .btn-outline {
            background: white;
            color: #111827;
            border: 2px solid #e5e7eb;
        }

        body.dark .btn-outline {
            background: #1f2937;
            color: white;
            border-color: #374151;
        }

        .btn-outline:hover {
            border-color: #f59e0b;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .hero-image {
            position: relative;
        }

        .hero-image-wrapper {
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }

        .hero-image img {
            width: 100%;
            height: auto;
            display: block;
        }

        .hero-stat {
            position: absolute;
            bottom: -1.5rem;
            right: -1.5rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            border: 1px solid #e5e7eb;
        }

        body.dark .hero-stat {
            background: #1f2937;
            border-color: #374151;
        }

        .hero-stat-number {
            font-size: 1.875rem;
            font-weight: 700;
            color: #d97706;
        }

        body.dark .hero-stat-number {
            color: #fbbf24;
        }

        .hero-stat-label {
            font-size: 0.875rem;
            color: #6b7280;
        }

        body.dark .hero-stat-label {
            color: #9ca3af;
        }

        /* Features Section */
        .features {
            padding: 5rem 0;
            background: white;
        }

        body.dark .features {
            background: #1f2937;
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        @media (min-width: 768px) {
            .section-title {
                font-size: 2.25rem;
            }
        }

        .section-subtitle {
            font-size: 1.25rem;
            color: #6b7280;
        }

        body.dark .section-subtitle {
            color: #d1d5db;
        }

        .features-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        @media (min-width: 768px) {
            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 1024px) {
            .features-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .feature-card {
            background: #f9fafb;
            border-radius: 16px;
            padding: 2rem;
            border: 1px solid #e5e7eb;
            transition: all 0.3s;
        }

        body.dark .feature-card {
            background: #111827;
            border-color: #374151;
        }

        .feature-card:hover {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border-color: #f59e0b;
            transform: translateY(-2px);
        }

        body.dark .feature-card:hover {
            border-color: #f59e0b;
        }

        .feature-icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.875rem;
            margin-bottom: 1.5rem;
            transition: transform 0.3s;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.1);
        }

        .feature-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .feature-description {
            color: #6b7280;
            line-height: 1.75;
        }

        body.dark .feature-description {
            color: #d1d5db;
        }

        /* Gallery Section */
        .gallery {
            padding: 5rem 0;
            background: #f9fafb;
        }

        body.dark .gallery {
            background: #111827;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        @media (min-width: 768px) {
            .gallery-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 1024px) {
            .gallery-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .gallery-item {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
        }

        .gallery-item:hover {
            box-shadow: 0 20px 25px rgba(0, 0, 0, 0.15);
        }

        .gallery-item img {
            width: 100%;
            height: 256px;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .gallery-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.7), transparent);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        /* Stats Section */
        .stats {
            padding: 5rem 0;
            background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);
            color: white;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            text-align: center;
        }

        @media (min-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 1024px) {
            .stats-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1.25rem;
            opacity: 0.9;
        }

        /* CTA Section */
        .cta {
            padding: 5rem 0;
            background: white;
            text-align: center;
        }

        body.dark .cta {
            background: #1f2937;
        }

        .cta-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        @media (min-width: 768px) {
            .cta-title {
                font-size: 2.25rem;
            }
        }

        .cta-description {
            font-size: 1.25rem;
            color: #6b7280;
            margin-bottom: 2rem;
            max-width: 42rem;
            margin-left: auto;
            margin-right: auto;
        }

        body.dark .cta-description {
            color: #d1d5db;
        }

        /* Footer */
        footer {
            padding: 3rem 0;
            background: #111827;
            color: white;
            text-align: center;
        }

        body.dark footer {
            background: #000;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .footer-text {
            color: #9ca3af;
            margin-bottom: 1rem;
        }

        .footer-copyright {
            color: #6b7280;
            font-size: 0.875rem;
        }

        .hidden {
            display: none;
        }
    </style>
</head>
<body>
    
    <!-- Header -->
    <header>
        <div class="header-content container">
            <div class="logo">
                <div class="logo-icon">💪</div>
                <span class="logo-text">BowerGeem</span>
            </div>

            <div class="nav-buttons">
                <button class="dark-toggle" onclick="toggleDarkMode()">
                    <svg id="sun-icon" width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <svg id="moon-icon" class="hidden" width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </button>

               @if (Auth::check())
                 <a href="{{ url('admin') }}" class="btn btn-primary"> لوحه التحكم</a>
                   
               @else
                 <a href="{{ url('admin/login') }}" class="btn btn-secondary">تسجيل الدخول</a>
                <a href="{{ url('admin/register') }}" class="btn btn-primary">إنشاء حساب</a>
               @endif
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-grid">
                <div class="hero-content">
                    <h1 class="hero-title">
                        مرحباً بك في
                        <span class="logo-text">BowerGeem</span>
                    </h1>
                    
                    <p class="hero-subtitle">
                        نظام متكامل لإدارة الصالات الرياضية بكفاءة واحترافية
                    </p>

                    <div class="hero-buttons">
                        <a href="{{ url('admin/login') }}" class="btn btn-primary btn-large">
                            🚀 ابدأ الآن
                        </a>
                        <a href="#features" class="btn btn-outline btn-large">
                            اعرف المزيد
                        </a>
                    </div>
                </div>

                <div class="hero-image">
                    <div class="hero-image-wrapper">
                        <svg width="800" height="600" viewBox="0 0 800 600" xmlns="http://www.w3.org/2000/svg">
                            <rect width="800" height="600" fill="#f59e0b" opacity="0.1"/>
                            <circle cx="400" cy="300" r="150" fill="#d97706" opacity="0.2"/>
                            <text x="400" y="320" text-anchor="middle" font-size="120" fill="#d97706" opacity="0.3">💪</text>
                        </svg>
                    </div>
                    
                    <div class="hero-stat">
                        <div class="hero-stat-number">1000+</div>
                        <div class="hero-stat-label">عضو نشط</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">لماذا BowerGeem؟</h2>
                <p class="section-subtitle">نوفر لك كل ما تحتاجه لإدارة صالتك الرياضية بكفاءة</p>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">👥</div>
                    <h3 class="feature-title">إدارة الأعضاء</h3>
                    <p class="feature-description">
                        نظام شامل لإدارة بيانات الأعضاء، الاشتراكات، والمتابعة الدورية لتقدمهم
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3 class="feature-title">تقارير مفصلة</h3>
                    <p class="feature-description">
                        احصل على تقارير دقيقة عن الإيرادات، الحضور، والأداء العام للصالة
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📅</div>
                    <h3 class="feature-title">جدولة المواعيد</h3>
                    <p class="feature-description">
                        إدارة مواعيد التدريب والحصص الجماعية بسهولة وكفاءة
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">💰</div>
                    <h3 class="feature-title">إدارة المالية</h3>
                    <p class="feature-description">
                        تتبع المدفوعات والاشتراكات والإيرادات بشكل تلقائي ومنظم
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📱</div>
                    <h3 class="feature-title">واجهة سهلة</h3>
                    <p class="feature-description">
                        تصميم عصري وسهل الاستخدام يعمل على جميع الأجهزة
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🔒</div>
                    <h3 class="feature-title">أمان عالي</h3>
                    <p class="feature-description">
                        حماية كاملة لبيانات الأعضاء مع نظام أمان متقدم
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="stats-grid">
                <div>
                    <div class="stat-number">1000+</div>
                    <div class="stat-label">عضو نشط</div>
                </div>
                <div>
                    <div class="stat-number">50+</div>
                    <div class="stat-label">مدرب محترف</div>
                </div>
                <div>
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">دعم فني</div>
                </div>
                <div>
                    <div class="stat-number">99%</div>
                    <div class="stat-label">رضا العملاء</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="container">
            <h2 class="cta-title">جاهز للبدء؟</h2>
            <p class="cta-description">
                انضم إلى مئات الصالات الرياضية التي تستخدم BowerGeem لإدارة أعمالها بكفاءة
            </p>
            <a href="{{ url('admin/login') }}" class="btn btn-primary btn-large">
                🚀 ابدأ الآن مجاناً
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-logo">
                <div class="logo-icon">💪</div>
                <span class="logo-text">BowerGeem</span>
            </div>
            <p class="footer-text">نظام متكامل لإدارة الصالات الرياضية</p>
            <p class="footer-text">Eng: Mahmoud Elblasy</p>
            <p class="footer-copyright">© 2026 BowerGeem. جميع الحقوق محفوظة.</p>
        </div>
    </footer>

    <script>
        // Dark Mode Toggle
        function toggleDarkMode() {
            document.body.classList.toggle('dark');
            const isDark = document.body.classList.contains('dark');
            
            document.getElementById('sun-icon').classList.toggle('hidden', isDark);
            document.getElementById('moon-icon').classList.toggle('hidden', !isDark);
            
            // Save preference
            try {
                localStorage.setItem('darkMode', isDark);
            } catch (e) {
                // localStorage might not be available
            }
        }

        // Load dark mode preference on page load
        window.addEventListener('DOMContentLoaded', function() {
            try {
                const savedDarkMode = localStorage.getItem('darkMode');
                if (savedDarkMode === 'true') {
                    document.body.classList.add('dark');
                    document.getElementById('sun-icon').classList.add('hidden');
                    document.getElementById('moon-icon').classList.remove('hidden');
                }
            } catch (e) {
                // localStorage might not be available
            }
        });

        // Smooth scroll for anchor links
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