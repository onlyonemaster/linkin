<?php
/**
 * 카페24 SMTP를 사용한 이메일 발송
 */

require_once __DIR__ . '/phpmailer/PHPMailer.php';
require_once __DIR__ . '/phpmailer/SMTP.php';
require_once __DIR__ . '/phpmailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

/**
 * 카페24 SMTP로 이메일 발송
 */
function send_email_via_cafe24_smtp($applicant_data) {
    $mail = new PHPMailer(true);
    
    try {
        // SMTP 설정
        $mail->isSMTP();
        $mail->Host       = 'smtp.cafe24.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'onlyone001@ilearning11.cafe24.com';
        $mail->Password   = 'onlyCafe2412!!';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;  // SSL 사용
        $mail->Port       = 465;  // SSL 포트
        $mail->CharSet    = 'UTF-8';
        $mail->SMTPDebug  = 0;  // 디버그 끄기 (프로덕션용)
        
        // OpenSSL 호환성을 위한 추가 옵션
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true,
                'crypto_method' => STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_1_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_0_CLIENT
            )
        );
        
        // 발신자
        $mail->setFrom('onlyone001@ilearning11.cafe24.com', 'AI코딩 매칭세미나');
        $mail->addReplyTo('1pageboook@naver.com', 'AI코딩 매칭세미나');
        
        // 수신자
        $mail->addAddress($applicant_data['email'], $applicant_data['name']);
        
        // 이메일 내용
        $mail->isHTML(true);
        $mail->Subject = '[AI코딩 매칭세미나] 신청이 완료되었습니다';
        
        // 세미나 날짜 포맷팅
        $seminar_date_formatted = '';
        if ($applicant_data['seminar_date'] === '2025-12-19') {
            $seminar_date_formatted = '2025년 12월 19일(금) 19:00-22:00 (1회차)';
        } elseif ($applicant_data['seminar_date'] === '2025-12-26') {
            $seminar_date_formatted = '2025년 12월 26일(금) 19:00-22:00 (2회차)';
        }
        
        // HTML 본문
        $mail->Body = generate_email_html_body($applicant_data, $seminar_date_formatted);
        
        // 텍스트 본문 (HTML을 지원하지 않는 이메일 클라이언트용)
        $mail->AltBody = generate_email_text_body($applicant_data, $seminar_date_formatted);
        
        // 발송
        $mail->send();
        
        error_log("Email sent successfully to: {$applicant_data['email']}");
        return true;
        
    } catch (Exception $e) {
        error_log("Email sending failed: {$mail->ErrorInfo}");
        return false;
    }
}

/**
 * HTML 이메일 본문 생성
 */
