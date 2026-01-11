<?php
/**
 * K-AIBA Platform - Front Controller
 * 모든 요청의 진입점
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-02
 * @version 2.0
 */

// 부트스트랩 로드
require_once __DIR__ . '/../config/bootstrap.php';

// Router 로드
require_once APP_PATH . '/Services/Core/Router.php';

use App\Services\Core\Router;

// 라우터 초기화
$router = new Router();

// ============================================
// 🏠 메인 페이지
// ============================================
$router->get('/', 'HomeController@index');
$router->get('/home', 'HomeController@index');

// ============================================
// 👤 회원 관리
// ============================================
// 회원가입
$router->get('/member/register', 'MemberController@registerForm');
$router->post('/member/register', 'MemberController@register');

// 회원가입 - 아이디 중복 확인 & 휴대폰 인증 API
$router->get('/member/check-userid', 'MemberController@checkUserId');
$router->post('/member/send-verification-code', 'MemberController@sendVerificationCode');
$router->post('/member/verify-phone', 'MemberController@verifyPhone');

// 로그인/로그아웃
$router->get('/member/login', 'MemberController@loginForm');
$router->post('/member/login', 'MemberController@login');
$router->get('/member/logout', 'MemberController@logout');

// 마이페이지
$router->get('/member/mypage', 'MemberController@mypage');
$router->get('/member/profile', 'MemberController@profile');
$router->post('/member/profile/update', 'MemberController@updateProfile');
$router->get('/member/profile/password', 'MemberController@passwordForm');
$router->post('/member/profile/password', 'MemberController@updatePassword');

// 비밀번호 재설정
$router->get('/member/password/reset', 'MemberController@resetPasswordForm');
$router->post('/member/password/reset', 'MemberController@resetPassword');

// ============================================
// 📋 정책사업 (크롤링 데이터 기반 - v3.0)
// ============================================
$router->get('/policies', 'PolicyController@index');
$router->get('/policies/list', 'PolicyController@list');
$router->get('/policies/{id}/clean', 'PolicyController@getCleanContent'); // 본문만 추출 (신규)
$router->get('/policies/{id}', 'PolicyController@detail');
$router->get('/api/policies/{id}/url', 'PolicyController@getOriginalUrl');

// 레거시 라우트 (호환성)
$router->get('/policy', 'PolicyController@index');
$router->get('/policy/list', 'PolicyController@list');
$router->get('/policy/{id}/clean', 'PolicyController@getCleanContent'); // 본문만 추출 (신규)
$router->get('/policy/apply', 'PolicyController@applyList'); // 신청 가능한 정책사업 목록
$router->get('/policy/my-applications', 'PolicyController@myApplications');
$router->get('/policy/apply/{id}', 'PolicyController@applyForm'); // {id} 라우트보다 먼저 배치
$router->post('/policy/apply/{id}', 'PolicyController@apply');
$router->get('/policy/{id}', 'PolicyController@detail'); // 마지막에 배치

// ============================================
// 💼 비즈니스 프로젝트
// ============================================
$router->get('/business', 'BusinessController@index');
$router->get('/business/list', 'BusinessController@list');
$router->get('/business/my-proposals', 'BusinessController@myProposals');
$router->get('/business/my-projects', 'BusinessController@myProjects');
$router->get('/business/register', 'BusinessController@registerForm');
$router->post('/business/register', 'BusinessController@register');
$router->get('/business/{id}', 'BusinessController@detail');
$router->get('/business/propose/{id}', 'BusinessController@proposeForm');
$router->post('/business/propose/{id}', 'BusinessController@propose');

// ============================================
// 🤝 비즈니스 매칭
// ============================================
$router->get('/matching', 'MatchingController@index');
$router->get('/matching/proposals', 'MatchingController@proposals');
$router->post('/matching/propose', 'MatchingController@propose');

