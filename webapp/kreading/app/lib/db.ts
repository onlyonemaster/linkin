// lib/db.ts - MySQL 데이터베이스 연결 유틸리티

import mysql from 'mysql2/promise';

// 데이터베이스 연결 설정
const dbConfig = {
  host: process.env.DB_HOST || 'localhost',
  user: process.env.DB_USER || 'root',
  password: process.env.DB_PASSWORD || '',
  database: process.env.DB_NAME || 'kreading',
  waitForConnections: true,
  connectionLimit: 10,
  queueLimit: 0,
};

// Connection Pool 생성
let pool: mysql.Pool | null = null;

export function getPool(): mysql.Pool {
  if (!pool) {
    pool = mysql.createPool(dbConfig);
  }
  return pool;
}

// 쿼리 실행 헬퍼 함수
export async function query(sql: string, params?: any[]) {
  try {
    const pool = getPool();
    const [results] = await pool.execute(sql, params);
    return results;
  } catch (error) {
    console.error('Database query error:', error);
    throw error;
  }
}

// 단일 연결 가져오기
export async function getConnection() {
  try {
    const pool = getPool();
    return await pool.getConnection();
  } catch (error) {
    console.error('Database connection error:', error);
    throw error;
  }
}

// 트랜잭션 헬퍼
export async function transaction(callback: (connection: mysql.PoolConnection) => Promise<any>) {
  const connection = await getConnection();
  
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

// 연결 테스트
export async function testConnection() {
  try {
    const pool = getPool();
    const connection = await pool.getConnection();
    console.log('✅ Database connection successful');
    connection.release();
    return true;
  } catch (error) {
    console.error('❌ Database connection failed:', error);
    return false;
  }
}

export default {
  query,
  getConnection,
  transaction,
  testConnection,
};
