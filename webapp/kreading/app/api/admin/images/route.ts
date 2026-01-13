import { NextRequest, NextResponse } from 'next/server';
import { query } from '@/app/lib/db';
import { withAuth } from '@/app/lib/api-middleware';

// GET: 이미지 목록 조회
export async function GET(request: NextRequest) {
  return withAuth(request, async (user) => {
    try {
      const searchParams = request.nextUrl.searchParams;
      const page = parseInt(searchParams.get('page') || '1');
      const limit = parseInt(searchParams.get('limit') || '20');
      const category = searchParams.get('category');
      const search = searchParams.get('search');
      const offset = (page - 1) * limit;

      let whereClause = 'WHERE 1=1';
      const params: any[] = [];

      if (category) {
        whereClause += ' AND category = ?';
        params.push(category);
      }

      if (search) {
        whereClause += ' AND (original_filename LIKE ? OR alt_text LIKE ?)';
        params.push(`%${search}%`, `%${search}%`);
      }

      // 총 개수 조회
      const countResult = await query(
        `SELECT COUNT(*) as total FROM images ${whereClause}`,
        params
      ) as any[];

      const total = countResult[0].total;

      // 이미지 목록 조회
      const images = await query(
        `SELECT * FROM images ${whereClause} ORDER BY created_at DESC LIMIT ? OFFSET ?`,
        [...params, limit, offset]
      );

      return NextResponse.json({
        success: true,
        data: images,
        pagination: {
          page,
          limit,
          total,
          totalPages: Math.ceil(total / limit),
        },
      });
    } catch (error) {
      console.error('Images fetch error:', error);
      return NextResponse.json(
        { error: '이미지 목록 조회 중 오류가 발생했습니다.' },
        { status: 500 }
      );
    }
  });
}

// POST: 이미지 업로드
export async function POST(request: NextRequest) {
  return withAuth(request, async (user) => {
    try {
      const formData = await request.formData();
      const files = formData.getAll('files') as File[];
      const category = formData.get('category') as string || 'general';

      if (!files || files.length === 0) {
        return NextResponse.json(
          { error: '파일이 선택되지 않았습니다.' },
          { status: 400 }
        );
      }

      const uploadedImages = [];

      for (const file of files) {
        // 파일 검증
        if (!file.type.startsWith('image/')) {
          continue;
        }

        // 파일 저장 (실제로는 클라우드 스토리지나 로컬 디스크에 저장)
        const timestamp = Date.now();
        const filename = `${timestamp}-${file.name.replace(/[^a-zA-Z0-9.-]/g, '_')}`;
        const filePath = `/uploads/images/${filename}`;
        const fileUrl = `${process.env.NEXT_PUBLIC_SITE_URL}${filePath}`;

        // 이미지 정보 DB 저장
        const result = await query(
          `INSERT INTO images (
            filename, original_filename, file_path, file_url,
            mime_type, file_size, category, uploaded_by
          ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)`,
          [
            filename,
            file.name,
            filePath,
            fileUrl,
            file.type,
            file.size,
            category,
            user.userId,
          ]
        ) as any;

        uploadedImages.push({
          id: result.insertId,
          filename,
          original_filename: file.name,
          file_url: fileUrl,
        });
      }

      return NextResponse.json({
        success: true,
        data: uploadedImages.length === 1 ? uploadedImages[0] : uploadedImages,
        message: `${uploadedImages.length}개의 이미지가 업로드되었습니다.`,
      });
    } catch (error) {
      console.error('Image upload error:', error);
      return NextResponse.json(
        { error: '이미지 업로드 중 오류가 발생했습니다.' },
        { status: 500 }
      );
    }
  });
}

// DELETE: 이미지 삭제
export async function DELETE(request: NextRequest) {
  return withAuth(request, async (user) => {
    try {
      const { searchParams } = new URL(request.url);
      const id = searchParams.get('id');

      if (!id) {
        return NextResponse.json(
          { error: '이미지 ID가 필요합니다.' },
          { status: 400 }
        );
      }

      await query('DELETE FROM images WHERE id = ?', [id]);

      return NextResponse.json({
        success: true,
        message: '이미지가 삭제되었습니다.',
      });
    } catch (error) {
      console.error('Image delete error:', error);
      return NextResponse.json(
        { error: '이미지 삭제 중 오류가 발생했습니다.' },
        { status: 500 }
      );
    }
  });
}
