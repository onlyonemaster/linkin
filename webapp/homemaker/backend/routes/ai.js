// ====================================
// AI 랜딩페이지 생성 API Routes
// ====================================

const express = require('express');
const router = express.Router();
const fs = require('fs').promises;
const path = require('path');
const { authenticateToken } = require('./auth');
const { analyzePromptAdvanced, generateAdvancedHTML } = require('./ai_advanced_template');

// ====================================
// POST /api/ai/generate-landing
// AI로 랜딩페이지 HTML 생성
// ====================================
router.post('/generate-landing', authenticateToken, async (req, res) => {
    try {
        const { prompt, target_file } = req.body;
        
        // 입력 검증
        if (!prompt || typeof prompt !== 'string') {
            return res.status(400).json({
                success: false,
                message: '유효한 프롬프트를 입력해주세요.'
            });
        }
        
        if (!target_file || typeof target_file !== 'string') {
            return res.status(400).json({
                success: false,
                message: '유효한 파일명을 입력해주세요.'
            });
        }
        
        console.log('🤖 AI 랜딩페이지 생성 요청 시작');
        console.log('📝 프롬프트 길이:', prompt.length);
        console.log('📄 대상 파일:', target_file);
        
        const startTime = Date.now();
        
        // AI를 사용하여 HTML 생성
        const generatedHTML = await generateHTMLWithAI(prompt);
        
        const generationTime = ((Date.now() - startTime) / 1000).toFixed(2);
        console.log(`⏱️  생성 소요 시간: ${generationTime}초`);
        
        // 파일 저장 경로
        const filePath = path.join(__dirname, '../../', target_file);
        console.log('💾 저장 경로:', filePath);
        
        // HTML 파일 저장
        await fs.writeFile(filePath, generatedHTML, 'utf8');
        console.log('✅ 파일 저장 완료');
        
        // 성공 응답
        res.json({
            success: true,
            file_path: filePath,
            url: `/homemaker/${target_file}`,
            generation_time: parseFloat(generationTime),
            message: '랜딩페이지가 성공적으로 생성되었습니다.'
        });
        
    } catch (error) {
        console.error('❌ AI 생성 오류:', error);
        res.status(500).json({
            success: false,
            message: '랜딩페이지 생성 중 오류가 발생했습니다: ' + error.message
        });
    }
});

// ====================================
// AI HTML 생성 함수
// ====================================
async function generateHTMLWithAI(prompt) {
    console.log('🎨 AI HTML 생성 시작...');
    
    // 우선순위 1: 고급 템플릿 엔진 (가장 정확하고 빠름)
    console.log('🚀 고급 템플릿 엔진 사용 (최우선)');
    try {
        const html = generateHTMLWithTemplate(prompt);
        if (html && html.length > 10000) {
            console.log('✅ 고급 템플릿 HTML 생성 완료 (길이:', html.length, '자)');
            return html;
        }
    } catch (error) {
        console.error('❌ 고급 템플릿 생성 실패:', error.message);
        console.log('🔄 AI API로 폴백합니다...');
    }
    
    // 우선순위 2: Claude API
    const claudeApiKey = process.env.CLAUDE_API_KEY;
    
    if (claudeApiKey && claudeApiKey !== 'your-claude-api-key-here') {
        try {
            console.log('🤖 Claude AI API 호출 중...');
            const html = await generateHTMLWithClaude(prompt, claudeApiKey);
            console.log('✅ Claude AI HTML 생성 완료 (길이:', html.length, '자)');
            return html;
        } catch (error) {
            console.error('❌ Claude AI 생성 실패:', error.message);
            console.log('🔄 OpenAI API로 시도합니다...');
        }
    }
    
    // 우선순위 3: OpenAI API
    const openaiApiKey = process.env.OPENAI_API_KEY;
    
    if (openaiApiKey && openaiApiKey !== 'your-openai-api-key-here') {
        try {
            console.log('🤖 OpenAI GPT-4 API 호출 중...');
            const html = await generateHTMLWithOpenAI(prompt, openaiApiKey);
            console.log('✅ OpenAI HTML 생성 완료 (길이:', html.length, '자)');
            return html;
        } catch (error) {
            console.error('❌ OpenAI 생성 실패:', error.message);
        }
    }
    
    // 최종 폴백: 기본 템플릿
    console.log('⚠️  모든 생성 방법 실패. 기본 템플릿을 사용합니다.');
    return generateHTMLWithTemplate(prompt);
}

