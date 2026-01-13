#!/usr/bin/env node

/**
 * API 통합 테스트 스크립트
 * 모든 주요 API 엔드포인트를 테스트합니다.
 */

const BASE_URL = 'http://localhost:3007';
const TEST_CREDENTIALS = {
  email: 'admin@krcc.kiam.kr',
  password: 'admin123'
};

let authToken = null;

// 색상 코드
const colors = {
  reset: '\x1b[0m',
  green: '\x1b[32m',
  red: '\x1b[31m',
  yellow: '\x1b[33m',
  blue: '\x1b[34m',
  cyan: '\x1b[36m'
};

function log(message, color = 'reset') {
  console.log(`${colors[color]}${message}${colors.reset}`);
}

function logTest(name) {
  console.log(`\n${colors.cyan}━━━ ${name} ━━━${colors.reset}`);
}

function logSuccess(message) {
  log(`✓ ${message}`, 'green');
}

function logError(message) {
  log(`✗ ${message}`, 'red');
}

function logInfo(message) {
  log(`ℹ ${message}`, 'blue');
}

async function request(url, options = {}) {
  try {
    const headers = {
      'Content-Type': 'application/json',
      ...options.headers
    };

    if (authToken && !options.skipAuth) {
      headers['Authorization'] = `Bearer ${authToken}`;
    }

    const response = await fetch(`${BASE_URL}${url}`, {
      ...options,
      headers
    });

    const data = await response.json();
    return { status: response.status, data, ok: response.ok };
  } catch (error) {
    return { status: 0, error: error.message, ok: false };
  }
}

// 1. 인증 테스트
async function testAuth() {
  logTest('인증 시스템 테스트');

  // 로그인
  const loginRes = await request('/api/admin/auth/login', {
    method: 'POST',
    skipAuth: true,
    body: JSON.stringify(TEST_CREDENTIALS)
  });

  if (loginRes.ok && loginRes.data.token) {
    authToken = loginRes.data.token;
    logSuccess(`로그인 성공 (토큰: ${authToken.substring(0, 20)}...)`);
  } else {
    logError(`로그인 실패: ${JSON.stringify(loginRes.data)}`);
    return false;
  }

  // 사용자 정보 조회
  const meRes = await request('/api/admin/auth/me');
  if (meRes.ok && meRes.data.user) {
    logSuccess(`사용자 정보 조회 성공 (이름: ${meRes.data.user.name})`);
  } else {
    logError(`사용자 정보 조회 실패: ${JSON.stringify(meRes.data)}`);
  }

  return true;
}

// 2. 페이지 API 테스트
async function testPages() {
  logTest('페이지 관리 API 테스트');

  // 페이지 목록 조회
  const listRes = await request('/api/admin/pages?page=1&limit=10');
  if (listRes.ok && Array.isArray(listRes.data.data)) {
    logSuccess(`페이지 목록 조회 성공 (총 ${listRes.data.pagination.total}개)`);
    
    // 첫 번째 페이지가 있으면 상세 조회
    if (listRes.data.data.length > 0) {
      const pageId = listRes.data.data[0].id;
      const detailRes = await request(`/api/admin/pages/${pageId}`);
      if (detailRes.ok) {
        logSuccess(`페이지 상세 조회 성공 (ID: ${pageId}, 제목: ${detailRes.data.data.title})`);
      } else {
        logError(`페이지 상세 조회 실패: ${JSON.stringify(detailRes.data)}`);
      }
    }
  } else {
    logError(`페이지 목록 조회 실패: ${JSON.stringify(listRes.data)}`);
  }

  // 새 페이지 생성
  const newPage = {
    title: '테스트 페이지',
    slug: 'test-page-' + Date.now(),
    content: '<p>테스트 페이지 내용입니다.</p>',
    status: 'draft',
    meta_title: '테스트 페이지',
    meta_description: '테스트 설명'
  };

  const createRes = await request('/api/admin/pages', {
    method: 'POST',
    body: JSON.stringify(newPage)
  });

  if (createRes.ok && createRes.data.data) {
    const createdId = createRes.data.data.id;
    logSuccess(`페이지 생성 성공 (ID: ${createdId})`);

    // 페이지 수정
    const updateRes = await request(`/api/admin/pages/${createdId}`, {
      method: 'PUT',
      body: JSON.stringify({
        ...newPage,
        title: '수정된 테스트 페이지'
      })
    });

    if (updateRes.ok) {
      logSuccess(`페이지 수정 성공 (ID: ${createdId})`);
    } else {
      logError(`페이지 수정 실패: ${JSON.stringify(updateRes.data)}`);
    }

    // 페이지 삭제
    const deleteRes = await request(`/api/admin/pages/${createdId}`, {
      method: 'DELETE'
    });

    if (deleteRes.ok) {
      logSuccess(`페이지 삭제 성공 (ID: ${createdId})`);
    } else {
      logError(`페이지 삭제 실패: ${JSON.stringify(deleteRes.data)}`);
    }
  } else {
    logError(`페이지 생성 실패: ${JSON.stringify(createRes.data)}`);
  }
}

