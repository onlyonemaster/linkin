-- ============================================================
-- 페이지 콘텐츠 초기 데이터
-- ============================================================

USE kreadingdb;

-- 관리자 사용자 ID
SET @admin_id = (SELECT id FROM users WHERE email = 'admin@krcc.kiam.kr' LIMIT 1);

-- ============================================================
-- 기본 페이지 생성
-- ============================================================

-- 1. 홈페이지
INSERT INTO `pages` (`title`, `slug`, `content`, `meta_title`, `meta_description`, `meta_keywords`, `status`, `is_published`, `published_at`, `created_by`, `updated_by`)
VALUES (
    '홈',
    'home',
    '<section class="hero">
        <h1>AI가 일하는 시대, 인간은 방향을 설계합니다</h1>
        <p>국민AI역량진흥문화원은 미래 사회를 준비하는 AI 역량 교육을 제공합니다</p>
        <div class="cta-buttons">
            <a href="/programs" class="btn btn-primary">프로그램 보기</a>
            <a href="/about" class="btn btn-secondary">기관 소개</a>
        </div>
    </section>
    
    <section class="intro">
        <h2>국민AI역량진흥문화원 소개</h2>
        <p>우리 기관은 대한민국 국민의 AI 역량 강화를 위해 설립된 비영리 문화원입니다.</p>
        <ul>
            <li><strong>비전:</strong> AI 시대 국민 역량 강화</li>
            <li><strong>미션:</strong> 체계적인 교육과 연구로 국민의 인지 능력 향상</li>
            <li><strong>핵심 가치:</strong> 혁신, 협력, 성장</li>
        </ul>
    </section>
    
    <section class="programs">
        <h2>주요 프로그램</h2>
        <div class="program-grid">
            <div class="program-card">
                <h3>AI 리터러시 교육</h3>
                <p>AI 기본 개념부터 실전 활용까지 체계적인 교육 프로그램</p>
            </div>
            <div class="program-card">
                <h3>독서 교육</h3>
                <p>읽기 능력 향상과 비판적 사고력 개발 프로그램</p>
            </div>
            <div class="program-card">
                <h3>인지 개발</h3>
                <p>과학적 근거 기반의 인지 능력 향상 프로그램</p>
            </div>
            <div class="program-card">
                <h3>전문가 양성</h3>
                <p>AI 역량 교육 전문가 양성 과정</p>
            </div>
        </div>
    </section>
    
    <section class="statistics">
        <h2>실적 및 성과</h2>
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number">50+</div>
                <div class="stat-label">운영 프로그램</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">10,000+</div>
                <div class="stat-label">교육 수료자</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">5,000+</div>
                <div class="stat-label">자격증 발급</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">98%</div>
                <div class="stat-label">만족도</div>
            </div>
        </div>
    </section>
    
    <section class="news">
        <h2>최신 소식</h2>
        <p>기관의 최신 소식과 행사 정보를 확인하세요.</p>
        <a href="/notices" class="btn">공지사항 보기</a>
    </section>',
    '국민AI역량진흥문화원 - AI 역량 교육의 선도기관',
    'AI 시대를 선도하는 국민 역량 진흥 기관. AI 리터러시, 독서교육, 인지개발 프로그램 제공.',
    'AI교육,역량강화,독서교육,인지개발,국민교육',
    'published',
    1,
    NOW(),
    @admin_id,
    @admin_id
)
ON DUPLICATE KEY UPDATE `updated_at` = NOW();

