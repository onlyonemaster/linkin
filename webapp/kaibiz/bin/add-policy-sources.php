<?php
/**
 * K-AIBA 정책 소스 대량 추가 스크립트
 * 
 * 한국의 AI/인공지능 정책사업을 제공하는 모든 주요 기관을 자동으로 등록합니다.
 */

// 환경변수 로드
$envFile = dirname(__DIR__) . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        if (strpos($line, '=') === false) continue;
        
        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);
        
        if (!array_key_exists($name, $_ENV)) {
            $_ENV[$name] = $value;
        }
    }
}

require_once dirname(__DIR__) . '/app/Services/Core/Database.php';

// 데이터베이스 연결
$db = new \App\Services\Core\Database();

// AI/인공지능 관련 키워드 (70+개)
$defaultKeywords = [
    // 핵심 키워드
    'AI', '인공지능', 'Artificial Intelligence', '에이아이',
    '머신러닝', '기계학습', 'Machine Learning', 'ML',
    '딥러닝', '심층학습', 'Deep Learning', 'DL',
    '빅데이터', 'Big Data', '데이터분석', '데이터사이언스',
    
    // 기술 키워드
    '자연어처리', 'NLP', '언어모델', 'LLM',
    '컴퓨터비전', 'Computer Vision', '이미지인식', '영상분석',
    '음성인식', '음성합성', 'TTS', 'STT',
    '챗봇', 'Chatbot', '대화형AI', '대화시스템',
    '생성AI', 'Generative AI', 'GPT', 'ChatGPT',
    '신경망', 'Neural Network', '강화학습', 'Reinforcement Learning',
    
    // 산업/응용 키워드
    '지능형서비스', '스마트팩토리', '스마트제조',
    'AI플랫폼', 'AI모델', 'AI솔루션', 'AI시스템',
    'AI스타트업', 'AI기업', 'AI개발', 'AI연구',
    '디지털전환', 'DX', '디지털혁신', '디지털트랜스포메이션',
    '4차산업혁명', 'Industry 4.0', '인더스트리4.0',
    
    // 지원/육성 키워드
    'AI육성', 'AI지원사업', 'AI바우처', 'AI예산',
    'AI교육', 'AI인재양성', 'AI전문가', 'AI개발자',
    'AI실증', 'AI테스트베드', 'AI검증', 'AI실험',
    'AI규제샌드박스', 'AI안전', 'AI윤리', 'AI법률',
    
    // 추가 유사어
    '지능형', '스마트', 'Smart', 'Intelligent',
    '자동화', 'Automation', '최적화', 'Optimization',
    '예측', 'Prediction', '추천', 'Recommendation',
    '분류', 'Classification', '군집', 'Clustering',
    
    // 추가 키워드 (정책사업 관련)
    '창업', '스타트업', 'Startup', '벤처',
    '기술개발', 'R&D', '연구개발', '실용화',
    '사업화', '상용화', '글로벌', '해외진출'
];

// 기본 고급 설정 JSON
$defaultConfig = [
    'timeout' => 30,
    'retry_count' => 3,
    'user_agent' => 'Mozilla/5.0 (compatible; K-AIBA-Bot/1.0; +https://kaibiz.kiam.kr)',
    'headers' => [
        'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
        'Accept-Language' => 'ko-KR,ko;q=0.9,en;q=0.8',
        'Accept-Encoding' => 'gzip, deflate, br',
        'Cache-Control' => 'no-cache'
    ],
    'selector' => '.notice-list .item, .board-list li, .policy-list .row, .bbs-list tr, .list-item',
    'title_selector' => '.title, .subject, h3, h4, .tit',
    'content_selector' => '.content, .description, .summary, .cont',
    'link_selector' => 'a',
    'date_selector' => '.date, .regdate, time, .write-date',
    'pagination' => [
        'enabled' => true,
        'max_pages' => 5,
        'selector' => '.pagination a, .paging a, .page-link'
    ],
    'filter' => [
        'min_title_length' => 10,
        'min_content_length' => 50,
        'exclude_keywords' => [
            '테스트', '점검', '공사', '중단', '종료',
            '마감', '취소', '연기', '폐지'
        ],
        'include_ai_keywords' => true,
        'keyword_match_mode' => 'any'
    ],
    'ai_analysis' => [
        'enabled' => true,
        'auto_analyze' => true,
        'min_relevance_score' => 60
    ]
];