function generate_email_html_body($data, $seminar_date) {
    $name = htmlspecialchars($data['name']);
    $company = htmlspecialchars($data['company']);
    $position = htmlspecialchars($data['position']);
    $participation_method = htmlspecialchars($data['participation_method']);
    
    $title_suffix = ($position === '대표이사') ? ' 대표님' : ' 님';
    
    $html = <<<HTML
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin: 0; padding: 0; font-family: 'Noto Sans KR', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background-color: #0a0a0a; color: #e5e7eb;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #0a0a0a;">
        <tr>
            <td align="center" style="padding: 40px 20px;">
                <table width="600" cellpadding="0" cellspacing="0" style="background: linear-gradient(180deg, #1a1a1a 0%, #0f0f0f 100%); border-radius: 20px; border: 1px solid #2a2a2a;">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #8B5CF6 0%, #EC4899 100%); padding: 30px; text-align: center; border-radius: 20px 20px 0 0;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 28px; font-weight: 800;">🎯 AI코딩 매칭세미나</h1>
                            <p style="margin: 10px 0 0 0; color: #ffffff; font-size: 16px;">신청이 완료되었습니다</p>
                        </td>
                    </tr>
                    
                    <!-- Body -->
                    <tr>
                        <td style="padding: 40px;">
                            <p style="margin: 0 0 30px 0; font-size: 18px; color: #ffffff; font-weight: 600;">
                                안녕하세요, {$name}{$title_suffix}
                            </p>
                            
                            <p style="margin: 0 0 30px 0; font-size: 16px; color: #d1d5db; line-height: 1.6;">
                                AI코딩 매칭세미나 신청이 정상적으로 완료되었습니다.
                            </p>
                            
                            <!-- Event Info -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #1a1a1a; border: 2px solid #8B5CF6; border-radius: 12px; margin-bottom: 30px;">
                                <tr>
                                    <td style="padding: 25px;">
                                        <div style="margin-bottom: 15px;">
                                            <span style="font-size: 20px;">📅</span>
                                            <strong style="color: #9ca3af; font-size: 14px; margin-left: 10px;">일시</strong>
                                            <div style="margin-left: 30px; margin-top: 5px; color: #ffffff; font-size: 16px;">
                                                {$seminar_date}
                                            </div>
                                        </div>
                                        <div style="margin-bottom: 15px;">
                                            <span style="font-size: 20px;">📍</span>
                                            <strong style="color: #9ca3af; font-size: 14px; margin-left: 10px;">장소</strong>
                                            <div style="margin-left: 30px; margin-top: 5px; color: #ffffff; font-size: 16px;">
                                                서울 강남구 선정릉역 2번출구<br>
                                                서울벤처대학원대학교 202호
                                            </div>
                                        </div>
                                        <div>
                                            <span style="font-size: 20px;">💰</span>
                                            <strong style="color: #9ca3af; font-size: 14px; margin-left: 10px;">참가비</strong>
                                            <div style="margin-left: 30px; margin-top: 5px; color: #EC4899; font-size: 16px; font-weight: 600;">
                                                무료
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- Applicant Info -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #0f0f0f; border-radius: 12px; border: 1px solid #2a2a2a; margin-bottom: 30px;">
                                <tr>
                                    <td style="padding: 20px;">
                                        <p style="margin: 0 0 15px 0; color: #8B5CF6; font-size: 14px; font-weight: 700;">신청 정보</p>
                                        <div style="color: #d1d5db; font-size: 15px; line-height: 1.8;">
                                            • 이름: {$name}<br>
                                            • 회사: {$company}<br>
                                            • 직책: {$position}<br>
                                            • 참여 방식: <span style="color: #EC4899; font-weight: 600;">{$participation_method}</span>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- CTA -->
                            <div style="background: linear-gradient(135deg, #8B5CF6 0%, #EC4899 100%); border-radius: 12px; padding: 20px; text-align: center; margin-bottom: 30px;">
                                <p style="margin: 0; color: #ffffff; font-size: 16px; font-weight: 600;">
                                    세미나 당일 뵙겠습니다! 🚀
                                </p>
                            </div>
                            
                            <!-- Notice -->
                            <div style="background-color: #1a1a1a; border-left: 4px solid #EC4899; padding: 15px 20px; border-radius: 8px;">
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
                        <td style="background-color: #0a0a0a; padding: 30px; text-align: center; border-top: 1px solid #2a2a2a; border-radius: 0 0 20px 20px;">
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

/**
 * 텍스트 이메일 본문 생성
 */
function generate_email_text_body($data, $seminar_date) {
    $name = $data['name'];
    $company = $data['company'];
    $position = $data['position'];
    $participation_method = $data['participation_method'];
    $title_suffix = ($position === '대표이사') ? ' 대표님' : ' 님';
    
    return <<<TEXT
====================================
[AI코딩 매칭세미나] 신청 확인
====================================

안녕하세요, {$name}{$title_suffix}

AI코딩 매칭세미나 신청이 정상적으로 완료되었습니다.

------------------------------------
세미나 정보
------------------------------------
📅 일시: {$seminar_date}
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
TEXT;
}
?>