-- 2. 기관 소개 페이지
INSERT INTO `pages` (`title`, `slug`, `content`, `meta_title`, `meta_description`, `meta_keywords`, `status`, `is_published`, `published_at`, `created_by`, `updated_by`)
VALUES (
    '기관 소개',
    'about',
    '<section class="page-header">
        <h1>기관 소개</h1>
        <p>국민AI역량진흥문화원을 소개합니다</p>
    </section>
    
    <section class="about-intro">
        <h2>설립 목적</h2>
        <p>국민AI역량진흥문화원은 급변하는 AI 시대에 대한민국 국민의 역량을 강화하고, 미래 사회에 필요한 핵심 능력을 개발하기 위해 설립되었습니다.</p>
        <p>우리는 체계적인 교육 프로그램과 연구 활동을 통해 국민의 AI 리터러시를 향상시키고, 인지 능력을 개발하며, 평생학습 문화를 조성하는 데 기여하고 있습니다.</p>
    </section>
    
    <section class="vision-mission">
        <div class="vision">
            <h2>비전</h2>
            <p><strong>AI 시대를 선도하는 국민 역량 강화</strong></p>
            <ul>
                <li>미래 사회를 준비하는 교육 혁신</li>
                <li>국민의 삶의 질 향상</li>
                <li>지속 가능한 성장 기반 마련</li>
            </ul>
        </div>
        
        <div class="mission">
            <h2>미션</h2>
            <ul>
                <li><strong>교육:</strong> 체계적이고 과학적인 AI 역량 교육 제공</li>
                <li><strong>연구:</strong> 교육 효과성 검증 및 개선 방안 연구</li>
                <li><strong>협력:</strong> 유관 기관과의 협력 네트워크 구축</li>
                <li><strong>혁신:</strong> 교육 방법론 및 콘텐츠 지속적 개선</li>
            </ul>
        </div>
    </section>
    
    <section class="core-values">
        <h2>핵심 가치</h2>
        <div class="values-grid">
            <div class="value-item">
                <h3>혁신 (Innovation)</h3>
                <p>새로운 교육 방법과 기술을 적극 도입하여 지속적으로 발전합니다</p>
            </div>
            <div class="value-item">
                <h3>협력 (Collaboration)</h3>
                <p>다양한 이해관계자와의 협력을 통해 시너지를 창출합니다</p>
            </div>
            <div class="value-item">
                <h3>성장 (Growth)</h3>
                <p>개인과 조직의 지속적인 성장을 추구합니다</p>
            </div>
            <div class="value-item">
                <h3>신뢰 (Trust)</h3>
                <p>투명하고 윤리적인 운영으로 신뢰를 구축합니다</p>
            </div>
        </div>
    </section>
    
    <section class="history">
        <h2>연혁</h2>
        <div class="timeline">
            <div class="timeline-item">
                <div class="year">2024</div>
                <div class="content">
                    <h4>기관 설립</h4>
                    <p>국민AI역량진흥문화원 공식 설립</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="year">2024</div>
                <div class="content">
                    <h4>교육 프로그램 개시</h4>
                    <p>AI 리터러시 교육 프로그램 정식 운영 시작</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="year">2024</div>
                <div class="content">
                    <h4>파트너십 구축</h4>
                    <p>교육기관 및 기업과 협력 네트워크 구축</p>
                </div>
            </div>
        </div>
    </section>
    
    <section class="contact-info">
        <h2>오시는 길</h2>
        <div class="contact-details">
            <div class="detail-item">
                <strong>주소:</strong> 서울특별시
            </div>
            <div class="detail-item">
                <strong>전화:</strong> 02-XXXX-XXXX
            </div>
            <div class="detail-item">
                <strong>이메일:</strong> contact@krcc.kiam.kr
            </div>
            <div class="detail-item">
                <strong>운영시간:</strong> 평일 09:00 - 18:00
            </div>
        </div>
    </section>',
    '기관 소개 - 국민AI역량진흥문화원',
    '국민AI역량진흥문화원의 설립 목적, 비전, 미션, 핵심 가치를 소개합니다.',
    '기관소개,비전,미션,핵심가치,연혁',
    'published',
    1,
    NOW(),
    @admin_id,
    @admin_id
)
ON DUPLICATE KEY UPDATE `updated_at` = NOW();

