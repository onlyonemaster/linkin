import type { ReactNode } from 'react';

/**
 * 데스크톱 미리보기용 스마트폰 목업 프레임.
 * litt.ly 에디터처럼 실제 폰 안에 페이지 미리보기를 보여준다.
 */
export default function PhoneMock({ children, url }: { children: ReactNode; url?: string }) {
  return (
    <div className="flex flex-col items-center gap-4">
      <div className="relative w-[300px] h-[620px] bg-black rounded-[3rem] p-2.5 shadow-soft-lg ring-1 ring-black/10">
        {/* 노치 */}
        <div className="absolute top-2.5 left-1/2 -translate-x-1/2 w-28 h-6 bg-black rounded-b-2xl z-20" />
        {/* 스크린 */}
        <div className="w-full h-full bg-surface rounded-[2.4rem] overflow-hidden relative">
          <div className="w-full h-full overflow-y-auto no-scrollbar pb-6">
            {children}
          </div>
        </div>
      </div>
      {url && (
        <div className="flex items-center gap-2 bg-white border border-outline-variant/60 rounded-full px-4 py-2 shadow-soft">
          <span className="text-xs font-bold text-on-surface-variant">URL</span>
          <span className="text-xs text-primary font-semibold truncate max-w-[200px]">{url}</span>
        </div>
      )}
    </div>
  );
}