// 3. 공지사항 API 테스트
async function testNotices() {
  logTest('공지사항 관리 API 테스트');

  // 공지사항 목록 조회
  const listRes = await request('/api/admin/notices?page=1&limit=10');
  if (listRes.ok && Array.isArray(listRes.data.data)) {
    logSuccess(`공지사항 목록 조회 성공 (총 ${listRes.data.pagination.total}개)`);
    
    if (listRes.data.data.length > 0) {
      const noticeId = listRes.data.data[0].id;
      const detailRes = await request(`/api/admin/notices/${noticeId}`);
      if (detailRes.ok) {
        logSuccess(`공지사항 상세 조회 성공 (ID: ${noticeId}, 제목: ${detailRes.data.data.title})`);
      }
    }
  } else {
    logError(`공지사항 목록 조회 실패: ${JSON.stringify(listRes.data)}`);
  }
}

// 4. 행사 API 테스트
async function testEvents() {
  logTest('행사 관리 API 테스트');

  // 행사 목록 조회
  const listRes = await request('/api/admin/events?page=1&limit=10');
  if (listRes.ok && Array.isArray(listRes.data.data)) {
    logSuccess(`행사 목록 조회 성공 (총 ${listRes.data.pagination.total}개)`);
    
    if (listRes.data.data.length > 0) {
      const eventId = listRes.data.data[0].id;
      const detailRes = await request(`/api/admin/events/${eventId}`);
      if (detailRes.ok) {
        logSuccess(`행사 상세 조회 성공 (ID: ${eventId}, 제목: ${detailRes.data.data.title})`);
      }
    }
  } else {
    logError(`행사 목록 조회 실패: ${JSON.stringify(listRes.data)}`);
  }
}

// 5. 로그아웃 테스트
async function testLogout() {
  logTest('로그아웃 테스트');

  const logoutRes = await request('/api/admin/auth/logout', {
    method: 'POST'
  });

  if (logoutRes.ok) {
    logSuccess('로그아웃 성공');
    authToken = null;
  } else {
    logError(`로그아웃 실패: ${JSON.stringify(logoutRes.data)}`);
  }
}

// 메인 테스트 실행
async function runTests() {
  log('\n╔═══════════════════════════════════════════════════════╗', 'yellow');
  log('║       국민AI역량진흥문화원 API 통합 테스트           ║', 'yellow');
  log('╚═══════════════════════════════════════════════════════╝', 'yellow');
  
  logInfo(`테스트 서버: ${BASE_URL}`);
  logInfo(`시작 시간: ${new Date().toLocaleString()}`);

  const startTime = Date.now();

  try {
    // 인증 테스트 (필수)
    const authSuccess = await testAuth();
    if (!authSuccess) {
      logError('인증 테스트 실패. 테스트를 중단합니다.');
      process.exit(1);
    }

    // API 테스트
    await testPages();
    await testNotices();
    await testEvents();
    await testLogout();

    const endTime = Date.now();
    const duration = ((endTime - startTime) / 1000).toFixed(2);

    log('\n╔═══════════════════════════════════════════════════════╗', 'yellow');
    log('║                   테스트 완료                         ║', 'yellow');
    log('╚═══════════════════════════════════════════════════════╝', 'yellow');
    logInfo(`총 소요 시간: ${duration}초`);
    logSuccess('\n모든 테스트가 완료되었습니다! ✨\n');

  } catch (error) {
    logError(`\n테스트 중 오류 발생: ${error.message}\n`);
    console.error(error);
    process.exit(1);
  }
}

// 스크립트 실행
runTests();
