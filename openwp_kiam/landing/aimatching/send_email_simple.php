<?php
/**
 * 간단한 이메일 발송 (텍스트 버전)
 * 서버 메일 설정 없이도 작동하도록 로그 파일에 저장
 */

function send_application_confirmation_email_simple($applicant_data) {
    // 이메일 내용 생성
    $to = $applicant_data['email'];
    $name = $applicant_data['name'];
    $company = $applicant_data['company'];
    $position = $applicant_data['position'];
    $participation_method = $applicant_data['participation_method'];
    
    // 세미나 날짜 포맷팅
    $seminar_date_formatted = '';
    if ($applicant_data['seminar_date'] === '2025-12-19') {
        $seminar_date_formatted = '2025년 12월 19일(금) 19:00-22:00 (1회차)';
    } elseif ($applicant_data['seminar_date'] === '2025-12-26') {
        $seminar_date_formatted = '2025년 12월 26일(금) 19:00-22:00 (2회차)';
    }
    
    // 호칭
    $title_suffix = ($position === '대표이사') ? ' 대표님' : ' 님';
    
    // 이메일 내용
    $email_content = <<<TEXT
====================================
[AI코딩 매칭세미나] 신청 확인 이메일
====================================

수신자: {$to}
이름: {$name}{$title_suffix}

안녕하세요, {$name}{$title_suffix}

AI코딩 매칭세미나 신청이 정상적으로 완료되었습니다.

------------------------------------
세미나 정보
------------------------------------
📅 일시: {$seminar_date_formatted}
📍 장소: 서울 강남구 선정릉역 2번출구 
        서울벤처대학원대학교 202호
💰 참가비: 무료

------------------------------------
신청 정보
------------------------------------
• 이름: {$name}
• 회사: {$company}
• 직책: {$position}
• 참여 방식: {$participation_method}

------------------------------------
참여 안내
------------------------------------
• 세미나 시작 10분 전까지 입장해주세요
• 현장 참여자: 명함을 준비해주시면 더욱 좋습니다
• 화상 참여자: 세미나 당일 링크를 별도로 발송해드립니다

세미나 당일 뵙겠습니다! 🚀

------------------------------------
문의처
------------------------------------
주최: 서울벤처대학원대학교
이메일: 1pageboook@naver.com
전화: 010-5806-3050

====================================
TEXT;
    
    // 로그 파일에 저장
    $log_dir = __DIR__ . '/email_logs';
    if (!file_exists($log_dir)) {
        mkdir($log_dir, 0755, true);
    }
    
    $log_file = $log_dir . '/emails_' . date('Y-m-d') . '.log';
    $timestamp = date('Y-m-d H:i:s');
    
    $log_entry = "\n" . str_repeat("=", 60) . "\n";
    $log_entry .= "발송 시간: {$timestamp}\n";
    $log_entry .= $email_content;
    $log_entry .= "\n" . str_repeat("=", 60) . "\n";
    
    file_put_contents($log_file, $log_entry, FILE_APPEND);
    
    // 실제 이메일 발송 시도
    $headers = "From: AI코딩 매칭세미나 <noreply@kiam.kr>\r\n";
    $headers .= "Reply-To: 1pageboook@naver.com\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    $subject = '[AI코딩 매칭세미나] 신청이 완료되었습니다';
    
    $sent = @mail($to, $subject, $email_content, $headers);
    
    // 로그 기록
    if ($sent) {
        error_log("Email sent successfully to: {$to}");
        file_put_contents($log_file, "✅ 이메일 발송 성공\n\n", FILE_APPEND);
    } else {
        error_log("Email sending failed to: {$to} (saved to log file)");
        file_put_contents($log_file, "⚠️ 이메일 발송 실패 (서버 메일 설정 필요)\n\n", FILE_APPEND);
    }
    
    return $sent;
}
?>
