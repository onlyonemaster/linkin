import requests
import json
from pathlib import Path
from config import API_BASE_URL, API_TIMEOUT, TOKEN_FILE, CONFIG_FILE

class APIClient:
    def __init__(self):
        self.base_url = API_BASE_URL
        self.timeout = API_TIMEOUT
        self.token = self.load_token()
        
    def load_token(self):
        """저장된 토큰 불러오기"""
        if TOKEN_FILE.exists():
            return TOKEN_FILE.read_text().strip()
        return None
    
    def save_token(self, token):
        """토큰 저장"""
        TOKEN_FILE.write_text(token)
        self.token = token
    
    def clear_token(self):
        """토큰 삭제"""
        if TOKEN_FILE.exists():
            TOKEN_FILE.unlink()
        self.token = None
    
    def _get_headers(self):
        """요청 헤더 생성"""
        headers = {"Content-Type": "application/json"}
        if self.token:
            headers["Authorization"] = f"Bearer {self.token}"
        return headers
    
    def register(self, email, username, password):
        """회원가입"""
        try:
            response = requests.post(
                f"{self.base_url}/auth/register",
                json={"email": email, "username": username, "password": password},
                headers={"Content-Type": "application/json"},
                timeout=self.timeout,
                verify=False
            )
            response.raise_for_status()
            data = response.json()
            self.save_token(data["access_token"])
            return {"success": True, "user": data["user"]}
        except Exception as e:
            return {"success": False, "error": str(e)}
    
    def login(self, email, password):
        """로그인"""
        try:
            response = requests.post(
                f"{self.base_url}/auth/login",
                json={"email": email, "password": password},
                headers={"Content-Type": "application/json"},
                timeout=self.timeout,
                verify=False
            )
            response.raise_for_status()
            data = response.json()
            self.save_token(data["access_token"])
            return {"success": True, "user": data["user"]}
        except Exception as e:
            return {"success": False, "error": str(e)}
    
    def get_user_info(self):
        """사용자 정보 조회"""
        try:
            response = requests.get(
                f"{self.base_url}/users/me",
                headers=self._get_headers(),
                timeout=self.timeout,
                verify=False
            )
            response.raise_for_status()
            return {"success": True, "user": response.json()}
        except Exception as e:
            return {"success": False, "error": str(e)}
    
    def get_stats(self):
        """사용 통계 조회"""
        try:
            response = requests.get(
                f"{self.base_url}/users/stats",
                headers=self._get_headers(),
                timeout=self.timeout,
                verify=False
            )
            response.raise_for_status()
            return {"success": True, "stats": response.json()}
        except Exception as e:
            return {"success": False, "error": str(e)}
    
    def log_usage(self, action_type, tokens_used=1):
        """사용 로그 전송"""
        try:
            response = requests.post(
                f"{self.base_url}/users/log-usage",
                json={"action_type": action_type, "tokens_used": tokens_used},
                headers=self._get_headers(),
                timeout=self.timeout,
                verify=False
            )
            return response.status_code == 200
        except:
            return False