// ============================================
// 👔 CEO 클럽
// ============================================
// 메인 & 소개
$router->get('/ceo-club', 'CeoClubController@index');
$router->get('/ceo-club/about', 'CeoClubController@about');

// 신청
$router->get('/ceo-club/apply', 'CeoClubController@applyForm');
$router->post('/ceo-club/apply', 'CeoClubController@apply');
$router->get('/ceo-club/application-success', 'CeoClubController@applicationSuccess');

// 문서 업로드 & AI 분석
$router->post('/api/ceo-club/upload-document', 'CeoClubController@uploadDocument');
$router->get('/api/ceo-club/document-analysis-status/{id}', 'CeoClubController@documentAnalysisStatus');

// CEO 대시보드 (로그인 필요)
$router->get('/ceo-club/dashboard', 'CeoClubController@dashboard');
$router->get('/ceo-club/profile', 'CeoClubController@profile');

// 관심사 설문
$router->get('/api/ceo-club/interest-survey', 'CeoClubController@getInterestSurvey');
$router->post('/api/ceo-club/update-interests', 'CeoClubController@updateInterests');

// AI 브리핑
$router->get('/ceo-club/briefing', 'CeoClubController@briefingPage');
$router->get('/api/ceo-club/briefing', 'CeoClubController@getBriefing');

// 정책 매칭
$router->get('/ceo-club/matching', 'CeoClubController@matchingPage');
$router->get('/api/ceo-club/policy-matching', 'CeoClubController@getPolicyMatching');
$router->post('/api/ceo-club/bookmark', 'CeoClubController@saveBookmark');

// AI 비서
$router->get('/ceo-club/ai-assistant', 'CeoClubController@aiAssistantPage');
$router->post('/api/ceo-club/ai-assistant', 'CeoClubController@aiAssistant');

// 프로젝트
$router->get('/ceo-club/projects', 'CeoClubController@projects');
$router->get('/ceo-club/projects/{id}', 'CeoClubController@projectDetail');
$router->post('/ceo-club/projects/create', 'CeoClubController@createProject');
$router->post('/ceo-club/projects/{id}/join', 'CeoClubController@joinProject');

// 모임
$router->get('/ceo-club/meetings', 'CeoClubController@meetings');
$router->get('/ceo-club/meetings/{id}', 'CeoClubController@meetingDetail');
$router->post('/ceo-club/meetings/{id}/register', 'CeoClubController@registerMeeting');

// 콘텐츠
$router->get('/ceo-club/content', 'CeoClubController@content');
$router->get('/ceo-club/content/{id}', 'CeoClubController@contentDetail');

// 레거시 라우트 (호환성)
$router->get('/ceo-club/join', 'CeoClubController@applyForm');
$router->post('/ceo-club/join', 'CeoClubController@apply');

// ============================================
// 💬 커뮤니티
// ============================================
$router->get('/community', 'CommunityController@index');
$router->get('/community/{category}', 'CommunityController@list');
$router->get('/community/{category}/{id}', 'CommunityController@detail');
$router->get('/community/{category}/write', 'CommunityController@writeForm');
$router->post('/community/{category}/write', 'CommunityController@write');

// ============================================
// 🎮 AI vs CEO 경영대결
// ============================================
// 메인 & 전략 제출
$router->get('/battle', 'BattleController@index');
$router->get('/battle/submit', 'BattleController@submit');
$router->post('/battle/strategy/submit', 'BattleController@submitStrategy');

// 투표
$router->get('/battle/vote', 'BattleController@vote');
$router->post('/battle/vote', 'BattleController@castVote');

// 전략 상세 & 댓글
$router->get('/battle/strategy/{id}', 'BattleController@viewStrategy');

// 리더보드 & 내 전적
$router->get('/battle/leaderboard', 'BattleController@leaderboard');
$router->get('/battle/my-stats', 'BattleController@myStats');

// API 엔드포인트
$router->get('/api/battle/current-round', 'BattleController@apiCurrentRound');
$router->get('/api/battle/round/{id}/votes', 'BattleController@apiRoundVotes');

