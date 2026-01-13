-- kaibiz 전용 MySQL 사용자 생성
CREATE USER IF NOT EXISTS 'kaibiz'@'localhost' IDENTIFIED BY 'onlyOpen12dbdb';
GRANT ALL PRIVILEGES ON kaibizdb.* TO 'kaibiz'@'localhost';
FLUSH PRIVILEGES;

-- 확인
SELECT user, host FROM mysql.user WHERE user = 'kaibiz';