// 등록할 정책 소스 목록
$sources = [
    // 1. 중앙부처 (정부 부처)
    [
        'name' => '과학기술정보통신부',
        'type' => 'crawling',
        'url' => 'https://www.msit.go.kr/bbs/list.do?sCode=user&mId=113&mPid=112',
        'description' => 'AI 3대 강국 정책, ICT 기술개발, 디지털 전환 지원',
        'category' => '중앙부처'
    ],
    [
        'name' => '중소벤처기업부',
        'type' => 'crawling',
        'url' => 'https://www.mss.go.kr/site/smba/ex/bbs/List.do?cbIdx=86',
        'description' => 'AI 스타트업 육성, 창업지원, 기술사업화',
        'category' => '중앙부처'
    ],
    [
        'name' => '산업통상자원부',
        'type' => 'crawling',
        'url' => 'https://www.motie.go.kr/motie/ne/announce/notice/bbs/bbsList.do?bbs_cd_n=5',
        'description' => 'AI 산업육성, 스마트공장, 제조혁신',
        'category' => '중앙부처'
    ],
    [
        'name' => '고용노동부',
        'type' => 'crawling',
        'url' => 'https://www.moel.go.kr/info/publict/publictNotice/list.do',
        'description' => 'AI 인재양성, 디지털 훈련, 재직자 교육',
        'category' => '중앙부처'
    ],
    
    // 2. 정부 산하기관 (AI/ICT 전문기관)
    [
        'name' => 'NIPA (정보통신산업진흥원)',
        'type' => 'crawling',
        'url' => 'https://www.nipa.kr/home/bsnsAll/0/nttList',
        'description' => 'AI바우처, GPU지원, AI산업융합, ICT혁신',
        'category' => '정부산하기관'
    ],
    [
        'name' => 'IITP (정보통신기획평가원)',
        'type' => 'crawling',
        'url' => 'https://www.iitp.kr/kr/1/business/businessNotice.it',
        'description' => 'AI R&D, 인재양성, AI대학원, 기술개발',
        'category' => '정부산하기관'
    ],
    [
        'name' => 'KISA (한국인터넷진흥원)',
        'type' => 'crawling',
        'url' => 'https://www.kisa.or.kr/public/announcements/List.do',
        'description' => 'AI 보안, 정보보호, 디지털보안, 사이버안전',
        'category' => '정부산하기관'
    ],
    [
        'name' => 'ETRI (한국전자통신연구원)',
        'type' => 'crawling',
        'url' => 'https://www.etri.re.kr/webzine/20230118/sub03.html',
        'description' => 'AI 원천기술, 연구개발, 기술이전',
        'category' => '정부산하기관'
    ],
    [
        'name' => 'KISTI (한국과학기술정보연구원)',
        'type' => 'crawling',
        'url' => 'https://www.kisti.re.kr/notifications/post/notice',
        'description' => 'AI 슈퍼컴퓨팅, 빅데이터, 과학기술정보',
        'category' => '정부산하기관'
    ],
    [
        'name' => 'KIAT (한국산업기술진흥원)',
        'type' => 'crawling',
        'url' => 'https://www.kiat.or.kr/site/main/content/notice01',
        'description' => 'AI 산업기술, 협력연구, 기술혁신',
        'category' => '정부산하기관'
    ],
    
    // 3. 창업 지원 전문기관
    [
        'name' => 'K-Startup (창업진흥원)',
        'type' => 'api',
        'url' => 'https://www.k-startup.go.kr/api/aipcbiz/listAipcbizTc.json',
        'description' => 'AI 스타트업, 창업지원, 투자유치, 액셀러레이팅',
        'category' => '창업지원'
    ],
    [
        'name' => '중소기업기술정보진흥원 (TIPA)',
        'type' => 'crawling',
        'url' => 'https://www.tipa.or.kr/biz/notice/list.do',
        'description' => 'AI 기술혁신, 스마트제조, 디지털전환',
        'category' => '창업지원'
    ],
    [
        'name' => '중소기업진흥공단',
        'type' => 'crawling',
        'url' => 'https://www.kosmes.or.kr/sbc/SH/NTS/SHNTS001M0.do',
        'description' => 'AI 기업지원, 융자, 컨설팅, 경영지원',
        'category' => '창업지원'
    ],
    
    // 4. 통합 정보 포털
    [
        'name' => '기업마당 (통합공고)',
        'type' => 'crawling',
        'url' => 'https://www.bizinfo.go.kr/web/lay1/bbs/S1T122C128/AS/74/list.do',
        'description' => '정부 전체 지원사업 통합 공고',
        'category' => '통합포털'
    ],
    [
        'name' => '정부24',
        'type' => 'crawling',
        'url' => 'https://www.gov.kr/portal/service/serviceList',
        'description' => '정부 서비스 통합 정보',
        'category' => '통합포털'
    ],
    [
        'name' => '중소벤처24',
        'type' => 'crawling',
        'url' => 'https://www.smes.go.kr/main/policyInfoSearch',
        'description' => '중소벤처 지원정책 통합 정보',
        'category' => '통합포털'
    ],
    
    // 5. 광역 지자체 (AI 중점 지역)
    [
        'name' => '서울특별시 (AI 허브)',
        'type' => 'crawling',
        'url' => 'https://www.seoul.go.kr/seoul/notice.do',
        'description' => 'AI 기술사업화, 서울형 R&D, 스타트업 육성',
        'category' => '서울'
    ],
    [
        'name' => '서울산업진흥원 (SBA)',
        'type' => 'crawling',
        'url' => 'https://www.sba.seoul.kr/kr/sboportal01Nm',
        'description' => '서울 AI 기업지원, 기술개발, 사업화',
        'category' => '서울'
    ],
    [
        'name' => '경기도',
        'type' => 'crawling',
        'url' => 'https://www.gg.go.kr/bbs/boardView.do?bsIdx=464&menuId=1535',
        'description' => 'AI 해외진출, 기업육성, 테크노파크',
        'category' => '경기'
    ],
    [
        'name' => '경기테크노파크',
        'type' => 'crawling',
        'url' => 'https://www.gtp.or.kr/web/board/BD_board.view.do?bbsid=B0000001&seq=24906',
        'description' => '경기 AI 기술지원, 연구개발, 시험인증',
        'category' => '경기'
    ],
    [
        'name' => '인천광역시',
        'type' => 'crawling',
        'url' => 'https://www.incheon.go.kr/IC010205',
        'description' => 'AI 스타트업파크, 기업지원',
        'category' => '인천'
    ],
    [
        'name' => '부산광역시',
        'type' => 'crawling',
        'url' => 'https://www.busan.go.kr/nbusannews/1458609',
        'description' => 'AI 특화단지, 블록체인 융합',
        'category' => '부산'
    ],
    [
        'name' => '대구광역시',
        'type' => 'crawling',
        'url' => 'https://www.daegu.go.kr/dgcity/index.do?menu_id=00000527',
        'description' => 'AI 허브, 의료AI, 스마트시티',
        'category' => '대구'
    ],
    [
        'name' => '광주광역시',
        'type' => 'crawling',
        'url' => 'https://www.gwangju.go.kr/contentsView.do?pageId=www329',
        'description' => 'AI 중심도시, 자율주행, 스마트공장',
        'category' => '광주'
    ],
    [
        'name' => '대전광역시',
        'type' => 'crawling',
        'url' => 'https://www.daejeon.go.kr/drh/drhContentsHtmlView.do?menuSeq=2466',
        'description' => 'AI 연구개발, 벤처육성, 기술혁신',
        'category' => '대전'
    ],
    [
        'name' => '울산광역시',
        'type' => 'crawling',
        'url' => 'https://www.ulsan.go.kr/u/rep/bmboard/list.ulsan?bmBoardId=notice',
        'description' => 'AI 제조혁신, 스마트산업',
        'category' => '울산'
    ],
    [
        'name' => '세종특별자치시',
        'type' => 'crawling',
        'url' => 'https://www.sejong.go.kr/bbs/R0002/list.do',
        'description' => 'AI 스마트시티, 디지털혁신',
        'category' => '세종'
    ],
    
    // 6. 주요 기초 지자체 (AI 특화 지역)
    [
        'name' => '판교테크노밸리 (성남시)',
        'type' => 'crawling',
        'url' => 'https://www.pangyoinnovalley.org/pangyovalley/sub060701',
        'description' => 'AI 스타트업 밸리, 기술혁신단지',
        'category' => '경기-성남'
    ],
    [
        'name' => '강남구',
        'type' => 'crawling',
        'url' => 'https://www.gangnam.go.kr/office/notice/list.do',
        'description' => 'AI 기업지원, 스타트업 육성',
        'category' => '서울-강남'
    ],
    
    // 7. 특화 연구기관
    [
        'name' => 'AI 연구원 (AIRI)',
        'type' => 'crawling',
        'url' => 'https://www.airi.kr/board/notice',
        'description' => 'AI 원천기술, 공동연구, 인재양성',
        'category' => '연구기관'
    ],
    [
        'name' => '한국생산기술연구원',
        'type' => 'crawling',
        'url' => 'https://www.kitech.re.kr/cop/bbs/BBSMSTR_000000000024/selectBoardList.do',
        'description' => 'AI 제조혁신, 스마트공장, 자동화',
        'category' => '연구기관'
    ],
    
    // 8. 분야별 특화 기관
    [
        'name' => '한국산업은행 (KDB)',
        'type' => 'crawling',
        'url' => 'https://www.kdb.co.kr/st?m=7007',
        'description' => 'AI 기업 금융지원, 투자',
        'category' => '금융지원'
    ],
    [
        'name' => '기술보증기금',
        'type' => 'crawling',
        'url' => 'https://www.kibo.or.kr/egsboard/EgsboardAction.do',
        'description' => 'AI 기업 보증, 투자, 평가',
        'category' => '금융지원'
    ],
    [
        'name' => '신용보증기금',
        'type' => 'crawling',
        'url' => 'https://www.kodit.co.kr/usr/cmm/pblancView/PBLAN001View.do',
        'description' => 'AI 스타트업 보증지원',
        'category' => '금융지원'
    ],
];

