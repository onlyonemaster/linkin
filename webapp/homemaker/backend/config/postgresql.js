// ====================================
// PostgreSQL 데이터베이스 연결
// ====================================

const { Pool } = require('pg');

// 커넥션 풀 생성
const pool = new Pool({
    host: process.env.POSTGRES_HOST || 'localhost',
    port: process.env.POSTGRES_PORT || 5432,
    user: process.env.POSTGRES_USER || 'postgres',
    password: process.env.POSTGRES_PASSWORD,
    database: process.env.POSTGRES_DATABASE,
    max: 10,
    idleTimeoutMillis: 30000,
    connectionTimeoutMillis: 2000,
});

// ====================================
// 쿼리 실행 헬퍼 함수
// ====================================

/**
 * SELECT 쿼리 실행
 */
async function query(sql, params = []) {
    try {
        const result = await pool.query(sql, params);
        return result.rows;
    } catch (error) {
        console.error('Query error:', error);
        throw error;
    }
}

/**
 * INSERT 쿼리 실행
 */
async function insert(table, data) {
    const keys = Object.keys(data);
    const values = Object.values(data);
    const placeholders = keys.map((_, i) => `$${i + 1}`).join(', ');
    
    const sql = `INSERT INTO ${table} (${keys.join(', ')}) VALUES (${placeholders}) RETURNING *`;
    
    try {
        const result = await pool.query(sql, values);
        return result.rows[0];
    } catch (error) {
        console.error('Insert error:', error);
        throw error;
    }
}

/**
 * UPDATE 쿼리 실행
 */
async function update(table, data, where, whereParams = []) {
    const keys = Object.keys(data);
    const values = Object.values(data);
    const setClause = keys.map((key, i) => `${key} = $${i + 1}`).join(', ');
    
    const sql = `UPDATE ${table} SET ${setClause} WHERE ${where} RETURNING *`;
    
    try {
        const result = await pool.query(sql, [...values, ...whereParams]);
        return result.rows[0];
    } catch (error) {
        console.error('Update error:', error);
        throw error;
    }
}

/**
 * DELETE 쿼리 실행 (Soft Delete)
 */
async function softDelete(table, where, whereParams = []) {
    const timestamp = Date.now();
    const sql = `UPDATE ${table} SET deleted = TRUE, updated_at = $1 WHERE ${where} RETURNING *`;
    
    try {
        const result = await pool.query(sql, [timestamp, ...whereParams]);
        return result.rows[0];
    } catch (error) {
        console.error('Delete error:', error);
        throw error;
    }
}

/**
 * 연결 테스트
 */
async function testConnection() {
    try {
        const client = await pool.connect();
        await client.query('SELECT NOW()');
        client.release();
        return true;
    } catch (error) {
        throw error;
    }
}

/**
 * 연결 종료
 */
async function close() {
    await pool.end();
}

// ====================================
// Export
// ====================================
module.exports = {
    pool,
    query,
    insert,
    update,
    softDelete,
    testConnection,
    close
};
