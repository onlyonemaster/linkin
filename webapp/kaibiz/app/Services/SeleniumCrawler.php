<?php

namespace App\Services;

use Facebook\WebDriver\Chrome\ChromeOptions;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Facebook\WebDriver\WebDriverBy;
use Facebook\WebDriver\WebDriverWait;
use Facebook\WebDriver\WebDriverExpectedCondition;

/**
 * Selenium 기반 JavaScript 렌더링 크롤러
 * 
 * JavaScript로 동적 렌더링되는 페이지를 크롤링합니다.
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-14
 * @version 1.0
 */
class SeleniumCrawler
{
    private ConfigLoader $config;
    private ?RemoteWebDriver $driver = null;
    private string $chromeDriverHost = 'http://localhost:9515';
    private int $timeout = 30;
    private int $renderWait = 5; // JavaScript 렌더링 대기 시간 (초)
    
    // 통계
    private int $successCount = 0;
    private int $failCount = 0;
    private float $totalTime = 0.0;
    
    public function __construct(ConfigLoader $config)
    {
        $this->config = $config;
        $this->timeout = $config->getInt('selenium.timeout', 30);
        $this->renderWait = $config->getInt('selenium.render_wait', 3);
    }
    
    /**
     * URL에서 JavaScript 렌더링 후 HTML 가져오기
     * 
     * @param string $url URL
     * @return array|null ['html' => string, 'title' => string, 'render_time' => float]
     */
    public function fetch(string $url): ?array
    {
        $startTime = microtime(true);
        
        try {
            echo "  🌐 Selenium 크롤링: $url\n";
            
            // ChromeDriver 시작 (필요시)
            $this->ensureDriverStarted();
            
            // 페이지 로드
            $this->driver->get($url);
            
            // JavaScript 렌더링 대기
            echo "     ⏳ JavaScript 렌더링 대기 ({$this->renderWait}초)...\n";
            sleep($this->renderWait);
            
            // 추가 대기: body 태그가 로드될 때까지
            $wait = new WebDriverWait($this->driver, 10);
            $wait->until(
                WebDriverExpectedCondition::presenceOfElementLocated(WebDriverBy::tagName('body'))
            );
            
            // 렌더링된 HTML 가져오기
            $html = $this->driver->getPageSource();
            $title = $this->driver->getTitle();
            
            $renderTime = microtime(true) - $startTime;
            $this->successCount++;
            $this->totalTime += $renderTime;
            
            echo "     ✅ 렌더링 완료 ({$renderTime}초)\n";
            echo "     📄 제목: $title\n";
            echo "     📏 HTML 크기: " . strlen($html) . " bytes\n";
            
            return [
                'html' => $html,
                'title' => $title,
                'render_time' => $renderTime,
                'url' => $url
            ];
            
        } catch (\Exception $e) {
            $this->failCount++;
            $errorTime = microtime(true) - $startTime;
            $this->totalTime += $errorTime;
            
            echo "     ❌ Selenium 오류: " . $e->getMessage() . "\n";
            return null;
        }
    }
    
    /**
     * ChromeDriver가 실행 중인지 확인하고 시작
     */
    private function ensureDriverStarted(): void
    {
        if ($this->driver !== null) {
            return; // 이미 시작됨
        }
        
        echo "  🚀 ChromeDriver 시작 중...\n";
        
        try {
            // Chrome 옵션 설정
            $options = new ChromeOptions();
            $options->addArguments([
                '--headless',                    // Headless 모드
                '--disable-gpu',                 // GPU 비활성화
                '--no-sandbox',                  // Sandbox 비활성화
                '--disable-dev-shm-usage',       // /dev/shm 사용 안함
                '--disable-extensions',          // 확장 프로그램 비활성화
                '--disable-blink-features=AutomationControlled', // 자동화 감지 우회
                '--user-agent=Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 K-AIBA Bot',
                '--window-size=1920,1080',       // 창 크기
                '--disable-web-security',        // CORS 무시
                '--disable-features=VizDisplayCompositor'
            ]);
            
            $capabilities = DesiredCapabilities::chrome();
            $capabilities->setCapability(ChromeOptions::CAPABILITY, $options);
            
            // ChromeDriver 연결
            $this->driver = RemoteWebDriver::create(
                $this->chromeDriverHost,
                $capabilities,
                $this->timeout * 1000, // milliseconds
                $this->timeout * 1000
            );
            
            echo "     ✅ ChromeDriver 시작 완료\n";
            
        } catch (\Exception $e) {
            throw new \Exception("ChromeDriver 시작 실패: " . $e->getMessage());
        }
    }
    
    /**
     * ChromeDriver 종료
     */
    public function quit(): void
    {
        if ($this->driver !== null) {
            echo "  🛑 ChromeDriver 종료 중...\n";
            try {
                $this->driver->quit();
                $this->driver = null;
                echo "     ✅ ChromeDriver 종료 완료\n";
            } catch (\Exception $e) {
                echo "     ⚠️  ChromeDriver 종료 오류: " . $e->getMessage() . "\n";
            }
        }
    }
    
    /**
     * 통계 정보
     * 
     * @return array 통계
     */
    public function getStats(): array
    {
        $avgTime = $this->successCount > 0 
            ? $this->totalTime / $this->successCount 
            : 0;
        
        return [
            'success' => $this->successCount,
            'fail' => $this->failCount,
            'total_time' => round($this->totalTime, 2),
            'avg_time' => round($avgTime, 2),
            'success_rate' => $this->successCount + $this->failCount > 0
                ? round($this->successCount / ($this->successCount + $this->failCount) * 100, 1)
                : 0
        ];
    }
    
    /**
     * Destructor - ChromeDriver 자동 종료
     */
    public function __destruct()
    {
        $this->quit();
    }
}
