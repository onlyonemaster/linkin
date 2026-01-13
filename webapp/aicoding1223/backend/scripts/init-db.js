// ====================================
// 데이터베이스 초기화 스크립트
// ====================================

require('dotenv').config();
const bcrypt = require('bcrypt');
const { v4: uuidv4 } = require('uuid');

const dbType = process.env.DB_TYPE || 'mysql';
const db = require('../config/database');

async function initializeDatabase() {
    console.log('🔄 데이터베이스 초기화 시작...\n');

    try {
        // 관리자 계정 확인
        const adminCheck = await db.query('SELECT * FROM admins WHERE username = ?', ['admin']);

        if (adminCheck.length === 0) {
            console.log('👤 기본 관리자 계정 생성 중...');

            // 비밀번호 해시 생성
            const passwordHash = await bcrypt.hash('admin2025!', 10);

            const adminData = {
                id: uuidv4(),
                username: 'admin',
                password_hash: passwordHash,
                name: '시스템 관리자',
                role: 'super_admin',
                created_at: Date.now(),
                updated_at: Date.now()
            };

            await db.insert('admins', adminData);
            console.log('✅ 관리자 계정 생성 완료 (ID: admin, PW: admin2025!)');
        } else {
            console.log('✅ 관리자 계정이 이미 존재합니다');
        }

        // 샘플 데이터 확인
        const applicationsCheck = await db.query('SELECT COUNT(*) as count FROM applications WHERE deleted = FALSE');
        const count = applicationsCheck[0].count;

        if (count === 0) {
            console.log('\n📝 샘플 데이터 생성 중...');

            const sampleData = [
                {
                    id: uuidv4(),
                    name: '김철수',
                    email: 'test1@example.com',
                    phone: '010-1234-5678',
                    occupation: '대표/사업가',
                    participation_type: '1:1 맞춤 코칭',
                    goals: '고객 관리 시스템 만들기',
                    status: 'pending',
                    deleted: false,
                    created_at: Date.now(),
                    updated_at: Date.now()
                },
                {
                    id: uuidv4(),
                    name: '이영희',
                    email: 'test2@example.com',
                    phone: '010-2345-6789',
                    occupation: '강사/코치',
                    participation_type: '소그룹 화상 워크숍',
                    goals: '수강 신청 페이지',
                    status: 'contacted',
                    deleted: false,
                    created_at: Date.now() - 86400000,
                    updated_at: Date.now() - 86400000
                },
                {
                    id: uuidv4(),
                    name: '박민수',
                    email: 'test3@example.com',
                    phone: '010-3456-7890',
                    occupation: '병원/클리닉 원장',
                    participation_type: '1:1 맞춤 코칭',
                    goals: '예약 시스템',
                    status: 'completed',
                    deleted: false,
                    created_at: Date.now() - 172800000,
                    updated_at: Date.now() - 172800000
                }
            ];

            for (const data of sampleData) {
                await db.insert('applications', data);
            }

            console.log(`✅ 샘플 데이터 ${sampleData.length}개 생성 완료`);
        } else {
            console.log(`\n✅ 신청자 데이터 ${count}개 존재`);
        }

        console.log('\n╔═══════════════════════════════════════╗');
        console.log('║   🎉 데이터베이스 초기화 완료!      ║');
        console.log('╠═══════════════════════════════════════╣');
        console.log('║   관리자 ID: admin                   ║');
        console.log('║   관리자 PW: admin2025!              ║');
        console.log('╚═══════════════════════════════════════╝\n');

    } catch (error) {
        console.error('❌ 초기화 실패:', error);
        process.exit(1);
    } finally {
        await db.close();
        process.exit(0);
    }
}

// 실행
initializeDatabase();
