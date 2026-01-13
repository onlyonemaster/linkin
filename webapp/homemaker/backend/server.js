// ====================================
// Homemaker AI 랜딩페이지
// 백엔드 API 서버 (Node.js + Express)
// ====================================

require('dotenv').config();
const express = require('express');
const cors = require('cors');
const helmet = require('helmet');
const morgan = require('morgan');

// ====================================
// 앱 설정
// ====================================
const app = express();
const PORT = process.env.PORT || 7000;

// ====================================
// 미들웨어
// ====================================

// 보안 헤더
app.use(helmet());

// CORS 설정
const corsOptions = {
    origin: process.env.CORS_ORIGIN ? process.env.CORS_ORIGIN.split(',') : '*',
    methods: ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'],
    allowedHeaders: ['Content-Type', 'Authorization'],
    credentials: true
};
app.use(cors(corsOptions));

// JSON 파싱
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

// 로깅
if (process.env.NODE_ENV !== 'production') {
    app.use(morgan('dev'));
} else {
    app.use(morgan('combined'));
}

// ====================================
// 데이터베이스 연결
// ====================================
const db = require('./config/database');

// 데이터베이스 연결 테스트
db.connect()
    .then(() => console.log('✅ 데이터베이스 연결 성공'))
    .catch(err => {
        console.error('❌ 데이터베이스 연결 실패:', err.message);
        process.exit(1);
    });

// ====================================
// 라우트
// ====================================

// 헬스 체크
app.get('/health', (req, res) => {
    res.json({
        status: 'OK',
        timestamp: new Date().toISOString(),
        uptime: process.uptime()
    });
});

// API 라우트
app.use('/api/tables', require('./routes/tables'));
app.use('/api/auth', require('./routes/auth'));
app.use('/api/ai', require('./routes/ai'));

// 루트 경로
app.get('/', (req, res) => {
    res.json({
        message: 'Homemaker AI 랜딩페이지 API 서버',
        version: '1.0.0',
        endpoints: {
            health: '/health',
            applications: '/api/tables/applications',
            auth: '/api/auth/login'
        }
    });
});

// ====================================
// 에러 핸들링
// ====================================

// 404 에러
app.use((req, res) => {
    res.status(404).json({
        error: 'Not Found',
        message: `경로를 찾을 수 없습니다: ${req.method} ${req.path}`
    });
});

// 전역 에러 핸들러
app.use((err, req, res, next) => {
    console.error('Error:', err);
    
    const statusCode = err.statusCode || 500;
    const message = err.message || '서버 내부 오류가 발생했습니다';
    
    res.status(statusCode).json({
        error: process.env.NODE_ENV === 'production' ? 'Internal Server Error' : err.name,
        message: message,
        ...(process.env.NODE_ENV !== 'production' && { stack: err.stack })
    });
});

// ====================================
// 서버 시작
// ====================================
app.listen(PORT, '0.0.0.0', () => {
    console.log(`
╔═══════════════════════════════════════════════════╗
║   🏠 Homemaker AI API 서버 시작됨                 ║
╠═══════════════════════════════════════════════════╣
║   포트: ${PORT}                                    ║
║   환경: ${process.env.NODE_ENV || 'development'}  ║
║   DB: ${process.env.DB_TYPE || 'mysql'}           ║
╚═══════════════════════════════════════════════════╝
    `);
});

// 프로세스 종료 처리
process.on('SIGINT', async () => {
    console.log('\n서버 종료 중...');
    await db.close();
    process.exit(0);
});

process.on('SIGTERM', async () => {
    console.log('\n서버 종료 중...');
    await db.close();
    process.exit(0);
});

module.exports = app;
