'use client';

import React, { useState, useEffect } from 'react';
import Card from '@/app/components/ui/Card';
import Button from '@/app/components/ui/Button';
import Badge from '@/app/components/ui/Badge';

interface Notice {
  id: number;
  title: string;
  content: string;
  author_name: string;
  created_at: string;
  views: number;
  is_pinned: boolean;
  allow_comments: boolean;
  attachment_count: number;
}

interface NoticeFormData {
  title: string;
  content: string;
  is_pinned: boolean;
  allow_comments: boolean;
}

export default function AdminNoticesPage() {
  const [notices, setNotices] = useState<Notice[]>([]);
  const [loading, setLoading] = useState(true);
  const [showModal, setShowModal] = useState(false);
  const [editingNotice, setEditingNotice] = useState<Notice | null>(null);
  const [formData, setFormData] = useState<NoticeFormData>({
    title: '',
    content: '',
    is_pinned: false,
    allow_comments: true,
  });
  const [stats, setStats] = useState({
    total: 0,
    pinned: 0,
    thisMonth: 0,
    totalViews: 0,
  });

  // 공지사항 목록 로드
  const loadNotices = async () => {
    try {
      setLoading(true);
      const response = await fetch('/api/admin/notices');
      const result = await response.json();
      
      if (result.success) {
        setNotices(result.data);
        
        // 통계 계산
        const total = result.data.length;
        const pinned = result.data.filter((n: Notice) => n.is_pinned).length;
        const thisMonth = result.data.filter((n: Notice) => {
          const date = new Date(n.created_at);
          const now = new Date();
          return date.getMonth() === now.getMonth() && date.getFullYear() === now.getFullYear();
        }).length;
        const totalViews = result.data.reduce((sum: number, n: Notice) => sum + n.views, 0);
        
        setStats({ total, pinned, thisMonth, totalViews });
      }
    } catch (error) {
      console.error('Failed to load notices:', error);
      alert('공지사항 목록을 불러오는데 실패했습니다.');
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    loadNotices();
  }, []);

  // 새 공지사항 작성 모달 열기
  const handleCreate = () => {
    setEditingNotice(null);
    setFormData({
      title: '',
      content: '',
      is_pinned: false,
      allow_comments: true,
    });
    setShowModal(true);
  };

  // 수정 모달 열기
  const handleEdit = (notice: Notice) => {
    setEditingNotice(notice);
    setFormData({
      title: notice.title,
      content: notice.content,
      is_pinned: notice.is_pinned,
      allow_comments: notice.allow_comments,
    });
    setShowModal(true);
  };

  // 저장 (생성 또는 수정)
  const handleSave = async () => {
    if (!formData.title || !formData.content) {
      alert('제목과 내용을 입력해주세요.');
      return;
    }

    try {
      const url = editingNotice 
        ? `/api/admin/notices/${editingNotice.id}`
        : '/api/admin/notices';
      
      const method = editingNotice ? 'PUT' : 'POST';
      
      const response = await fetch(url, {
        method,
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify(formData),
      });

      const result = await response.json();

      if (result.success) {
        alert(result.message);
        setShowModal(false);
        loadNotices();
      } else {
        alert(result.error || '저장에 실패했습니다.');
      }
    } catch (error) {
      console.error('Save error:', error);
      alert('저장 중 오류가 발생했습니다.');
    }
  };

  // 삭제
  const handleDelete = async (id: number) => {
    if (!confirm('정말 삭제하시겠습니까?')) {
      return;
    }

    try {
      const response = await fetch(`/api/admin/notices/${id}`, {
        method: 'DELETE',
      });

      const result = await response.json();

      if (result.success) {
        alert(result.message);
        loadNotices();
      } else {
        alert(result.error || '삭제에 실패했습니다.');
      }
    } catch (error) {
      console.error('Delete error:', error);
      alert('삭제 중 오류가 발생했습니다.');
    }
  };

  return (
    <div className="space-y-6">
      {/* 페이지 헤더 */}
      <div className="flex items-center justify-between">
        <div>
          <h1 className="text-2xl font-bold text-gray-900 mb-2">공지사항 관리</h1>
          <p className="text-gray-600">공지사항을 작성하고 관리합니다</p>
        </div>
        <Button variant="primary" size="md" onClick={handleCreate}>
          ➕ 새 공지사항 작성
        </Button>
      </div>

      {/* 통계 카드 */}
      <div className="grid grid-cols-1 md:grid-cols-4 gap-6">
        <Card padding="lg" shadow="md">
          <p className="text-sm text-gray-600 mb-1">전체 공지</p>
          <h3 className="text-2xl font-bold text-gray-900">{stats.total}</h3>
        </Card>
        <Card padding="lg" shadow="md">
          <p className="text-sm text-gray-600 mb-1">고정 공지</p>
          <h3 className="text-2xl font-bold text-primary-600">{stats.pinned}</h3>
        </Card>
        <Card padding="lg" shadow="md">
          <p className="text-sm text-gray-600 mb-1">이번 달 작성</p>
          <h3 className="text-2xl font-bold text-gray-900">{stats.thisMonth}</h3>
        </Card>
        <Card padding="lg" shadow="md">
          <p className="text-sm text-gray-600 mb-1">총 조회수</p>
          <h3 className="text-2xl font-bold text-gray-900">
            {(stats.totalViews / 1000).toFixed(1)}K
          </h3>
        </Card>
      </div>

      {/* 공지사항 목록 */}
      <Card padding="none" shadow="md">
        {loading ? (
          <div className="p-8 text-center text-gray-500">로딩 중...</div>
        ) : notices.length === 0 ? (
          <div className="p-8 text-center text-gray-500">공지사항이 없습니다.</div>
        ) : (
          <div className="overflow-x-auto">
            <table className="w-full">
              <thead className="bg-gray-50 border-b border-gray-200">
                <tr>
                  <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    제목
                  </th>
                  <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    작성자
                  </th>
                  <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    작성일
                  </th>
                  <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    조회수
                  </th>
                  <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    상태
                  </th>
                  <th className="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                    작업
                  </th>
                </tr>
              </thead>
              <tbody className="bg-white divide-y divide-gray-200">
                {notices.map((notice) => (
                  <tr key={notice.id} className="hover:bg-gray-50">
                    <td className="px-6 py-4">
                      <div className="flex items-center gap-2">
                        {notice.is_pinned && (
                          <span className="text-red-500" title="고정됨">📌</span>
                        )}
                        {notice.attachment_count > 0 && (
                          <span className="text-gray-400" title="첨부파일">📎</span>
                        )}
                        <span className="text-sm font-medium text-gray-900">{notice.title}</span>
                      </div>
                    </td>
                    <td className="px-6 py-4">
                      <div className="text-sm text-gray-900">{notice.author_name || '관리자'}</div>
                    </td>
                    <td className="px-6 py-4">
                      <div className="text-sm text-gray-500">
                        {new Date(notice.created_at).toLocaleDateString('ko-KR')}
                      </div>
                    </td>
                    <td className="px-6 py-4">
                      <div className="text-sm text-gray-900">{notice.views.toLocaleString()}</div>
                    </td>
                    <td className="px-6 py-4">
                      {notice.is_pinned ? (
                        <Badge variant="danger" size="sm">고정</Badge>
                      ) : (
                        <Badge variant="success" size="sm">일반</Badge>
                      )}
                    </td>
                    <td className="px-6 py-4 text-right text-sm font-medium">
                      <button
                        onClick={() => handleEdit(notice)}
                        className="text-primary-600 hover:text-primary-900 mr-3"
                      >
                        수정
                      </button>
                      <button
                        onClick={() => handleDelete(notice.id)}
                        className="text-red-600 hover:text-red-900"
                      >
                        삭제
                      </button>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        )}
      </Card>

      {/* 생성/수정 모달 */}
      {showModal && (
        <div className="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
          <div className="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <div className="p-6 border-b border-gray-200">
              <h2 className="text-xl font-bold text-gray-900">
                {editingNotice ? '공지사항 수정' : '새 공지사항 작성'}
              </h2>
            </div>
            
            <div className="p-6 space-y-4">
              {/* 제목 */}
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-2">
                  제목 <span className="text-red-500">*</span>
                </label>
                <input
                  type="text"
                  value={formData.title}
                  onChange={(e) => setFormData({ ...formData, title: e.target.value })}
                  className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
                  placeholder="공지사항 제목을 입력하세요"
                />
              </div>

              {/* 내용 */}
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-2">
                  내용 <span className="text-red-500">*</span>
                </label>
                <textarea
                  value={formData.content}
                  onChange={(e) => setFormData({ ...formData, content: e.target.value })}
                  rows={10}
                  className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
                  placeholder="공지사항 내용을 입력하세요"
                />
              </div>

              {/* 옵션 */}
              <div className="space-y-3">
                <label className="flex items-center">
                  <input
                    type="checkbox"
                    checked={formData.is_pinned}
                    onChange={(e) => setFormData({ ...formData, is_pinned: e.target.checked })}
                    className="rounded border-gray-300 text-primary-600 focus:ring-primary-500"
                  />
                  <span className="ml-2 text-sm text-gray-700">상단 고정</span>
                </label>
                
                <label className="flex items-center">
                  <input
                    type="checkbox"
                    checked={formData.allow_comments}
                    onChange={(e) => setFormData({ ...formData, allow_comments: e.target.checked })}
                    className="rounded border-gray-300 text-primary-600 focus:ring-primary-500"
                  />
                  <span className="ml-2 text-sm text-gray-700">댓글 허용</span>
                </label>
              </div>
            </div>

            <div className="p-6 border-t border-gray-200 flex justify-end gap-3">
              <Button
                variant="outline"
                size="md"
                onClick={() => setShowModal(false)}
              >
                취소
              </Button>
              <Button
                variant="primary"
                size="md"
                onClick={handleSave}
              >
                {editingNotice ? '수정' : '작성'}
              </Button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
