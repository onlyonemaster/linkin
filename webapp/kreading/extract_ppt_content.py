#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
PPT 파일에서 텍스트와 이미지를 추출하는 스크립트
작성일: 2025-12-28
프로젝트: 국민AI역량진흥문화원 '아리'
"""

import os
import sys
from pptx import Presentation
from PIL import Image
import io

def extract_ppt_content(ppt_path, output_dir):
    """
    PPT 파일에서 텍스트와 이미지를 추출합니다.
    
    Args:
        ppt_path: PPT 파일 경로
        output_dir: 출력 디렉토리 경로
    
    Returns:
        dict: 추출된 텍스트와 이미지 정보
    """
    print(f"\n{'='*60}")
    print(f"📄 처리 중: {os.path.basename(ppt_path)}")
    print(f"{'='*60}\n")
    
    # 파일명에서 카테고리 추출
    filename = os.path.basename(ppt_path)
    if '활동소개' in filename:
        category = 'activities'
        category_ko = '활동 소개'
    elif '실적' in filename:
        category = 'achievements'
        category_ko = '실적 및 성과'
    elif '소개서' in filename or '문화원' in filename:
        category = 'intro'
        category_ko = '조직 소개'
    else:
        category = 'general'
        category_ko = '일반'
    
    # 출력 디렉토리 생성
    text_dir = os.path.join(output_dir, 'extracted')
    image_dir = os.path.join(output_dir, 'images', category)
    os.makedirs(text_dir, exist_ok=True)
    os.makedirs(image_dir, exist_ok=True)
    
    # PPT 로드
    try:
        prs = Presentation(ppt_path)
    except Exception as e:
        print(f"❌ 오류: PPT 파일을 열 수 없습니다 - {e}")
        return None
    
    # 결과 저장
    result = {
        'filename': filename,
        'category': category,
        'category_ko': category_ko,
        'slides': [],
        'images': [],
        'total_text': ''
    }
    
    print(f"📊 총 슬라이드 수: {len(prs.slides)}")
    
    # 각 슬라이드 처리
    for slide_num, slide in enumerate(prs.slides, 1):
        slide_text = []
        
        # 슬라이드의 모든 shape 처리
        for shape in slide.shapes:
            # 텍스트 추출
            if hasattr(shape, "text") and shape.text.strip():
                text = shape.text.strip()
                slide_text.append(text)
            
            # 이미지 추출
            if hasattr(shape, "image"):
                try:
                    image = shape.image
                    image_bytes = image.blob
                    
                    # 이미지 파일명 생성
                    ext = image.ext
                    image_filename = f"{category}_{len(result['images'])+1:03d}.{ext}"
                    image_path = os.path.join(image_dir, image_filename)
                    
                    # 이미지 저장
                    with open(image_path, 'wb') as f:
                        f.write(image_bytes)
                    
                    result['images'].append({
                        'filename': image_filename,
                        'path': image_path,
                        'slide': slide_num,
                        'size': len(image_bytes)
                    })
                    
                except Exception as e:
                    print(f"  ⚠️  슬라이드 {slide_num} 이미지 추출 오류: {e}")
        
        # 슬라이드 정보 저장
        if slide_text:
            slide_info = {
                'number': slide_num,
                'texts': slide_text,
                'combined_text': '\n'.join(slide_text)
            }
            result['slides'].append(slide_info)
            result['total_text'] += '\n\n' + '\n'.join(slide_text)
    
    print(f"✅ 추출 완료:")
    print(f"   - 텍스트가 있는 슬라이드: {len(result['slides'])}개")
    print(f"   - 추출된 이미지: {len(result['images'])}개")
    print(f"   - 총 텍스트 길이: {len(result['total_text'])}자")
    
    return result


def create_markdown_document(result, output_dir):
    """
    추출된 내용을 Markdown 문서로 생성합니다.
    
    Args:
        result: extract_ppt_content()의 결과
        output_dir: 출력 디렉토리
    """
    if not result:
        return None
    
    category_ko = result['category_ko']
    category = result['category']
    filename = result['filename']
    
    # Markdown 파일명 결정
    if category == 'activities':
        md_filename = 'ACTIVITIES.md'
        title = '주요 활동 및 프로그램'
    elif category == 'achievements':
        md_filename = 'ACHIEVEMENTS.md'
        title = '실적 및 성과'
    elif category == 'intro':
        md_filename = 'ORGANIZATION_INFO.md'
        title = '기관 소개'
    else:
        md_filename = f'{category.upper()}.md'
        title = category_ko
    
    md_path = os.path.join(output_dir, 'content', md_filename)
    os.makedirs(os.path.dirname(md_path), exist_ok=True)
    
    # Markdown 내용 생성
    content = f"""# {title}

