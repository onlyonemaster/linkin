// ====================================
// Applications Table API Routes
// GenSpark RESTful API 호환
// ====================================

const express = require('express');
const router = express.Router();
const { body, validationResult, query } = require('express-validator');
const db = require('../config/db-utils');
const { v4: uuidv4 } = require('uuid');
const { authenticateToken } = require('./auth');

// ====================================
// GET /api/tables/applications
// 신청자 목록 조회 (페이지네이션, 검색, 정렬)
// ====================================
router.get('/applications', [
    query('page').optional().isInt({ min: 1 }).toInt(),
    query('limit').optional().isInt({ min: 1, max: 100 }).toInt(),
    query('search').optional().trim(),
    query('sort').optional().trim()
], async (req, res) => {
    try {
        const errors = validationResult(req);
        if (!errors.isEmpty()) {
            return res.status(400).json({ errors: errors.array() });
        }

        const page = req.query.page || 1;
        const limit = req.query.limit || 100;
        const offset = (page - 1) * limit;
        const search = req.query.search || '';
        const sort = req.query.sort || 'created_at';

        // 검색 조건
        let whereClause = 'is_active = 1';
        let params = [];

        if (search) {
            whereClause += ` AND (name LIKE ? OR email LIKE ? OR phone LIKE ?)`;
            const searchPattern = `%${search}%`;
            params.push(searchPattern, searchPattern, searchPattern);
        }

        // 총 개수 조회 (homemaker용 테이블 사용)
        const countSql = `SELECT COUNT(*) as total FROM homemaker_applications WHERE ${whereClause}`;
        const countResult = await db.query(countSql, params);
        const total = countResult[0].total;

        // 데이터 조회 (homemaker용 테이블 사용)
        const dataSql = `
            SELECT * FROM homemaker_applications 
            WHERE ${whereClause}
            ORDER BY ${sort} DESC
            LIMIT ? OFFSET ?
        `;
        const data = await db.query(dataSql, [...params, limit, offset]);

        // 스키마 정보
        const schema = {
            id: { type: 'text' },
            name: { type: 'text' },
            email: { type: 'text' },
            phone: { type: 'text' },
            occupation: { type: 'text' },
            participation_type: { type: 'text' },
            goals: { type: 'text' },
            status: { type: 'text' },
            created_at: { type: 'number' },
            updated_at: { type: 'number' }
        };

        res.json({
            data: data,
            total: total,
            page: page,
            limit: limit,
            table: 'homemaker_applications',
            schema: schema
        });

    } catch (error) {
        console.error('Get applications error:', error);
        res.status(500).json({ error: 'Internal Server Error', message: error.message });
    }
});

// ====================================
// GET /api/tables/applications/:id
// 특정 신청자 조회
// ====================================
router.get('/applications/:id', authenticateToken, async (req, res) => {
    try {
        const { id } = req.params;

        const sql = 'SELECT * FROM homemaker_applications WHERE id = ? AND is_active = 1';
        const result = await db.query(sql, [id]);

        if (result.length === 0) {
            return res.status(404).json({ error: 'Not Found', message: '신청자를 찾을 수 없습니다' });
        }

        res.json(result[0]);

    } catch (error) {
        console.error('Get application error:', error);
        res.status(500).json({ error: 'Internal Server Error', message: error.message });
    }
});

// ====================================
// POST /api/tables/applications
// 신규 신청 생성
// ====================================
router.post('/applications', [
    body('name').trim().notEmpty().withMessage('이름은 필수입니다'),
    body('email').isEmail().withMessage('유효한 이메일을 입력해주세요'),
    body('phone').trim().notEmpty().withMessage('전화번호는 필수입니다'),
    body('occupation').notEmpty().withMessage('직업/분야를 선택해주세요'),
    body('participation_type').notEmpty().withMessage('참여 방식을 선택해주세요'),
    body('goals').optional().trim(),
    body('status').optional().isIn(['pending', 'approved', 'rejected', 'completed'])
], async (req, res) => {
    try {
        const errors = validationResult(req);
        if (!errors.isEmpty()) {
            return res.status(400).json({ errors: errors.array() });
        }

        const data = {
            name: req.body.name,
            email: req.body.email,
            phone: req.body.phone,
            occupation: req.body.occupation,
            participation_type: req.body.participation_type,
            goals: req.body.goals || '',
            status: req.body.status || 'pending',
            is_active: 1,
            created_at: new Date(),
            updated_at: new Date()
        };

        await db.insert('homemaker_applications', data);

        res.status(201).json(data);

    } catch (error) {
        console.error('Create application error:', error);
        res.status(500).json({ error: 'Internal Server Error', message: error.message });
    }
});

