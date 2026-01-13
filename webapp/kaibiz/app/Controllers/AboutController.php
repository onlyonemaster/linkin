<?php
namespace App\Controllers;

/**
 * K-AIBA Platform - About Controller
 * 협회소개 컨트롤러
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-02
 * @version 2.0
 */
class AboutController extends BaseController {
    /**
     * 협회소개 메인
     */
    public function index(): void {
        $this->view('About.index', [
            'pageTitle' => '협회소개',
            'pageDescription' => '한국AI비즈협회 소개',
        ]);
    }
    
    /**
     * 조직도
     */
    public function organization(): void {
        $this->view('About.organization', [
            'pageTitle' => '조직도',
            'pageDescription' => '한국AI비즈협회 조직 구성',
        ]);
    }
    
    /**
     * 사업안내
     */
    public function business(): void {
        $this->view('About.business', [
            'pageTitle' => '사업안내',
            'pageDescription' => '한국AI비즈협회 주요 사업',
        ]);
    }
}