// Admin - AI 전략 생성
$router->post('/api/battle/generate-ai-strategy/{roundId}', 'BattleController@generateAIStrategy');
$router->get('/battle/admin/generate-ai/{roundId}', 'BattleController@adminGenerateAI');

// ============================================
// 💬 회원지원
// ============================================
// 문의하기
$router->get('/support/inquiry', 'SupportController@inquiry');
$router->get('/support/inquiry/form', 'SupportController@inquiryForm');
$router->post('/support/inquiry/submit', 'SupportController@submitInquiry');
$router->get('/support/inquiry/{id}', 'SupportController@inquiryDetail');

// FAQ
$router->get('/support/faq', 'SupportController@faq');
$router->get('/api/support/faq/search', 'SupportController@searchFAQ');

// 공지사항
$router->get('/support/notices', 'SupportController@notices');
$router->get('/support/notices/{id}', 'SupportController@noticeDetail');

// 채용
$router->get('/support/jobs', 'SupportController@jobs');
$router->get('/support/jobs/{id}', 'SupportController@jobDetail');
$router->get('/support/jobs/{id}/apply', 'SupportController@jobApply');
$router->post('/support/jobs/{id}/apply', 'SupportController@submitJobApplication');
$router->get('/support/my-applications', 'SupportController@myApplications');

// ============================================
// 📚 자료실
// ============================================
$router->get('/resources', 'ResourceController@index');
$router->get('/resources/{category}', 'ResourceController@list');
$router->get('/resources/download/{id}', 'ResourceController@download');

// ============================================
// 🤖 AI API 엔드포인트
// ============================================
$router->post('/api/ai/chat', 'AIController@chat');
$router->post('/api/ai/chatbot', 'AIController@chat'); // 챗봇 전용 엔드포인트 (chat과 동일)
$router->post('/api/ai/policy-analysis', 'AIController@analyzePolicyApplication');
$router->post('/api/ai/business-matching', 'AIController@matchBusinessProposal');
$router->post('/api/ai/signup-assistant', 'AIController@signupAssistant');
$router->get('/api/ai/prompts', 'AIController@getPrompts');
$router->get('/api/ai/usage-history', 'AIController@getUsageHistory');

// ============================================
// 💳 결제
// ============================================
$router->get('/payment/request', 'PaymentController@requestForm');
$router->post('/payment/request', 'PaymentController@request');
$router->post('/payment/callback', 'PaymentController@callback');
$router->get('/payment/success', 'PaymentController@success');
$router->get('/payment/fail', 'PaymentController@fail');

// ============================================
// 🔧 관리자
// ============================================
$router->get('/admin', 'AdminController@dashboard');
$router->get('/admin/login', 'AdminController@loginForm');
$router->post('/admin/login', 'AdminController@login');
$router->get('/admin/logout', 'AdminController@logout');

// 회원 관리
$router->get('/admin/members', 'AdminController@members');
$router->get('/admin/members/{id}', 'AdminController@memberDetail');
$router->post('/admin/members/{id}/update', 'AdminController@updateMember');
$router->post('/admin/members/{id}/status', 'AdminController@updateUserStatus');

// 활동 로그
$router->get('/admin/activity-logs', 'AdminController@activityLogs');

// 프로젝트 통합 관리
$router->get('/admin/projects', 'AdminController@projects');

// 정책사업 관리
$router->get('/admin/policy-projects', 'AdminController@policyProjects');
$router->get('/admin/policy-projects/{id}', 'AdminController@policyProjectDetail');
$router->post('/admin/policy-applications/{id}/status', 'AdminController@updateApplicationStatus');

// 비즈니스 프로젝트 관리
$router->get('/admin/business-projects', 'AdminController@businessProjects');
$router->get('/admin/business-projects/{id}', 'AdminController@businessProjectDetail');
$router->post('/admin/business-proposals/{id}/status', 'AdminController@updateProposalStatus');

