'use client';

import { useState } from 'react';
import Link from 'next/link';

interface Resource {
  id: number;
  title: string;
  category: string;
  description: string;
  fileSize: string;
  downloads: number;
  date: string;
  fileType: string;
}

export default function ResourcesPage() {
  const [searchTerm, setSearchTerm] = useState('');
  const [selectedCategory, setSelectedCategory] = useState('all');

  // Sample data - in production, this would come from an API/database
  const resources: Resource[] = [
    {
      id: 1,
      title: 'AI 교육 커리큘럼 가이드 2024',
      category: 'education',
      description: 'AI 교육 프로그램의 전체 커리큘럼 및 학습 로드맵',
      fileSize: '2.5 MB',
      downloads: 245,
      date: '2024-12-15',
      fileType: 'PDF',
    },
    {
      id: 2,
      title: 'ChatGPT 활용 실무 매뉴얼',
      category: 'education',
      description: '업무 자동화를 위한 ChatGPT 프롬프트 엔지니어링 가이드',
      fileSize: '1.8 MB',
      downloads: 387,
      date: '2024-12-10',
      fileType: 'PDF',
    },
    {
      id: 3,
      title: '2024 독서 문화 프로그램 안내',
      category: 'culture',
      description: '연간 독서 토론 프로그램 일정 및 추천 도서 목록',
      fileSize: '850 KB',
      downloads: 156,
      date: '2024-12-05',
      fileType: 'PDF',
    },
    {
      id: 4,
      title: 'AI 윤리 가이드라인',
      category: 'research',
      description: 'AI 기술의 윤리적 사용을 위한 원칙 및 사례집',
      fileSize: '3.2 MB',
      downloads: 423,
      date: '2024-11-28',
      fileType: 'PDF',
    },
    {
      id: 5,
      title: '파이썬 기초 학습 자료',
      category: 'education',
      description: 'AI 개발을 위한 파이썬 프로그래밍 기초 학습 교재',
      fileSize: '4.5 MB',
      downloads: 512,
      date: '2024-11-20',
      fileType: 'PDF',
    },
    {
      id: 6,
      title: '2024 AI 산업 동향 보고서',
      category: 'research',
      description: '국내외 AI 산업 현황 및 미래 전망 분석',
      fileSize: '5.1 MB',
      downloads: 298,
      date: '2024-11-15',
      fileType: 'PDF',
    },
    {
      id: 7,
      title: '문화 행사 참여 신청서',
      category: 'culture',
      description: '각종 문화 프로그램 참여를 위한 신청서 양식',
      fileSize: '120 KB',
      downloads: 189,
      date: '2024-11-10',
      fileType: 'DOCX',
    },
    {
      id: 8,
      title: '머신러닝 입문 강의 자료',
      category: 'education',
      description: '머신러닝의 기본 개념과 알고리즘 학습 자료',
      fileSize: '6.8 MB',
      downloads: 634,
      date: '2024-11-01',
      fileType: 'PDF',
    },
    {
      id: 9,
      title: 'AI 리터러시 교육 교안',
      category: 'research',
      description: '전 국민 대상 AI 문해력 교육을 위한 표준 교안',
      fileSize: '2.9 MB',
      downloads: 341,
      date: '2024-10-25',
      fileType: 'PPTX',
    },
    {
      id: 10,
      title: '독서 토론 진행 가이드',
      category: 'culture',
      description: '효과적인 독서 토론 진행을 위한 가이드북',
      fileSize: '1.2 MB',
      downloads: 167,
      date: '2024-10-20',
      fileType: 'PDF',
    },
  ];

  const categories = [
    { id: 'all', name: '전체' },
    { id: 'education', name: 'AI 교육' },
    { id: 'culture', name: '문화 활동' },
    { id: 'research', name: '연구 자료' },
  ];

  const filteredResources = resources.filter((resource) => {
    const matchesSearch = resource.title.toLowerCase().includes(searchTerm.toLowerCase()) ||
                         resource.description.toLowerCase().includes(searchTerm.toLowerCase());
    const matchesCategory = selectedCategory === 'all' || resource.category === selectedCategory;
    return matchesSearch && matchesCategory;
  });

  const getCategoryColor = (category: string) => {
    switch (category) {
      case 'education':
        return 'bg-blue-100 text-blue-700';
      case 'culture':
        return 'bg-purple-100 text-purple-700';
      case 'research':
        return 'bg-green-100 text-green-700';
      default:
        return 'bg-gray-100 text-gray-700';
    }
  };

  const getFileTypeIcon = (fileType: string) => {
    switch (fileType) {
      case 'PDF':
        return '📄';
      case 'DOCX':
        return '📝';
      case 'PPTX':
        return '📊';
      default:
        return '📁';
    }
  };

  return (
    <main>
      {/* Hero Section */}
      <section className="bg-gradient-to-r from-green-600 to-teal-600 text-white py-20">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="text-center">
            <h1 className="text-4xl md:text-5xl font-bold mb-6">자료실</h1>
            <p className="text-xl text-green-100 max-w-3xl mx-auto">
              AI 교육, 문화 활동, 연구 자료를 다운로드하세요
              <br />
              양질의 학습 자료와 연구 보고서를 무료로 제공합니다
            </p>
          </div>
        </div>
      </section>

      {/* Stats */}
      <section className="bg-white py-12 border-b">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="grid grid-cols-2 md:grid-cols-4 gap-8">
            <div className="text-center">
              <div className="text-4xl font-bold text-green-600 mb-2">{resources.length}</div>
              <div className="text-gray-600">총 자료</div>
            </div>
            <div className="text-center">
              <div className="text-4xl font-bold text-green-600 mb-2">
                {resources.reduce((sum, r) => sum + r.downloads, 0).toLocaleString()}
              </div>
              <div className="text-gray-600">총 다운로드</div>
            </div>
            <div className="text-center">
              <div className="text-4xl font-bold text-green-600 mb-2">
                {categories.length - 1}
              </div>
              <div className="text-gray-600">카테고리</div>
            </div>
            <div className="text-center">
              <div className="text-4xl font-bold text-green-600 mb-2">무료</div>
              <div className="text-gray-600">모든 자료</div>
            </div>
          </div>
        </div>
      </section>

      {/* Search and Filter */}
      <section className="bg-gray-50 py-12">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="bg-white rounded-xl shadow-md p-6 mb-8">
            <div className="grid md:grid-cols-2 gap-6">
              <div>
                <label htmlFor="search" className="block text-sm font-medium text-gray-700 mb-2">
                  검색
                </label>
                <div className="relative">
                  <input
                    type="text"
                    id="search"
                    value={searchTerm}
                    onChange={(e) => setSearchTerm(e.target.value)}
                    placeholder="자료명 또는 내용으로 검색..."
                    className="w-full px-4 py-3 pl-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                  />
                  <svg
                    className="absolute left-3 top-3.5 w-5 h-5 text-gray-400"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      strokeLinecap="round"
                      strokeLinejoin="round"
                      strokeWidth={2}
                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                    />
                  </svg>
                </div>
              </div>

              <div>
                <label htmlFor="category" className="block text-sm font-medium text-gray-700 mb-2">
                  카테고리
                </label>
                <select
                  id="category"
                  value={selectedCategory}
                  onChange={(e) => setSelectedCategory(e.target.value)}
                  className="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                >
                  {categories.map((category) => (
                    <option key={category.id} value={category.id}>
                      {category.name}
                    </option>
                  ))}
                </select>
              </div>
            </div>

            <div className="mt-4 text-sm text-gray-600">
              {filteredResources.length}개의 자료가 검색되었습니다
            </div>
          </div>

          {/* Resources List */}
          <div className="space-y-4">
            {filteredResources.length > 0 ? (
              filteredResources.map((resource) => (
                <div
                  key={resource.id}
                  className="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow p-6"
                >
                  <div className="flex flex-col md:flex-row md:items-start md:justify-between">
                    <div className="flex-1 mb-4 md:mb-0">
                      <div className="flex items-start mb-3">
                        <div className="text-4xl mr-4">{getFileTypeIcon(resource.fileType)}</div>
                        <div className="flex-1">
                          <div className="flex flex-wrap items-center gap-2 mb-2">
                            <h3 className="text-xl font-bold text-gray-900">{resource.title}</h3>
                            <span className={`text-xs px-2 py-1 rounded-full ${getCategoryColor(resource.category)}`}>
                              {categories.find((c) => c.id === resource.category)?.name}
                            </span>
                            <span className="text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-600">
                              {resource.fileType}
                            </span>
                          </div>
                          <p className="text-gray-600 mb-3">{resource.description}</p>
                          <div className="flex flex-wrap items-center gap-4 text-sm text-gray-500">
                            <div className="flex items-center">
                              <svg className="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                  strokeLinecap="round"
                                  strokeLinejoin="round"
                                  strokeWidth={2}
                                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                                />
                              </svg>
                              {new Date(resource.date).toLocaleDateString('ko-KR')}
                            </div>
                            <div className="flex items-center">
                              <svg className="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                  strokeLinecap="round"
                                  strokeLinejoin="round"
                                  strokeWidth={2}
                                  d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"
                                />
                              </svg>
                              {resource.downloads.toLocaleString()} 다운로드
                            </div>
                            <div className="flex items-center">
                              <svg className="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                  strokeLinecap="round"
                                  strokeLinejoin="round"
                                  strokeWidth={2}
                                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                />
                              </svg>
                              {resource.fileSize}
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div className="flex-shrink-0">
                      <button className="w-full md:w-auto bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition-colors font-semibold flex items-center justify-center">
                        <svg className="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path
                            strokeLinecap="round"
                            strokeLinejoin="round"
                            strokeWidth={2}
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"
                          />
                        </svg>
                        다운로드
                      </button>
                    </div>
                  </div>
                </div>
              ))
            ) : (
              <div className="bg-white rounded-xl shadow-md p-12 text-center">
                <div className="text-6xl mb-4">📭</div>
                <h3 className="text-xl font-bold text-gray-900 mb-2">검색 결과가 없습니다</h3>
                <p className="text-gray-600">다른 검색어나 카테고리를 선택해주세요</p>
              </div>
            )}
          </div>
        </div>
      </section>

      {/* Help Section */}
      <section className="bg-white py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="bg-gradient-to-br from-green-50 to-teal-50 rounded-xl p-8 border-2 border-green-200">
            <div className="text-center mb-6">
              <h2 className="text-2xl font-bold text-gray-900 mb-2">자료 요청</h2>
              <p className="text-gray-600">
                필요하신 자료가 없으신가요? 자료 요청을 통해 알려주세요
              </p>
            </div>
            <div className="flex flex-wrap justify-center gap-4">
              <Link
                href="/participation"
                className="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700 transition-colors font-semibold"
              >
                자료 요청하기
              </Link>
              <Link
                href="/community/notices"
                className="bg-white text-green-600 border-2 border-green-600 px-8 py-3 rounded-lg hover:bg-green-50 transition-colors font-semibold"
              >
                공지사항 보기
              </Link>
            </div>
          </div>
        </div>
      </section>
    </main>
  );
}