// ====================================
// OpenAI GPT-4를 사용한 HTML 생성
// ====================================
async function generateHTMLWithOpenAI(prompt, apiKey) {
    const systemPrompt = `당신은 최고급 웹 개발자이자 디자이너입니다. 상업용 수준의 완전한 HTML 랜딩페이지를 생성합니다.

핵심 요구사항:
1. 완전한 HTML 문서 (<!DOCTYPE html>부터 </html>까지) - 최소 500줄 이상
2. 모든 CSS는 <style> 태그 안에 작성 (최소 300줄 이상)
3. 반응형 디자인 (모바일 768px, 태블릿 1024px, 데스크톱)
4. 프로페셔널한 애니메이션 (CSS transitions, keyframes, hover effects)
5. 사용자 요청사항 100% 반영 (색상, 스타일, 모든 섹션)

필수 포함 요소:
- Pretendard 폰트 (CDN 링크)
- Font Awesome 6.0+ 아이콘
- 각 섹션마다 아이콘과 설명
- 실제 작동하는 JavaScript 폼 처리
- 부드러운 스크롤 애니메이션
- Hover, Focus 효과
- 그라데이션 배경
- 카드 레이아웃
- CTA 버튼들

디자인 퀄리티:
- 상업용 수준의 세련된 디자인
- 넉넉한 여백 (padding, margin)
- 일관된 컬러 시스템
- 타이포그래피 계층 (h1 4rem, h2 3rem, h3 2rem, p 1.1rem)
- 박스 그림자, border-radius 활용
- 섹션마다 다른 배경색 또는 이미지

중요:
- 최대한 길고 상세한 HTML 생성 (최소 500줄)
- 각 섹션에 실제 콘텐츠와 설명 포함
- 코드만 출력 (설명 금지)`;

    const userPrompt = `다음 요구사항에 맞는 완전하고 상세한 HTML 랜딩페이지를 생성해주세요:

${prompt}

중요 지침:
- 최소 500줄 이상의 완전한 HTML 문서를 생성하세요
- 각 섹션에 실제 콘텐츠, 아이콘, 설명을 풍부하게 포함하세요
- CSS 스타일을 최소 300줄 이상 작성하세요
- 모든 섹션을 요청사항대로 완전히 구현하세요
- 상업용 수준의 프로페셔널한 디자인을 만드세요

완전한 HTML 문서만 출력하고 (!DOCTYPE html부터 시작), 다른 설명은 절대 하지 마세요.`;

    const response = await fetch('https://api.openai.com/v1/chat/completions', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Authorization': `Bearer ${apiKey}`
        },
        body: JSON.stringify({
            model: process.env.OPENAI_MODEL || 'gpt-4o',
            messages: [
                {
                    role: 'system',
                    content: systemPrompt
                },
                {
                    role: 'user',
                    content: userPrompt
                }
            ],
            max_tokens: parseInt(process.env.OPENAI_MAX_TOKENS || '4096'),
            temperature: 0.7
        })
    });

    if (!response.ok) {
        const error = await response.json();
        throw new Error(`OpenAI API Error: ${error.error?.message || response.statusText}`);
    }

    const data = await response.json();
    const html = data.choices[0].message.content;

    // HTML 추출 (코드 블록 제거)
    let cleanHtml = html;
    if (html.includes('```html')) {
        cleanHtml = html.split('```html')[1].split('```')[0].trim();
    } else if (html.includes('```')) {
        cleanHtml = html.split('```')[1].split('```')[0].trim();
    }

    return cleanHtml;
}

