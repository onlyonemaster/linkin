/**
 * API 클라이언트
 * 서버 API와 통신
 */

class APIClient {
  constructor() {
    this.serverUrl = '';
    this.token = null;
    this.refreshToken = null;
    
    this.init();
  }

  async init() {
    // 서버 URL 가져오기
    this.serverUrl = await window.electronAPI.getServerUrl();
    
    // 저장된 토큰 로드
    this.token = await window.electronAPI.getSetting('auth_token', null);
    this.refreshToken = await window.electronAPI.getSetting('refresh_token', null);
    
    console.log('API Client initialized:', this.serverUrl);
  }

  /**
   * HTTP 요청
   */
  async request(method, endpoint, data = null, useAuth = true) {
    const url = `${this.serverUrl}${endpoint}`;
    
    const options = {
      method: method,
      headers: {
        'Content-Type': 'application/json'
      }
    };

    // 인증 토큰 추가
    if (useAuth && this.token) {
      options.headers['Authorization'] = `Bearer ${this.token}`;
    }

    // 요청 본문 추가
    if (data) {
      options.body = JSON.stringify(data);
    }

    try {
      const response = await fetch(url, options);
      const responseData = await response.json();

      if (!response.ok) {
        throw new Error(responseData.error || 'Request failed');
      }

      return responseData;
    } catch (error) {
      console.error('API request error:', error);
      throw error;
    }
  }

  /**
   * 로그인
   */
  async login(email, password) {
    const response = await this.request('POST', '/api/auth/login.php', {
      email,
      password
    }, false);

    if (response.success) {
      this.token = response.data.token;
      this.refreshToken = response.data.refreshToken;

      // 토큰 저장
      await window.electronAPI.saveSetting('auth_token', this.token);
      await window.electronAPI.saveSetting('refresh_token', this.refreshToken);
      await window.electronAPI.saveSetting('user_id', response.data.userId);
      await window.electronAPI.saveSetting('user_email', email);

      return response.data;
    }

    throw new Error('로그인 실패');
  }

  /**
   * 로그아웃
   */
  async logout() {
    this.token = null;
    this.refreshToken = null;

    // 토큰 삭제
    await window.electronAPI.saveSetting('auth_token', null);
    await window.electronAPI.saveSetting('refresh_token', null);
    await window.electronAPI.saveSetting('user_id', null);
    await window.electronAPI.saveSetting('user_email', null);
  }

  /**
   * 인증 여부 확인
   */
  isAuthenticated() {
    return !!this.token;
  }

  /**
   * 프로필 조회
   */
  async getProfile() {
    return await this.request('GET', '/api/user/profile.php');
  }

  /**
   * 프로필 수정
   */
  async updateProfile(data) {
    return await this.request('PUT', '/api/user/profile.php', data);
  }

  /**
   * AI 채팅
   */
  async chat(prompt, context = {}) {
    return await this.request('POST', '/api/ai/chat.php', {
      prompt,
      context
    });
  }

  /**
   * FIT 매칭
   */
  async fitMatching(query, matchType = 'general', context = {}) {
    return await this.request('POST', '/api/matching/fit.php', {
      query,
      match_type: matchType,
      context
    });
  }

  /**
   * FIT 매칭 이력
   */
  async getFitHistory(limit = 10, offset = 0) {
    return await this.request('GET', `/api/matching/fit.php?limit=${limit}&offset=${offset}`);
  }

  /**
   * PIN 매칭
   */
  async pinMatching(query, matchType = 'exact', targetType = 'general', context = {}) {
    return await this.request('POST', '/api/matching/pin.php', {
      query,
      match_type: matchType,
      target_type: targetType,
      context
    });
  }

  /**
   * PIN 매칭 이력
   */
  async getPinHistory(limit = 10, offset = 0) {
    return await this.request('GET', `/api/matching/pin.php?limit=${limit}&offset=${offset}`);
  }

  /**
   * 사용량 통계 조회
   */
  async getUsageStats(period = 'week') {
    return await this.request('GET', `/api/analytics/usage.php?period=${period}`);
  }

  /**
   * 사용량 기록
   */
  async recordUsage(data) {
    return await this.request('POST', '/api/analytics/usage.php', data);
  }
}

// 전역 인스턴스 생성
window.apiClient = new APIClient();