// ====================================
// PUT /api/tables/applications/:id
// 신청자 정보 전체 업데이트
// ====================================
router.put('/applications/:id', authenticateToken, [
    body('name').trim().notEmpty(),
    body('email').isEmail(),
    body('phone').trim().notEmpty(),
    body('occupation').notEmpty(),
    body('participation_type').notEmpty()
], async (req, res) => {
    try {
        const errors = validationResult(req);
        if (!errors.isEmpty()) {
            return res.status(400).json({ errors: errors.array() });
        }

        const { id } = req.params;

        // 기존 데이터 확인
        const existing = await db.query('SELECT * FROM homemaker_applications WHERE id = ? AND is_active = 1', [id]);
        if (existing.length === 0) {
            return res.status(404).json({ error: 'Not Found', message: '신청자를 찾을 수 없습니다' });
        }

        const data = {
            name: req.body.name,
            email: req.body.email,
            phone: req.body.phone,
            occupation: req.body.occupation,
            participation_type: req.body.participation_type,
            goals: req.body.goals || '',
            status: req.body.status || 'pending',
            updated_at: Date.now()
        };

        await db.update('homemaker_applications', data, 'id = ?', [id]);

        // 업데이트된 데이터 조회
        const updated = await db.query('SELECT * FROM homemaker_applications WHERE id = ?', [id]);
        res.json(updated[0]);

    } catch (error) {
        console.error('Update application error:', error);
        res.status(500).json({ error: 'Internal Server Error', message: error.message });
    }
});

// ====================================
// PATCH /api/tables/applications/:id
// 신청자 정보 부분 업데이트
// ====================================
router.patch('/applications/:id', authenticateToken, async (req, res) => {
    try {
        const { id } = req.params;

        // 기존 데이터 확인
        const existing = await db.query('SELECT * FROM homemaker_applications WHERE id = ? AND is_active = 1', [id]);
        if (existing.length === 0) {
            return res.status(404).json({ error: 'Not Found', message: '신청자를 찾을 수 없습니다' });
        }

        // 업데이트할 필드만 추출
        const allowedFields = ['name', 'email', 'phone', 'occupation', 'participation_type', 'goals', 'status', 'admin_memo'];
        const data = {};
        
        allowedFields.forEach(field => {
            if (req.body[field] !== undefined) {
                data[field] = req.body[field];
            }
        });

        if (Object.keys(data).length === 0) {
            return res.status(400).json({ error: 'Bad Request', message: '업데이트할 필드가 없습니다' });
        }

        data.updated_at = new Date();

        await db.update('homemaker_applications', data, 'id = ?', [id]);

        // 업데이트된 데이터 조회
        const updated = await db.query('SELECT * FROM homemaker_applications WHERE id = ?', [id]);
        res.json(updated[0]);

    } catch (error) {
        console.error('Patch application error:', error);
        res.status(500).json({ error: 'Internal Server Error', message: error.message });
    }
});

// ====================================
// DELETE /api/tables/applications/:id
// 신청자 삭제 (Soft Delete)
// ====================================
router.delete('/applications/:id', authenticateToken, async (req, res) => {
    try {
        const { id } = req.params;

        // 기존 데이터 확인
        const existing = await db.query('SELECT * FROM homemaker_applications WHERE id = ? AND is_active = 1', [id]);
        if (existing.length === 0) {
            return res.status(404).json({ error: 'Not Found', message: '신청자를 찾을 수 없습니다' });
        }

        await db.softDelete('homemaker_applications', 'id = ?', [id]);

        res.status(204).send();

    } catch (error) {
        console.error('Delete application error:', error);
        res.status(500).json({ error: 'Internal Server Error', message: error.message });
    }
});

module.exports = router;
