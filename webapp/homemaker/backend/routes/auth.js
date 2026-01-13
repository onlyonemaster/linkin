// ====================================
// 인증 API Routes (관리자 로그인)
// ====================================

const express = require('express');
const router = express.Router();
const { body, validationResult } = require('express-validator');
const bcrypt = require('bcrypt');
const jwt = require('jsonwebtoken');
const db = require('../config/database');
const dbUtils = require('../config/db-utils');

// ====================================
// POST /api/auth/login
// 관리자 로그인
// ====================================
router.post('/login', [
    body('username').trim().notEmpty().withMessage('아이디를 입력해주세요'),
    body('password').notEmpty().withMessage('비밀번호를 입력해주세요')
], async (req, res) => {
    try {
        const errors = validationResult(req);
        if (!errors.isEmpty()) {
            return res.status(400).json({ errors: errors.array() });
        }

        const { username, password } = req.body;

        // homemaker 사용자 조회
        const sql = 'SELECT * FROM homemaker_admins WHERE username = ?';
        const users = await db.query(sql, [username]);

        if (users.length === 0) {
            return res.status(401).json({ 
                error: 'Unauthorized', 
                message: '아이디 또는 비밀번호가 일치하지 않습니다' 
            });
        }

        const user = users[0];

        // 비밀번호 검증 (homemaker의 경우 password 필드 사용)
        const isPasswordValid = await bcrypt.compare(password, user.password);
        
        if (!isPasswordValid) {
            return res.status(401).json({ 
                error: 'Unauthorized', 
                message: '아이디 또는 비밀번호가 일치하지 않습니다' 
            });
        }

        // 마지막 로그인 시간 업데이트 (homemaker_admins 테이블)
        const lastLoginAt = new Date();
        await dbUtils.update('homemaker_admins', { last_login: lastLoginAt }, 'id = ?', [user.id]);

        // JWT 토큰 생성 (role 제거, homemaker는 role이 없음)
        const token = jwt.sign(
            { 
                id: user.id, 
                username: user.username
            },
            process.env.JWT_SECRET || 'your-secret-key',
            { expiresIn: process.env.JWT_EXPIRES_IN || '2h' }
        );

        res.json({
            success: true,
            token: token,
            user: {
                id: user.id,
                username: user.username,
                email: user.email,
                last_login: lastLoginAt
            }
        });

    } catch (error) {
        console.error('Login error:', error);
        res.status(500).json({ error: 'Internal Server Error', message: error.message });
    }
});

// ====================================
// GET /api/auth/verify
// 토큰 검증
// ====================================
router.get('/verify', async (req, res) => {
    try {
        const authHeader = req.headers.authorization;

        if (!authHeader || !authHeader.startsWith('Bearer ')) {
            return res.status(401).json({ 
                error: 'Unauthorized', 
                message: '인증 토큰이 필요합니다' 
            });
        }

        const token = authHeader.substring(7);

        const decoded = jwt.verify(token, process.env.JWT_SECRET || 'your-secret-key');

        // homemaker 사용자 정보 조회
        const sql = 'SELECT id, username, email FROM homemaker_admins WHERE id = ?';
        const users = await db.query(sql, [decoded.id]);

        if (users.length === 0) {
            return res.status(401).json({ 
                error: 'Unauthorized', 
                message: '유효하지 않은 토큰입니다' 
            });
        }

        res.json({
            valid: true,
            user: users[0]
        });

    } catch (error) {
        if (error.name === 'JsonWebTokenError' || error.name === 'TokenExpiredError') {
            return res.status(401).json({ 
                error: 'Unauthorized', 
                message: '토큰이 만료되었거나 유효하지 않습니다' 
            });
        }

        console.error('Verify error:', error);
        res.status(500).json({ error: 'Internal Server Error', message: error.message });
    }
});

// ====================================
// 인증 미들웨어 (다른 라우트에서 사용)
// ====================================
function authenticateToken(req, res, next) {
    const authHeader = req.headers.authorization;

    if (!authHeader || !authHeader.startsWith('Bearer ')) {
        return res.status(401).json({ 
            error: 'Unauthorized', 
            message: '인증 토큰이 필요합니다' 
        });
    }

    const token = authHeader.substring(7);

    jwt.verify(token, process.env.JWT_SECRET || 'your-secret-key', (err, user) => {
        if (err) {
            return res.status(403).json({ 
                error: 'Forbidden', 
                message: '토큰이 만료되었거나 유효하지 않습니다' 
            });
        }

        req.user = user;
        next();
    });
}

module.exports = router;
module.exports.authenticateToken = authenticateToken;