**출처**: {filename}  
**추출일**: 2025-12-28  
**카테고리**: {category_ko}  
**슬라이드 수**: {len(result['slides'])}개  
**이미지 수**: {len(result['images'])}개  

---

## 📄 슬라이드 내용

"""
    
    # 각 슬라이드 내용 추가
    for slide in result['slides']:
        content += f"\n### 슬라이드 {slide['number']}\n\n"
        for text in slide['texts']:
            # 텍스트 정리 (불필요한 공백 제거)
            text = text.replace('\n', ' ').strip()
            if text:
                content += f"- {text}\n"
        content += "\n"
    
    # 이미지 목록 추가
    if result['images']:
        content += "\n---\n\n## 🖼️ 추출된 이미지\n\n"
        for img in result['images']:
            size_kb = img['size'] / 1024
            content += f"- **{img['filename']}** (슬라이드 {img['slide']}, {size_kb:.1f} KB)\n"
            content += f"  - 경로: `{img['path']}`\n\n"
    
    content += f"\n---\n\n**문서 생성일**: 2025-12-28  \n**생성 방법**: 자동 추출 (extract_ppt_content.py)  \n"
    
    # 파일 저장
    with open(md_path, 'w', encoding='utf-8') as f:
        f.write(content)
    
    print(f"✅ Markdown 문서 생성: {md_path}")
    return md_path


def main():
    """메인 함수"""
    # 작업 디렉토리 설정
    base_dir = "/var/www/webapp/kreading"
    docs_dir = os.path.join(base_dir, "docs")
    
    # PPT 파일 목록
    ppt_files = [
        "150619_(사)국민독서인재개발(활동소개)v11.pptx",
        "251226_(사)국서원소개서(실적2512)v11.pptx",
        "251228_(사)국민독서인지문화원v11 1.pptx"
    ]
    
    print("\n" + "="*60)
    print("🚀 PPT 콘텐츠 추출 시작")
    print("="*60)
    
    all_results = []
    total_images = 0
    
    # 각 PPT 파일 처리
    for ppt_file in ppt_files:
        ppt_path = os.path.join(docs_dir, ppt_file)
        
        if not os.path.exists(ppt_path):
            print(f"❌ 파일을 찾을 수 없습니다: {ppt_path}")
            continue
        
        # 콘텐츠 추출
        result = extract_ppt_content(ppt_path, base_dir)
        
        if result:
            all_results.append(result)
            total_images += len(result['images'])
            
            # Markdown 문서 생성
            create_markdown_document(result, base_dir)
    
    # 최종 요약
    print("\n" + "="*60)
    print("✅ 전체 추출 완료")
    print("="*60)
    print(f"📊 처리된 PPT 파일: {len(all_results)}개")
    print(f"🖼️  총 추출된 이미지: {total_images}개")
    print(f"📝 생성된 문서: {len(all_results)}개")
    
    # 이미지 목록 파일 생성
    image_list_path = os.path.join(base_dir, 'assets', 'IMAGE_LIST.md')
    os.makedirs(os.path.dirname(image_list_path), exist_ok=True)
    
    with open(image_list_path, 'w', encoding='utf-8') as f:
        f.write(f"""# 추출된 이미지 목록

**생성일**: 2025-12-28  
**총 이미지 수**: {total_images}개  

---

""")
        
        for result in all_results:
            f.write(f"\n## {result['category_ko']} ({result['filename']})\n\n")
            f.write(f"이미지 수: {len(result['images'])}개\n\n")
            
            for img in result['images']:
                size_kb = img['size'] / 1024
                f.write(f"- **{img['filename']}**\n")
                f.write(f"  - 슬라이드: {img['slide']}\n")
                f.write(f"  - 크기: {size_kb:.1f} KB\n")
                f.write(f"  - 경로: `{img['path']}`\n\n")
    
    print(f"\n📄 이미지 목록 생성: {image_list_path}")
    
    print("\n🎉 모든 작업이 완료되었습니다!")
    return 0


if __name__ == "__main__":
    sys.exit(main())