// ====================================
// Claude AI를 사용한 HTML 생성
// ====================================
async function generateHTMLWithClaude(prompt, apiKey) {
    const systemPrompt = `당신은 최고급 상업용 웹 개발자이자 디자이너입니다. GenSpark 수준의 완벽한 HTML 랜딩페이지를 생성합니다.

핵심 요구사항:
1. 완전한 HTML 문서 (<!DOCTYPE html>부터 </html>까지) - 최소 800줄 이상
2. 모든 CSS는 <style> 태그 안에 작성 (최소 500줄 이상)
3. 반응형 디자인 완벽 구현 (모바일 768px, 태블릿 1024px, 데스크톱)
4. 프로페셔널한 애니메이션 (CSS keyframes, transitions, hover effects)
5. 사용자 요청사항 100% 정확히 반영 (색상, 타겟, 특징, 혜택, 모든 섹션)

필수 디자인 요소:
- Pretendard 폰트 (CDN)
- Font Awesome 6.0+ 아이콘 (각 섹션마다)
- 그라데이션 배경 (사용자 지정 색상 기반)
- 카드 레이아웃 (box-shadow, border-radius 15px)
- CTA 버튼 (gradient, hover scale 1.05)
- 실제 작동하는 JavaScript 폼 (이메일 유효성 검사)

각 섹션별 요구사항:
1. 히어로: 강렬한 헤드라인 + 서브 카피 + 2개 CTA 버튼
2. 특징: 아이콘 + 제목 + 설명 (3-4개 카드)
3. 성공 사례: Before/After 비교 카드 (이미지 placeholder 포함)
4. 프로세스: 단계별 플로우 (화살표 아이콘 포함)
5. 가격: 비교 테이블 (3단계, 추천 강조)
6. 문의 폼: 완전한 스타일링 (input, textarea, button, focus 효과)

디자인 퀄리티:
- 상업용 수준의 세련된 프로페셔널 디자인
- 넉넉한 여백 (section padding 100px, card padding 40px)
- 일관된 컬러 시스템 (primary, secondary, accent)
- 타이포그래피 계층 (h1 3.5rem, h2 2.8rem, h3 2rem, p 1.1rem, line-height 1.8)
- 박스 그림자, border-radius 활용
- 섹션마다 다른 배경 (white, #f8f9fa, gradient)

폼 스타일링 필수:
- input, textarea: padding 16px, border 2px solid #e2e8f0, border-radius 8px
- focus: border-color primary, box-shadow 0 0 0 3px rgba(primary, 0.1)
- button: gradient background, padding 18px 48px, border-radius 50px
- hover: transform translateY(-2px), box-shadow 증가

중요:
- 최대한 길고 상세한 HTML 생성 (최소 800줄)
- 각 섹션에 실제 콘텐츠와 상세한 설명 포함
- 사용자가 요청한 모든 내용을 정확히 구현
- 코드만 출력 (설명 금지)`;

    const userPrompt = `다음 요구사항에 맞는 완전하고 상세한 프로페셔널 HTML 랜딩페이지를 생성해주세요:

${prompt}

중요 지침:
- 최소 800줄 이상의 완전한 HTML 문서를 생성하세요
- 각 섹션에 실제 콘텐츠, 아이콘, 상세한 설명을 풍부하게 포함하세요
- CSS 스타일을 최소 500줄 이상 작성하세요
- 요청사항의 모든 섹션을 완전히 구현하세요
- 폼 스타일링을 프로페셔널하게 완성하세요
- 상업용 수준의 최고 품질 디자인을 만드세요

완전한 HTML 문서만 출력하고 (!DOCTYPE html부터 시작), 다른 설명은 절대 하지 마세요.`;

    const response = await fetch('https://api.anthropic.com/v1/messages', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'x-api-key': apiKey,
            'anthropic-version': '2023-06-01'
        },
        body: JSON.stringify({
            model: process.env.CLAUDE_MODEL || 'claude-3-5-sonnet-20241022',
            max_tokens: parseInt(process.env.CLAUDE_MAX_TOKENS || '16384'),
            system: systemPrompt,
            messages: [
                {
                    role: 'user',
                    content: userPrompt
                }
            ]
        })
    });

    if (!response.ok) {
        const error = await response.json();
        throw new Error(`Claude API Error: ${error.error?.message || response.statusText}`);
    }

    const data = await response.json();
    const html = data.content[0].text;

    // HTML 추출 (코드 블록 제거)
    let cleanHtml = html;
    if (html.includes('```html')) {
        cleanHtml = html.split('```html')[1].split('```')[0].trim();
    } else if (html.includes('```')) {
        cleanHtml = html.split('```')[1].split('```')[0].trim();
    }

    return cleanHtml;
}

// ====================================
// 템플릿 기반 HTML 생성 (폴백)
// ====================================
function generateHTMLWithTemplate(prompt) {
    console.log('🎨 고급 템플릿 기반 HTML 생성...');
    
    try {
        // 고급 프롬프트 분석
        const analysis = analyzePromptAdvanced(prompt);
        console.log('✅ 고급 프롬프트 분석 완료:', {
            title: analysis.title,
            sections: analysis.sections,
            features_count: analysis.features.length,
            colors: analysis.colors
        });
        
        // 고급 HTML 생성
        const html = generateAdvancedHTML(analysis, prompt);
        
        console.log('✅ 고급 템플릿 HTML 생성 완료 (길이:', html.length, '자)');
        console.log('📊 포함된 섹션:', analysis.sections.join(', '));
        return html;
        
    } catch (error) {
        console.error('❌ 고급 템플릿 생성 실패:', error);
        console.error('⚠️  기본 템플릿으로 폴백...');
        
        // 기본 템플릿으로 폴백
        try {
            const analysis = analyzePrompt(prompt);
            const html = generateHTMLTemplate(analysis, prompt);
            return html;
        } catch (fallbackError) {
            console.error('❌ 기본 템플릿도 실패:', fallbackError);
            throw new Error('HTML 생성에 실패했습니다.');
        }
    }
}

