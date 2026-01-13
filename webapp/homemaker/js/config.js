// ====================================
// API 설정 파일
// 환경에 따라 API 엔드포인트 변경
// ====================================

// 환경 설정
const ENV = {
    // 로컬 개발 환경
    development: {
        API_BASE_URL: 'http://localhost:3000/api',
        WEB_BASE_URL: 'http://localhost'
    },
    
    // 외부 서버 (aicod.kiam.kr)
    production: {
        API_BASE_URL: '/api',  // 상대 경로 - 같은 도메인 사용
        WEB_BASE_URL: ''
    },
    
    // Homemaker 환경 (aicod.kiam.kr/homemaker)
    homemaker: {
        API_BASE_URL: '/homemaker/api',  // homemaker 전용 API 경로
        WEB_BASE_URL: '/homemaker'
    },
    
    // GenSpark 환경 (기존)
    genspark: {
        API_BASE_URL: '/tables',  // 상대 경로
        WEB_BASE_URL: ''
    }
};

// 현재 환경 감지
function detectEnvironment() {
    const hostname = window.location.hostname;
    const pathname = window.location.pathname;
    
    // homemaker 경로 체크 (최우선)
    if (pathname.startsWith('/homemaker/') || pathname === '/homemaker') {
        return 'homemaker';
    }
    
    if (hostname === 'localhost' || hostname === '127.0.0.1') {
        return 'development';
    } else if (hostname === '172.233.72.208') {
        return 'production';
    } else if (hostname.includes('gensparkspace.com')) {
        return 'genspark';
    } else if (hostname.includes('aicod.kiam.kr')) {
        return 'production'; // aicod.kiam.kr 도메인도 production으로 처리
    } else {
        return 'production'; // 기본값
    }
}

// 현재 환경 설정 가져오기
const currentEnv = detectEnvironment();
const config = ENV[currentEnv];

// Export (브라우저 환경)
window.API_CONFIG = config;
window.CURRENT_ENV = currentEnv;

console.log(`🌍 환경: ${currentEnv}`);
console.log(`📡 API 주소: ${config.API_BASE_URL}`);
