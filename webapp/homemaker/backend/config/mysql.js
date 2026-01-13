// ====================================
// MySQL 데이터베이스 연결
// ====================================

const mysql = require('mysql2/promise');

// 커넥션 풀 생성
const pool = mysql.createPool({
    host: process.env.MYSQL_HOST || 'localhost',
    port: process.env.MYSQL_PORT || 3306,
    user: process.env.MYSQL_USER || 'root',
    password: process.env.MYSQL_PASSWORD,
    database: process.env.MYSQL_DATABASE,
    waitForConnections: true,
    connectionLimit: 10,
    queueLimit: 0,
    enableKeepAlive: true,
    keepAliveInitialDelay: 0
});

// ====================================
// 쿼리 실행 헬퍼 함수
// ====================================

/**
 * SELECT 쿼리 실행
 */
async function query(sql, params = []) {
    try {
        const [rows] = await pool.execute(sql, params);
        return rows;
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
    const placeholders = keys.map(() => '?').join(', ');
    
    const sql = `INSERT INTO ${table} (${keys.join(', ')}) VALUES (${placeholders})`;
    
    try {
        const [result] = await pool.execute(sql, values);
        return result;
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
    const setClause = keys.map(key => `${key} = ?`).join(', ');
    
    const sql = `UPDATE ${table} SET ${setClause} WHERE ${where}`;
    
    try {
        const [result] = await pool.execute(sql, [...values, ...whereParams]);
        return result;
    } catch (error) {
        console.error('Update error:', error);
        throw error;
    }
}

/**
 * DELETE 쿼리 실행 (Soft Delete)
 */
async function softDelete(table, where, whereParams = []) {
    const sql = `UPDATE ${table} SET deleted = TRUE, updated_at = ? WHERE ${where}`;
    const timestamp = Date.now();
    
    try {
        const [result] = await pool.execute(sql, [timestamp, ...whereParams]);
        return result;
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
        const connection = await pool.getConnection();
        await connection.ping();
        connection.release();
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