-- 3. 프로그램 안내 페이지
INSERT INTO `pages` (`title`, `slug`, `content`, `meta_title`, `meta_description`, `meta_keywords`, `status`, `is_published`, `published_at`, `created_by`, `updated_by`)
VALUES (
    '프로그램 안내',
    'programs',
    '<section class="page-header">
        <h1>프로그램 안내</h1>
        <p>다양한 교육 프로그램을 만나보세요</p>
    </section>
    
    <section class="program-intro">
        <p>국민AI역량진흥문화원은 AI 시대에 필요한 역량을 체계적으로 개발할 수 있는 다양한 교육 프로그램을 운영하고 있습니다.</p>
    </section>
    
    <section class="program-category">
        <h2>AI 리터러시 교육</h2>
        <div class="program-details">
            <h3>프로그램 개요</h3>
            <p>AI의 기본 개념부터 실생활 활용까지, 누구나 쉽게 배울 수 있는 AI 교육 프로그램입니다.</p>
            
            <h3>교육 대상</h3>
            <ul>
                <li>AI에 관심 있는 일반 국민</li>
                <li>기업 임직원</li>
                <li>교육 관계자</li>
                <li>학생 및 청소년</li>
            </ul>
            
            <h3>교육 내용</h3>
            <ul>
                <li>AI 기본 개념 및 원리</li>
                <li>AI 활용 실습</li>
                <li>AI 윤리와 사회적 영향</li>
                <li>산업별 AI 적용 사례</li>
            </ul>
            
            <h3>교육 기간</h3>
            <p>기본 과정: 4주 (주 2회, 총 16시간)</p>
            
            <h3>수료 혜택</h3>
            <ul>
                <li>수료증 발급</li>
                <li>우수 수료자 시상</li>
                <li>심화 과정 우선 등록</li>
            </ul>
        </div>
    </section>
    
    <section class="program-category">
        <h2>독서 교육 프로그램</h2>
        <div class="program-details">
            <h3>프로그램 개요</h3>
            <p>읽기 능력 향상과 비판적 사고력 개발을 목표로 하는 체계적인 독서 교육 프로그램입니다.</p>
            
            <h3>프로그램 특징</h3>
            <ul>
                <li>수준별 맞춤 교육</li>
                <li>다양한 장르의 도서 활용</li>
                <li>토론 및 발표 중심 수업</li>
                <li>독서 습관 형성 지원</li>
            </ul>
            
            <h3>교육 과정</h3>
            <ul>
                <li>입문 과정: 기초 읽기 능력 향상</li>
                <li>중급 과정: 비판적 읽기와 분석</li>
                <li>고급 과정: 심화 독서와 논술</li>
            </ul>
        </div>
    </section>
    
    <section class="program-category">
        <h2>인지 개발 프로그램</h2>
        <div class="program-details">
            <h3>프로그램 개요</h3>
            <p>과학적 근거 기반의 인지 능력 향상 훈련 프로그램입니다.</p>
            
            <h3>훈련 영역</h3>
            <ul>
                <li>주의력 및 집중력</li>
                <li>기억력 및 학습 능력</li>
                <li>문제 해결 능력</li>
                <li>창의적 사고력</li>
            </ul>
            
            <h3>프로그램 방법</h3>
            <ul>
                <li>개인별 인지 능력 평가</li>
                <li>맞춤형 훈련 프로그램 설계</li>
                <li>정기적 진도 평가 및 피드백</li>
                <li>게임화된 학습 도구 활용</li>
            </ul>
        </div>
    </section>
    
    <section class="program-category">
        <h2>전문가 양성 과정</h2>
        <div class="program-details">
            <h3>프로그램 개요</h3>
            <p>AI 역량 교육 전문가를 양성하는 심화 교육 과정입니다.</p>
            
            <h3>자격 요건</h3>
            <ul>
                <li>관련 분야 학사 학위 이상</li>
                <li>교육 경험 또는 관련 업무 경험</li>
                <li>AI 기초 지식</li>
            </ul>
            
            <h3>교육 내용</h3>
            <ul>
                <li>AI 교육 방법론</li>
                <li>교육 프로그램 설계</li>
                <li>평가 및 피드백 기법</li>
                <li>교수 실습</li>
            </ul>
            
            <h3>자격증 발급</h3>
            <p>과정 수료 시 AI 역량 교육 전문가 자격증 발급</p>
        </div>
    </section>
    
    <section class="program-registration">
        <h2>프로그램 신청</h2>
        <p>관심 있는 프로그램에 대한 자세한 정보는 문의하기를 통해 확인하실 수 있습니다.</p>
        <div class="cta-buttons">
            <a href="/contact" class="btn btn-primary">문의하기</a>
            <a href="/notices" class="btn btn-secondary">공지사항</a>
        </div>
    </section>',
    '프로그램 안내 - 국민AI역량진흥문화원',
    '국민AI역량진흥문화원의 AI 리터러시, 독서교육, 인지개발, 전문가 양성 프로그램을 소개합니다.',
    'AI교육,프로그램,독서교육,인지개발,전문가양성',
    'published',
    1,
    NOW(),
    @admin_id,
    @admin_id
)
ON DUPLICATE KEY UPDATE `updated_at` = NOW();

