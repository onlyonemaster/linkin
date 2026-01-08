<?php
/**
 * AI코딩 매칭세미나 신청 확인 이메일 발송
 */

/**
 * 신청 확인 이메일 발송
 * 
 * @param array $applicant_data 신청자 정보
 * @return bool 발송 성공 여부
 */
function send_application_confirmation_email($applicant_data) {
    // 신청자 이메일 주소
    $to = $applicant_data['email'];
    
    // 이메일 제목
    $subject = '[AI코딩 매칭세미나] 신청이 완료되었습니다';
    
    // 세미나 날짜 포맷팅
    $seminar_date_formatted = '';
    if ($applicant_data['seminar_date'] === '2025-12-19') {
        $seminar_date_formatted = '2025년 12월 19일(금) 19:00-22:00 (1회차)';
    } elseif ($applicant_data['seminar_date'] === '2025-12-26') {
        $seminar_date_formatted = '2025년 12월 26일(금) 19:00-22:00 (2회차)';
    } else {
        $seminar_date_formatted = $applicant_data['seminar_date'];
    }
    
    // 이메일 본문 (HTML)
    $message = generate_email_html_template($applicant_data, $seminar_date_formatted);
    
    // 이메일 헤더 설정
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "From: AI코딩 매칭세미나 <noreply@kiam.kr>\r\n";
    $headers .= "Reply-To: 1pageboook@naver.com\r\n";
    
    // 이메일 발송 (PHP mail 함수 사용)
    $sent = @mail($to, $subject, $message, $headers);
    
    // 로그 기록
    if ($sent) {
        error_log("Email sent successfully to: {$to}");
    } else {
        error_log("Email sending failed to: {$to}");
    }
    
    return $sent;
}

/**
 * 이메일 HTML 템플릿 생성
 * 
 * @param array $data 신청자 정보
 * @param string $seminar_date 세미나 날짜 (포맷팅된)
 * @return string HTML 이메일 본문
 */
