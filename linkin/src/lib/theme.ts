// ─── 앱 폰트 테마 관리 ───────────────────────────────────────────
// 사용자가 설정 화면에서 폰트를 고르면 localStorage 에 저장하고
// <html>/<body> 의 --font-app CSS 변수를 실시간으로 바꿔 전체 폰트를 전환한다.

export interface FontOption {
  id: string;
  label: string;       // 표시 이름
  stack: string;       // CSS font-family 값
  desc: string;        // 짧은 설명
}

export const FONT_OPTIONS: FontOption[] = [
  {
    id: 'pretendard',
    label: '프리텐다드',
    stack: '"Pretendard", "Noto Sans KR", sans-serif',
    desc: '기본 · 가장 깔끔하고 현대적인 폰트',
  },
  {
    id: 'notosans',
    label: '노토 산스',
    stack: '"Noto Sans KR", sans-serif',
    desc: '구글 · 안정적이고 읽기 편한 폰트',
  },
  {
    id: 'gothica1',
    label: '고딕 A1',
    stack: '"Gothic A1", sans-serif',
    desc: '단정하고 또렷한 고딕체',
  },
  {
    id: 'plexkr',
    label: 'IBM 플렉스',
    stack: '"IBM Plex Sans KR", sans-serif',
    desc: 'IBM · 기술적이고 세련된 느낌',
  },
  {
    id: 'nanum',
    label: '나눔 고딕',
    stack: '"Nanum Gothic", sans-serif',
    desc: '친근하고 부드러운 대표 한글폰트',
  },
  {
    id: 'gowun',
    label: '고운 돋움',
    stack: '"Gowun Dodum", sans-serif',
    desc: '동글동글 귀엽고 편안한 느낌',
  },
  {
    id: 'jua',
    label: '주아',
    stack: '"Jua", sans-serif',
    desc: '통통하고 개성있는 손글씨풍',
  },
  {
    id: 'manrope',
    label: 'Manrope',
    stack: '"Manrope", "Pretendard", sans-serif',
    desc: '영문 위주 · 미니멀 산세리프',
  },
];

const STORAGE_KEY = 'linkin_font';
export const DEFAULT_FONT_ID = 'pretendard';

export function getSavedFontId(): string {
  try {
    return localStorage.getItem(STORAGE_KEY) || DEFAULT_FONT_ID;
  } catch {
    return DEFAULT_FONT_ID;
  }
}

export function getFontById(id: string): FontOption {
  return FONT_OPTIONS.find((f) => f.id === id) || FONT_OPTIONS[0];
}

export function applyFont(id: string) {
  const font = getFontById(id);
  const root = document.documentElement;
  root.style.setProperty('--font-app', font.stack);
  try {
    localStorage.setItem(STORAGE_KEY, id);
  } catch {
    /* ignore */
  }
}

// 앱 부팅 시 저장된 폰트 즉시 적용
export function initFont() {
  applyFont(getSavedFontId());
}
