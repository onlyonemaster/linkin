// Test database connection
const mysql = require('mysql2/promise');

async function testConnection() {
    try {
        console.log('Testing database connection...');
        const pool = mysql.createPool({
            host: 'localhost',
            user: 'root',
            password: 'onlyOpen12dbdb',
            database: 'wp_aicodinglanding',
            port: 3306,
            connectionLimit: 10
        });

        const connection = await pool.getConnection();
        console.log('✅ Database connection successful');
        
        const [rows] = await connection.execute('SELECT COUNT(*) as count FROM applications');
        console.log('Applications count:', rows[0].count);
        
        const [admins] = await connection.execute('SELECT COUNT(*) as count FROM admins');
        console.log('Admins count:', admins[0].count);
        
        connection.release();
        await pool.end();
        
    } catch (error) {
        console.error('❌ Database connection failed:', error.message);
    }
}

testConnection();