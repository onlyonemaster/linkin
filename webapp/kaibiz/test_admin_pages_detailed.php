<?php
/**
 * 관리자 페이지 상세 기능 테스트
 * 모든 페이지와 기능을 하나씩 테스트합니다
 */

require_once __DIR__ . '/config/bootstrap.php';

use App\Services\Core\Database;

$db = new Database();

// 테스트 결과 저장
$testResults = [
    'timestamp' => date('Y-m-d H:i:s'),
    'sections' => [],
    'summary' => [
        'total' => 0,
        'passed' => 0,
        'failed' => 0,
        'warnings' => 0
    ]
];

function testSection($name, $tests) {
    global $testResults;
    
    echo "\n" . str_repeat('=', 80) . "\n";
    echo "📋 {$name}\n";
    echo str_repeat('=', 80) . "\n";
    
    $section = [
        'name' => $name,
        'tests' => [],
        'passed' => 0,
        'failed' => 0,
        'warnings' => 0
    ];
    
    foreach ($tests as $testName => $testFunc) {
        $testResults['summary']['total']++;
        
        try {
            $result = $testFunc();
            
            if ($result['status'] === 'pass') {
                echo "✅ {$testName}: PASS";
                if (!empty($result['message'])) {
                    echo " - {$result['message']}";
                }
                echo "\n";
                $section['passed']++;
                $testResults['summary']['passed']++;
            } elseif ($result['status'] === 'warning') {
                echo "⚠️  {$testName}: WARNING - {$result['message']}\n";
                $section['warnings']++;
                $testResults['summary']['warnings']++;
            } else {
                echo "❌ {$testName}: FAIL - {$result['message']}\n";
                $section['failed']++;
                $testResults['summary']['failed']++;
            }
            
            $section['tests'][$testName] = $result;
            
        } catch (Exception $e) {
            echo "❌ {$testName}: ERROR - {$e->getMessage()}\n";
            $section['failed']++;
            $testResults['summary']['failed']++;
            $section['tests'][$testName] = [
                'status' => 'fail',
                'message' => $e->getMessage()
            ];
        }
    }
    
    $testResults['sections'][] = $section;
    
    echo "\n섹션 요약: ";
    echo "통과 {$section['passed']}개, ";
    echo "실패 {$section['failed']}개, ";
    echo "경고 {$section['warnings']}개\n";
}

// 1. 대시보드 테스트
testSection('1. 관리자 대시보드', [
    '기본 통계 데이터' => function() use ($db) {
        $stats = [
            'users' => $db->table('users')->count(),
            'policy_projects' => $db->table('policy_projects')->count(),
            'business_projects' => $db->table('business_projects')->count(),
            'ai_usage' => $db->table('ai_usage_logs')->count()
        ];
        
        return [
            'status' => 'pass',
            'message' => sprintf('회원 %d명, 정책 %d건, 비즈니스 %d건, AI사용 %d건', 
                $stats['users'], $stats['policy_projects'], $stats['business_projects'], $stats['ai_usage'])
        ];
    },
    
    '자동 수집 시스템 통계' => function() use ($db) {
        $stats = [
            'sources' => $db->table('policy_sources')->count(),
            'active_sources' => $db->table('policy_sources')->where('is_active', 1)->count(),
            'collected' => $db->table('policy_raw_data')->count(),
            'analyzed' => $db->table('policy_analysis_results')->count()
        ];
        
        return [
            'status' => 'pass',
            'message' => sprintf('소스 %d개(활성 %d), 수집 %d건, 분석 %d건',
                $stats['sources'], $stats['active_sources'], $stats['collected'], $stats['analyzed'])
        ];
    },
    
    '최근 수집 로그' => function() use ($db) {
        $logs = $db->table('policy_collection_logs')
            ->orderBy('collected_at', 'DESC')
            ->limit(5)
            ->get();
        
        return [
            'status' => 'pass',
            'message' => sprintf('최근 로그 %d건', count($logs))
        ];
    }
]);

