#!/usr/bin/env node

/**
 * 데이터베이스 초기 데이터 입력 스크립트
 * Phase 3: 콘텐츠 마이그레이션
 */

const mysql = require('mysql2/promise');
const bcrypt = require('bcryptjs');
require('dotenv').config();

async function main() {
  console.log('🚀 데이터베이스 초기 데이터 입력 시작...\n');

  let connection;
  
  try {
    // 데이터베이스 연결
    connection = await mysql.createConnection({
      host: process.env.DB_HOST || 'localhost',
      user: process.env.DB_USER || 'root',
      password: process.env.DB_PASSWORD || '',
      database: process.env.DB_NAME || 'kreadingdb',
    });

    console.log('✅ 데이터베이스 연결 성공\n');

    // 1. 사용자 데이터 입력
    console.log('👥 사용자 데이터 입력 중...');
    const hashedPassword = await bcrypt.hash('admin123', 10);
    
    const users = [
      { email: 'admin@krcc.kiam.kr', password: hashedPassword, name: '시스템 관리자', role: 'super_admin' },
      { email: 'kim@krcc.kiam.kr', password: hashedPassword, name: '김관리', role: 'admin' },
      { email: 'lee@krcc.kiam.kr', password: hashedPassword, name: '이에디터', role: 'editor' },
      { email: 'park@krcc.kiam.kr', password: hashedPassword, name: '박검토', role: 'reviewer' },
    ];

    for (const user of users) {
      try {
        await connection.execute(
          `INSERT INTO users (email, password, name, role, is_active, created_at, updated_at)
           VALUES (?, ?, ?, ?, 1, NOW(), NOW())
           ON DUPLICATE KEY UPDATE password = VALUES(password), updated_at = NOW()`,
          [user.email, user.password, user.name, user.role]
        );
        console.log(`  ✓ ${user.name} (${user.email})`);
      } catch (error) {
        console.log(`  ⚠️  ${user.name} - 이미 존재하거나 오류`);
      }
    }

    console.log('\n📄 페이지 데이터 입력 중...');
    const pages = [
      {
        title: '홈',
        slug: 'home',
        content: `<div class="hero">
  <h1>국민AI역량진흥문화원</h1>
  <p>AI시대 인간 핵심역량개발의 선도기관</p>
</div>

<section class="about">
  <h2>우리는 AI시대를 살아가는 데 필요한 인간 핵심역량을 개발합니다</h2>
  <p>창의성, 비판적 사고, 협업, 소통 능력을 키워드로 다양한 프로그램을 운영하고 있습니다.</p>
</section>`,
        status: 'published',
        meta_title: '국민AI역량진흥문화원',
        meta_description: 'AI시대 인간 핵심역량개발을 선도하는 국민AI역량진흥문화원입니다.',
      },
      {
        title: '기관 소개',
        slug: 'about',
        content: `<h1>기관 소개</h1>

<section>
  <h2>비전</h2>
  <p>AI시대 인간 핵심역량개발의 선도기관</p>
</section>

<section>
  <h2>미션</h2>
  <p>AI시대를 살아가는 데 필요한 인간 핵심역량을 개발하고 보급합니다.</p>
</section>

<section>
  <h2>핵심 가치</h2>
  <ul>
    <li>창의성 (Creativity)</li>
    <li>비판적 사고 (Critical Thinking)</li>
    <li>협업 (Collaboration)</li>
    <li>소통 (Communication)</li>
  </ul>
</section>`,
        status: 'published',
        meta_title: '기관 소개 - 국민AI역량진흥문화원',
        meta_description: 'AI시대 인간 핵심역량개발을 선도하는 국민AI역량진흥문화원을 소개합니다.',
      },
      {
        title: '프로그램 안내',
        slug: 'programs',
        content: `<h1>프로그램 안내</h1>

<section>
  <h2>독서토론 프로그램</h2>
  <p>비판적 사고력과 소통 능력을 기르는 독서토론 프로그램</p>
  <ul>
    <li>대상: 초등 4학년 ~ 중학생</li>
    <li>기간: 12주 과정</li>
    <li>내용: 주 1회 2시간 독서토론</li>
  </ul>
</section>

<section>
  <h2>AI시대 핵심역량 개발</h2>
  <p>AI와 협업하는 시대를 준비하는 역량 개발 프로그램</p>
  <ul>
    <li>대상: 중학생 ~ 성인</li>
    <li>기간: 8주 과정</li>
    <li>내용: AI 리터러시, 창의적 문제해결</li>
  </ul>
</section>

<section>
  <h2>청소년 리더십 캠프</h2>
  <p>미래 리더로 성장하는 청소년 리더십 집중 프로그램</p>
  <ul>
    <li>대상: 중학생 ~ 고등학생</li>
    <li>기간: 2박 3일</li>
    <li>내용: 리더십 이론 및 실습, 팀 빌딩</li>
  </ul>
</section>`,
        status: 'published',
        meta_title: '프로그램 안내 - 국민AI역량진흥문화원',
        meta_description: 'AI시대 핵심역량을 개발하는 다양한 교육 프로그램을 소개합니다.',
      },
    ];

    for (const page of pages) {
      try {
        const [result] = await connection.execute(
          `INSERT INTO pages (title, slug, content, status, meta_title, meta_description, author_id, created_at, updated_at, published_at)
           VALUES (?, ?, ?, ?, ?, ?, 1, NOW(), NOW(), NOW())
           ON DUPLICATE KEY UPDATE content = VALUES(content), updated_at = NOW()`,
          [page.title, page.slug, page.content, page.status, page.meta_title, page.meta_description]
        );
        console.log(`  ✓ ${page.title}`);
      } catch (error) {
        console.log(`  ⚠️  ${page.title} - 이미 존재하거나 오류`);
      }
    }

    console.log('\n📢 공지사항 데이터 입력 중...');
    const notices = [
      {
        title: '2025년 신년 인사',
        content: '<p>새해 복 많이 받으세요!</p><p>2025년 국민AI역량진흥문화원은 더욱 발전된 프로그램으로 여러분을 찾아뵙겠습니다.</p>',
        is_pinned: 1,
      },
      {
        title: '독서토론 프로그램 참가자 모집',
        content: '<p>2025년 상반기 독서토론 프로그램 참가자를 모집합니다.</p><h3>모집 대상</h3><ul><li>초등 4학년 ~ 중학생</li></ul><h3>모집 기간</h3><p>2025년 1월 10일 ~ 1월 31일</p>',
        is_pinned: 1,
      },
      {
        title: '12월 정기 휴무 안내',
        content: '<p>12월 25일(수) ~ 12월 27일(금)은 정기 휴무입니다.</p>',
        is_pinned: 0,
      },
    ];

    for (const notice of notices) {
      try {
        await connection.execute(
          `INSERT INTO notices (title, content, is_pinned, allow_comments, author_id, views, created_at, updated_at)
           VALUES (?, ?, ?, 1, 1, 0, NOW(), NOW())
           ON DUPLICATE KEY UPDATE updated_at = NOW()`,
          [notice.title, notice.content, notice.is_pinned]
        );
        console.log(`  ✓ ${notice.title}`);
      } catch (error) {
        console.log(`  ⚠️  ${notice.title} - 이미 존재하거나 오류`);
      }
    }

    console.log('\n🎉 행사 데이터 입력 중...');
    const events = [
      {
        title: '독서토론 프로그램 설명회',
        description: '<p>2025년 독서토론 프로그램에 대한 자세한 설명회를 개최합니다.</p>',
        event_date: '2025-01-15 14:00:00',
        end_date: '2025-01-15 16:00:00',
        location: '본관 3층 세미나실',
        max_participants: 50,
        fee: 0,
      },
      {
        title: 'AI시대 핵심역량 워크숍',
        description: '<p>AI와 함께 살아가는 시대, 필요한 핵심역량을 함께 개발하는 워크숍입니다.</p>',
        event_date: '2025-01-20 10:00:00',
        end_date: '2025-01-20 18:00:00',
        location: '온라인 (Zoom)',
        max_participants: 100,
        fee: 50000,
      },
      {
        title: '청소년 리더십 캠프',
        description: '<p>미래 리더로 성장하는 청소년 리더십 집중 캠프입니다.</p>',
        event_date: '2025-02-10 09:00:00',
        end_date: '2025-02-12 18:00:00',
        location: '강원도 평창 연수원',
        max_participants: 30,
        fee: 150000,
      },
    ];

    for (const event of events) {
      try {
        await connection.execute(
          `INSERT INTO events (title, description, event_date, end_date, location, max_participants, registration_deadline, fee, author_id, created_at, updated_at)
           VALUES (?, ?, ?, ?, ?, ?, DATE_SUB(?, INTERVAL 1 DAY), ?, 1, NOW(), NOW())
           ON DUPLICATE KEY UPDATE updated_at = NOW()`,
          [event.title, event.description, event.event_date, event.end_date, event.location, event.max_participants, event.event_date, event.fee]
        );
        console.log(`  ✓ ${event.title}`);
      } catch (error) {
        console.log(`  ⚠️  ${event.title} - 이미 존재하거나 오류`);
      }
    }

    console.log('\n✅ 모든 데이터 입력 완료!');
    console.log('\n📊 데이터 요약:');
    
    const [userCount] = await connection.execute('SELECT COUNT(*) as count FROM users');
    const [pageCount] = await connection.execute('SELECT COUNT(*) as count FROM pages');
    const [noticeCount] = await connection.execute('SELECT COUNT(*) as count FROM notices');
    const [eventCount] = await connection.execute('SELECT COUNT(*) as count FROM events');
    
    console.log(`  - 사용자: ${userCount[0].count}명`);
    console.log(`  - 페이지: ${pageCount[0].count}개`);
    console.log(`  - 공지사항: ${noticeCount[0].count}개`);
    console.log(`  - 행사: ${eventCount[0].count}개`);
    
    console.log('\n🔐 관리자 로그인 정보:');
    console.log('  이메일: admin@krcc.kiam.kr');
    console.log('  비밀번호: admin123');

  } catch (error) {
    console.error('\n❌ 오류 발생:', error.message);
    process.exit(1);
  } finally {
    if (connection) {
      await connection.end();
    }
  }
}

main();