// CEO 클럽 관리
$router->get('/admin/ceo-club', 'AdminController@ceoClubDashboard');
$router->get('/admin/ceo-club/applications', 'AdminController@ceoClubApplications');
$router->get('/admin/ceo-club/members', 'AdminController@ceoClubMembers');
$router->get('/admin/ceo-club/documents', 'AdminController@ceoClubDocuments');
$router->get('/admin/ceo-club/briefings', 'AdminController@ceoClubBriefings');
$router->get('/admin/ceo-club/statistics', 'AdminController@ceoClubStatistics');
$router->post('/api/admin/ceo-club/applications/{id}/review', 'AdminController@reviewCeoApplication');

// 결제/정산
$router->get('/admin/payments', 'AdminController@payments');
$router->get('/admin/settlements', 'AdminController@settlements');

// AI 관리
$router->get('/admin/ai/logs', 'AdminController@aiLogs');
$router->get('/admin/ai/cost', 'AdminController@aiCost');
$router->get('/admin/ai/prompts', 'AdminController@aiPrompts');

// 자동 정책사업 수집 시스템
$router->get('/admin/policy-sources', 'AdminController@policySources');
$router->get('/admin/policy-sources/create', 'AdminController@policySourceCreateForm');
$router->post('/admin/policy-sources/create', 'AdminController@policySourceCreate');
$router->get('/admin/policy-sources/{id}', 'AdminController@policySourceDetail');
$router->get('/admin/policy-sources/{id}/edit', 'AdminController@policySourceEditForm');
$router->post('/admin/policy-sources/{id}/update', 'AdminController@policySourceUpdate');
$router->post('/admin/policy-sources/{id}/toggle', 'AdminController@policySourceToggle');
$router->post('/admin/policy-sources/{id}/collect', 'AdminController@policySourceCollect');
$router->post('/admin/policy-sources/{id}/delete', 'AdminController@policySourceDelete');

// 전체 소스 대상 작업
$router->post('/admin/policy-sources/find-all-list-urls', 'AdminController@findAllListUrls');
$router->post('/admin/policy-sources/collect-samples', 'AdminController@collectSamples');

$router->get('/admin/policy-collection', 'AdminController@policyCollection');
$router->get('/admin/policy-collection/{id}', 'AdminController@policyCollectionDetail');
$router->post('/admin/policy-collection/{id}/analyze', 'AdminController@policyCollectionAnalyze');
$router->post('/admin/policy-collection/{id}/status', 'AdminController@policyCollectionStatus');
$router->post('/admin/policy-collection/{id}/delete', 'AdminController@policyCollectionDelete');
$router->post('/admin/api/policy-collection/{id}/summarize', 'AdminController@policyCollectionSummarize');

$router->get('/admin/policy-analysis', 'AdminController@policyAnalysis');
$router->get('/admin/policy-analysis/{id}', 'AdminController@policyAnalysisDetail');

$router->get('/admin/pinmatching', 'AdminController@pinmatching');
$router->get('/admin/pinmatching/{id}', 'AdminController@pinmatchingDetail');
$router->post('/admin/pinmatching/{id}/toggle', 'AdminController@pinmatchingToggle');

$router->get('/admin/collection-logs', 'AdminController@collectionLogs');

$router->get('/admin/system-settings', 'AdminController@systemSettings');
$router->post('/admin/system-settings/save', 'AdminController@saveSystemSettings');
$router->post('/admin/system-settings/run-collection', 'AdminController@runManualCollection');
$router->post('/admin/system-settings/test-api-key', 'AdminController@testApiKey');

// ============================================
// 📊 About
// ============================================
$router->get('/about', 'AboutController@index');
$router->get('/about/organization', 'AboutController@organization');
$router->get('/about/business', 'AboutController@business');

// ============================================
// 라우팅 실행
// ============================================
$router->dispatch();