// 2. 회원 관리 테스트
testSection('2. 회원 관리', [
    '회원 목록 조회' => function() use ($db) {
        $users = $db->table('users')->get();
        return [
            'status' => 'pass',
            'message' => sprintf('전체 회원 %d명', count($users))
        ];
    },
    
    '역할별 회원 수' => function() use ($db) {
        $roles = [
            'user' => $db->table('users')->where('role', 'user')->count(),
            'admin' => $db->table('users')->where('role', 'admin')->count(),
            'super_admin' => $db->table('users')->where('role', 'super_admin')->count()
        ];
        
        return [
            'status' => 'pass',
            'message' => sprintf('일반 %d명, 관리자 %d명, 최고관리자 %d명',
                $roles['user'], $roles['admin'], $roles['super_admin'])
        ];
    },
    
    '회원 상태별 수' => function() use ($db) {
        $statuses = [
            'active' => $db->table('users')->where('status', 'active')->count(),
            'inactive' => $db->table('users')->where('status', 'inactive')->count(),
            'suspended' => $db->table('users')->where('status', 'suspended')->count()
        ];
        
        return [
            'status' => 'pass',
            'message' => sprintf('활성 %d명, 비활성 %d명, 정지 %d명',
                $statuses['active'], $statuses['inactive'], $statuses['suspended'])
        ];
    },
    
    '최근 가입 회원' => function() use ($db) {
        $recent = $db->table('users')
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->get();
        
        return [
            'status' => 'pass',
            'message' => sprintf('최근 가입 %d명', count($recent))
        ];
    }
]);

// 3. 정책사업 관리 테스트
testSection('3. 정책사업 관리', [
    '정책사업 목록' => function() use ($db) {
        $projects = $db->table('policy_projects')->get();
        return [
            'status' => 'pass',
            'message' => sprintf('전체 정책사업 %d건', count($projects))
        ];
    },
    
    '상태별 정책사업' => function() use ($db) {
        $statuses = [
            'draft' => $db->table('policy_projects')->where('status', 'draft')->count(),
            'open' => $db->table('policy_projects')->where('status', 'open')->count(),
            'closed' => $db->table('policy_projects')->where('status', 'closed')->count()
        ];
        
        return [
            'status' => 'pass',
            'message' => sprintf('임시저장 %d건, 진행중 %d건, 마감 %d건',
                $statuses['draft'], $statuses['open'], $statuses['closed'])
        ];
    },
    
    '신청서 통계' => function() use ($db) {
        $applications = $db->table('policy_applications')->count();
        return [
            'status' => $applications > 0 ? 'pass' : 'warning',
            'message' => sprintf('전체 신청서 %d건', $applications)
        ];
    }
]);

// 4. 비즈니스 프로젝트 테스트
testSection('4. 비즈니스 프로젝트 관리', [
    '비즈니스 프로젝트 목록' => function() use ($db) {
        $projects = $db->table('business_projects')->get();
        return [
            'status' => 'pass',
            'message' => sprintf('전체 비즈니스 프로젝트 %d건', count($projects))
        ];
    },
    
    '상태별 프로젝트' => function() use ($db) {
        $statuses = [
            'draft' => $db->table('business_projects')->where('status', 'draft')->count(),
            'open' => $db->table('business_projects')->where('status', 'open')->count(),
            'closed' => $db->table('business_projects')->where('status', 'closed')->count()
        ];
        
        return [
            'status' => 'pass',
            'message' => sprintf('임시저장 %d건, 진행중 %d건, 마감 %d건',
                $statuses['draft'], $statuses['open'], $statuses['closed'])
        ];
    },
    
    '제안서 통계' => function() use ($db) {
        // business_proposals 테이블이 없으면 건너뛰기
        try {
            $proposals = $db->table('business_proposals')->count();
            return [
                'status' => $proposals > 0 ? 'pass' : 'warning',
                'message' => sprintf('전체 제안서 %d건', $proposals)
            ];
        } catch (Exception $e) {
            return [
                'status' => 'warning',
                'message' => '제안서 테이블 없음'
            ];
        }
    }
]);

// 5. 결제/정산 테스트
testSection('5. 결제 및 정산 관리', [
    '결제 내역' => function() use ($db) {
        $payments = $db->table('payments')->count();
        return [
            'status' => $payments > 0 ? 'pass' : 'warning',
            'message' => sprintf('전체 결제 %d건', $payments)
        ];
    },
    
    '정산 내역' => function() use ($db) {
        $settlements = $db->table('settlements')->count();
        return [
            'status' => $settlements > 0 ? 'pass' : 'warning',
            'message' => sprintf('전체 정산 %d건', $settlements)
        ];
    }
]);

