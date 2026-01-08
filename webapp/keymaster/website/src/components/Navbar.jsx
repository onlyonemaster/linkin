import { Link, useLocation, useNavigate } from "react-router-dom";
import { useAuth } from "../contexts/AuthContext";
import { useEffect, useState } from "react";
import axios from "axios";

function Navbar() {
  const { isAuthenticated, logout } = useAuth();
  const location = useLocation();
  const navigate = useNavigate();
  const [isAdmin, setIsAdmin] = useState(false);

  useEffect(() => {
    checkAdminStatus();
  }, [isAuthenticated]);

  const checkAdminStatus = async () => {
    if (!isAuthenticated) {
      setIsAdmin(false);
      return;
    }
    
    try {
      const token = localStorage.getItem("token");
      const response = await axios.get("/api/v1/users/me", {
        headers: { Authorization: "Bearer " + token }
      });
      setIsAdmin(response.data.is_admin || false);
    } catch (error) {
      console.error("Admin check error:", error);
      setIsAdmin(false);
    }
  };

  const isActive = (path) => {
    return location.pathname === path ? "bg-indigo-700" : "";
  };

  const handleLogout = () => {
    logout();
    navigate("/");
  };

  return (
    <nav className="bg-indigo-600 text-white">
      <div className="max-w-7xl mx-auto px-4">
        <div className="flex justify-between items-center h-16">
          <Link to="/" className="text-xl font-bold">
            KeyMaster
          </Link>

          <div className="flex space-x-4">
            {isAuthenticated ? (
              <>
                {isAdmin && (
                  <>
                    <Link
                      to="/admin"
                      className={"px-3 py-2 rounded-md text-sm font-medium hover:bg-indigo-700 " + isActive("/admin")}
                    >
                      관리자
                    </Link>
                    <Link
                      to="/admin/users"
                      className={"px-3 py-2 rounded-md text-sm font-medium hover:bg-indigo-700 " + isActive("/admin/users")}
                    >
                      사용자관리
                    </Link>
                    <Link
                      to="/admin/payments"
                      className={"px-3 py-2 rounded-md text-sm font-medium hover:bg-indigo-700 " + isActive("/admin/payments")}
                    >
                      결제관리
                    </Link>
                  </>
                )}
                <Link
                  to="/dashboard"
                  className={"px-3 py-2 rounded-md text-sm font-medium hover:bg-indigo-700 " + isActive("/dashboard")}
                >
                  대시보드
                </Link>
                <Link
                  to="/pricing"
                  className={"px-3 py-2 rounded-md text-sm font-medium hover:bg-indigo-700 " + isActive("/pricing")}
                >
                  요금제
                </Link>
                <Link
                  to="/stats"
                  className={"px-3 py-2 rounded-md text-sm font-medium hover:bg-indigo-700 " + isActive("/stats")}
                >
                  통계
                </Link>
                <Link
                  to="/settings"
                  className={"px-3 py-2 rounded-md text-sm font-medium hover:bg-indigo-700 " + isActive("/settings")}
                >
                  설정
                </Link>
                <button
                  onClick={handleLogout}
                  className="px-3 py-2 rounded-md text-sm font-medium hover:bg-indigo-700"
                >
                  로그아웃
                </button>
              </>
            ) : (
              <>
                <Link
                  to="/"
                  className={"px-3 py-2 rounded-md text-sm font-medium hover:bg-indigo-700 " + isActive("/")}
                >
                  홈
                </Link>
                <Link
                  to="/pricing"
                  className={"px-3 py-2 rounded-md text-sm font-medium hover:bg-indigo-700 " + isActive("/pricing")}
                >
                  요금제
                </Link>
                <Link
                  to="/login"
                  className={"px-3 py-2 rounded-md text-sm font-medium hover:bg-indigo-700 " + isActive("/login")}
                >
                  로그인
                </Link>
                <Link
                  to="/register"
                  className={"px-3 py-2 rounded-md text-sm font-medium hover:bg-indigo-700 bg-indigo-700 " + isActive("/register")}
                >
                  회원가입
                </Link>
              </>
            )}
          </div>
        </div>
      </div>
    </nav>
  );
}

export default Navbar;
