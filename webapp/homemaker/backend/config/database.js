// ====================================
// AI 코딩 맞춤형 교육 랜딩페이지
// MariaDB 데이터베이스 설정
// ====================================

const mysql = require('mysql2/promise');

class Database {
    constructor() {
        this.pool = null;
    }

    async connect() {
        try {
            this.pool = mysql.createPool({
                host: 'localhost',
                user: 'root',
                password: 'onlyOpen12dbdb',
                database: 'wp_aicodinglanding',
                port: 3306,
                connectionLimit: 10,
                acquireTimeout: 60000,
                timeout: 60000,
                reconnect: true,
                multipleStatements: true
            });

            // 연결 테스트
            const connection = await this.pool.getConnection();
            console.log('✅ MariaDB 데이터베이스 연결 성공');
            
            // 데이터베이스 버전 확인
            const [rows] = await connection.execute('SELECT VERSION() as version');
            console.log('📊 MariaDB 버전:', rows[0].version);
            
            connection.release();
            return true;
        } catch (error) {
            console.error('❌ MariaDB 연결 실패:', error.message);
            throw error;
        }
    }

    async testConnection() {
        try {
            const [rows] = await this.pool.execute('SELECT 1 as test');
            return rows[0];
        } catch (error) {
            throw error;
        }
    }

    async query(sql, params = []) {
        try {
            const [rows] = await this.pool.execute(sql, params);
            return rows;
        } catch (error) {
            console.error('쿼리 실패:', error.message);
            throw error;
        }
    }

    async run(sql, params = []) {
        try {
            const [result] = await this.pool.execute(sql, params);
            return {
                lastID: result.insertId,
                changes: result.affectedRows
            };
        } catch (error) {
            console.error('실행 실패:', error.message);
            throw error;
        }
    }

    async get(sql, params = []) {
        try {
            const [rows] = await this.pool.execute(sql, params);
            return rows[0];
        } catch (error) {
            console.error('단일조회 실패:', error.message);
            throw error;
        }
    }

    async close() {
        try {
            if (this.pool) {
                await this.pool.end();
                console.log('✅ MariaDB 연결 종료');
            }
        } catch (error) {
            console.error('연결종료 실패:', error.message);
            throw error;
        }
    }

    // 트랜잭션 지원
    async transaction(callback) {
        const connection = await this.pool.getConnection();
        try {
            await connection.beginTransaction();
            const result = await callback(connection);
            await connection.commit();
            return result;
        } catch (error) {
            await connection.rollback();
            throw error;
        } finally {
            connection.release();
        }
    }
}

module.exports = new Database();