<?php
/**
 * AI코딩 매칭세미나 관리자 페이지
 * 접속: https://openwp.kiam.kr/landing/aimatching/admin.php
 */

// Force HTML content type
header('Content-Type: text/html; charset=UTF-8');

require_once 'config.php';

session_start();

// 로그인 처리
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($username === 'admin' && $password === ADMIN_PASSWORD) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
        header('Location: admin.php');
        exit;
    } else {
        $login_error = '아이디 또는 비밀번호가 올바르지 않습니다.';
    }
}

// 로그아웃 처리
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

// 로그인 확인
$is_logged_in = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

// 로그인하지 않은 경우 로그인 폼 표시
if (!$is_logged_in) {
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>관리자 로그인 - AI코딩 매칭세미나</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Noto Sans KR', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 40px;
            width: 100%;
            max-width: 400px;
        }
        .login-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #1a202c;
            text-align: center;
        }
        .login-subtitle {
            font-size: 14px;
            color: #718096;
            text-align: center;
            margin-bottom: 32px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
        }
        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.2s;
        }
        .form-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
        }
        .error-message {
            background: #fee;
            color: #c53030;
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 20px;
            text-align: center;
        }
        .login-footer {
            margin-top: 24px;
            text-align: center;
            font-size: 13px;
            color: #718096;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h1 class="login-title">🔐 관리자 로그인</h1>
        <p class="login-subtitle">AI코딩 매칭세미나 신청자 관리</p>
        
        <?php if (isset($login_error)): ?>
            <div class="error-message"><?php echo htmlspecialchars($login_error); ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label class="form-label">아이디</label>
                <input type="text" name="username" class="form-input" placeholder="admin" required autofocus>
            </div>
            <div class="form-group">
                <label class="form-label">비밀번호</label>
                <input type="password" name="password" class="form-input" placeholder="비밀번호 입력" required>
            </div>
            <button type="submit" name="login" class="btn-login">로그인</button>
        </form>
        
        <div class="login-footer">
            <p>기본 아이디: <strong>admin</strong></p>
            <p>기본 비밀번호: <strong>admin1234</strong></p>
        </div>
    </div>
</body>
</html>
<?php
    exit;
}

// 로그인된 경우 - 신청자 목록 페이지
$pdo = getDBConnection();
if (!$pdo) {
    die('데이터베이스 연결 실패');
}

// 통계 정보
$stats = [
    'total' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_applicants")->fetchColumn(),
    'today' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_applicants WHERE DATE(created_at) = CURDATE()")->fetchColumn(),
    'pending' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_applicants WHERE status = 'pending'")->fetchColumn(),
    'confirmed' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_applicants WHERE status = 'confirmed'")->fetchColumn(),
    'attended' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_applicants WHERE status = 'attended'")->fetchColumn(),
    'onsite' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_applicants WHERE participation_method = '현장참여'")->fetchColumn(),
    'online' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_applicants WHERE participation_method = '화상참여'")->fetchColumn(),
    'video' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_applicants WHERE participation_method = '영상링크받기'")->fetchColumn(),
    'page_views' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_page_views")->fetchColumn(),
    'page_views_today' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_page_views WHERE DATE(visited_at) = CURDATE()")->fetchColumn(),
    'unique_visitors' => $pdo->query("SELECT COUNT(DISTINCT ip_address) FROM wp_aimatching_page_views")->fetchColumn(),
];

