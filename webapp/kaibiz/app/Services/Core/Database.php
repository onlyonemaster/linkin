<?php
namespace App\Services\Core;

use PDO;
use PDOException;

/**
 * K-AIBA Platform - Database Service
 * PDO 기반 데이터베이스 연결 및 쿼리 빌더
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-02
 * @version 2.0
 */
class Database {
    /**
     * PDO 인스턴스 (싱글톤)
     */
    private static ?PDO $instance = null;
    
    /**
     * 현재 연결
     */
    private PDO $connection;
    
    /**
     * 쿼리 빌더 상태
     */
    private array $query = [
        'select' => ['*'],
        'from' => '',
        'join' => [],
        'where' => [],
        'orderBy' => [],
        'groupBy' => [],
        'having' => [],
        'limit' => null,
        'offset' => null,
        'bindings' => [],
    ];
    
    /**
     * 생성자
     */
    public function __construct() {
        $this->connection = self::getConnection();
    }
    
    /**
     * PDO 연결 (싱글톤)
     */
    public static function getConnection(): PDO {
        if (self::$instance === null) {
            try {
                // .env에서 직접 읽기 (무한 루프 방지)
                // $_ENV와 getenv() 모두 시도
                $host = $_ENV['DB_HOST'] ?? getenv('DB_HOST') ?: '127.0.0.1';
                $port = $_ENV['DB_PORT'] ?? getenv('DB_PORT') ?: 3306;
                $database = $_ENV['DB_DATABASE'] ?? getenv('DB_DATABASE') ?: 'kaibizdb';
                $username = $_ENV['DB_USERNAME'] ?? getenv('DB_USERNAME') ?: 'root';
                $password = $_ENV['DB_PASSWORD'] ?? getenv('DB_PASSWORD') ?: '';
                $charset = $_ENV['DB_CHARSET'] ?? getenv('DB_CHARSET') ?: 'utf8mb4';
                
                // 디버깅: 환경변수 확인
                error_log("[Database] Connecting to: host={$host}, port={$port}, db={$database}, user={$username}");
                
                $dsn = "mysql:host={$host};port={$port};dbname={$database};charset={$charset}";
                
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
                ];
                
                self::$instance = new PDO($dsn, $username, $password, $options);
                error_log("[Database] Connection successful");
                
            } catch (PDOException $e) {
                $errorMsg = "[Database] Connection failed: " . $e->getMessage();
                $dsnMsg = "[Database] DSN: mysql:host={$host};port={$port};dbname={$database}";
                error_log($errorMsg);
                error_log($dsnMsg);
                
                // JSON 응답이 필요한 경우를 위해 헤더 체크
                if (php_sapi_name() !== 'cli' && !headers_sent()) {
                    http_response_code(500);
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode([
                        'success' => false,
                        'message' => '데이터베이스 연결에 실패했습니다',
                        'error' => 'Database connection error'
                    ], JSON_UNESCAPED_UNICODE);
                    exit;
                } else {
                    die("데이터베이스 연결에 실패했습니다. 관리자에게 문의해주세요.");
                }
            }
        }
        
