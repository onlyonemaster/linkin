'use client';

import React, { useState } from 'react';
import { useRouter } from 'next/navigation';
import Card from '@/app/components/ui/Card';
import Button from '@/app/components/ui/Button';
import Badge from '@/app/components/ui/Badge';

export default function PageEditorPage() {
  const router = useRouter();
  const [isLoading, setIsLoading] = useState(false);
  const [formData, setFormData] = useState({
    title: '',
    slug: '',
    content: '',
    status: 'draft',
    meta_title: '',
    meta_description: '',
  });

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setIsLoading(true);

    try {
      const response = await fetch('/api/admin/pages', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(formData),
      });

      const data = await response.json();

      if (data.success) {
        alert('페이지가 생성되었습니다!');
        router.push('/admin/pages');
      } else {
        alert(data.error || '페이지 생성 중 오류가 발생했습니다.');
      }
    } catch (error) {
      alert('페이지 생성 중 오류가 발생했습니다.');
    } finally {
      setIsLoading(false);
    }
  };

  const handleChange = (e: React.ChangeEvent<HTMLInputElement | HTMLTextAreaElement | HTMLSelectElement>) => {
    const { name, value } = e.target;
    setFormData(prev => ({ ...prev, [name]: value }));

    // 제목 변경 시 자동으로 slug 생성
    if (name === 'title' && !formData.slug) {
      const slug = value
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/\s+/g, '-');
      setFormData(prev => ({ ...prev, slug }));
    }
  };

  return (
    <div className="space-y-6">
      {/* 페이지 헤더 */}
      <div className="flex items-center justify-between">
        <div>
          <h1 className="text-2xl font-bold text-gray-900 mb-2">새 페이지 만들기</h1>
          <p className="text-gray-600">페이지를 작성하고 발행하세요</p>
        </div>
        <Button variant="outline" size="md" onClick={() => router.back()}>
          ← 돌아가기
        </Button>
      </div>

      <form onSubmit={handleSubmit} className="space-y-6">
        <div className="grid lg:grid-cols-3 gap-6">
          {/* 메인 영역 */}
          <div className="lg:col-span-2 space-y-6">
            {/* 기본 정보 */}
            <Card padding="lg" shadow="md">
              <h2 className="text-lg font-bold mb-4">기본 정보</h2>
              
              <div className="space-y-4">
                {/* 제목 */}
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-2">
                    제목 *
                  </label>
                  <input
                    type="text"
                    name="title"
                    value={formData.title}
                    onChange={handleChange}
                    className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                    placeholder="페이지 제목을 입력하세요"
                    required
                  />
                </div>

                {/* URL 슬러그 */}
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-2">
                    URL 슬러그 *
                  </label>
                  <div className="flex items-center gap-2">
                    <span className="text-sm text-gray-500">/</span>
                    <input
                      type="text"
                      name="slug"
                      value={formData.slug}
                      onChange={handleChange}
                      className="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                      placeholder="url-slug"
                      required
                    />
                  </div>
                  <p className="text-xs text-gray-500 mt-1">
                    페이지 URL: https://krcc.kiam.kr/{formData.slug || 'url-slug'}
                  </p>
                </div>
              </div>
            </Card>

            {/* 콘텐츠 */}
            <Card padding="lg" shadow="md">
              <h2 className="text-lg font-bold mb-4">콘텐츠</h2>
              
              <textarea
                name="content"
                value={formData.content}
                onChange={handleChange}
                rows={15}
                className="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 font-mono text-sm"
                placeholder="페이지 내용을 입력하세요 (HTML 또는 마크다운)"
              />
              
              <p className="text-xs text-gray-500 mt-2">
                💡 Tip: HTML 또는 마크다운 형식으로 작성할 수 있습니다.
              </p>
            </Card>

            {/* SEO 설정 */}
            <Card padding="lg" shadow="md">
              <h2 className="text-lg font-bold mb-4">SEO 설정</h2>
              
              <div className="space-y-4">
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-2">
                    메타 제목
                  </label>
                  <input
                    type="text"
                    name="meta_title"
                    value={formData.meta_title}
                    onChange={handleChange}
                    className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                    placeholder="검색 엔진에 표시될 제목 (비워두면 페이지 제목 사용)"
                  />
                </div>

                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-2">
                    메타 설명
                  </label>
                  <textarea
                    name="meta_description"
                    value={formData.meta_description}
                    onChange={handleChange}
                    rows={3}
                    className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                    placeholder="검색 결과에 표시될 설명 (150자 이내 권장)"
                  />
                  <p className="text-xs text-gray-500 mt-1">
                    {formData.meta_description.length} / 150자
                  </p>
                </div>
              </div>
            </Card>
          </div>

          {/* 사이드바 */}
          <div className="space-y-6">
            {/* 발행 */}
            <Card padding="lg" shadow="md">
              <h3 className="text-lg font-bold mb-4">발행</h3>
              
              <div className="space-y-4">
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-2">
                    상태
                  </label>
                  <select
                    name="status"
                    value={formData.status}
                    onChange={handleChange}
                    className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                  >
                    <option value="draft">초안</option>
                    <option value="review">검토중</option>
                    <option value="published">공개</option>
                    <option value="hidden">숨김</option>
                  </select>
                </div>

                <div className="pt-4 border-t border-gray-200">
                  <Button
                    type="submit"
                    variant="primary"
                    size="md"
                    fullWidth
                    disabled={isLoading}
                  >
                    {isLoading ? '저장 중...' : '페이지 생성'}
                  </Button>
                </div>
              </div>
            </Card>

            {/* 도움말 */}
            <Card padding="lg" shadow="md">
              <h3 className="text-lg font-bold mb-4">도움말</h3>
              
              <div className="space-y-3 text-sm text-gray-600">
                <div>
                  <strong className="text-gray-900">초안:</strong>
                  <p>작성 중인 페이지. 공개되지 않습니다.</p>
                </div>
                <div>
                  <strong className="text-gray-900">검토중:</strong>
                  <p>검토 대기 중인 페이지.</p>
                </div>
                <div>
                  <strong className="text-gray-900">공개:</strong>
                  <p>웹사이트에 공개되는 페이지.</p>
                </div>
                <div>
                  <strong className="text-gray-900">숨김:</strong>
                  <p>임시로 숨겨진 페이지.</p>
                </div>
              </div>
            </Card>
          </div>
        </div>
      </form>
    </div>
  );
}
