// ====================================
// 고급 HTML 템플릿 생성 엔진
// GenSpark 수준의 랜딩페이지 생성
// ====================================

/**
 * 프롬프트 심층 분석 함수
 * @param {string} prompt - 사용자 입력 프롬프트
 * @returns {Object} 분석된 정보 객체
 */
function analyzePromptAdvanced(prompt) {
    const analysis = {
        title: '',
        subtitle: '',
        target_audience: [],
        features: [],
        benefits: [],
        success_cases: [],
        process_steps: [],
        pricing_plans: [],
        colors: {
            primary: '#4299e1',
            secondary: '#f7fafc',
            accent: '#38b2ac'
        },
        style: 'professional',
        sections: []
    };

    // 타이틀 추출
    const titleMatch = prompt.match(/주제[:\s]*([^\n]+)/i) || 
                       prompt.match(/제목[:\s]*([^\n]+)/i) ||
                       prompt.match(/페이지[:\s]*([^\n]+)/i);
    if (titleMatch) {
        analysis.title = titleMatch[1].trim();
    }

    // 타깃 추출
    const targetMatch = prompt.match(/타깃[:\s]*([^\n]+)/i) ||
                        prompt.match(/대상[:\s]*([^\n]+)/i);
    if (targetMatch) {
        analysis.target_audience = targetMatch[1].split(/[,،、]/).map(t => t.trim());
    }

    // 특징 추출
    const featuresMatch = prompt.match(/특징[:\s]*([^\n]+)/i);
    if (featuresMatch) {
        analysis.features = featuresMatch[1].split(/[,،、]/).map(f => f.trim());
    }

    // 혜택 추출
    const benefitsMatch = prompt.match(/혜택[:\s]*([^\n]+)/i);
    if (benefitsMatch) {
        analysis.benefits = benefitsMatch[1].split(/[,،、]/).map(b => b.trim());
    }

    // 색상 추출
    const colorMatch = prompt.match(/#[0-9A-Fa-f]{6}/);
    if (colorMatch) {
        analysis.colors.primary = colorMatch[0];
    } else if (prompt.match(/파란색|블루|blue/i)) {
        analysis.colors.primary = '#4299e1';
    } else if (prompt.match(/빨간색|레드|red/i)) {
        analysis.colors.primary = '#e53e3e';
    } else if (prompt.match(/초록색|그린|green/i)) {
        analysis.colors.primary = '#38a169';
    }

    // 스타일 추출
    if (prompt.match(/프로페셔널|전문적|신뢰/i)) {
        analysis.style = 'professional';
    } else if (prompt.match(/모던|현대적/i)) {
        analysis.style = 'modern';
    } else if (prompt.match(/미니멀|심플/i)) {
        analysis.style = 'minimal';
    }

    // 섹션 추출
    if (prompt.match(/히어로|헤더|첫|메인/i)) {
        analysis.sections.push('hero');
    }
    if (prompt.match(/서비스|기능|특징/i)) {
        analysis.sections.push('features');
    }
    if (prompt.match(/성공.*사례|실적|포트폴리오/i)) {
        analysis.sections.push('success');
    }
    if (prompt.match(/프로세스|절차|단계|과정/i)) {
        analysis.sections.push('process');
    }
    if (prompt.match(/가격|요금|플랜|패키지/i)) {
        analysis.sections.push('pricing');
    }
    if (prompt.match(/문의|신청|컨택|contact/i)) {
        analysis.sections.push('contact');
    }

    // 기본 섹션 추가
    if (analysis.sections.length === 0) {
        analysis.sections = ['hero', 'features', 'contact'];
    }

    return analysis;
}

/**
 * 고급 HTML 생성 함수
 * @param {Object} analysis - 분석된 프롬프트 정보
 * @param {string} originalPrompt - 원본 프롬프트
 * @returns {string} 완전한 HTML 문서
 */
function generateAdvancedHTML(analysis, originalPrompt) {
    const { title, subtitle, target_audience, features, benefits, colors, style, sections } = analysis;
    
    const pageTitle = title || '전문 랜딩페이지';
    const primaryColor = colors.primary;
    const accentColor = adjustColor(primaryColor, 15);
    const darkColor = adjustColor(primaryColor, -30);

    // HTML 시작
    let html = `<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="${escapeHtml(originalPrompt.substring(0, 150))}">
    <meta name="keywords" content="랜딩페이지, ${escapeHtml(pageTitle)}, 마케팅">
    <title>${escapeHtml(pageTitle)}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard/dist/web/static/pretendard.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    
    <style>
        /* ========== Reset & Base Styles ========== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --primary-color: ${primaryColor};
            --accent-color: ${accentColor};
            --dark-color: ${darkColor};
            --text-dark: #1a202c;
            --text-medium: #4a5568;
            --text-light: #718096;
            --bg-light: #f7fafc;
            --bg-white: #ffffff;
            --border-color: #e2e8f0;
            --shadow-sm: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        body {
            font-family: 'Pretendard', 'Noto Sans KR', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            line-height: 1.7;
            color: var(--text-dark);
            background: var(--bg-white);
            overflow-x: hidden;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }
        
        .section {
            padding: 120px 0;
        }
        
        .section-title {
            font-size: 3rem;
            font-weight: 900;
            text-align: center;
            margin-bottom: 20px;
            color: var(--text-dark);
            letter-spacing: -0.02em;
        }
        
        .section-subtitle {
            font-size: 1.25rem;
            text-align: center;
            color: var(--text-medium);
            margin-bottom: 60px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        /* ========== Navigation ========== */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: var(--bg-white);
            box-shadow: var(--shadow-sm);
            z-index: 1000;
            padding: 20px 0;
            transition: all 0.3s ease;
        }
        
        .navbar.scrolled {
            box-shadow: var(--shadow-md);
        }
        
        .nav-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .nav-logo {
            font-size: 1.5rem;
            font-weight: 900;
            color: var(--primary-color);
            text-decoration: none;
        }
        
        .nav-links {
            display: flex;
            gap: 40px;
            list-style: none;
        }
        
        .nav-links a {
            color: var(--text-dark);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .nav-links a:hover {
            color: var(--primary-color);
        }

        /* ========== Hero Section ========== */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--dark-color) 100%);
            position: relative;
            overflow: hidden;
            padding-top: 80px;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="grid" width="100" height="100" patternUnits="userSpaceOnUse"><path d="M 100 0 L 0 0 0 100" fill="none" stroke="white" stroke-width="1" opacity="0.1"/></pattern></defs><rect width="100%" height="100%" fill="url(%23grid)"/></svg>');
            opacity: 0.3;
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
            color: white;
            text-align: center;
        }
        
        .hero h1 {
            font-size: 4.5rem;
            font-weight: 900;
            margin-bottom: 24px;
            line-height: 1.2;
            letter-spacing: -0.02em;
            animation: fadeInUp 1s ease;
        }
        
        .hero-subtitle {
            font-size: 1.5rem;
            margin-bottom: 40px;
            opacity: 0.95;
            font-weight: 400;
            animation: fadeInUp 1s ease 0.2s both;
        }
        
        .hero-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
            animation: fadeInUp 1s ease 0.4s both;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 18px 40px;
            font-size: 1.1rem;
            font-weight: 700;
            text-decoration: none;
            border-radius: 50px;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
        }
        
        .btn-primary {
            background: white;
            color: var(--primary-color);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }
        
        .btn-secondary {
            background: transparent;
            color: white;
            border: 2px solid white;
        }
        
        .btn-secondary:hover {
            background: white;
            color: var(--primary-color);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ========== Features Section ========== */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 40px;
            margin-top: 60px;
        }
        
        .feature-card {
            background: var(--bg-white);
            padding: 50px 40px;
            border-radius: 20px;
            text-align: center;
            box-shadow: var(--shadow-md);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid transparent;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-xl);
            border-color: var(--primary-color);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 30px;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: white;
        }
        
        .feature-title {
            font-size: 1.75rem;
            font-weight: 800;
            margin-bottom: 16px;
            color: var(--text-dark);
        }
        
        .feature-description {
            font-size: 1.1rem;
            color: var(--text-medium);
            line-height: 1.8;
        }

        /* ========== Success Cases Section ========== */
        .success-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            margin-top: 60px;
        }
        
        .success-card {
            background: var(--bg-white);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            transition: transform 0.3s;
        }
        
        .success-card:hover {
            transform: translateY(-5px);
        }
        
        .success-image {
            width: 100%;
            height: 250px;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 4rem;
        }
        
        .success-content {
            padding: 30px;
        }
        
        .success-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 12px;
        }
        
        .success-description {
            color: var(--text-medium);
            line-height: 1.8;
        }
        
        .success-metric {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid var(--border-color);
            font-size: 2rem;
            font-weight: 900;
            color: var(--primary-color);
        }

        /* ========== Process Section ========== */
        .process-timeline {
            position: relative;
            max-width: 900px;
            margin: 60px auto 0;
        }
        
        .process-step {
            display: flex;
            gap: 30px;
            margin-bottom: 50px;
            position: relative;
        }
        
        .process-step::before {
            content: '';
            position: absolute;
            left: 39px;
            top: 80px;
            width: 2px;
            height: calc(100% + 50px);
            background: var(--border-color);
        }
        
        .process-step:last-child::before {
            display: none;
        }
        
        .process-number {
            flex-shrink: 0;
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: 900;
            color: white;
            box-shadow: var(--shadow-lg);
        }
        
        .process-content {
            flex: 1;
            background: var(--bg-white);
            padding: 30px;
            border-radius: 15px;
            box-shadow: var(--shadow-md);
        }
        
        .process-title {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 12px;
            color: var(--text-dark);
        }
        
        .process-description {
            color: var(--text-medium);
            line-height: 1.8;
        }

        /* ========== Pricing Section ========== */
        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 40px;
            margin-top: 60px;
        }
        
        .pricing-card {
            background: var(--bg-white);
            border-radius: 20px;
            padding: 50px 40px;
            box-shadow: var(--shadow-lg);
            text-align: center;
            transition: all 0.3s;
            border: 3px solid transparent;
        }
        
        .pricing-card.featured {
            border-color: var(--primary-color);
            transform: scale(1.05);
        }
        
        .pricing-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-xl);
        }
        
        .pricing-badge {
            display: inline-block;
            background: var(--primary-color);
            color: white;
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 700;
            margin-bottom: 20px;
        }
        
        .pricing-name {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 16px;
        }
        
        .pricing-price {
            font-size: 3.5rem;
            font-weight: 900;
            color: var(--primary-color);
            margin-bottom: 10px;
        }
        
        .pricing-price span {
            font-size: 1.5rem;
            color: var(--text-medium);
        }
        
        .pricing-features {
            list-style: none;
            margin: 30px 0;
            text-align: left;
        }
        
        .pricing-features li {
            padding: 12px 0;
            color: var(--text-medium);
            border-bottom: 1px solid var(--border-color);
        }
        
        .pricing-features li:last-child {
            border-bottom: none;
        }
        
        .pricing-features li i {
            color: var(--primary-color);
            margin-right: 12px;
        }
        
        .pricing-button {
            width: 100%;
            margin-top: 30px;
            justify-content: center;
        }

        /* ========== Contact Section ========== */
        .contact-section {
            background: var(--bg-light);
        }
        
        .contact-form-wrapper {
            max-width: 700px;
            margin: 0 auto;
            background: var(--bg-white);
            padding: 60px;
            border-radius: 25px;
            box-shadow: var(--shadow-xl);
        }
        
        .form-group {
            margin-bottom: 30px;
        }
        
        .form-label {
            display: block;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--text-dark);
            font-size: 1.1rem;
        }
        
        .form-input,
        .form-textarea {
            width: 100%;
            padding: 18px 20px;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.3s;
            background: var(--bg-light);
        }
        
        .form-input:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            background: var(--bg-white);
            box-shadow: 0 0 0 4px rgba(66, 153, 225, 0.1);
        }
        
        .form-textarea {
            min-height: 150px;
            resize: vertical;
        }
        
        .form-button {
            width: 100%;
            padding: 20px;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.2rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: var(--shadow-lg);
        }
        
        .form-button:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-xl);
        }

        /* ========== Footer ========== */
        .footer {
            background: var(--text-dark);
            color: white;
            padding: 60px 0 30px;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }
        
        .footer-section h3 {
            font-size: 1.5rem;
            margin-bottom: 20px;
        }
        
        .footer-section p {
            color: var(--text-light);
            line-height: 1.8;
        }
        
        .footer-links {
            list-style: none;
        }
        
        .footer-links li {
            margin-bottom: 12px;
        }
        
        .footer-links a {
            color: var(--text-light);
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-links a:hover {
            color: white;
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: var(--text-light);
        }

        /* ========== Responsive Design ========== */
        @media (max-width: 768px) {
            .section {
                padding: 80px 0;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .section-subtitle {
                font-size: 1rem;
            }
            
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .nav-links {
                display: none;
            }
            
            .features-grid,
            .success-grid,
            .pricing-grid {
                grid-template-columns: 1fr;
            }
            
            .pricing-card.featured {
                transform: scale(1);
            }
            
            .contact-form-wrapper {
                padding: 40px 30px;
            }
        }
        
        @media (max-width: 480px) {
            .hero h1 {
                font-size: 2rem;
            }
            
            .btn {
                padding: 14px 30px;
                font-size: 1rem;
            }
            
            .pricing-price {
                font-size: 2.5rem;
            }
        }
    </style>
</head>
<body>
`;

    // Navigation
    html += generateNavigation(analysis);
    
    // Generate sections based on analysis
    sections.forEach(section => {
        switch(section) {
            case 'hero':
                html += generateHeroSection(analysis, originalPrompt);
                break;
            case 'features':
                html += generateFeaturesSection(analysis);
                break;
            case 'success':
                html += generateSuccessSection(analysis);
                break;
            case 'process':
                html += generateProcessSection(analysis);
                break;
            case 'pricing':
                html += generatePricingSection(analysis);
                break;
            case 'contact':
                html += generateContactSection(analysis);
                break;
        }
    });
    
    // Footer
    html += generateFooter(analysis);
    
    // Scripts
    html += `
    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        // AOS 초기화
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100,
            easing: 'ease-out-cubic'
        });
        
        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // 부드러운 스크롤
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
        
        // 폼 제출 처리
        const contactForm = document.querySelector('.contact-form');
        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // 폼 데이터 수집
                const formData = new FormData(this);
                const data = {};
                formData.forEach((value, key) => {
                    data[key] = value;
                });
                
                // 성공 메시지
                alert('✅ 신청이 완료되었습니다!\\n\\n빠른 시일 내에 연락드리겠습니다.\\n감사합니다.');
                
                // 폼 초기화
                this.reset();
                
                console.log('제출된 데이터:', data);
            });
        }
        
        // 가격 플랜 버튼 클릭
        document.querySelectorAll('.pricing-button').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const planName = this.closest('.pricing-card').querySelector('.pricing-name').textContent;
                
                // 문의 섹션으로 스크롤
                const contactSection = document.getElementById('contact');
                if (contactSection) {
                    contactSection.scrollIntoView({ behavior: 'smooth' });
                    
                    // 플랜 이름을 메시지에 미리 입력
                    setTimeout(() => {
                        const messageField = document.getElementById('message');
                        if (messageField) {
                            messageField.value = planName + ' 플랜에 대해 문의하고 싶습니다.';
                            messageField.focus();
                        }
                    }, 800);
                }
            });
        });
        
        // 로딩 효과
        window.addEventListener('load', () => {
            document.body.style.opacity = '0';
            document.body.style.transition = 'opacity 0.5s';
            setTimeout(() => {
                document.body.style.opacity = '1';
            }, 100);
        });
    </script>
</body>
</html>`;

    return html;
}

/**
 * 내비게이션 생성
 */
function generateNavigation(analysis) {
    const { title, sections } = analysis;
    
    return `
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-content">
                <a href="#" class="nav-logo">${escapeHtml(title || '로고')}</a>
                <ul class="nav-links">
                    ${sections.includes('hero') ? '<li><a href="#home">홈</a></li>' : ''}
                    ${sections.includes('features') ? '<li><a href="#features">서비스</a></li>' : ''}
                    ${sections.includes('success') ? '<li><a href="#success">성공사례</a></li>' : ''}
                    ${sections.includes('process') ? '<li><a href="#process">프로세스</a></li>' : ''}
                    ${sections.includes('pricing') ? '<li><a href="#pricing">가격</a></li>' : ''}
                    ${sections.includes('contact') ? '<li><a href="#contact">문의</a></li>' : ''}
                </ul>
            </div>
        </div>
    </nav>
`;
}

/**
 * 히어로 섹션 생성
 */
function generateHeroSection(analysis, originalPrompt) {
    const { title, target_audience, benefits } = analysis;
    
    const mainTitle = title || '혁신적인 솔루션으로 비즈니스를 성장시키세요';
    const subtitle = target_audience.length > 0 
        ? `${target_audience.join(', ')}을 위한 최고의 선택` 
        : '데이터 기반 전략으로 확실한 성과를 보장합니다';
    
    return `
    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <div class="hero-content">
                <h1>${escapeHtml(mainTitle)}</h1>
                <p class="hero-subtitle">${escapeHtml(subtitle)}</p>
                <div class="hero-buttons">
                    <a href="#contact" class="btn btn-primary">
                        <i class="fas fa-rocket"></i>
                        무료 상담 신청
                    </a>
                    <a href="#features" class="btn btn-secondary">
                        <i class="fas fa-info-circle"></i>
                        자세히 알아보기
                    </a>
                </div>
            </div>
        </div>
    </section>
`;
}

/**
 * 특징/서비스 섹션 생성
 */
function generateFeaturesSection(analysis) {
    const { features, benefits } = analysis;
    
    // 특징이 없으면 기본값 사용
    const featureList = features.length > 0 ? features : [
        '데이터 기반 전략 수립',
        'ROI 보장 시스템',
        '전담 매니저 배정',
        '24/7 고객 지원'
    ];
    
    const icons = ['chart-line', 'shield-alt', 'user-tie', 'headset', 'rocket', 'lightbulb'];
    
    let featuresHTML = `
    <!-- Features Section -->
    <section class="section" id="features" style="background: var(--bg-light);">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">우리의 강점</h2>
            <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">
                검증된 전문성과 체계적인 프로세스로 최고의 결과를 만들어냅니다
            </p>
            
            <div class="features-grid">
`;
    
    featureList.forEach((feature, index) => {
        const icon = icons[index % icons.length];
        const description = benefits[index] || '전문가들이 직접 관리하여 최상의 결과를 보장합니다.';
        
        featuresHTML += `
                <div class="feature-card" data-aos="fade-up" data-aos-delay="${index * 100}">
                    <div class="feature-icon">
                        <i class="fas fa-${icon}"></i>
                    </div>
                    <h3 class="feature-title">${escapeHtml(feature)}</h3>
                    <p class="feature-description">${escapeHtml(description)}</p>
                </div>
`;
    });
    
    featuresHTML += `
            </div>
        </div>
    </section>
`;
    
    return featuresHTML;
}

/**
 * 성공 사례 섹션 생성
 */
function generateSuccessSection(analysis) {
    const successCases = [
        {
            title: 'A사 - 온라인 매출 300% 증가',
            description: '데이터 기반 마케팅 전략을 통해 3개월 만에 매출 300% 증가를 달성했습니다.',
            metric: '+300%',
            icon: 'chart-line'
        },
        {
            title: 'B사 - 고객 전환율 250% 향상',
            description: '타깃팅 최적화와 UX 개선으로 고객 전환율을 획기적으로 개선했습니다.',
            metric: '+250%',
            icon: 'users'
        },
        {
            title: 'C사 - 광고 비용 40% 절감',
            description: '효율적인 광고 운영으로 동일한 성과를 40% 저렴한 비용으로 달성했습니다.',
            metric: '-40%',
            icon: 'piggy-bank'
        }
    ];
    
    let successHTML = `
    <!-- Success Cases Section -->
    <section class="section" id="success">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">성공 사례</h2>
            <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">
                실제 고객사들이 경험한 놀라운 성과를 확인하세요
            </p>
            
            <div class="success-grid">
`;
    
    successCases.forEach((item, index) => {
        successHTML += `
                <div class="success-card" data-aos="fade-up" data-aos-delay="${index * 100}">
                    <div class="success-image">
                        <i class="fas fa-${item.icon}"></i>
                    </div>
                    <div class="success-content">
                        <h3 class="success-title">${escapeHtml(item.title)}</h3>
                        <p class="success-description">${escapeHtml(item.description)}</p>
                        <div class="success-metric">${escapeHtml(item.metric)}</div>
                    </div>
                </div>
`;
    });
    
    successHTML += `
            </div>
        </div>
    </section>
`;
    
    return successHTML;
}

/**
 * 프로세스 섹션 생성
 */
function generateProcessSection(analysis) {
    const steps = [
        {
            title: '무료 상담 및 현황 분석',
            description: '현재 비즈니스 상황을 정확히 파악하고 개선 방향을 제시합니다.'
        },
        {
            title: '맞춤 전략 수립',
            description: '데이터 분석을 기반으로 귀사만의 최적화된 마케팅 전략을 수립합니다.'
        },
        {
            title: '실행 및 모니터링',
            description: '전담 매니저가 전략을 실행하고 실시간으로 성과를 모니터링합니다.'
        },
        {
            title: '성과 분석 및 개선',
            description: '주기적인 성과 분석을 통해 지속적으로 전략을 개선합니다.'
        }
    ];
    
    let processHTML = `
    <!-- Process Section -->
    <section class="section" id="process" style="background: var(--bg-light);">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">컨설팅 프로세스</h2>
            <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">
                체계적인 4단계 프로세스로 확실한 성과를 만들어냅니다
            </p>
            
            <div class="process-timeline">
`;
    
    steps.forEach((step, index) => {
        processHTML += `
                <div class="process-step" data-aos="fade-right" data-aos-delay="${index * 100}">
                    <div class="process-number">${index + 1}</div>
                    <div class="process-content">
                        <h3 class="process-title">${escapeHtml(step.title)}</h3>
                        <p class="process-description">${escapeHtml(step.description)}</p>
                    </div>
                </div>
`;
    });
    
    processHTML += `
            </div>
        </div>
    </section>
`;
    
    return processHTML;
}

/**
 * 가격 플랜 섹션 생성
 */
function generatePricingSection(analysis) {
    const plans = [
        {
            name: '스타터',
            price: '300,000',
            badge: false,
            features: [
                '월 1회 전략 미팅',
                '기본 성과 리포트',
                '이메일 지원',
                '광고 운영 대행'
            ]
        },
        {
            name: '프로페셔널',
            price: '800,000',
            badge: '인기',
            featured: true,
            features: [
                '주 1회 전략 미팅',
                '상세 성과 리포트',
                '전담 매니저 배정',
                '광고 운영 대행',
                'SEO 최적화',
                '콘텐츠 마케팅'
            ]
        },
        {
            name: '엔터프라이즈',
            price: '맞춤',
            badge: false,
            features: [
                '무제한 미팅',
                '실시간 성과 대시보드',
                '전담 팀 배정',
                '전채널 마케팅',
                '브랜딩 컨설팅',
                '우선 지원'
            ]
        }
    ];
    
    let pricingHTML = `
    <!-- Pricing Section -->
    <section class="section" id="pricing">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">가격 플랜</h2>
            <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">
                귀사의 규모와 목표에 맞는 최적의 플랜을 선택하세요
            </p>
            
            <div class="pricing-grid">
`;
    
    plans.forEach((plan, index) => {
        pricingHTML += `
                <div class="pricing-card ${plan.featured ? 'featured' : ''}" data-aos="zoom-in" data-aos-delay="${index * 100}">
                    ${plan.badge ? `<div class="pricing-badge">${escapeHtml(plan.badge)}</div>` : '<div style="height: 36px;"></div>'}
                    <h3 class="pricing-name">${escapeHtml(plan.name)}</h3>
                    <div class="pricing-price">
                        ${plan.price === '맞춤' ? plan.price : '₩' + plan.price}
                        ${plan.price !== '맞춤' ? '<span>/월</span>' : ''}
                    </div>
                    <ul class="pricing-features">
`;
        
        plan.features.forEach(feature => {
            pricingHTML += `
                        <li><i class="fas fa-check"></i> ${escapeHtml(feature)}</li>
`;
        });
        
        pricingHTML += `
                    </ul>
                    <a href="#contact" class="btn btn-primary pricing-button">
                        <i class="fas fa-paper-plane"></i>
                        ${plan.price === '맞춤' ? '문의하기' : '시작하기'}
                    </a>
                </div>
`;
    });
    
    pricingHTML += `
            </div>
            <p style="text-align: center; margin-top: 40px; color: var(--text-medium); font-size: 1.1rem;" data-aos="fade-up">
                💎 지금 신청하시면 <strong style="color: var(--primary-color);">무료 진단</strong>과 
                <strong style="color: var(--primary-color);">1개월 무료 체험</strong> 기회를 드립니다!
            </p>
        </div>
    </section>
`;
    
    return pricingHTML;
}

/**
 * 문의 섹션 생성
 */
function generateContactSection(analysis) {
    return `
    <!-- Contact Section -->
    <section class="section contact-section" id="contact">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">무료 상담 신청</h2>
            <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">
                지금 바로 신청하시고 전문가의 맞춤 컨설팅을 받아보세요
            </p>
            
            <div class="contact-form-wrapper" data-aos="fade-up" data-aos-delay="200">
                <form class="contact-form">
                    <div class="form-group">
                        <label for="name" class="form-label">
                            <i class="fas fa-user"></i> 이름 *
                        </label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            class="form-input" 
                            required 
                            placeholder="홍길동"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="company" class="form-label">
                            <i class="fas fa-building"></i> 회사명
                        </label>
                        <input 
                            type="text" 
                            id="company" 
                            name="company" 
                            class="form-input" 
                            placeholder="(주)회사명"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope"></i> 이메일 *
                        </label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="form-input" 
                            required 
                            placeholder="example@email.com"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="phone" class="form-label">
                            <i class="fas fa-phone"></i> 전화번호 *
                        </label>
                        <input 
                            type="tel" 
                            id="phone" 
                            name="phone" 
                            class="form-input" 
                            required 
                            placeholder="010-1234-5678"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="message" class="form-label">
                            <i class="fas fa-comment-dots"></i> 문의 내용
                        </label>
                        <textarea 
                            id="message" 
                            name="message" 
                            class="form-textarea" 
                            placeholder="프로젝트나 서비스에 대해 궁금한 점을 자유롭게 작성해주세요."
                        ></textarea>
                    </div>
                    
                    <button type="submit" class="form-button">
                        <i class="fas fa-paper-plane"></i>
                        무료 상담 신청하기
                    </button>
                </form>
            </div>
        </div>
    </section>
`;
}

/**
 * 푸터 생성
 */
function generateFooter(analysis) {
    const { title } = analysis;
    const currentYear = new Date().getFullYear();
    
    return `
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>${escapeHtml(title || '회사명')}</h3>
                    <p>데이터 기반 마케팅으로<br>비즈니스 성장을 이끕니다.</p>
                </div>
                
                <div class="footer-section">
                    <h3>서비스</h3>
                    <ul class="footer-links">
                        <li><a href="#features">온라인 마케팅</a></li>
                        <li><a href="#features">광고 운영</a></li>
                        <li><a href="#features">SEO 최적화</a></li>
                        <li><a href="#features">컨설팅</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>회사</h3>
                    <ul class="footer-links">
                        <li><a href="#success">성공사례</a></li>
                        <li><a href="#pricing">가격</a></li>
                        <li><a href="#contact">문의</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>문의</h3>
                    <ul class="footer-links">
                        <li><i class="fas fa-envelope"></i> info@example.com</li>
                        <li><i class="fas fa-phone"></i> 02-1234-5678</li>
                        <li><i class="fas fa-map-marker-alt"></i> 서울시 강남구</li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; ${currentYear} ${escapeHtml(title || '회사명')}. All rights reserved.</p>
                <p style="margin-top: 10px; opacity: 0.7;">
                    <small>이 페이지는 AI 기술을 활용하여 생성되었습니다.</small>
                </p>
            </div>
        </div>
    </footer>
`;
}

// ====================================
// 헬퍼 함수들
// ====================================

function escapeHtml(text) {
    if (typeof text !== 'string') return '';
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, m => map[m]);
}

function adjustColor(hex, percent) {
    if (!hex || typeof hex !== 'string') return '#667eea';
    
    const num = parseInt(hex.replace('#', ''), 16);
    const amt = Math.round(2.55 * percent);
    const R = Math.max(0, Math.min(255, (num >> 16) + amt));
    const G = Math.max(0, Math.min(255, (num >> 8 & 0x00FF) + amt));
    const B = Math.max(0, Math.min(255, (num & 0x0000FF) + amt));
    
    return '#' + (0x1000000 + R * 0x10000 + G * 0x100 + B).toString(16).slice(1);
}

module.exports = {
    analyzePromptAdvanced,
    generateAdvancedHTML
};