        return self::$instance;
    }
    
    /**
     * 테이블 선택
     */
    public function table(string $table): self {
        $this->resetQuery();
        $this->query['from'] = $table;
        return $this;
    }
    
    /**
     * SELECT 컬럼 지정
     */
    public function select($columns = ['*']): self {
        $this->query['select'] = is_array($columns) ? $columns : func_get_args();
        return $this;
    }
    
    /**
     * WHERE 조건
     */
    public function where(string $column, $operator, $value = null): self {
        // where('id', 1) 형태 지원
        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }
        
        $this->query['where'][] = [
            'column' => $column,
            'operator' => $operator,
            'value' => $value,
            'boolean' => 'AND',
        ];
        
        return $this;
    }
    
    /**
     * OR WHERE 조건
     */
    public function orWhere(string $column, $operator, $value = null): self {
        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }
        
        $this->query['where'][] = [
            'column' => $column,
            'operator' => $operator,
            'value' => $value,
            'boolean' => 'OR',
        ];
        
        return $this;
    }
    
    /**
     * WHERE IN
     */
    public function whereIn(string $column, array $values): self {
        $this->query['where'][] = [
            'column' => $column,
            'operator' => 'IN',
            'value' => $values,
            'boolean' => 'AND',
        ];
        
        return $this;
    }
    
    /**
     * ORDER BY
     */
    public function orderBy(string $column, string $direction = 'ASC'): self {
        $this->query['orderBy'][] = "{$column} {$direction}";
        return $this;
    }
    
    /**
     * GROUP BY
     */
    public function groupBy($columns): self {
        $this->query['groupBy'] = is_array($columns) ? $columns : func_get_args();
        return $this;
    }
    
    /**
     * LIMIT
     */
    public function limit(int $limit): self {
        $this->query['limit'] = $limit;
        return $this;
    }
    
    /**
     * OFFSET
     */
    public function offset(int $offset): self {
        $this->query['offset'] = $offset;
        return $this;
    }
    
    /**
     * JOIN
     */
    public function join(string $table, string $first, string $operator, string $second, string $type = 'INNER'): self {
        $this->query['join'][] = [
            'type' => $type,
            'table' => $table,
            'first' => $first,
            'operator' => $operator,
            'second' => $second,
        ];
        
        return $this;
    }
    
    /**
     * LEFT JOIN
     */
    public function leftJoin(string $table, string $first, string $operator, string $second): self {
        return $this->join($table, $first, $operator, $second, 'LEFT');
    }
    
    /**
     * 쿼리 빌드
     */
    private function buildQuery(): string {
        $sql = "SELECT " . implode(', ', $this->query['select']);
        $sql .= " FROM " . $this->query['from'];
        
        // JOIN
        foreach ($this->query['join'] as $join) {
            $sql .= " {$join['type']} JOIN {$join['table']} ON {$join['first']} {$join['operator']} {$join['second']}";
        }
        
        // WHERE
        if (!empty($this->query['where'])) {
            $sql .= " WHERE ";
            $conditions = [];
            
            foreach ($this->query['where'] as $i => $where) {
                $placeholder = ":where_{$i}";
                
                if ($where['operator'] === 'IN') {
                    $placeholders = [];
                    foreach ($where['value'] as $j => $val) {
                        $ph = "{$placeholder}_{$j}";
                        $placeholders[] = $ph;
                        $this->query['bindings'][$ph] = $val;
                    }
                    $condition = "{$where['column']} IN (" . implode(', ', $placeholders) . ")";
                } else {
                    $condition = "{$where['column']} {$where['operator']} {$placeholder}";
                    $this->query['bindings'][$placeholder] = $where['value'];
                }
                
                if ($i > 0) {
                    $condition = " {$where['boolean']} " . $condition;
                }
                
                $conditions[] = $condition;
            }
            
            $sql .= implode('', $conditions);
        }
        
        // GROUP BY
        if (!empty($this->query['groupBy'])) {
            $sql .= " GROUP BY " . implode(', ', $this->query['groupBy']);
        }
        
        // ORDER BY
        if (!empty($this->query['orderBy'])) {
            $sql .= " ORDER BY " . implode(', ', $this->query['orderBy']);
        }
        
        // LIMIT
        if ($this->query['limit'] !== null) {
            $sql .= " LIMIT " . $this->query['limit'];
        }
        
        // OFFSET
        if ($this->query['offset'] !== null) {
            $sql .= " OFFSET " . $this->query['offset'];
        }
        
        return $sql;
    }
    
    /**
     * 조회 (모든 결과)
     */
    public function get(): array {
        $sql = $this->buildQuery();
        return $this->execute($sql, $this->query['bindings']);
    }
    
    /**
     * 조회 (단일 결과)
     */
    public function first(): ?array {
        $this->limit(1);
        $results = $this->get();
        return $results[0] ?? null;
    }
    
    /**
     * 특정 컬럼 값만 조회
     */
    public function value(string $column) {
        $result = $this->first();
        return $result[$column] ?? null;
    }
    
    /**
     * COUNT
     */
    public function count(string $column = '*'): int {
        $this->select(["COUNT({$column}) as count"]);
        $result = $this->first();
        return (int)($result['count'] ?? 0);
    }
    
    /**
     * 데이터 삽입
     */
    public function insert(array $data): int {
        $table = $this->query['from'];
        $columns = array_keys($data);
        $placeholders = array_map(fn($col) => ":{$col}", $columns);
        
        $sql = "INSERT INTO {$table} (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $placeholders) . ")";
        
        $bindings = [];
        foreach ($data as $key => $value) {
            $bindings[":{$key}"] = $value;
        }
        
        $this->execute($sql, $bindings);
        return (int)$this->connection->lastInsertId();
    }
    
    /**
     * 데이터 수정
     */
    public function update(array $data): int {
        $table = $this->query['from'];
        $sets = [];
        $bindings = [];
        
        foreach ($data as $key => $value) {
            $sets[] = "{$key} = :set_{$key}";
            $bindings[":set_{$key}"] = $value;
        }
        
        $sql = "UPDATE {$table} SET " . implode(', ', $sets);
        
        // WHERE 추가
        if (!empty($this->query['where'])) {
            $sql .= " WHERE ";
            $conditions = [];
            
            foreach ($this->query['where'] as $i => $where) {
                $placeholder = ":where_{$i}";
                $conditions[] = "{$where['column']} {$where['operator']} {$placeholder}";
                $bindings[$placeholder] = $where['value'];
            }
            
            $sql .= implode(' AND ', $conditions);
        }
        
        $stmt = $this->connection->prepare($sql);
        $stmt->execute($bindings);
        
        return $stmt->rowCount();
    }
    
    /**
     * 데이터 삭제
     */
    public function delete(): int {
        $table = $this->query['from'];
        $sql = "DELETE FROM {$table}";
        
        // WHERE 추가
        if (!empty($this->query['where'])) {
            $sql .= " WHERE ";
            $conditions = [];
            $bindings = [];
            
            foreach ($this->query['where'] as $i => $where) {
                $placeholder = ":where_{$i}";
                $conditions[] = "{$where['column']} {$where['operator']} {$placeholder}";
                $bindings[$placeholder] = $where['value'];
            }
            
            $sql .= implode(' AND ', $conditions);
            
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($bindings);
            
            return $stmt->rowCount();
        }
        
        return 0;
    }
    
    /**
     * RAW 쿼리 실행
     */
    public function execute(string $sql, array $bindings = []): array {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($bindings);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Query failed: " . $e->getMessage());
            error_log("SQL: " . $sql);
            error_log("Bindings: " . json_encode($bindings));
            throw $e;
        }
    }
    
    /**
     * 트랜잭션 시작
     */
    public function beginTransaction(): void {
        $this->connection->beginTransaction();
    }
    
    /**
     * 트랜잭션 커밋
     */
    public function commit(): void {
        $this->connection->commit();
    }
    
    /**
     * 트랜잭션 롤백
     */
    public function rollback(): void {
        $this->connection->rollBack();
    }
    
    /**
     * 쿼리 리셋
     */
    private function resetQuery(): void {
        $this->query = [
            'select' => ['*'],
            'from' => '',
            'join' => [],
            'where' => [],
            'orderBy' => [],
            'groupBy' => [],
            'having' => [],
            'limit' => null,
            'offset' => null,
            'bindings' => [],
        ];
    }
}
