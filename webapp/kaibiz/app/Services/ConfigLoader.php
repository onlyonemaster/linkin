<?php

namespace App\Services;

use App\Services\Core\Database;

/**
 * K-AIBA 설정 로더
 * 
 * policy_sources 및 system_settings 테이블에서 설정값을 읽어와
 * AI 기반 정책사업 수집 시스템에 필요한 설정을 제공합니다.
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-06
 * @version 1.0
 */
class ConfigLoader
{
    private Database $db;
    private array $settings = [];
    private array $sources = [];
    private bool $loaded = false;
    
    public function __construct()
    {
        $this->db = new Database();
    }
    
    /**
     * 설정 및 소스 로드
     */
    public function load(): void
    {
        if ($this->loaded) {
            return; // 이미 로드됨
        }
        
        $this->loadSettings();
        $this->loadSources();
        $this->loaded = true;
    }
    
    /**
     * 시스템 설정 로드
     */
    private function loadSettings(): void
    {
        try {
            $rows = $this->db->execute(
                "SELECT setting_key, setting_value FROM system_settings"
            );
            
            foreach ($rows as $row) {
                $this->settings[$row['setting_key']] = $row['setting_value'];
            }
            
            // 로그
            error_log(sprintf(
                "[ConfigLoader] Loaded %d system settings",
                count($this->settings)
            ));
            
        } catch (\Exception $e) {
            error_log("[ConfigLoader] Failed to load settings: " . $e->getMessage());
            // 기본값으로 진행
        }
    }
    
    /**
     * 정책 소스 로드 (활성화된 것만)
     */
    private function loadSources(): void
    {
        try {
            $this->sources = $this->db->execute(
                "SELECT * FROM policy_sources WHERE is_active = 1 ORDER BY id"
            );
            
            // 로그
            error_log(sprintf(
                "[ConfigLoader] Loaded %d active policy sources",
                count($this->sources)
            ));
            
        } catch (\Exception $e) {
            error_log("[ConfigLoader] Failed to load sources: " . $e->getMessage());
            $this->sources = [];
        }
    }
    
    /**
     * 설정값 가져오기
     * 
     * @param string $key 설정 키
     * @param mixed $default 기본값
     * @return mixed
     */
    public function get(string $key, $default = null)
    {
        $this->load();
        return $this->settings[$key] ?? $default;
    }
    
    /**
     * JSON 설정값 파싱
     * 
     * @param string $key 설정 키
     * @param array $default 기본값
     * @return array
     */
    public function getJson(string $key, array $default = []): array
    {
        $value = $this->get($key);
        if (empty($value)) {
            return $default;
        }
        
        $decoded = json_decode($value, true);
        return is_array($decoded) ? $decoded : $default;
    }
    
    /**
     * Boolean 설정값
     * 
     * @param string $key 설정 키
     * @param bool $default 기본값
     * @return bool
     */
    public function getBool(string $key, bool $default = false): bool
    {
        $value = $this->get($key);
        
        if ($value === null) {
            return $default;
        }
        
        // 'true', '1', 1, true 등을 true로 인식
        return $value === 'true' || $value === '1' || $value === 1 || $value === true;
    }
    
    /**
     * Integer 설정값
     * 
     * @param string $key 설정 키
     * @param int $default 기본값
     * @return int
     */
    public function getInt(string $key, int $default = 0): int
    {
        return (int)($this->get($key) ?? $default);
    }
    
    /**
     * Float 설정값
     * 
     * @param string $key 설정 키
     * @param float $default 기본값
     * @return float
     */
    public function getFloat(string $key, float $default = 0.0): float
    {
        return (float)($this->get($key) ?? $default);
    }
    
    /**
     * 모든 활성 소스 가져오기
     * 
     * @return array
     */
    public function getSources(): array
    {
        $this->load();
        return $this->sources;
    }
    