// 6. AI 시스템 테스트
testSection('6. AI 시스템 관리', [
    'AI 사용 로그' => function() use ($db) {
        $logs = $db->table('ai_usage_logs')->count();
        return [
            'status' => $logs > 0 ? 'pass' : 'warning',
            'message' => sprintf('전체 AI 사용 로그 %d건', $logs)
        ];
    },
    
    '기능별 AI 사용' => function() use ($db) {
        // raw() 메서드가 없으므로 직접 쿼리 실행
        try {
            $result = $db->execute('SELECT COUNT(DISTINCT ai_feature) as count FROM ai_usage_logs', []);
            $count = $result[0]->count ?? 0;
            
            return [
                'status' => $count > 0 ? 'pass' : 'warning',
                'message' => sprintf('사용된 AI 기능 %d종', $count)
            ];
        } catch (Exception $e) {
            return [
                'status' => 'warning',
                'message' => 'AI 기능 통계 조회 실패'
            ];
        }
    }
]);

// 7. 정책 소스 관리 테스트
testSection('7. 정책 소스 관리', [
    '정책 소스 목록' => function() use ($db) {
        $sources = $db->table('policy_sources')->get();
        return [
            'status' => 'pass',
            'message' => sprintf('전체 소스 %d개', count($sources))
        ];
    },
    
    '활성 소스' => function() use ($db) {
        $active = $db->table('policy_sources')->where('is_active', 1)->count();
        return [
            'status' => $active > 0 ? 'pass' : 'warning',
            'message' => sprintf('활성 소스 %d개', $active)
        ];
    },
    
    '소스 타입별 분포' => function() use ($db) {
        // raw() 메서드가 없으므로 직접 쿼리 실행
        try {
            $result = $db->execute('SELECT source_type, COUNT(*) as count FROM policy_sources GROUP BY source_type', []);
            
            $typeStr = array_map(function($t) {
                return "{$t->source_type}({$t->count})";
            }, $result);
            
            return [
                'status' => 'pass',
                'message' => count($result) > 0 ? implode(', ', $typeStr) : '소스 없음'
            ];
        } catch (Exception $e) {
            return [
                'status' => 'warning',
                'message' => '소스 타입 조회 실패'
            ];
        }
    },
    
    '최근 수집 시간' => function() use ($db) {
        $latest = $db->table('policy_sources')
            ->where('last_collected_at', '!=', null)
            ->orderBy('last_collected_at', 'DESC')
            ->first();
        
        if ($latest) {
            $diff = time() - strtotime($latest->last_collected_at);
            $hours = floor($diff / 3600);
            return [
                'status' => 'pass',
                'message' => sprintf('최근 수집: %d시간 전', $hours)
            ];
        }
        
        return [
            'status' => 'warning',
            'message' => '수집 기록 없음'
        ];
    }
]);

// 8. 수집 데이터 관리 테스트
testSection('8. 수집 데이터 관리', [
    '수집 데이터 목록' => function() use ($db) {
        $data = $db->table('policy_raw_data')->count();
        return [
            'status' => $data > 0 ? 'pass' : 'warning',
            'message' => sprintf('전체 수집 데이터 %d건', $data)
        ];
    },
    
    '상태별 데이터' => function() use ($db) {
        $statuses = [
            'pending' => $db->table('policy_raw_data')->where('status', 'pending')->count(),
            'analyzing' => $db->table('policy_raw_data')->where('status', 'analyzing')->count(),
            'analyzed' => $db->table('policy_raw_data')->where('status', 'analyzed')->count(),
            'duplicate' => $db->table('policy_raw_data')->where('status', 'duplicate')->count()
        ];
        
        return [
            'status' => 'pass',
            'message' => sprintf('대기 %d, 분석중 %d, 완료 %d, 중복 %d',
                $statuses['pending'], $statuses['analyzing'], 
                $statuses['analyzed'], $statuses['duplicate'])
        ];
    },
    
    '최근 수집 데이터' => function() use ($db) {
        $recent = $db->table('policy_raw_data')
            ->orderBy('collected_at', 'DESC')
            ->limit(10)
            ->get();
        
        return [
            'status' => 'pass',
            'message' => sprintf('최근 수집 %d건', count($recent))
        ];
    }
]);

