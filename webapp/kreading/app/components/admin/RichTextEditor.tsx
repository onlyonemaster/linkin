'use client';

import React, { useRef } from 'react';
import { Editor as TinyMCEEditor } from '@tinymce/tinymce-react';
import type { Editor as TinyMCEEditorType } from 'tinymce';

interface RichTextEditorProps {
  value: string;
  onChange: (content: string) => void;
  height?: number;
  disabled?: boolean;
  placeholder?: string;
}

export default function RichTextEditor({
  value,
  onChange,
  height = 500,
  disabled = false,
  placeholder = '내용을 입력하세요...',
}: RichTextEditorProps) {
  const editorRef = useRef<TinyMCEEditorType | null>(null);

  const handleEditorChange = (content: string) => {
    onChange(content);
  };

  return (
    <div className="rich-text-editor">
      <TinyMCEEditor
        apiKey="no-api-key" // 오픈소스 버전 사용
        onInit={(evt, editor) => (editorRef.current = editor)}
        value={value}
        onEditorChange={handleEditorChange}
        disabled={disabled}
        init={{
          height,
          menubar: true,
          plugins: [
            'advlist', 'autolink', 'lists', 'link', 'image', 'charmap',
            'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
            'insertdatetime', 'media', 'table', 'preview', 'help', 'wordcount',
            'emoticons', 'codesample', 'quickbars'
          ],
          toolbar: 
            'undo redo | blocks | bold italic forecolor backcolor | ' +
            'alignleft aligncenter alignright alignjustify | ' +
            'bullist numlist outdent indent | ' +
            'removeformat | link image media table | ' +
            'code preview fullscreen | help',
          content_style: `
            body { 
              font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
              font-size: 14px;
              line-height: 1.6;
              padding: 10px;
            }
          `,
          placeholder,
          language: 'ko_KR',
          branding: false,
          promotion: false,
          
          // 이미지 업로드 설정
          images_upload_handler: async (blobInfo, progress) => {
            return new Promise(async (resolve, reject) => {
              try {
                const formData = new FormData();
                formData.append('file', blobInfo.blob(), blobInfo.filename());

                const response = await fetch('/api/admin/upload', {
                  method: 'POST',
                  body: formData,
                  headers: {
                    'Authorization': `Bearer ${localStorage.getItem('token')}`,
                  },
                });

                if (!response.ok) {
                  reject('이미지 업로드 실패');
                  return;
                }

                const data = await response.json();
                resolve(data.data.url);
              } catch (error) {
                reject('이미지 업로드 중 오류 발생');
              }
            });
          },
          
          // 자동 저장 설정
          autosave_interval: '30s',
          autosave_prefix: 'tinymce-autosave-{path}{query}-{id}-',
          autosave_restore_when_empty: false,
          autosave_retention: '2m',
          
          // 링크 설정
          link_default_target: '_blank',
          link_assume_external_targets: true,
          
          // 테이블 설정
          table_default_attributes: {
            border: '1'
          },
          table_default_styles: {
            'border-collapse': 'collapse',
            width: '100%'
          },
          
          // 미디어 설정
          media_live_embeds: true,
          
          // 코드 에디터 설정
          codesample_languages: [
            { text: 'HTML/XML', value: 'markup' },
            { text: 'JavaScript', value: 'javascript' },
            { text: 'CSS', value: 'css' },
            { text: 'PHP', value: 'php' },
            { text: 'Python', value: 'python' },
            { text: 'Java', value: 'java' },
            { text: 'C', value: 'c' },
            { text: 'C++', value: 'cpp' },
            { text: 'C#', value: 'csharp' },
            { text: 'SQL', value: 'sql' },
          ],
          
          // 빠른 도구 모음
          quickbars_selection_toolbar: 'bold italic | quicklink h2 h3 blockquote',
          quickbars_insert_toolbar: 'quickimage quicktable',
          
          // 컨텍스트 메뉴
          contextmenu: 'link image table',
          
          // 블록 포맷
          block_formats: '문단=p; 제목 1=h1; 제목 2=h2; 제목 3=h3; 제목 4=h4; 인용구=blockquote; 코드=pre',
          
          // 폰트 설정
          font_family_formats: 
            '굴림=Gulim; 돋움=Dotum; 바탕=Batang; 궁서=Gungsuh; ' +
            'Arial=arial,helvetica,sans-serif; ' +
            'Courier New=courier new,courier,monospace; ' +
            'Georgia=georgia,palatino; ' +
            'Times New Roman=times new roman,times; ' +
            'Verdana=verdana,geneva;',
          
          font_size_formats: '8pt 10pt 12pt 14pt 16pt 18pt 24pt 36pt 48pt',
          
          // 색상 팔레트
          color_cols: 8,
          custom_colors: true,
          
          // 접근성 설정
          a11y_advanced_options: true,
          
          // 스펠 체커 비활성화 (브라우저 기본 사용)
          browser_spellcheck: true,
          
          // 상대 URL 사용
          relative_urls: false,
          remove_script_host: true,
        }}
      />
    </div>
  );
}