    /**
     * 특정 소스 가져오기
     * 
     * @param int $id 소스 ID
     * @return array|null
     */
    public function getSource(int $id): ?array
    {
        $this->load();
        
        foreach ($this->sources as $source) {
            if ($source['id'] == $id) {
                return $source;
            }
        }
        
        return null;
    }
    
    /**
     * 포함 키워드 (전역 + 소스별)
     * 
     * @param array $source 소스 정보
     * @return array
     */
    public function getIncludeKeywords(array $source): array
    {
        // 시스템 설정의 전역 키워드
        $global = $this->getJson('include_keywords', ['AI', '인공지능', '스타트업']);
        
        // 소스별 키워드
        $sourceKeywords = json_decode($source['keywords'] ?? '[]', true);
        if (!is_array($sourceKeywords)) {
            $sourceKeywords = [];
        }
        
        // 합치기 (중복 제거)
        return array_values(array_unique(array_merge($global, $sourceKeywords)));
    }
    
    /**
     * 제외 키워드
     * 
     * @return array
     */
    public function getExcludeKeywords(): array
    {
        return $this->getJson('exclude_keywords', ['폐업', '불법', '중단', '마감']);
    }
    
    /**
     * AI API 설정
     * 
     * @return array
     */
    public function getAIConfig(): array
    {
        return [
            'provider' => $this->get('ai_api_provider', 'deepseek'),
            'api_key' => $this->get('ai_api_key', ''),
            'model' => $this->get('analysis_model', 'deepseek-chat'),
            'timeout' => $this->getInt('timeout', 30),
            'retry_count' => $this->getInt('retry_count', 3),
        ];
    }
    
    /**
     * 수집 제한 설정
     * 
     * @return array
     */
    public function getCollectionLimits(): array
    {
        return [
            'max_items' => $this->getInt('collection_limit', 50),
            'daily_cost_limit' => $this->getFloat('daily_cost_limit', 10.0),
            'monthly_cost_limit' => $this->getFloat('monthly_cost_limit', 300.0),
            'min_content_length' => $this->getInt('min_content_length', 100),
        ];
    }
    
    /**
     * 자동 승인 설정
     * 
     * @return array
     */
    public function getAutoApprovalConfig(): array
    {
        $threshold = $this->getInt('auto_approve_threshold', 80);
        
        return [
            'enabled' => $threshold > 0,
            'threshold' => $threshold,
            'auto_analysis' => $this->getBool('auto_analysis', true),
        ];
    }
    
    /**
     * 알림 설정
     * 
     * @return array
     */
    public function getNotificationConfig(): array
    {
        return [
            'enabled' => $this->getBool('email_notification', false),
            'email' => $this->get('notification_email', 'admin@kaiba.kiam.kr'),
        ];
    }
    
    /**
     * 수집 모드
     * 
     * @return string 'auto' 또는 'manual'
     */
    public function getCollectionMode(): string
    {
        return $this->get('collection_mode', 'auto');
    }
    
    /**
     * 자동 수집 시간
     * 
     * @return string 'HH:MM' 형식
     */
    public function getCollectionTime(): string
    {
        return $this->get('collection_time', '02:00');
    }
    
    /**
     * 설정 요약 출력
     * 
     * @return array
     */
    public function getSummary(): array
    {
        $this->load();
        
        return [
            'sources' => [
                'total' => count($this->sources),
                'active' => count($this->sources),
            ],
            'settings' => [
                'total' => count($this->settings),
            ],
            'ai' => $this->getAIConfig(),
            'limits' => $this->getCollectionLimits(),
            'approval' => $this->getAutoApprovalConfig(),
            'notification' => $this->getNotificationConfig(),
            'mode' => $this->getCollectionMode(),
            'time' => $this->getCollectionTime(),
        ];
    }
    
    /**
     * 설정 리로드 (강제)
     */
    public function reload(): void
    {
        $this->loaded = false;
        $this->settings = [];
        $this->sources = [];
        $this->load();
    }
}
