import { useState } from 'react';
import { Check, Type as TypeIcon } from 'lucide-react';
import { FONT_OPTIONS, getSavedFontId, applyFont } from '../lib/theme';
import { cn } from '../lib/utils';

// 설정 화면 폰트 선택 카드
export default function FontPicker() {
  const [selected, setSelected] = useState<string>(getSavedFontId());

  const handleSelect = (id: string) => {
    setSelected(id);
    applyFont(id); // 즉시 전역 적용 + 저장
  };

  return (
    <section className="space-y-3">
      <div className="flex items-center gap-2 px-1">
        <div className="w-8 h-8 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
          <TypeIcon size={17} />
        </div>
        <div>
          <h3 className="text-sm font-bold text-on-surface">글꼴 설정</h3>
          <p className="text-[11px] text-on-surface-variant">앱 전체에 적용될 폰트를 선택하세요</p>
        </div>
      </div>

      <div className="grid grid-cols-2 gap-2.5">
        {FONT_OPTIONS.map((font) => {
          const active = selected === font.id;
          return (
            <button
              key={font.id}
              onClick={() => handleSelect(font.id)}
              style={{ fontFamily: font.stack }}
              className={cn(
                'press relative text-left rounded-3xl p-4 border transition-all',
                active
                  ? 'bg-primary/8 border-primary ring-2 ring-primary/25 shadow-soft'
                  : 'bg-white border-outline-variant/60 hover:border-primary/40'
              )}
            >
              {active && (
                <span className="absolute top-3 right-3 w-5 h-5 rounded-full bg-primary text-white flex items-center justify-center">
                  <Check size={13} strokeWidth={3} />
                </span>
              )}
              <p className="text-[11px] font-bold text-on-surface-variant mb-1">{font.label}</p>
              <p className="text-lg font-bold text-on-surface leading-snug">가나다 Ag</p>
              <p className="text-[10px] text-outline mt-1.5 leading-tight line-clamp-2">{font.desc}</p>
            </button>
          );
        })}
      </div>
    </section>
  );
}
