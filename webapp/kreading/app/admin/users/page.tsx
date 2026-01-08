'use client';

import React, { useState, useEffect } from 'react';
import Card from '@/app/components/ui/Card';
import Button from '@/app/components/ui/Button';
import Badge from '@/app/components/ui/Badge';

interface User {
  id: number;
  email: string;
  name: string;
  role: 'super_admin' | 'admin' | 'editor' | 'reviewer' | 'viewer';
  is_active: boolean;
  last_login: string;
  created_at: string;
}

interface Stats {
  total: number;
  super_admin_count: number;
  admin_count: number;
  editor_count: number;
  active_count: number;
}

export default function AdminUsersPage() {
  const [users, setUsers] = useState<User[]>([]);
  const [stats, setStats] = useState<Stats>({
    total: 0,
    super_admin_count: 0,
    admin_count: 0,
    editor_count: 0,
    active_count: 0,
  });
  const [isLoading, setIsLoading] = useState(true);
  const [searchTerm, setSearchTerm] = useState('');
  const [roleFilter, setRoleFilter] = useState('');
  const [statusFilter, setStatusFilter] = useState('');

  // 사용자 목록 조회
  const fetchUsers = async () => {
    setIsLoading(true);
    try {
      const params = new URLSearchParams();
      if (roleFilter) params.append('role', roleFilter);
      if (statusFilter) params.append('status', statusFilter);
      if (searchTerm) params.append('search', searchTerm);

      const response = await fetch(`/api/admin/users?${params}`);
      const data = await response.json();

      if (data.success) {
        setUsers(data.data);
        setStats(data.stats);
      }
    } catch (error) {
      console.error('Failed to fetch users:', error);
    } finally {
      setIsLoading(false);
    }
  };

  // 초기 로드
  useEffect(() => {
    fetchUsers();
  }, []);

  // 검색 실행
  const handleSearch = () => {
    fetchUsers();
  };

  // 사용자 활성화/비활성화
  const handleToggleActive = async (userId: number, currentStatus: boolean) => {
    if (!confirm(`사용자를 ${currentStatus ? '비활성화' : '활성화'}하시겠습니까?`)) {
      return;
    }

    try {
      const response = await fetch(`/api/admin/users/${userId}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ is_active: !currentStatus }),
      });

      const data = await response.json();

      if (data.success) {
        alert('상태가 변경되었습니다.');
        fetchUsers();
      } else {
        alert(data.error || '상태 변경 중 오류가 발생했습니다.');
      }
    } catch (error) {
      console.error('Failed to toggle user status:', error);
      alert('상태 변경 중 오류가 발생했습니다.');
    }
  };

  // 사용자 삭제
  const handleDelete = async (userId: number) => {
    if (!confirm('정말로 이 사용자를 삭제하시겠습니까?')) {
      return;
    }

    try {
      const response = await fetch(`/api/admin/users/${userId}`, {
        method: 'DELETE',
      });

      const data = await response.json();

      if (data.success) {
        alert('사용자가 삭제되었습니다.');
        fetchUsers();
      } else {
        alert(data.error || '사용자 삭제 중 오류가 발생했습니다.');
      }
    } catch (error) {
      console.error('Failed to delete user:', error);
      alert('사용자 삭제 중 오류가 발생했습니다.');
    }
  };

  const roleLabels = {
    super_admin: '최고 관리자',
    admin: '관리자',
    editor: '편집자',
    reviewer: '검토자',
    viewer: '열람자',
  };

  const roleColors: Record<string, any> = {
    super_admin: 'danger',
    admin: 'primary',
    editor: 'success',
    reviewer: 'warning',
    viewer: 'default',
  };

  if (isLoading) {
    return (
      <div className="flex items-center justify-center h-96">
        <div className="text-center">
          <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-primary-600 mx-auto"></div>
          <p className="mt-4 text-gray-600">로딩 중...</p>
        </div>
      </div>
    );
  }

  return (
    <div className="space-y-6">
      {/* 페이지 헤더 */}
      <div className="flex items-center justify-between">
        <div>
          <h1 className="text-2xl font-bold text-gray-900 mb-2">사용자 관리</h1>
          <p className="text-gray-600">관리자 및 사용자 계정을 관리합니다</p>
        </div>
        <Button variant="primary" size="md">
          ➕ 새 사용자 추가
        </Button>
      </div>

      {/* 통계 카드 */}
      <div className="grid grid-cols-1 md:grid-cols-5 gap-6">
        <Card padding="lg" shadow="md">
          <p className="text-sm text-gray-600 mb-1">전체 사용자</p>
          <h3 className="text-2xl font-bold text-gray-900">{stats.total}</h3>
        </Card>
        <Card padding="lg" shadow="md">
          <p className="text-sm text-gray-600 mb-1">최고 관리자</p>
          <h3 className="text-2xl font-bold text-red-600">{stats.super_admin_count}</h3>
        </Card>
        <Card padding="lg" shadow="md">
          <p className="text-sm text-gray-600 mb-1">관리자</p>
          <h3 className="text-2xl font-bold text-primary-600">{stats.admin_count}</h3>
        </Card>
        <Card padding="lg" shadow="md">
          <p className="text-sm text-gray-600 mb-1">편집자</p>
          <h3 className="text-2xl font-bold text-green-600">{stats.editor_count}</h3>
        </Card>
        <Card padding="lg" shadow="md">
          <p className="text-sm text-gray-600 mb-1">활성 사용자</p>
          <h3 className="text-2xl font-bold text-gray-900">{stats.active_count}</h3>
        </Card>
      </div>

      {/* 필터 및 검색 */}
      <Card padding="md" shadow="sm">
        <div className="flex gap-4 items-center">
          <input
            type="text"
            placeholder="사용자 검색..."
            value={searchTerm}
            onChange={(e) => setSearchTerm(e.target.value)}
            onKeyPress={(e) => e.key === 'Enter' && handleSearch()}
            className="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
          />
          <select 
            value={roleFilter}
            onChange={(e) => setRoleFilter(e.target.value)}
            className="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
          >
            <option value="">전체 역할</option>
            <option value="super_admin">최고 관리자</option>
            <option value="admin">관리자</option>
            <option value="editor">편집자</option>
            <option value="reviewer">검토자</option>
            <option value="viewer">열람자</option>
          </select>
          <select 
            value={statusFilter}
            onChange={(e) => setStatusFilter(e.target.value)}
            className="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
          >
            <option value="">전체 상태</option>
            <option value="active">활성</option>
            <option value="inactive">비활성</option>
          </select>
          <Button variant="outline" size="md" onClick={handleSearch}>검색</Button>
        </div>
      </Card>

      {/* 사용자 목록 */}
      <Card padding="none" shadow="md">
        <div className="overflow-x-auto">
          <table className="w-full">
            <thead className="bg-gray-50 border-b border-gray-200">
              <tr>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  사용자
                </th>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  이메일
                </th>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  역할
                </th>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  상태
                </th>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  최근 로그인
                </th>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  가입일
                </th>
                <th className="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                  작업
                </th>
              </tr>
            </thead>
            <tbody className="bg-white divide-y divide-gray-200">
              {users.length === 0 ? (
                <tr>
                  <td colSpan={7} className="px-6 py-4 text-center text-gray-500">
                    사용자가 없습니다.
                  </td>
                </tr>
              ) : (
                users.map((user) => (
                  <tr key={user.id} className="hover:bg-gray-50">
                    <td className="px-6 py-4">
                      <div className="flex items-center gap-3">
                        <div className="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center text-primary-700 font-bold">
                          {user.name.charAt(0)}
                        </div>
                        <div>
                          <p className="text-sm font-medium text-gray-900">{user.name}</p>
                          <p className="text-xs text-gray-500">ID: {user.id}</p>
                        </div>
                      </div>
                    </td>
                    <td className="px-6 py-4">
                      <span className="text-sm text-gray-900">{user.email}</span>
                    </td>
                    <td className="px-6 py-4">
                      <Badge variant={roleColors[user.role]} size="sm">
                        {roleLabels[user.role]}
                      </Badge>
                    </td>
                    <td className="px-6 py-4">
                      {user.is_active ? (
                        <Badge variant="success" size="sm">활성</Badge>
                      ) : (
                        <Badge variant="default" size="sm">비활성</Badge>
                      )}
                    </td>
                    <td className="px-6 py-4">
                      <span className="text-sm text-gray-500">
                        {user.last_login ? new Date(user.last_login).toLocaleString('ko-KR') : '-'}
                      </span>
                    </td>
                    <td className="px-6 py-4">
                      <span className="text-sm text-gray-500">
                        {new Date(user.created_at).toLocaleDateString('ko-KR')}
                      </span>
                    </td>
                    <td className="px-6 py-4 text-right text-sm font-medium">
                      <button className="text-primary-600 hover:text-primary-900 mr-3">
                        수정
                      </button>
                      {user.role !== 'super_admin' && (
                        <>
                          <button 
                            onClick={() => handleToggleActive(user.id, user.is_active)}
                            className={`${user.is_active ? 'text-yellow-600 hover:text-yellow-900' : 'text-green-600 hover:text-green-900'} mr-3`}
                          >
                            {user.is_active ? '비활성화' : '활성화'}
                          </button>
                          <button 
                            onClick={() => handleDelete(user.id)}
                            className="text-red-600 hover:text-red-900"
                          >
                            삭제
                          </button>
                        </>
                      )}
                    </td>
                  </tr>
                ))
              )}
            </tbody>
          </table>
        </div>
      </Card>

      {/* 권한 설명 */}
      <Card padding="lg" shadow="md">
        <h3 className="text-lg font-bold mb-4">역할별 권한</h3>
        <div className="grid md:grid-cols-5 gap-6">
          <div>
            <Badge variant="danger" className="mb-2">최고 관리자</Badge>
            <ul className="text-sm text-gray-600 space-y-1">
              <li>• 모든 권한</li>
              <li>• 시스템 설정</li>
              <li>• 사용자 관리</li>
            </ul>
          </div>
          <div>
            <Badge variant="primary" className="mb-2">관리자</Badge>
            <ul className="text-sm text-gray-600 space-y-1">
              <li>• 콘텐츠 관리</li>
              <li>• 사용자 관리</li>
              <li>• 통계 조회</li>
            </ul>
          </div>
          <div>
            <Badge variant="success" className="mb-2">편집자</Badge>
            <ul className="text-sm text-gray-600 space-y-1">
              <li>• 콘텐츠 작성</li>
              <li>• 콘텐츠 수정</li>
              <li>• 파일 업로드</li>
            </ul>
          </div>
          <div>
            <Badge variant="warning" className="mb-2">검토자</Badge>
            <ul className="text-sm text-gray-600 space-y-1">
              <li>• 콘텐츠 검토</li>
              <li>• 콘텐츠 승인</li>
              <li>• 댓글 작성</li>
            </ul>
          </div>
          <div>
            <Badge variant="default" className="mb-2">열람자</Badge>
            <ul className="text-sm text-gray-600 space-y-1">
              <li>• 콘텐츠 읽기</li>
              <li>• 통계 조회</li>
            </ul>
          </div>
        </div>
      </Card>
    </div>
  );
}
