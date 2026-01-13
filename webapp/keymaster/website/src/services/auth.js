import api from '../lib/axios'

export const authService = {
  // 회원가입
  register: async (email, password, username) => {
    const response = await api.post('/auth/register', {
      email,
      password,
      username,
    })
    
    if (response.data.access_token) {
      localStorage.setItem('token', response.data.access_token)
      localStorage.setItem('user', JSON.stringify(response.data.user))
    }
    
    return response.data
  },

  // 로그인
  login: async (email, password) => {
    const response = await api.post('/auth/login', {
      email,
      password,
    })
    
    if (response.data.access_token) {
      localStorage.setItem('token', response.data.access_token)
      localStorage.setItem('user', JSON.stringify(response.data.user))
    }
    
    return response.data
  },

  // 로그아웃
  logout: () => {
    localStorage.removeItem('token')
    localStorage.removeItem('user')
  },

  // 현재 사용자 정보 가져오기
  getCurrentUser: () => {
    const userStr = localStorage.getItem('user')
    return userStr ? JSON.parse(userStr) : null
  },

  // 토큰 확인
  isAuthenticated: () => {
    return !!localStorage.getItem('token')
  },
}