// 신청자 목록 조회
$applicants = $pdo->query("
    SELECT * FROM wp_aimatching_applicants 
    ORDER BY created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>신청자 관리 - AI코딩 매칭세미나</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Noto Sans KR', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f7fafc;
            color: #2d3748;
            padding: 20px;
        }
        .header {
            background: white;
            padding: 20px 30px;
            border-radius: 12px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header-title {
            font-size: 24px;
            font-weight: 700;
            color: #1a202c;
        }
        .header-user {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .user-name {
            font-size: 14px;
            color: #718096;
        }
        .btn-logout {
            padding: 8px 16px;
            background: #e53e3e;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.2s;
        }
        .btn-logout:hover {
            background: #c53030;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .stat-label {
            font-size: 13px;
            color: #718096;
            margin-bottom: 8px;
        }
        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: #1a202c;
        }
        .stat-card.primary { border-left: 4px solid #667eea; }
        .stat-card.success { border-left: 4px solid #48bb78; }
        .stat-card.warning { border-left: 4px solid #ed8936; }
        .stat-card.info { border-left: 4px solid #4299e1; }
        
        .table-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .table-header {
            padding: 20px 30px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .table-title {
            font-size: 18px;
            font-weight: 700;
        }
        .btn-export {
            padding: 8px 16px;
            background: #48bb78;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            border: none;
        }
        .btn-export:hover {
            background: #38a169;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background: #f7fafc;
            padding: 12px 16px;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            color: #4a5568;
            border-bottom: 2px solid #e2e8f0;
        }
        td {
            padding: 16px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }
        tr:hover {
            background: #f7fafc;
        }
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-pending { background: #fed7d7; color: #c53030; }
        .badge-confirmed { background: #c6f6d5; color: #22543d; }
        .badge-attended { background: #bee3f8; color: #2c5282; }
        .badge-cancelled { background: #e2e8f0; color: #4a5568; }
        
        .badge-onsite { background: #e6fffa; color: #234e52; }
        .badge-online { background: #e0e7ff; color: #3730a3; }
        .badge-video { background: #fef3c7; color: #78350f; }
        
        .btn-action {
            padding: 6px 12px;
            margin: 0 2px;
            border: none;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.2s;
        }
        .btn-action:hover {
            opacity: 0.8;
        }
        .btn-status {
            background: #667eea;
            color: white;
        }
        .btn-delete {
            background: #e53e3e;
            color: white;
        }
        .no-data {
            padding: 60px;
            text-align: center;
            color: #718096;
            font-size: 16px;
        }
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            table {
                font-size: 12px;
            }
            th, td {
                padding: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="header-title">🎯 AI코딩 매칭세미나 신청자 관리</h1>
        <div class="header-user">
            <span class="user-name">👤 <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
            <a href="?logout=1" class="btn-logout">로그아웃</a>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card primary">
            <div class="stat-label">📊 전체 신청자</div>
            <div class="stat-value"><?php echo number_format($stats['total']); ?>명</div>
        </div>
        <div class="stat-card success">
            <div class="stat-label">✅ 확정</div>
            <div class="stat-value"><?php echo number_format($stats['confirmed']); ?>명</div>
        </div>
        <div class="stat-card warning">
            <div class="stat-label">⏳ 대기중</div>
            <div class="stat-value"><?php echo number_format($stats['pending']); ?>명</div>
        </div>
        <div class="stat-card info">
            <div class="stat-label">📅 오늘 신청</div>
            <div class="stat-value"><?php echo number_format($stats['today']); ?>명</div>
        </div>
        <div class="stat-card info">
            <div class="stat-label">🏢 현장참여</div>
            <div class="stat-value"><?php echo number_format($stats['onsite']); ?>명</div>
        </div>
        <div class="stat-card info">
            <div class="stat-label">💻 화상참여</div>
            <div class="stat-value"><?php echo number_format($stats['online']); ?>명</div>
        </div>
        <div class="stat-card info">
            <div class="stat-label">🎥 영상링크</div>
            <div class="stat-value"><?php echo number_format($stats['video']); ?>명</div>
        </div>
        <div class="stat-card success">
            <div class="stat-label">🎓 참석완료</div>
            <div class="stat-value"><?php echo number_format($stats['attended']); ?>명</div>
        </div>
        <div class="stat-card info" style="border-left: 4px solid #9333ea;">
            <div class="stat-label">👁️ 페이지 조회수</div>
            <div class="stat-value"><?php echo number_format($stats['page_views']); ?>회</div>
        </div>
        <div class="stat-card info" style="border-left: 4px solid #06b6d4;">
            <div class="stat-label">👁️ 오늘 조회수</div>
            <div class="stat-value"><?php echo number_format($stats['page_views_today']); ?>회</div>
        </div>
        <div class="stat-card info" style="border-left: 4px solid #10b981;">
            <div class="stat-label">👥 순 방문자</div>
            <div class="stat-value"><?php echo number_format($stats['unique_visitors']); ?>명</div>
        </div>
    </div>

    <div class="table-container">
        <div class="table-header">
            <h2 class="table-title">신청자 목록 (<?php echo count($applicants); ?>명)</h2>
            <button onclick="exportToCSV()" class="btn-export">📥 엑셀 다운로드</button>
        </div>
        
        <?php if (empty($applicants)): ?>
            <div class="no-data">
                📭 아직 신청자가 없습니다.
            </div>
        <?php else: ?>
            <table id="applicantsTable">
                <thead>
                    <tr>
                        <th>번호</th>
                        <th>이름</th>
                        <th>회사명</th>
                        <th>직책</th>
                        <th>연락처</th>
                        <th>이메일</th>
                        <th>수강일시</th>
                        <th>참여방법</th>
                        <th>신청일시</th>
                        <th>상태</th>
                        <th>관리</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($applicants as $index => $app): ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><strong><?php echo htmlspecialchars($app['name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($app['company']); ?></td>
                            <td><?php echo htmlspecialchars($app['position']); ?></td>
                            <td><?php echo htmlspecialchars($app['phone']); ?></td>
                            <td><?php echo htmlspecialchars($app['email']); ?></td>
                            <td>
                                <?php 
                                $date_display = '';
                                if (!empty($app['seminar_date'])) {
                                    $date = $app['seminar_date'];
                                    if ($date === '2025-12-19') {
                                        $date_display = '1회차: 12/19(금) 19-22시';
                                    } elseif ($date === '2025-12-26') {
                                        $date_display = '2회차: 12/26(금) 19-22시';
                                    } else {
                                        $date_display = $date;
                                    }
                                }
                                ?>
                                <strong style="color: #8B5CF6;"><?php echo $date_display; ?></strong>
                            </td>
                            <td>
                                <?php 
                                $method_class = 'badge-onsite';
                                if ($app['participation_method'] === '화상참여') $method_class = 'badge-online';
                                if ($app['participation_method'] === '영상링크받기') $method_class = 'badge-video';
                                ?>
                                <span class="badge <?php echo $method_class; ?>">
                                    <?php echo htmlspecialchars($app['participation_method'] ?? '현장참여'); ?>
                                </span>
                            </td>
                            <td><?php echo date('Y-m-d H:i', strtotime($app['created_at'])); ?></td>
                            <td>
                                <?php 
                                $status_class = 'badge-pending';
                                $status_text = '대기중';
                                if ($app['status'] === 'confirmed') {
                                    $status_class = 'badge-confirmed';
                                    $status_text = '확정';
                                } elseif ($app['status'] === 'attended') {
                                    $status_class = 'badge-attended';
                                    $status_text = '참석완료';
                                } elseif ($app['status'] === 'cancelled') {
                                    $status_class = 'badge-cancelled';
                                    $status_text = '취소';
                                }
                                ?>
                                <span class="badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                            </td>
                            <td>
                                <button onclick="updateStatus(<?php echo $app['id']; ?>)" class="btn-action btn-status">상태변경</button>
                                <button onclick="deleteApplicant(<?php echo $app['id']; ?>, '<?php echo htmlspecialchars($app['name']); ?>')" class="btn-action btn-delete">삭제</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <script>
        // 상태 변경
        function updateStatus(id) {
            const statuses = ['pending', 'confirmed', 'attended', 'cancelled'];
            const statusNames = ['대기중', '확정', '참석완료', '취소'];
            
            let choice = prompt('상태를 선택하세요:\n1: 대기중\n2: 확정\n3: 참석완료\n4: 취소', '2');
            
            if (choice === null) return;
            
            choice = parseInt(choice) - 1;
            if (choice < 0 || choice >= statuses.length) {
                alert('올바른 번호를 선택해주세요.');
                return;
            }
            
            fetch('update_status.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    password: '<?php echo ADMIN_PASSWORD; ?>',
                    id: id,
                    status: statuses[choice]
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert('상태가 "' + statusNames[choice] + '"(으)로 변경되었습니다.');
                    location.reload();
                } else {
                    alert('상태 변경 실패: ' + data.message);
                }
            })
            .catch(err => {
                alert('오류가 발생했습니다.');
                console.error(err);
            });
        }
        
        // 신청자 삭제
        function deleteApplicant(id, name) {
            if (!confirm(name + ' 님의 신청을 삭제하시겠습니까?')) {
                return;
            }
            
            fetch('delete_applicant.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    password: '<?php echo ADMIN_PASSWORD; ?>',
                    id: id
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert('삭제되었습니다.');
                    location.reload();
                } else {
                    alert('삭제 실패: ' + data.message);
                }
            })
            .catch(err => {
                alert('오류가 발생했습니다.');
                console.error(err);
            });
        }
        
        // CSV 다운로드
        function exportToCSV() {
            const table = document.getElementById('applicantsTable');
            let csv = [];
            
            // 헤더
            const headers = ['번호', '이름', '회사명', '직책', '연락처', '이메일', '수강일시', '참여방법', '신청일시', '상태'];
            csv.push(headers.join(','));
            
            // 데이터
            const rows = table.querySelectorAll('tbody tr');
            rows.forEach(row => {
                const cols = row.querySelectorAll('td');
                const rowData = [
                    cols[0].textContent.trim(),
                    cols[1].textContent.trim(),
                    cols[2].textContent.trim(),
                    cols[3].textContent.trim(),
                    cols[4].textContent.trim(),
                    cols[5].textContent.trim(),
                    cols[6].textContent.trim(),
                    cols[7].textContent.trim(),
                    cols[8].textContent.trim()
                ];
                csv.push(rowData.map(cell => '"' + cell + '"').join(','));
            });
            
            // 다운로드
            const csvContent = '\uFEFF' + csv.join('\n'); // BOM for Excel
            const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            const url = URL.createObjectURL(blob);
            link.setAttribute('href', url);
            link.setAttribute('download', 'aimatching_applicants_' + new Date().toISOString().slice(0,10) + '.csv');
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
    </script>
</body>
</html>
