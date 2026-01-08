'use client';

import React from 'react';
import { useRouter } from 'next/navigation';
import Card from '@/app/components/ui/Card';
import Button from '@/app/components/ui/Button';
import Badge from '@/app/components/ui/Badge';

interface Page {
  id: number;
  title: string;
  slug: string;
  status: 'draft' | 'review' | 'published' | 'hidden';
  author: string;
  updated_at: string;
  views: number;
}

export default function AdminPagesPage() {
  const router = useRouter();
  
  // 임시 데이터
  const pages: Page[] = [
    {
      id: 1,
      title: '기관 소개',
      slug: 'about',
      status: 'published',
      author: '김관리',
      updated_at: '2025-12-28',
      views: 1234,
    },
    {
      id: 2,
      title: '프로그램 안내',
      slug: 'programs',
      status: 'published',
      author: '이관리',
      updated_at: '2025-12-27',
      views: 856,
    },
    {
      id: 3,
      title: '신규 프로그램 소개',
      slug: 'new-program',
      status: 'draft',
      author: '박관리',
      updated_at: '2025-12-28',
      views: 0,
    },
  ];

  const statusMap = {
    draft: { label: '초안', variant: 'default' as const },
    review: { label: '검토중', variant: 'warning' as const },
    published: { label: '공개', variant: 'success' as const },
    hidden: { label: '숨김', variant: 'danger' as const },
  };

  return (
    <div className="space-y-6">
      {/* 페이지 헤더 */}
      <div className="flex items-center justify-between">
        <div>
          <h1 className="text-2xl font-bold text-gray-900 mb-2">페이지 관리</h1>
          <p className="text-gray-600">웹사이트 페이지를 관리합니다</p>
        </div>
        <Button 
          variant="primary" 
          size="md"
          onClick={() => router.push('/admin/pages/new')}
        >
          ➕ 새 페이지 만들기
        </Button>
      </div>

      {/* 필터 및 검색 */}
      <Card padding="md" shadow="sm">
        <div className="flex gap-4 items-center">
          <input
            type="text"
            placeholder="페이지 검색..."
            className="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
          />
          <select className="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
            <option value="">전체 상태</option>
            <option value="draft">초안</option>
            <option value="review">검토중</option>
            <option value="published">공개</option>
            <option value="hidden">숨김</option>
          </select>
          <Button variant="outline" size="md">검색</Button>
        </div>
      </Card>

      {/* 페이지 목록 */}
      <Card padding="none" shadow="md">
        <div className="overflow-x-auto">
          <table className="w-full">
            <thead className="bg-gray-50 border-b border-gray-200">
              <tr>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  제목
                </th>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  URL
                </th>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  상태
                </th>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  작성자
                </th>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  수정일
                </th>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  조회수
                </th>
                <th className="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                  작업
                </th>
              </tr>
            </thead>
            <tbody className="bg-white divide-y divide-gray-200">
              {pages.map((page) => (
                <tr key={page.id} className="hover:bg-gray-50">
                  <td className="px-6 py-4">
                    <div className="text-sm font-medium text-gray-900">{page.title}</div>
                  </td>
                  <td className="px-6 py-4">
                    <div className="text-sm text-gray-500">/{page.slug}</div>
                  </td>
                  <td className="px-6 py-4">
                    <Badge variant={statusMap[page.status].variant} size="sm">
                      {statusMap[page.status].label}
                    </Badge>
                  </td>
                  <td className="px-6 py-4">
                    <div className="text-sm text-gray-900">{page.author}</div>
                  </td>
                  <td className="px-6 py-4">
                    <div className="text-sm text-gray-500">{page.updated_at}</div>
                  </td>
                  <td className="px-6 py-4">
                    <div className="text-sm text-gray-900">{page.views.toLocaleString()}</div>
                  </td>
                  <td className="px-6 py-4 text-right text-sm font-medium">
                    <button className="text-primary-600 hover:text-primary-900 mr-3">
                      수정
                    </button>
                    <button className="text-red-600 hover:text-red-900">
                      삭제
                    </button>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </Card>
    </div>
  );
}