// ====================================
// 프롬프트 분석 함수
// ====================================
function analyzePrompt(prompt) {
    // 프롬프트에서 주요 정보 추출
    const analysis = {
        목적: extractInfo(prompt, ['목적', 'purpose']),
        타겟: extractInfo(prompt, ['타겟', 'target', '대상']),
        디자인: extractInfo(prompt, ['디자인', 'design', '스타일']),
        색상: extractInfo(prompt, ['색상', 'color', '컬러']),
        섹션: extractSections(prompt),
        특별요구사항: extractInfo(prompt, ['특별', '요구사항', '추가'])
    };
    
    return analysis;
}

function extractInfo(prompt, keywords) {
    for (const keyword of keywords) {
        const regex = new RegExp(`${keyword}[:\\s]+([^\\n]+)`, 'i');
        const match = prompt.match(regex);
        if (match) {
            return match[1].trim();
        }
    }
    return '';
}

function extractSections(prompt) {
    const sections = [];
    const lines = prompt.split('\n');
    
    lines.forEach(line => {
        if (line.match(/^\d+\./)) {
            sections.push(line.replace(/^\d+\.\s*/, '').trim());
        }
    });
    
    return sections;
}

// ====================================
// HTML 템플릿 생성 함수
// ====================================
function generateHTMLTemplate(analysis, originalPrompt) {
    // 메타 정보 추출
    const title = analysis.목적 || 'AI 생성 랜딩페이지';
    const primaryColor = extractColor(analysis.색상) || '#667eea';
    
    const html = `<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>${escapeHtml(title)}</title>
    <meta name="description" content="${escapeHtml(analysis.목적 || 'AI로 생성된 랜딩페이지')}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard/dist/web/static/pretendard.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --primary-color: ${primaryColor};
            --secondary-color: #f8f9fa;
            --text-dark: #2d3748;
            --text-light: #718096;
            --border-color: #e2e8f0;
        }
        
        body {
            font-family: 'Pretendard', -apple-system, BlinkMacSystemFont, sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, var(--primary-color) 0%, ${adjustColor(primaryColor, -20)} 100%);
            color: white;
            text-align: center;
            padding: 80px 20px;
        }
        
        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }
        
        .hero p {
            font-size: 1.5rem;
            margin-bottom: 2rem;
            opacity: 0.95;
        }
        
        .cta-button {
            display: inline-block;
            padding: 18px 48px;
            background: white;
            color: var(--primary-color);
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.2rem;
            transition: all 0.3s;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }
        
        /* Section Styles */
        .section {
            padding: 100px 20px;
        }
        
        .section-title {
            font-size: 2.5rem;
            font-weight: 800;
            text-align: center;
            margin-bottom: 3rem;
            color: var(--text-dark);
        }
        
        .section:nth-child(even) {
            background: var(--secondary-color);
        }
        
        /* Features Grid */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            margin-top: 50px;
        }
        
        .feature-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            transition: all 0.3s;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        
        .feature-icon {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 20px;
        }
        
        .feature-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 15px;
        }
        
        .feature-description {
            color: var(--text-light);
            line-height: 1.8;
        }
        
        /* CTA Section */
        .cta-section {
            background: var(--primary-color);
            color: white;
            text-align: center;
            padding: 100px 20px;
        }
        
        .cta-section h2 {
            font-size: 2.5rem;
            margin-bottom: 2rem;
        }
        
        /* Form Styles */
        .contact-form {
            max-width: 600px;
            margin: 50px auto 0;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        
        .form-group {
            margin-bottom: 25px;
            text-align: left;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-dark);
            font-weight: 600;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid var(--border-color);
            border-radius: 10px;
            font-family: inherit;
            font-size: 1rem;
            transition: border 0.3s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary-color);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        .submit-button {
            width: 100%;
            padding: 18px;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.2rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .submit-button:hover {
            background: ${adjustColor(primaryColor, -10)};
            transform: translateY(-2px);
        }
        
        /* Footer */
        .footer {
            background: var(--text-dark);
            color: white;
            text-align: center;
            padding: 40px 20px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero p {
                font-size: 1.2rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1 data-aos="fade-up">${escapeHtml(title)}</h1>
            <p data-aos="fade-up" data-aos-delay="100">${escapeHtml(analysis.타겟 || '누구나 쉽게 이용할 수 있습니다')}</p>
            <a href="#contact" class="cta-button" data-aos="fade-up" data-aos-delay="200">
                지금 시작하기 <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </section>
    
    <!-- Features Section -->
    <section class="section">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">주요 특징</h2>
            <div class="features-grid">
                ${generateFeatures(analysis.섹션)}
            </div>
        </div>
    </section>
    
    <!-- CTA Section -->
    <section class="cta-section" id="contact">
        <div class="container">
            <h2 data-aos="fade-up">지금 바로 시작하세요</h2>
            <p data-aos="fade-up" data-aos-delay="100" style="font-size: 1.3rem; margin-bottom: 40px;">
                ${escapeHtml(analysis.목적 || '무료로 체험해보세요')}
            </p>
            
            <form class="contact-form" data-aos="fade-up" data-aos-delay="200">
                <div class="form-group">
                    <label for="name">이름</label>
                    <input type="text" id="name" name="name" required placeholder="홍길동">
                </div>
                
                <div class="form-group">
                    <label for="email">이메일</label>
                    <input type="email" id="email" name="email" required placeholder="example@email.com">
                </div>
                
                <div class="form-group">
                    <label for="phone">전화번호</label>
                    <input type="tel" id="phone" name="phone" required placeholder="010-1234-5678">
                </div>
                
                <div class="form-group">
                    <label for="message">문의사항 (선택)</label>
                    <textarea id="message" name="message" placeholder="궁금한 점을 남겨주세요"></textarea>
                </div>
                
                <button type="submit" class="submit-button">
                    <i class="fas fa-paper-plane"></i> 신청하기
                </button>
            </form>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 AI Generated Landing Page. All rights reserved.</p>
            <p style="margin-top: 10px; opacity: 0.7;">
                <small>이 페이지는 AI(Claude)가 자동으로 생성했습니다.</small>
            </p>
        </div>
    </footer>
    
    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // AOS 초기화
        AOS.init({
            duration: 800,
            once: true,
            offset: 100
        });
        
        // 폼 제출 처리
        document.querySelector('.contact-form').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('신청이 완료되었습니다! 곧 연락드리겠습니다.');
            this.reset();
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
    </script>
</body>
</html>`;
    
    return html;
}