-- 4. 개인정보처리방침
INSERT INTO `pages` (`title`, `slug`, `content`, `meta_title`, `meta_description`, `meta_keywords`, `status`, `is_published`, `published_at`, `created_by`, `updated_by`)
VALUES (
    '개인정보처리방침',
    'privacy',
    '<section class="page-header">
        <h1>개인정보처리방침</h1>
        <p>국민AI역량진흥문화원은 이용자의 개인정보를 중요시하며, 관련 법규를 준수하고 있습니다.</p>
    </section>
    
    <section class="privacy-content">
        <h2>제1조 (개인정보의 처리 목적)</h2>
        <p>국민AI역량진흥문화원은 다음의 목적을 위하여 개인정보를 처리합니다.</p>
        <ul>
            <li>회원 가입 및 관리</li>
            <li>교육 프로그램 운영 및 관리</li>
            <li>공지사항 전달 및 문의사항 응대</li>
            <li>서비스 개선 및 통계 분석</li>
        </ul>
        
        <h2>제2조 (개인정보의 처리 및 보유 기간)</h2>
        <p>개인정보는 수집 목적 달성 시까지 보유하며, 관련 법령에 따라 일정 기간 보관할 수 있습니다.</p>
        
        <h2>제3조 (처리하는 개인정보의 항목)</h2>
        <ul>
            <li>필수항목: 이름, 이메일, 연락처</li>
            <li>선택항목: 주소, 소속, 직책</li>
        </ul>
        
        <h2>제4조 (개인정보의 제3자 제공)</h2>
        <p>원칙적으로 이용자의 개인정보를 제3자에게 제공하지 않습니다.</p>
        
        <h2>제5조 (개인정보의 파기)</h2>
        <p>개인정보 보유기간의 경과, 처리목적 달성 등 개인정보가 불필요하게 되었을 때에는 지체 없이 파기합니다.</p>
        
        <h2>제6조 (정보주체의 권리·의무 및 행사방법)</h2>
        <p>정보주체는 다음과 같은 권리를 행사할 수 있습니다:</p>
        <ul>
            <li>개인정보 열람 요구</li>
            <li>개인정보 정정·삭제 요구</li>
            <li>개인정보 처리정지 요구</li>
        </ul>
        
        <h2>제7조 (개인정보 보호책임자)</h2>
        <div class="contact-info">
            <p><strong>개인정보 보호책임자:</strong> 홍길동</p>
            <p><strong>연락처:</strong> privacy@krcc.kiam.kr</p>
            <p><strong>전화:</strong> 02-XXXX-XXXX</p>
        </div>
        
        <h2>제8조 (개인정보 처리방침 변경)</h2>
        <p>이 개인정보 처리방침은 2024년 1월 1일부터 적용되며, 변경 시 웹사이트를 통해 공지합니다.</p>
        
        <p class="update-date"><strong>최종 수정일:</strong> 2024년 12월 28일</p>
    </section>',
    '개인정보처리방침 - 국민AI역량진흥문화원',
    '국민AI역량진흥문화원 개인정보처리방침',
    '개인정보처리방침,개인정보보호',
    'published',
    1,
    NOW(),
    @admin_id,
    @admin_id
)
ON DUPLICATE KEY UPDATE `updated_at` = NOW();

