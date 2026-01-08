import React from 'react';
import Card from '@/app/components/ui/Card';
import Button from '@/app/components/ui/Button';
import Badge from '@/app/components/ui/Badge';

interface File {
  id: number;
  filename: string;
  original_name: string;
  file_path: string;
  file_size: number;
  mime_type: string;
  uploaded_by_name: string;
  created_at: string;
}

export default function AdminFilesPage() {
  // 임시 데이터
  const files: File[] = [
    {
      id: 1,
      filename: '1735440123_abc123.jpg',
      original_name: '프로그램_소개.jpg',
      file_path: '/uploads/2025/12/1735440123_abc123.jpg',
      file_size: 2456789,
      mime_type: 'image/jpeg',
      uploaded_by_name: '김관리',
      created_at: '2025-12-29 10:15:23',
    },
    {
      id: 2,
      filename: '1735440234_def456.pdf',
      original_name: '행사_안내문.pdf',
      file_path: '/uploads/2025/12/1735440234_def456.pdf',
      file_size: 1234567,
      mime_type: 'application/pdf',
      uploaded_by_name: '이관리',
      created_at: '2025-12-29 09:30:45',
    },
    {
      id: 3,
      filename: '1735440345_ghi789.png',
      original_name: '로고_이미지.png',
      file_path: '/uploads/2025/12/1735440345_ghi789.png',
      file_size: 567890,
      mime_type: 'image/png',
      uploaded_by_name: '박관리',
      created_at: '2025-12-28 16:20:12',
    },
  ];

  const formatFileSize = (bytes: number): string => {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round((bytes / Math.pow(k, i)) * 100) / 100 + ' ' + sizes[i];
  };

  const getFileIcon = (mimeType: string): string => {
    if (mimeType.startsWith('image/')) return '🖼️';
    if (mimeType === 'application/pdf') return '📄';
    if (mimeType.includes('word')) return '📝';
    if (mimeType.includes('excel') || mimeType.includes('spreadsheet')) return '📊';
    if (mimeType.includes('powerpoint') || mimeType.includes('presentation')) return '📊';
    return '📁';
  };

  const getFileTypeLabel = (mimeType: string): string => {
    if (mimeType.startsWith('image/')) {
      return mimeType.split('/')[1].toUpperCase();
    }
    if (mimeType === 'application/pdf') return 'PDF';
    if (mimeType.includes('word')) return 'Word';
    if (mimeType.includes('excel')) return 'Excel';
    if (mimeType.includes('powerpoint')) return 'PowerPoint';
    return '파일';
  };

  return (
    <div className="space-y-6">
      {/* 페이지 헤더 */}
      <div className="flex items-center justify-between">
        <div>
          <h1 className="text-2xl font-bold text-gray-900 mb-2">파일 관리</h1>
          <p className="text-gray-600">업로드된 파일을 관리합니다</p>
        </div>
        <Button variant="primary" size="md">
          ➕ 파일 업로드
        </Button>
      </div>

      {/* 통계 카드 */}
      <div className="grid grid-cols-1 md:grid-cols-4 gap-6">
        <Card padding="lg" shadow="md">
          <p className="text-sm text-gray-600 mb-1">전체 파일</p>
          <h3 className="text-2xl font-bold text-gray-900">148</h3>
        </Card>
        <Card padding="lg" shadow="md">
          <p className="text-sm text-gray-600 mb-1">이미지</p>
          <h3 className="text-2xl font-bold text-primary-600">95</h3>
        </Card>
        <Card padding="lg" shadow="md">
          <p className="text-sm text-gray-600 mb-1">문서</p>
          <h3 className="text-2xl font-bold text-green-600">42</h3>
        </Card>
        <Card padding="lg" shadow="md">
          <p className="text-sm text-gray-600 mb-1">총 용량</p>
          <h3 className="text-2xl font-bold text-gray-900">2.4 GB</h3>
        </Card>
      </div>

      {/* 필터 및 검색 */}
      <Card padding="md" shadow="sm">
        <div className="flex gap-4 items-center">
          <input
            type="text"
            placeholder="파일 검색..."
            className="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
          />
          <select className="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
            <option value="">전체 타입</option>
            <option value="image">이미지</option>
            <option value="document">문서</option>
            <option value="pdf">PDF</option>
          </select>
          <select className="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
            <option value="date_desc">최신순</option>
            <option value="date_asc">오래된순</option>
            <option value="size_desc">용량 큰 순</option>
            <option value="size_asc">용량 작은 순</option>
            <option value="name_asc">이름순</option>
          </select>
          <Button variant="outline" size="md">검색</Button>
        </div>
      </Card>

      {/* 파일 목록 (테이블 뷰) */}
      <Card padding="none" shadow="md">
        <div className="overflow-x-auto">
          <table className="w-full">
            <thead className="bg-gray-50 border-b border-gray-200">
              <tr>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  <input type="checkbox" className="rounded" />
                </th>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  파일
                </th>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  타입
                </th>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  크기
                </th>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  업로드
                </th>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  업로드일
                </th>
                <th className="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                  작업
                </th>
              </tr>
            </thead>
            <tbody className="bg-white divide-y divide-gray-200">
              {files.map((file) => {
                const isImage = file.mime_type.startsWith('image/');
                return (
                  <tr key={file.id} className="hover:bg-gray-50">
                    <td className="px-6 py-4">
                      <input type="checkbox" className="rounded" />
                    </td>
                    <td className="px-6 py-4">
                      <div className="flex items-center gap-3">
                        {isImage ? (
                          <img
                            src={file.file_path}
                            alt={file.original_name}
                            className="w-12 h-12 object-cover rounded"
                          />
                        ) : (
                          <div className="w-12 h-12 bg-gray-100 rounded flex items-center justify-center text-2xl">
                            {getFileIcon(file.mime_type)}
                          </div>
                        )}
                        <div>
                          <p className="text-sm font-medium text-gray-900">
                            {file.original_name}
                          </p>
                          <p className="text-xs text-gray-500">{file.filename}</p>
                        </div>
                      </div>
                    </td>
                    <td className="px-6 py-4">
                      <Badge variant="default" size="sm">
                        {getFileTypeLabel(file.mime_type)}
                      </Badge>
                    </td>
                    <td className="px-6 py-4">
                      <span className="text-sm text-gray-900">
                        {formatFileSize(file.file_size)}
                      </span>
                    </td>
                    <td className="px-6 py-4">
                      <span className="text-sm text-gray-900">
                        {file.uploaded_by_name}
                      </span>
                    </td>
                    <td className="px-6 py-4">
                      <span className="text-sm text-gray-500">
                        {file.created_at}
                      </span>
                    </td>
                    <td className="px-6 py-4 text-right text-sm font-medium">
                      <button className="text-primary-600 hover:text-primary-900 mr-3">
                        보기
                      </button>
                      <button className="text-blue-600 hover:text-blue-900 mr-3">
                        복사
                      </button>
                      <button className="text-red-600 hover:text-red-900">
                        삭제
                      </button>
                    </td>
                  </tr>
                );
              })}
            </tbody>
          </table>
        </div>

        {/* 일괄 작업 */}
        <div className="px-6 py-4 bg-gray-50 border-t border-gray-200 flex items-center justify-between">
          <div className="flex items-center gap-4">
            <span className="text-sm text-gray-600">선택한 항목:</span>
            <Button variant="outline" size="sm">
              일괄 다운로드
            </Button>
            <Button variant="outline" size="sm">
              일괄 삭제
            </Button>
          </div>
          <div className="text-sm text-gray-600">
            총 {files.length}개 파일
          </div>
        </div>
      </Card>
    </div>
  );
}