function generate_email_html_template($data, $seminar_date) {
    $name = htmlspecialchars($data['name']);
    $company = htmlspecialchars($data['company']);
    $position = htmlspecialchars($data['position']);
    $participation_method = htmlspecialchars($data['participation_method']);
    
    // 직책에 따른 호칭
    $title_suffix = ($position === '대표이사') ? ' 대표님' : ' 님';
    
    $html = <<<HTML
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI코딩 매칭세미나 신청 확인</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Noto Sans KR', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background-color: #0a0a0a; color: #e5e7eb;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #0a0a0a;">
        <tr>
            <td align="center" style="padding: 40px 20px;">
                <table width="600" cellpadding="0" cellspacing="0" style="background: linear-gradient(180deg, #1a1a1a 0%, #0f0f0f 100%); border-radius: 20px; border: 1px solid #2a2a2a; overflow: hidden;">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #8B5CF6 0%, #EC4899 100%); padding: 30px; text-align: center;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 28px; font-weight: 800;">
                                🎯 AI코딩 매칭세미나
                            </h1>
                            <p style="margin: 10px 0 0 0; color: #ffffff; font-size: 16px; opacity: 0.9;">
                                신청이 완료되었습니다
                            </p>
                        </td>
                    </tr>
                    
                    <!-- Body -->
                    <tr>
                        <td style="padding: 40px;">
                            
                            <!-- Greeting -->
                            <p style="margin: 0 0 30px 0; font-size: 18px; color: #ffffff; font-weight: 600;">
                                안녕하세요, {$name}{$title_suffix}
                            </p>
                            
                            <p style="margin: 0 0 30px 0; font-size: 16px; color: #d1d5db; line-height: 1.6;">
                                AI코딩 매칭세미나 신청이 정상적으로 완료되었습니다.
                            </p>
                            
                            <!-- Event Info Box -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #1a1a1a; border: 2px solid #8B5CF6; border-radius: 12px; margin-bottom: 30px;">
                                <tr>
                                    <td style="padding: 25px;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="padding: 10px 0;">
                                                    <span style="font-size: 24px;">📅</span>
                                                    <span style="color: #9ca3af; font-size: 14px; margin-left: 10px;">일시</span>
                                                    <div style="margin-left: 34px; margin-top: 5px;">
                                                        <strong style="color: #ffffff; font-size: 16px;">{$seminar_date}</strong>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 15px 0;">
                                                    <span style="font-size: 24px;">📍</span>
                                                    <span style="color: #9ca3af; font-size: 14px; margin-left: 10px;">장소</span>
                                                    <div style="margin-left: 34px; margin-top: 5px;">
                                                        <strong style="color: #ffffff; font-size: 16px;">서울 강남구 선정릉역 2번출구</strong><br>
                                                        <span style="color: #d1d5db; font-size: 15px;">서울벤처대학원대학교 202호</span>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 10px 0;">
                                                    <span style="font-size: 24px;">💰</span>
                                                    <span style="color: #9ca3af; font-size: 14px; margin-left: 10px;">참가비</span>
                                                    <div style="margin-left: 34px; margin-top: 5px;">
                                                        <strong style="color: #EC4899; font-size: 16px;">무료</strong>
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- Applicant Info -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #0f0f0f; border-radius: 12px; border: 1px solid #2a2a2a; margin-bottom: 30px;">
                                <tr>
                                    <td style="padding: 20px;">
                                        <p style="margin: 0 0 15px 0; color: #8B5CF6; font-size: 14px; font-weight: 700; text-transform: uppercase;">
                                            신청 정보
                                        </p>
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="padding: 8px 0; color: #9ca3af; font-size: 14px; width: 80px;">이름</td>
                                                <td style="padding: 8px 0; color: #ffffff; font-size: 15px;">{$name}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 8px 0; color: #9ca3af; font-size: 14px;">회사</td>
                                                <td style="padding: 8px 0; color: #ffffff; font-size: 15px;">{$company}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 8px 0; color: #9ca3af; font-size: 14px;">직책</td>
                                                <td style="padding: 8px 0; color: #ffffff; font-size: 15px;">{$position}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 8px 0; color: #9ca3af; font-size: 14px;">참여 방식</td>
                                                <td style="padding: 8px 0; color: #EC4899; font-size: 15px; font-weight: 600;">{$participation_method}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- CTA Message -->
                            <div style="background: linear-gradient(135deg, #8B5CF6 0%, #EC4899 100%); border-radius: 12px; padding: 20px; text-align: center; margin-bottom: 30px;">
                                <p style="margin: 0; color: #ffffff; font-size: 16px; font-weight: 600;">
                                    세미나 당일 뵙겠습니다! 🚀
                                </p>
                            </div>
                            
                            <!-- Important Notice -->
                            <div style="background-color: #1a1a1a; border-left: 4px solid #EC4899; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px;">
                                <p style="margin: 0; color: #d1d5db; font-size: 14px; line-height: 1.6;">
                                    💡 <strong style="color: #ffffff;">참여 안내</strong><br>
                                    • 세미나 시작 10분 전까지 입장해주세요<br>
                                    • 현장 참여자: 명함을 준비해주시면 더욱 좋습니다<br>
                                    • 화상 참여자: 세미나 당일 링크를 별도로 발송해드립니다
                                </p>
                            </div>
                            
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #0a0a0a; padding: 30px; text-align: center; border-top: 1px solid #2a2a2a;">
                            <p style="margin: 0 0 10px 0; color: #9ca3af; font-size: 14px;">
                                주최: <strong style="color: #ffffff;">서울벤처대학원대학교</strong>
                            </p>
                            <p style="margin: 0 0 5px 0; color: #6b7280; font-size: 13px;">
                                문의: <a href="mailto:1pageboook@naver.com" style="color: #8B5CF6; text-decoration: none;">1pageboook@naver.com</a>
                            </p>
                            <p style="margin: 0; color: #6b7280; font-size: 13px;">
                                전화: <a href="tel:010-5806-3050" style="color: #8B5CF6; text-decoration: none;">010-5806-3050</a>
                            </p>
                        </td>
                    </tr>
                    
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML;
    
    return $html;
}
?>