-- 5. 이용약관
INSERT INTO `pages` (`title`, `slug`, `content`, `meta_title`, `meta_description`, `meta_keywords`, `status`, `is_published`, `published_at`, `created_by`, `updated_by`)
VALUES (
    '이용약관',
    'terms',
    '<section class="page-header">
        <h1>이용약관</h1>
        <p>국민AI역량진흥문화원 웹사이트 이용약관입니다.</p>
    </section>
    
    <section class="terms-content">
        <h2>제1조 (목적)</h2>
        <p>이 약관은 국민AI역량진흥문화원(이하 "문화원")이 제공하는 모든 서비스의 이용조건 및 절차, 이용자와 문화원의 권리, 의무 및 책임사항을 규정함을 목적으로 합니다.</p>
        
        <h2>제2조 (정의)</h2>
        <ul>
            <li>"서비스"란 문화원이 제공하는 모든 교육 및 온라인 서비스를 의미합니다.</li>
            <li>"이용자"란 본 약관에 따라 문화원이 제공하는 서비스를 받는 회원 및 비회원을 말합니다.</li>
            <li>"회원"이란 문화원에 개인정보를 제공하여 회원등록을 한 자를 말합니다.</li>
        </ul>
        
        <h2>제3조 (약관의 효력 및 변경)</h2>
        <p>본 약관은 서비스 화면에 게시하거나 기타의 방법으로 공지함으로써 효력이 발생합니다.</p>
        
        <h2>제4조 (이용계약의 성립)</h2>
        <p>이용계약은 이용자가 본 약관에 동의하고 서비스 이용신청을 완료함으로써 성립됩니다.</p>
        
        <h2>제5조 (서비스의 제공)</h2>
        <p>문화원은 다음과 같은 서비스를 제공합니다:</p>
        <ul>
            <li>AI 역량 교육 프로그램</li>
            <li>독서 교육 프로그램</li>
            <li>인지 개발 프로그램</li>
            <li>전문가 양성 과정</li>
            <li>온라인 학습 자료 제공</li>
            <li>기타 문화원이 정하는 서비스</li>
        </ul>
        
        <h2>제6조 (서비스의 중단)</h2>
        <p>문화원은 다음의 경우 서비스 제공을 일시적으로 중단할 수 있습니다:</p>
        <ul>
            <li>시스템 정기점검, 서버 증설 및 교체 시</li>
            <li>국가비상사태, 정전, 서비스 설비의 장애 또는 서비스 이용의 폭주 등으로 정상적인 서비스 제공이 불가능할 경우</li>
        </ul>
        
        <h2>제7조 (이용자의 의무)</h2>
        <p>이용자는 다음 행위를 하여서는 안 됩니다:</p>
        <ul>
            <li>신청 또는 변경 시 허위 내용의 등록</li>
            <li>타인의 정보 도용</li>
            <li>문화원에 게시된 정보의 무단 변경</li>
            <li>문화원이 정한 정보 이외의 정보(컴퓨터 프로그램 등) 등의 송신 또는 게시</li>
            <li>문화원 및 기타 제3자의 저작권 등 지적재산권에 대한 침해</li>
            <li>문화원 및 기타 제3자의 명예를 손상시키거나 업무를 방해하는 행위</li>
        </ul>
        
        <h2>제8조 (저작권의 귀속 및 이용제한)</h2>
        <p>문화원이 작성한 저작물에 대한 저작권 기타 지적재산권은 문화원에 귀속합니다.</p>
        
        <h2>제9조 (분쟁해결)</h2>
        <p>본 약관과 관련하여 발생한 분쟁에 대해서는 대한민국 법을 적용하며, 소송이 필요한 경우 문화원의 소재지를 관할하는 법원을 전속관할로 합니다.</p>
        
        <p class="update-date"><strong>시행일:</strong> 2024년 1월 1일</p>
        <p class="update-date"><strong>최종 수정일:</strong> 2024년 12월 28일</p>
    </section>',
    '이용약관 - 국민AI역량진흥문화원',
    '국민AI역량진흥문화원 이용약관',
    '이용약관,서비스약관',
    'published',
    1,
    NOW(),
    @admin_id,
    @admin_id
)
ON DUPLICATE KEY UPDATE `updated_at` = NOW();

-- ============================================================
-- 완료 메시지
-- ============================================================

SELECT '✅ 페이지 콘텐츠 입력 완료!' AS status;
SELECT COUNT(*) AS total_pages FROM pages;
