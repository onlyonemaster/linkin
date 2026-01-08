// ====================================
// MariaDB 데이터베이스 유틸리티 함수들
// ====================================

const db = require('./database');

// 데이터베이스 유틸리티 객체
const dbUtils = {
    // 쿼리 실행
    query: async (sql, params = []) => {
        return await db.query(sql, params);
    },

    // 단일 행 조회
    get: async (sql, params = []) => {
        return await db.get(sql, params);
    },

    // 데이터 삽입
    insert: async (table, data) => {
        const keys = Object.keys(data);
        const placeholders = keys.map(() => '?').join(',');
        const values = Object.values(data);
        
        const sql = `INSERT INTO ${table} (${keys.join(',')}) VALUES (${placeholders})`;
        const result = await db.query(sql, values);
        
        return {
            id: data.id || result.insertId,
            ...data
        };
    },

    // 데이터 업데이트
    update: async (table, data, whereClause, whereParams = []) => {
        const keys = Object.keys(data);
        const setClause = keys.map(key => `${key} = ?`).join(', ');
        const values = [...Object.values(data), ...whereParams];
        
        const sql = `UPDATE ${table} SET ${setClause} WHERE ${whereClause}`;
        const result = await db.query(sql, values);
        
        return {
            affectedRows: result.affectedRows,
            success: result.affectedRows > 0
        };
    },

    // 소프트 삭제
    softDelete: async (table, whereClause, whereParams = []) => {
        const data = {
            is_active: 0,
            updated_at: new Date()
        };
        return await this.update(table, data, whereClause, whereParams);
    },

    // 데이터 삭제
    delete: async (table, whereClause, whereParams = []) => {
        const sql = `DELETE FROM ${table} WHERE ${whereClause}`;
        const result = await db.query(sql, whereParams);
        
        return {
            affectedRows: result.affectedRows,
            success: result.affectedRows > 0
        };
    },

    // 카운트 조회
    count: async (table, whereClause = '1=1', params = []) => {
        const sql = `SELECT COUNT(*) as count FROM ${table} WHERE ${whereClause}`;
        const result = await this.get(sql, params);
        return result ? result.count : 0;
    },

    // 존재 여부 확인
    exists: async (table, whereClause, params = []) => {
        const count = await this.count(table, whereClause, params);
        return count > 0;
    },

    // 테이블 존재 여부 확인
    tableExists: async (tableName) => {
        const sql = "SELECT name FROM sqlite_master WHERE type='table' AND name=?";
        const result = await this.get(sql, [tableName]);
        return !!result;
    },

    // 테이블 스키마 조회
    getTableSchema: async (tableName) => {
        const sql = `PRAGMA table_info(${tableName})`;
        return await this.query(sql);
    },

    // 마이그레이션 실행
    migrate: async (migrations) => {
        for (const migration of migrations) {
            try {
                await this.query(migration.sql, migration.params || []);
                console.log(`✅ 마이그레이션 실행: ${migration.name}`);
            } catch (error) {
                console.error(`❌ 마이그레이션 실패: ${migration.name}`, error);
                throw error;
            }
        }
    }
};

module.exports = dbUtils;