// ====================================
// 헬퍼 함수들
// ====================================

function extractColor(colorText) {
    if (!colorText) return null;
    const match = colorText.match(/#[0-9A-Fa-f]{6}/);
    return match ? match[0] : null;
}

function adjustColor(hex, percent) {
    const num = parseInt(hex.replace('#', ''), 16);
    const amt = Math.round(2.55 * percent);
    const R = (num >> 16) + amt;
    const G = (num >> 8 & 0x00FF) + amt;
    const B = (num & 0x0000FF) + amt;
    return '#' + (0x1000000 + (R<255?R<1?0:R:255)*0x10000 + (G<255?G<1?0:G:255)*0x100 + (B<255?B<1?0:B:255)).toString(16).slice(1);
}

function escapeHtml(text) {
    if (typeof text !== 'string') return '';
    return text
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function generateFeatures(sections) {
    if (!sections || sections.length === 0) {
        // 기본 특징 카드
        return `
            <div class="feature-card" data-aos="fade-up">
                <div class="feature-icon"><i class="fas fa-rocket"></i></div>
                <h3 class="feature-title">빠른 시작</h3>
                <p class="feature-description">간단한 가입만으로 바로 시작할 수 있습니다.</p>
            </div>
            <div class="feature-card" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                <h3 class="feature-title">안전한 서비스</h3>
                <p class="feature-description">최고 수준의 보안으로 데이터를 보호합니다.</p>
            </div>
            <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-icon"><i class="fas fa-users"></i></div>
                <h3 class="feature-title">24/7 지원</h3>
                <p class="feature-description">언제든지 문의하실 수 있습니다.</p>
            </div>
        `;
    }
    
    const icons = ['fa-rocket', 'fa-star', 'fa-heart', 'fa-bolt', 'fa-check-circle', 'fa-gem'];
    
    return sections.slice(0, 6).map((section, index) => {
        const icon = icons[index % icons.length];
        const title = section.split(':')[0].trim();
        const description = section.split(':')[1]?.trim() || section;
        
        return `
            <div class="feature-card" data-aos="fade-up" data-aos-delay="${index * 100}">
                <div class="feature-icon"><i class="fas ${icon}"></i></div>
                <h3 class="feature-title">${escapeHtml(title)}</h3>
                <p class="feature-description">${escapeHtml(description)}</p>
            </div>
        `;
    }).join('');
}

module.exports = router;
