# ROS Database Setup Complete

## 데이터베이스 정보

- **데이터베이스명**: rosdb
- **문자셋**: utf8mb4
- **Collation**: utf8mb4_unicode_ci
- **MariaDB 버전**: 10.6.24

## 사용자 계정

### ROS 전용 사용자
- **사용자명**: ros_user
- **호스트**: localhost
- **비밀번호**: RosUser2026!@#
- **권한**: rosdb.* 전체 권한

## 생성된 테이블 (7개)

| 테이블명 | 설명 | 레코드 수 |
|---------|------|----------|
| **users** | 사용자 계정 정보 | 2 |
| **persons** | 관리 대상 인물 정보 | 5 |
| **interactions** | 인물과의 상호작용 기록 | 4 |
| **ai_memories** | AI 생성 관계 요약 | 2 |
| **triggers** | 이벤트 트리거 기록 | 0 |
| **relationships** | 인물 간 관계 네트워크 | 1 |
| **reminders** | 리마인더 관리 | 2 |

## 마이그레이션 파일

### 001_initial_schema.sql
- **위치**: /ver/www/webapp/ros/database/migrations/001_initial_schema.sql
- **내용**: 전체 테이블 스키마 생성
- **실행 명령**:
  ```bash
  mysql -uros_user -p'RosUser2026!@#' rosdb < ros/database/migrations/001_initial_schema.sql
  ```

## Seed 데이터

### 001_sample_data.sql
- **위치**: /ver/www/webapp/ros/database/seeds/001_sample_data.sql
- **내용**: 
  - 테스트 사용자 2명
  - 샘플 인물 5명
  - 상호작용 기록 4건
  - AI 메모리 2건
  - 리마인더 2건
  - 관계 연결 1건

- **실행 명령**:
  ```bash
  mysql -uros_user -p'RosUser2026!@#' rosdb < ros/database/seeds/001_sample_data.sql
  ```

## 테스트 계정

### 사용자 1: 테스트 사용자
- **이메일**: test@ros.kiam.kr
- **비밀번호**: password123
- **관리 인물**: 김철수, 이영희, 박지민 (3명)

### 사용자 2: 데모 사용자
- **이메일**: demo@ros.kiam.kr
- **비밀번호**: password123
- **관리 인물**: 최민수, 정수진 (2명)

## 데이터베이스 연결 예제

### PHP PDO
```php
$host = 'localhost';
$dbname = 'rosdb';
$username = 'ros_user';
$password = 'RosUser2026!@#';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
    echo "Database connected successfully!";
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
```

### MySQL CLI
```bash
mysql -uros_user -p'RosUser2026!@#' rosdb
```

## 주요 쿼리 예제

### 사용자별 인물 목록 조회
```sql
SELECT p.*, COUNT(i.id) as interaction_count
FROM persons p
LEFT JOIN interactions i ON p.id = i.person_id
WHERE p.user_id = 1
GROUP BY p.id
ORDER BY p.importance_level DESC, p.last_interaction_at DESC;
```

### 특정 인물의 상호작용 히스토리
```sql
SELECT * FROM interactions 
WHERE user_id = 1 AND person_id = 1 
ORDER BY interaction_at DESC 
LIMIT 20;
```

### 활성 리마인더 체크
```sql
SELECT r.*, p.name as person_name
FROM reminders r
JOIN persons p ON r.person_id = p.id
WHERE r.is_active = TRUE 
AND r.next_reminder_at <= NOW()
ORDER BY r.next_reminder_at;
```

## 백업 및 복원

### 전체 백업
```bash
mysqldump -uros_user -p'RosUser2026!@#' rosdb > rosdb_backup_$(date +%Y%m%d).sql
```

### 스키마만 백업
```bash
mysqldump -uros_user -p'RosUser2026!@#' --no-data rosdb > rosdb_schema.sql
```

### 복원
```bash
mysql -uros_user -p'RosUser2026!@#' rosdb < rosdb_backup_20260207.sql
```

## 인덱스 최적화

모든 주요 쿼리 패턴에 대해 인덱스가 설정되어 있습니다:
- 사용자별 조회: `idx_user_id`
- 관계 단계별 조회: `idx_relationship_stage`
- 날짜 기반 조회: `idx_interaction_at`, `idx_last_interaction`
- 복합 인덱스: `idx_user_relationship`, `idx_user_person_date`
- 풀텍스트 검색: `ft_name_company`

## 벡터 DB 설정 (향후)

현재는 MariaDB만 사용하고 있습니다. 향후 벡터 DB (Chroma 또는 Qdrant)를 추가할 예정입니다.

---

**생성일**: 2026-02-07  
**상태**: ✅ 완료