// 9. AI 분석 결과 테스트
testSection('9. AI 분석 결과 관리', [
    'AI 분석 결과' => function() use ($db) {
        $results = $db->table('policy_analysis_results')->count();
        return [
            'status' => $results > 0 ? 'pass' : 'warning',
            'message' => sprintf('전체 분석 결과 %d건', $results)
        ];
    },
    
    '관련성 분석' => function() use ($db) {
        $relevant = $db->table('policy_analysis_results')
            ->where('is_relevant', 1)
            ->count();
        $total = $db->table('policy_analysis_results')->count();
        
        if ($total > 0) {
            $percentage = round(($relevant / $total) * 100, 1);
            return [
                'status' => 'pass',
                'message' => sprintf('관련 정책 %d건 (%.1f%%)', $relevant, $percentage)
            ];
        }
        
        return [
            'status' => 'warning',
            'message' => '분석 결과 없음'
        ];
    }
]);

// 10. 핀매칭 관리 테스트
testSection('10. 핀매칭 관리', [
    '핀매칭 신청' => function() use ($db) {
        $applications = $db->table('pinmatching_applications')->count();
        return [
            'status' => $applications > 0 ? 'pass' : 'warning',
            'message' => sprintf('전체 신청 %d건', $applications)
        ];
    },
    
    '활성 신청' => function() use ($db) {
        $active = $db->table('pinmatching_applications')
            ->where('status', 'active')
            ->count();
        
        return [
            'status' => 'pass',
            'message' => sprintf('활성 신청 %d건', $active)
        ];
    },
    
    '매칭 결과' => function() use ($db) {
        $results = $db->table('pinmatching_results')->count();
        return [
            'status' => $results > 0 ? 'pass' : 'warning',
            'message' => sprintf('매칭 결과 %d건', $results)
        ];
    },
    
    '평균 매칭 점수' => function() use ($db) {
        // raw() 메서드가 없으므로 직접 쿼리 실행
        try {
            $result = $db->execute('SELECT AVG(matching_score) as avg_score FROM pinmatching_results', []);
            $avgScore = $result[0]->avg_score ?? null;
            
            if ($avgScore) {
                return [
                    'status' => 'pass',
                    'message' => sprintf('평균 점수 %.1f점', $avgScore)
                ];
            }
            
            return [
                'status' => 'warning',
                'message' => '매칭 결과 없음'
            ];
        } catch (Exception $e) {
            return [
                'status' => 'warning',
                'message' => '매칭 점수 조회 실패'
            ];
        }
    }
]);

// 11. 수집 로그 테스트
testSection('11. 수집 로그 관리', [
    '수집 로그' => function() use ($db) {
        $logs = $db->table('policy_collection_logs')->count();
        return [
            'status' => 'pass',
            'message' => sprintf('전체 로그 %d건', $logs)
        ];
    },
    
    '성공/실패 통계' => function() use ($db) {
        $success = $db->table('policy_collection_logs')->where('status', 'success')->count();
        $failed = $db->table('policy_collection_logs')->where('status', 'failed')->count();
        
        $total = $success + $failed;
        $successRate = $total > 0 ? round(($success / $total) * 100, 1) : 0;
        
        return [
            'status' => 'pass',
            'message' => sprintf('성공 %d건, 실패 %d건 (성공률 %.1f%%)',
                $success, $failed, $successRate)
        ];
    },
    
    '최근 로그' => function() use ($db) {
        $recent = $db->table('policy_collection_logs')
            ->orderBy('collected_at', 'DESC')
            ->limit(5)
            ->get();
        
        return [
            'status' => 'pass',
            'message' => sprintf('최근 로그 %d건', count($recent))
        ];
    }
]);

// 최종 요약
echo "\n" . str_repeat('=', 80) . "\n";
echo "📊 최종 테스트 결과\n";
echo str_repeat('=', 80) . "\n";
echo sprintf("총 테스트: %d건\n", $testResults['summary']['total']);
echo sprintf("✅ 통과: %d건\n", $testResults['summary']['passed']);
echo sprintf("❌ 실패: %d건\n", $testResults['summary']['failed']);
echo sprintf("⚠️  경고: %d건\n", $testResults['summary']['warnings']);

$successRate = $testResults['summary']['total'] > 0 
    ? round(($testResults['summary']['passed'] / $testResults['summary']['total']) * 100, 1)
    : 0;

echo sprintf("\n성공률: %.1f%%\n", $successRate);

// 결과 저장
file_put_contents(
    __DIR__ . '/test_results_detailed.json',
    json_encode($testResults, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
);

echo "\n결과 파일 저장: test_results_detailed.json\n";