echo "====================================\n";
echo "K-AIBA 정책 소스 대량 추가 시작\n";
echo "====================================\n\n";

echo "등록할 소스 수: " . count($sources) . "개\n\n";

$successCount = 0;
$failCount = 0;
$skipCount = 0;

foreach ($sources as $index => $source) {
    $num = $index + 1;
    echo "[$num/" . count($sources) . "] {$source['name']} 등록 중...\n";
    echo "  - URL: {$source['url']}\n";
    echo "  - 타입: {$source['type']}\n";
    echo "  - 카테고리: {$source['category']}\n";
    
    try {
        // 중복 체크
        $existing = $db->table('policy_sources')
            ->where('name', $source['name'])
            ->first();
        
        if ($existing) {
            echo "  ⚠️  이미 존재하는 소스입니다. 건너뜁니다.\n\n";
            $skipCount++;
            continue;
        }
        
        // 소스 타입에 따른 설정 조정
        $config = $defaultConfig;
        
        if ($source['type'] === 'api') {
            // API 타입의 경우 셀렉터 제거
            unset($config['selector']);
            unset($config['title_selector']);
            unset($config['content_selector']);
            unset($config['link_selector']);
            unset($config['date_selector']);
            unset($config['pagination']);
            
            // API 설정 추가
            $config['response_format'] = 'json';
            $config['data_path'] = 'data';
        }
        
        // 카테고리를 config에 추가
        $config['category'] = $source['category'];
        $config['description'] = $source['description'];
        
        // 데이터 삽입
        $result = $db->table('policy_sources')->insert([
            'name' => $source['name'],
            'type' => $source['type'],
            'url' => $source['url'],
            'keywords' => json_encode($defaultKeywords, JSON_UNESCAPED_UNICODE),
            'config' => json_encode($config, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
            'is_active' => 1,
            'collect_interval' => 86400, // 24시간
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        
        if ($result) {
            echo "  ✅ 등록 완료!\n\n";
            $successCount++;
        } else {
            echo "  ❌ 등록 실패!\n\n";
            $failCount++;
        }
        
    } catch (Exception $e) {
        echo "  ❌ 오류 발생: " . $e->getMessage() . "\n\n";
        $failCount++;
    }
    
    // 속도 조절
    usleep(100000); // 0.1초 대기
}

echo "\n====================================\n";
echo "정책 소스 등록 완료\n";
echo "====================================\n\n";

echo "📊 등록 결과:\n";
echo "  ✅ 성공: {$successCount}개\n";
echo "  ⚠️  건너뜀: {$skipCount}개\n";
echo "  ❌ 실패: {$failCount}개\n";
echo "  📦 전체: " . count($sources) . "개\n\n";

echo "✅ 모든 작업이 완료되었습니다!\n";
echo "🌐 관리 페이지: https://kaibiz.kiam.kr/admin/policy-sources\n";
