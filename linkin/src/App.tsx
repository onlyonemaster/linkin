import React, { useState, useEffect, useRef, useCallback } from 'react';
import {
  Home, Link as LinkIcon, QrCode, Settings, Search,
  Plus, Scan, Upload, MoreVertical, ChevronLeft, ChevronRight,
  Clipboard, Star, Save, Share2, ArrowLeft, Check,
  LogOut, User as UserIcon, Calendar, Tag, Trash2, ExternalLink,
  ShieldCheck, Users, MousePointerClick, QrCode as QrIcon, Edit,
  User, Phone, Mail, Globe, X, ChevronDown, ShoppingBag, ShoppingCart, Loader2,
  Briefcase, FileText, Sparkles, Image as ImageIcon, Download, Camera, FlipHorizontal
} from 'lucide-react';
import { motion, AnimatePresence } from 'motion/react';
import { QRCodeSVG } from 'qrcode.react';
import { format } from 'date-fns';
import { ko } from 'date-fns/locale';
import { toPng } from 'html-to-image';
import { useAuth } from './AuthContext';
import { cn } from './lib/utils';

// ─── API Client ────────────────────────────────────────────────────────────
const BASE_URL = '/api';

function getToken(): string | null { return localStorage.getItem('linkin_token'); }
function setToken(t: string) { localStorage.setItem('linkin_token', t); }
function removeToken() { localStorage.removeItem('linkin_token'); }
function authHeaders() {
  const t = getToken();
  return t ? { Authorization: `Bearer ${t}` } : {};
}
async function apiRequest(method: string, path: string, body?: any) {
  const res = await fetch(`${BASE_URL}${path}`, {
    method,
    headers: { 'Content-Type': 'application/json', ...authHeaders() },
    body: body ? JSON.stringify(body) : undefined,
  });
  const data = await res.json();
  if (!res.ok) throw new Error(data.error || '서버 오류가 발생했습니다.');
  return data;
}

// ─── Types ─────────────────────────────────────────────────────────────────
type View = 'home' | 'create' | 'scan' | 'library' | 'diary' | 'admin' | 'settings' | 'pricing' | 'shopping' | 'portfolio';

interface Product {
  id: string;
  uid: string;
  title: string;
  price: string;
  image: string;
  url: string;
  htmlCode?: string;
  displayType: 'html' | 'featured' | 'list';
  createdAt: any;
}

interface ShopSettings {
  shopName: string;
  shopIcon: string;
  shopNotice: string;
}

interface Portfolio {
  uid: string;
  name: string;
  title: string;
  bio: string;
  email: string;
  phone: string;
  phones?: string[];
  address?: string;
  homepage?: string;
  profileImage: string;
  links: { label: string; url: string }[];
  experience: { company: string; role: string; period: string; description: string }[];
  education: { school: string; degree: string; period: string }[];
  skills: string[];
  updatedAt?: any;
}

interface LinkQR {
  id: string;
  uid: string;
  type: 'url' | 'text' | 'wifi' | 'contact' | 'vcard';
  title: string;
  content: string;
  description: string;
  category: string;
  tags: string[];
  isFavorite: boolean;
  clickCount: number;
  qrColor: string;
  qrStyle: 'square' | 'dots';
  createdAt: any;
  updatedAt: any;
  lastOpenedAt?: any;
  diary?: string;
  vcard?: { name: string; phone: string; email: string; org: string; job: string; url: string };
}

interface Stats {
  totalUsers: number;
  totalQRs: number;
  totalClicks: number;
  totalScans: number;
}

function parseDate(val: any): Date {
  if (!val) return new Date();
  if (val instanceof Date) return val;
  if (typeof val === 'string' || typeof val === 'number') return new Date(val);
  return new Date();
}

// ─── PWA Install Banner ────────────────────────────────────────────────────
// 설치 완료 전까지 매번 표시. 세션 단위 숨김.
// Android Chrome은 beforeinstallprompt 이벤트가 잡히는 즉시 원탭 설치가 가능.
// "설치" 버튼을 누르면 시스템 팝업이 뜨고, 승인 시 바탕화면에 앱 아이콘이 자동 추가됨.
// iOS Safari는 Apple 정책상 자동 설치 불가 - 공유 메뉴를 통한 수동 추가 가이드만 제공.
const PWAInstallBanner = () => {
  const [show, setShow] = useState(false);
  const [guide, setGuide] = useState<null | 'ios' | 'android' | 'manual'>(null);
  const [installed, setInstalled] = useState(false);
  const [hasPrompt, setHasPrompt] = useState(false);

  // 브라우저 / 플랫폼 판별
  const ua = typeof navigator !== 'undefined' ? navigator.userAgent : '';
  const isIOS = /iphone|ipad|ipod/i.test(ua) && !(typeof window !== 'undefined' && (window as any).MSStream);
  const isSafari = /^((?!chrome|android|crios|fxios).)*safari/i.test(ua);
  const isAndroid = /android/i.test(ua);
  const isChromeAndroid = isAndroid && /chrome\//i.test(ua) && !/samsungbrowser|edg\//i.test(ua);
  const isSamsung = /samsungbrowser/i.test(ua);
  const isKakao = /kakaotalk/i.test(ua);
  const isLine = /\bline\//i.test(ua);
  const isFB = /fb_iab|fban|fbav|instagram/i.test(ua);
  const isInApp = isKakao || isLine || isFB;
  const isMobile = isIOS || isAndroid;

  useEffect(() => {
    // 이미 PWA로 실행 중이면 숨김
    const standalone =
      window.matchMedia('(display-mode: standalone)').matches ||
      (window.navigator as any).standalone === true;
    if (standalone) { setInstalled(true); return; }

    // 세션내 숨김 확인
    const dismissed = sessionStorage.getItem('pwa-banner-dismissed') === '1';
    if (dismissed) return;

    // 설치 완료 이벤트
    const onInstalled = () => { setInstalled(true); setShow(false); };
    window.addEventListener('pwa-installed', onInstalled);
    window.addEventListener('appinstalled', onInstalled);

    // 모바일이면 일단 배너 표시 (beforeinstallprompt 없어도 가이드로 대응)
    if (isMobile) {
      // 1.2초 뒤 표시 (페이지 로드 직후 너무 시끄럽지 않게)
      const t = setTimeout(() => setShow(true), 800);

      // Android Chrome/Samsung: beforeinstallprompt 대기
      const onBip = (e: Event) => {
        e.preventDefault();
        (window as any).__pwaInstallPrompt = e;
        setHasPrompt(true);
        setShow(true);
      };
      const onReady = () => {
        if ((window as any).__pwaInstallPrompt) {
          setHasPrompt(true);
          setShow(true);
        }
      };
      // 초기 체크 (index.html에서 이미 캐치된 경우)
      if ((window as any).__pwaInstallPrompt) setHasPrompt(true);

      window.addEventListener('beforeinstallprompt', onBip as EventListener);
      window.addEventListener('pwa-prompt-ready', onReady);

      return () => {
        clearTimeout(t);
        window.removeEventListener('beforeinstallprompt', onBip as EventListener);
        window.removeEventListener('pwa-prompt-ready', onReady);
        window.removeEventListener('pwa-installed', onInstalled);
        window.removeEventListener('appinstalled', onInstalled);
      };
    }

    return () => {
      window.removeEventListener('pwa-installed', onInstalled);
      window.removeEventListener('appinstalled', onInstalled);
    };
  // eslint-disable-next-line react-hooks/exhaustive-deps
  }, []);

  const dismiss = () => {
    setShow(false);
    setGuide(null);
    // 세션 단위로만 숨김 (새로고침/재방문 시 다시 노출)
    try { sessionStorage.setItem('pwa-banner-dismissed', '1'); } catch(_) {}
  };

  const install = async () => {
    // 카카오/라인/FB 인앱 브라우저면 외부 브라우저 열기 가이드
    if (isInApp) { setGuide('manual'); return; }
    // iOS: Safari 가이드
    if (isIOS) { setGuide(isSafari ? 'ios' : 'manual'); return; }
    // Android Chrome/Samsung: beforeinstallprompt 있으면 prompt, 없으면 가이드
    const prompt = (window as any).__pwaInstallPrompt;
    if (prompt && prompt.prompt) {
      try {
        prompt.prompt();
        const { outcome } = await prompt.userChoice;
        if (outcome === 'accepted') { setShow(false); setInstalled(true); }
      } catch(_) {}
      (window as any).__pwaInstallPrompt = null;
      setHasPrompt(false);
      return;
    }
    // 수동 가이드
    setGuide('android');
  };

  if (installed || !show) return null;

  // 브라우저별 가이드 내용
  const guideData: Record<string, { title: string; subtitle: string; steps: { step: string; emoji: string; title: string; desc: string; }[]; }> = {
    ios: {
      title: '홈 화면에 추가하기',
      subtitle: 'Safari 브라우저에서 진행하세요',
      steps: [
        { step: '1', emoji: '⬆️', title: '공유 버튼 탭', desc: '화면 하단 가운데 공유(□↑) 버튼을 누르세요' },
        { step: '2', emoji: '➕', title: '홈 화면에 추가', desc: '"홈 화면에 추가"를 선택하세요' },
        { step: '3', emoji: '✅', title: '추가 완료', desc: '오른쪽 상단 "추가"를 눌러 완료하세요' },
      ],
    },
    android: {
      title: '홈 화면에 추가하기',
      subtitle: isSamsung ? 'Samsung Internet' : 'Chrome 브라우저',
      steps: isSamsung ? [
        { step: '1', emoji: '☰', title: '메뉴 열기', desc: '하단 우측 메뉴(≡)를 누르세요' },
        { step: '2', emoji: '➕', title: '페이지 추가 → 홈 화면', desc: '"페이지 추가" → "홈 화면"을 선택' },
        { step: '3', emoji: '✅', title: '추가 완료', desc: '"추가"를 눌러 완료하세요' },
      ] : [
        { step: '1', emoji: '⋮', title: '메뉴 열기', desc: '우측 상단 점 세개(⋮) 버튼을 누르세요' },
        { step: '2', emoji: '📲', title: '앱 설치 / 홈 화면에 추가', desc: '"앱 설치" 또는 "홈 화면에 추가" 선택' },
        { step: '3', emoji: '✅', title: '추가 완료', desc: '"설치"를 눌러 완료하세요' },
      ],
    },
    manual: {
      title: '기본 브라우저에서 열어주세요',
      subtitle: isInApp ? '카카오톡/라인 내 브라우저에서는 설치가 제한됩니다' : '앱 설치',
      steps: [
        { step: '1', emoji: '⋮', title: '메뉴 열기', desc: '우측 상단 점 세개(⋮) 버튼을 누르세요' },
        { step: '2', emoji: '🌐', title: '다른 브라우저에서 열기', desc: '"Chrome / Safari에서 열기" 선택' },
        { step: '3', emoji: '📲', title: '앱 설치', desc: '열린 브라우저에서 설치 버튼을 누르세요' },
      ],
    },
  };

  const current = guide ? guideData[guide] : null;

  return (
    <>
      {/* 배너 */}
      {!guide && (
        <motion.div
          initial={{ y: 120, opacity: 0 }}
          animate={{ y: 0, opacity: 1 }}
          exit={{ y: 120, opacity: 0 }}
          className="fixed bottom-4 left-3 right-3 z-[500] max-w-sm mx-auto"
          style={{ paddingBottom: 'env(safe-area-inset-bottom, 0)' }}
        >
          <div className="bg-white rounded-[1.75rem] shadow-2xl border border-outline-variant/60 p-4 flex items-center gap-3">
            <div className="w-12 h-12 rounded-2xl overflow-hidden shrink-0 shadow-sm ring-1 ring-black/5 bg-white">
              <img src="/icons/icon-96x96.png" alt="LinkIn" className="w-full h-full object-cover" />
            </div>
            <div className="flex-1 min-w-0">
              <p className="font-black text-sm text-on-surface leading-tight">LinkIn 앱으로 설치</p>
              <p className="text-[11px] text-on-surface-variant mt-0.5">
                {isInApp ? '카카오톡 외부 브라우저에서 여세요' : hasPrompt ? '버튼 한 번 → 바탕화면에 자동 설치' : isIOS ? '공유 → 홈 화면에 추가 3단계' : '바탕화면에 앱 아이콘 추가하기'}
              </p>
            </div>
            <div className="flex items-center gap-2 shrink-0">
              <button onClick={install} className="bg-primary text-white px-4 py-2 rounded-xl text-xs font-bold flex items-center gap-1 shadow-md">
                <Download size={13} /> 설치
              </button>
              <button onClick={dismiss} className="w-7 h-7 flex items-center justify-center rounded-full hover:bg-surface-container-low text-outline">
                <X size={16} />
              </button>
            </div>
          </div>
        </motion.div>
      )}

      {/* 가이드 모달 */}
      {current && (
        <div className="fixed inset-0 z-[600] flex items-end justify-center">
          <div onClick={dismiss} className="absolute inset-0 bg-black/50 backdrop-blur-sm" />
          <motion.div
            initial={{ y: '100%' }} animate={{ y: 0 }}
            className="relative w-full max-w-md bg-white rounded-t-[2.5rem] px-6 pt-6 pb-10 space-y-5 shadow-2xl"
            style={{ paddingBottom: 'calc(env(safe-area-inset-bottom, 0) + 2.5rem)' }}
          >
            <div className="w-10 h-1 bg-outline-variant rounded-full mx-auto" />
            <div className="flex items-center gap-3">
              <div className="w-12 h-12 rounded-2xl overflow-hidden ring-1 ring-black/5 bg-white">
                <img src="/icons/icon-96x96.png" alt="LinkIn" className="w-full h-full object-cover" />
              </div>
              <div className="flex-1 min-w-0">
                <h3 className="text-base font-black">{current.title}</h3>
                <p className="text-xs text-on-surface-variant truncate">{current.subtitle}</p>
              </div>
              <button onClick={dismiss} className="p-2 rounded-full text-outline"><X size={20} /></button>
            </div>
            <div className="space-y-3">
              {current.steps.map((item) => (
                <div key={item.step} className="flex items-start gap-3 bg-surface-container-low rounded-2xl p-4">
                  <div className="w-8 h-8 bg-primary rounded-full flex items-center justify-center text-white font-black text-sm shrink-0">{item.step}</div>
                  <div className="flex-1 min-w-0">
                    <div className="flex items-center gap-1.5">
                      <span className="text-lg">{item.emoji}</span>
                      <p className="font-bold text-sm">{item.title}</p>
                    </div>
                    <p className="text-xs text-on-surface-variant mt-0.5">{item.desc}</p>
                  </div>
                </div>
              ))}
            </div>
            <button onClick={dismiss} className="w-full bg-primary text-white py-3.5 rounded-2xl font-bold">확인했어요</button>
          </motion.div>
        </div>
      )}
    </>
  );
};

const BottomNav = ({ currentView, setView, isAdmin }: { currentView: View; setView: (v: View) => void; isAdmin: boolean }) => (
  <nav className="fixed bottom-0 left-0 w-full bg-white pt-3 pb-8 px-2 flex justify-around items-center z-50 rounded-t-3xl shadow-[0_-10px_30px_rgba(0,0,0,0.08)] border-t border-surface-container-low">
    {[
      { id: 'home', icon: Home, label: '홈' },
      { id: 'create', icon: Plus, label: '만들기' },
      { id: 'scan', icon: Scan, label: '스캔' },
      { id: 'library', icon: LinkIcon, label: '보관함' },
      { id: 'shopping', icon: ShoppingBag, label: '쇼핑' },
      { id: 'diary', icon: Calendar, label: '기록' },
      ...(isAdmin ? [{ id: 'admin', icon: ShieldCheck, label: '관리자' }] : []),
    ].map((item) => (
      <button
        key={item.id}
        onClick={() => setView(item.id as View)}
        className={cn(
          'flex flex-col items-center justify-center px-3 py-2 rounded-2xl transition-all min-w-[60px]',
          currentView === item.id ? 'bg-primary/10 text-primary' : 'text-on-surface-variant hover:text-primary'
        )}
      >
        <item.icon size={22} strokeWidth={currentView === item.id ? 2.5 : 2} />
        <span className="text-[9px] font-bold mt-1">{item.label}</span>
      </button>
    ))}
  </nav>
);

// ─── LoginScreen ───────────────────────────────────────────────────────────
const LoginScreen = ({ sponsorUid = '' }: { sponsorUid?: string }) => {
  const { setUser } = useAuth();
  const [error, setError] = useState<string | null>(null);
  const [isSignUp, setIsSignUp] = useState(!!sponsorUid);
  // 공통
  const [password, setPassword] = useState('');
  const [loading, setLoading] = useState(false);
  // 로그인용: 아이디 (이메일도 허용)
  const [loginId, setLoginId] = useState('');
  // 회원가입용: 5필드
  const [displayName, setDisplayName] = useState('');
  const [username, setUsername] = useState('');
  const [phone, setPhone] = useState('');
  const [email, setEmail] = useState('');

  const handleEmailAuth = async (e: React.FormEvent) => {
    e.preventDefault();
    setError(null);
    setLoading(true);
    try {
      let data;
      if (isSignUp) {
        data = await apiRequest('POST', '/auth/register', {
          displayName: displayName.trim(),
          username: username.trim().toLowerCase(),
          phone: phone.replace(/[^0-9+]/g, ''),
          email: email.trim(),
          password,
          sponsorUid: sponsorUid || undefined,
        });
      } else {
        // 아이디(username) 또는 이메일 둘 다 허용
        data = await apiRequest('POST', '/auth/login', { username: loginId.trim(), password });
      }
      setToken(data.token);
      setUser(data.user);
    } catch (err: any) {
      setError(err.message || '인증에 실패했습니다.');
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="min-h-screen flex flex-col items-center justify-center p-6 bg-surface space-y-8">
      <div className="flex flex-col items-center space-y-4">
        <div className="w-20 h-20 rounded-3xl overflow-hidden shadow-xl ring-1 ring-black/5 bg-white">
          <img src="/icons/icon-192x192.png" alt="LinkIn" className="w-full h-full object-cover" />
        </div>
        <div className="text-center space-y-1">
          <h1 className="text-2xl font-extrabold tracking-tight text-primary">LinkIn</h1>
          <p className="text-xs text-on-surface-variant">링크 저장, QR 관리, 그리고 당신의 일기</p>
        </div>
      </div>

      <div className="w-full max-w-sm bg-white p-8 rounded-[2rem] shadow-sm border border-outline-variant space-y-6">
        {sponsorUid && (
          <div className="p-3 rounded-2xl bg-primary/5 border border-primary/20 text-center">
            <p className="text-[11px] font-bold text-primary">🎁 공유 링크로 가입 중</p>
            <p className="text-[10px] text-on-surface-variant mt-1">가입하면 초대자의 쇼핑 보관함을 그대로 이용할 수 있어요</p>
          </div>
        )}
        <h2 className="text-xl font-bold text-center">{isSignUp ? '회원가입' : '로그인'}</h2>

        <form onSubmit={handleEmailAuth} className="space-y-4">
          {isSignUp ? (
            <>
              <div className="space-y-1">
                <label className="text-[10px] font-bold text-outline ml-1">이름</label>
                <input
                  type="text"
                  value={displayName}
                  onChange={(e) => setDisplayName(e.target.value)}
                  placeholder="홍길동"
                  required
                  maxLength={30}
                  className="w-full bg-surface-container-low border-none rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary/20"
                />
              </div>
              <div className="space-y-1">
                <label className="text-[10px] font-bold text-outline ml-1">아이디 <span className="text-outline font-normal">(영문 소문자/숫자/_, 3~30자)</span></label>
                <input
                  type="text"
                  value={username}
                  onChange={(e) => setUsername(e.target.value.toLowerCase().replace(/[^a-z0-9_]/g, ''))}
                  placeholder="honggildong"
                  required
                  minLength={3}
                  maxLength={30}
                  autoComplete="username"
                  className="w-full bg-surface-container-low border-none rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary/20"
                />
              </div>
              <div className="space-y-1">
                <label className="text-[10px] font-bold text-outline ml-1">전화번호</label>
                <input
                  type="tel"
                  value={phone}
                  onChange={(e) => setPhone(e.target.value)}
                  placeholder="010-1234-5678"
                  required
                  autoComplete="tel"
                  className="w-full bg-surface-container-low border-none rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary/20"
                />
              </div>
              <div className="space-y-1">
                <label className="text-[10px] font-bold text-outline ml-1">이메일</label>
                <input
                  type="email"
                  value={email}
                  onChange={(e) => setEmail(e.target.value)}
                  placeholder="example@email.com"
                  required
                  autoComplete="email"
                  className="w-full bg-surface-container-low border-none rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary/20"
                />
              </div>
              <div className="space-y-1">
                <label className="text-[10px] font-bold text-outline ml-1">비밀번호 <span className="text-outline font-normal">(6자 이상)</span></label>
                <input
                  type="password"
                  value={password}
                  onChange={(e) => setPassword(e.target.value)}
                  placeholder="••••••••"
                  required
                  minLength={6}
                  autoComplete="new-password"
                  className="w-full bg-surface-container-low border-none rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary/20"
                />
              </div>
            </>
          ) : (
            <>
              <div className="space-y-1">
                <label className="text-[10px] font-bold text-outline ml-1">아이디 <span className="text-outline font-normal">(이메일도 가능)</span></label>
                <input
                  type="text"
                  value={loginId}
                  onChange={(e) => setLoginId(e.target.value)}
                  placeholder="honggildong"
                  required
                  autoComplete="username"
                  className="w-full bg-surface-container-low border-none rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary/20"
                />
              </div>
              <div className="space-y-1">
                <label className="text-[10px] font-bold text-outline ml-1">비밀번호</label>
                <input
                  type="password"
                  value={password}
                  onChange={(e) => setPassword(e.target.value)}
                  placeholder="••••••••"
                  required
                  autoComplete="current-password"
                  className="w-full bg-surface-container-low border-none rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary/20"
                />
              </div>
            </>
          )}

          {error && <p className="text-[10px] text-red-500 font-bold text-center">{error}</p>}

          <button
            type="submit"
            disabled={loading}
            className="w-full bg-primary text-white py-4 rounded-2xl font-bold shadow-lg hover:opacity-90 disabled:opacity-50 transition-all mt-2"
          >
            {loading ? '처리 중...' : isSignUp ? '가입하기' : '로그인'}
          </button>
        </form>

        <p className="text-center text-xs text-on-surface-variant">
          {isSignUp ? '이미 계정이 있으신가요?' : '계정이 없으신가요?'}
          <button onClick={() => setIsSignUp(!isSignUp)} className="ml-2 text-primary font-bold hover:underline">
            {isSignUp ? '로그인' : '회원가입'}
          </button>
        </p>
      </div>
    </div>
  );
};

// ─── PublicShopScreen ─────────────────────────────────────────────────────
const PublicShopScreen = ({ uid }: { uid: string }) => {
  const [data, setData] = useState<any | null>(null);
  const [loading, setLoading] = useState(true);
  const [err, setErr] = useState<string | null>(null);

  useEffect(() => {
    fetch(`/api/public/shop/${uid}`)
      .then(async (r) => {
        if (!r.ok) throw new Error((await r.json().catch(()=>({}))).error || '쇼핑 페이지를 찾을 수 없습니다.');
        return r.json();
      })
      .then(setData)
      .catch((e) => setErr(e.message))
      .finally(() => setLoading(false));
  }, [uid]);

  const goLogin = (signup: boolean) => {
    const url = `${window.location.origin}/?ref=${encodeURIComponent(uid)}${signup ? '&signup=1' : ''}`;
    window.location.href = url;
  };

  if (loading) return (
    <div className="min-h-screen flex items-center justify-center">
      <Loader2 className="animate-spin text-primary" />
    </div>
  );

  if (err || !data) return (
    <div className="min-h-screen flex flex-col items-center justify-center p-6 text-center space-y-4">
      <ShoppingBag size={64} className="text-outline/20" />
      <h2 className="text-xl font-black">쇼핑 페이지를 찾을 수 없습니다</h2>
      <p className="text-sm text-on-surface-variant">{err || '링크가 잘못되었거나 삭제된 페이지입니다.'}</p>
      <button onClick={() => (window.location.href = '/')} className="text-primary font-bold">홈으로 가기</button>
    </div>
  );

  const { owner, settings, products: list } = data;
  const featured = list.filter((p: any) => p.displayType === 'featured');
  const htmls = list.filter((p: any) => p.displayType === 'html');

  return (
    <>
    <PWAInstallBanner />
    <div className="pb-32 bg-[#C1D6CC]/30 min-h-screen">
      <header className="fixed top-0 w-full bg-[#007B83] z-50 px-6 py-4 text-white shadow-md flex justify-between items-center">
        <h1 className="text-xl font-extrabold tracking-tight flex items-center gap-2">
          <ShoppingBag size={24} /> {settings.shopName || '쇼핑'}
        </h1>
        <div className="flex gap-2">
          <button onClick={() => goLogin(true)} className="bg-white text-[#007B83] px-3 py-1.5 rounded-full text-xs font-bold shadow-sm">회원가입</button>
          <button onClick={() => goLogin(false)} className="bg-white/20 text-white px-3 py-1.5 rounded-full text-xs font-bold border border-white/30">로그인</button>
        </div>
      </header>

      <main className="pt-24 px-6 max-w-2xl mx-auto space-y-6">
        <div className="bg-white rounded-3xl p-5 shadow-sm border border-outline-variant flex items-center gap-4">
          <div className="w-16 h-16 rounded-2xl bg-primary/10 overflow-hidden flex items-center justify-center">
            {settings.shopIcon ? (
              <img src={settings.shopIcon} alt="icon" className="w-full h-full object-cover" referrerPolicy="no-referrer" />
            ) : (
              <ShoppingBag size={32} className="text-primary" />
            )}
          </div>
          <div className="flex-1 min-w-0">
            <p className="font-black text-lg truncate">{settings.shopName || '나의 쇼핑 보관함'}</p>
            <p className="text-xs text-on-surface-variant mt-1 break-words line-clamp-2">{settings.shopNotice || '제가 찜한 상품들을 구경해보세요!'}</p>
            <p className="text-[10px] text-outline mt-2">by {owner.displayName || '익명'}</p>
          </div>
        </div>

        <div className="bg-gradient-to-br from-orange-400 to-orange-500 text-white rounded-3xl p-5 shadow-md space-y-3">
          <p className="text-sm font-bold">🎁 지금 가입하면 이 쇼핑 보관함을 그대로 이용할 수 있어요</p>
          <p className="text-[11px] opacity-90">무료 회원도 초대자의 상품 리스트를 계속 볼 수 있습니다. 직접 관리하고 싶으면 요금제를 구독하세요.</p>
          <button onClick={() => goLogin(true)} className="w-full bg-white text-orange-600 py-3 rounded-2xl font-bold text-sm shadow-sm">무료 회원가입</button>
        </div>

        {htmls.length > 0 && (
          <div className="space-y-2">
            <p className="text-xs font-bold text-on-surface-variant uppercase tracking-widest">추천</p>
            <div className="flex gap-3 overflow-x-auto pb-2 -mx-6 px-6">
              {htmls.map((product: any) => (
                <div key={product.id} className="shrink-0 bg-white rounded-2xl overflow-hidden shadow-sm" dangerouslySetInnerHTML={{ __html: product.htmlCode || '' }} />
              ))}
            </div>
          </div>
        )}

        {featured.length > 0 ? (
          <div className="space-y-3">
            <p className="text-xs font-bold text-on-surface-variant uppercase tracking-widest">찜한 상품 ({featured.length})</p>
            <div className="grid grid-cols-2 gap-3">
              {featured.map((product: any) => (
                <a key={product.id} href={product.url} target="_blank" rel="noopener noreferrer" className="bg-white rounded-2xl overflow-hidden shadow-sm border border-outline-variant active:scale-[0.98] transition-transform">
                  <div className="aspect-square bg-surface-container-low overflow-hidden">
                    {product.image ? (
                      <img src={product.image} alt={product.title} className="w-full h-full object-cover" referrerPolicy="no-referrer" />
                    ) : (
                      <div className="w-full h-full flex items-center justify-center text-outline"><ShoppingBag size={40} /></div>
                    )}
                  </div>
                  <div className="p-3 space-y-1">
                    <p className="text-xs font-bold line-clamp-2 min-h-[32px]">{product.title}</p>
                    <p className="text-sm font-black text-primary">{product.price}</p>
                  </div>
                </a>
              ))}
            </div>
          </div>
        ) : htmls.length === 0 && (
          <div className="py-16 text-center space-y-3">
            <ShoppingBag size={48} className="text-outline/30 mx-auto" />
            <p className="text-sm text-on-surface-variant">아직 등록된 상품이 없어요.</p>
          </div>
        )}

        <div className="bg-white rounded-3xl p-5 shadow-sm border border-outline-variant space-y-3 text-center">
          <p className="text-sm font-bold">LinkIn에서 나만의 쇼핑 보관함을 만들어보세요</p>
          <div className="grid grid-cols-2 gap-3">
            <button onClick={() => goLogin(true)} className="bg-primary text-white py-3 rounded-2xl font-bold text-sm shadow-md">회원가입</button>
            <button onClick={() => goLogin(false)} className="bg-surface-container-low py-3 rounded-2xl font-bold text-sm border border-outline-variant">로그인</button>
          </div>
        </div>
      </main>
    </div>
    </>
  );
};

// ─── PublicPortfolioScreen ─────────────────────────────────────────────────
const PublicPortfolioScreen = ({ uid }: { uid: string }) => {
  const [portfolio, setPortfolio] = useState<Portfolio | null>(null);
  const [loading, setLoading] = useState(true);
  const profileRef = useRef<HTMLDivElement>(null);

  useEffect(() => {
    fetch(`/api/portfolio/${uid}`)
      .then((r) => r.json())
      .then((data) => { if (!data.error) setPortfolio(data); })
      .finally(() => setLoading(false));
  }, [uid]);

  const downloadImage = async () => {
    if (!profileRef.current) return;
    try {
      const dataUrl = await toPng(profileRef.current, { cacheBust: true, backgroundColor: '#f8fafb' });
      const link = document.createElement('a');
      link.download = `${portfolio?.name}_프로필.png`;
      link.href = dataUrl;
      link.click();
    } catch {
      alert('이미지 다운로드에 실패했습니다.');
    }
  };

  if (loading) return <div className="min-h-screen flex items-center justify-center"><Loader2 className="animate-spin text-primary" /></div>;

  if (!portfolio) return (
    <div className="min-h-screen flex flex-col items-center justify-center p-6 text-center space-y-4">
      <Briefcase size={64} className="text-outline/20" />
      <h2 className="text-xl font-black">프로필을 찾을 수 없습니다</h2>
      <p className="text-sm text-on-surface-variant">링크가 잘못되었거나 삭제된 프로필입니다.</p>
      <button onClick={() => (window.location.href = '/')} className="text-primary font-bold">홈으로 가기</button>
    </div>
  );

  return (
    <div className="min-h-screen bg-surface pb-20 overflow-x-hidden">
      <header className="bg-[#007B83] px-6 py-4 text-white shadow-md flex justify-between items-center">
        <h1 className="text-xl font-extrabold tracking-tight flex items-center gap-2">
          <Briefcase size={24} /> {portfolio.name}의 프로필
        </h1>
        <button onClick={downloadImage} className="bg-white/20 hover:bg-white/30 p-2 rounded-xl transition-all flex items-center gap-2 text-xs font-bold">
          <ImageIcon size={18} /> 이미지 저장
        </button>
      </header>

      <main ref={profileRef} className="px-6 max-w-2xl mx-auto space-y-8 py-8 bg-surface">
        <section className="bg-white rounded-[2.5rem] p-10 shadow-sm border border-white flex flex-col items-center text-center space-y-6">
          <div className="w-32 h-32 bg-surface-container-low rounded-full flex items-center justify-center overflow-hidden border-4 border-white shadow-xl">
            {portfolio.profileImage ? (
              <img src={portfolio.profileImage} alt={portfolio.name} className="w-full h-full object-cover" />
            ) : (
              <UserIcon size={64} className="text-outline/20" />
            )}
          </div>
          <div className="space-y-2">
            <h2 className="text-3xl font-black tracking-tight text-on-surface">{portfolio.name}</h2>
            <p className="text-lg font-bold text-primary">{portfolio.title}</p>
            <p className="text-sm text-on-surface-variant font-medium max-w-md mx-auto leading-relaxed">{portfolio.bio}</p>
          </div>
          <div className="flex flex-wrap justify-center gap-3">
            {portfolio.phone && (
              <a href={`tel:${portfolio.phone}`} className="flex items-center gap-2 bg-surface-container-low px-4 py-2 rounded-full text-xs font-bold text-on-surface-variant hover:bg-primary/10 hover:text-primary transition-colors">
                <Phone size={14} /> {portfolio.phone}
              </a>
            )}
            {portfolio.phones?.map((p, i) => p && (
              <a key={i} href={`tel:${p}`} className="flex items-center gap-2 bg-surface-container-low px-4 py-2 rounded-full text-xs font-bold text-on-surface-variant hover:bg-primary/10 hover:text-primary transition-colors">
                <Phone size={14} /> {p}
              </a>
            ))}
            {portfolio.email && (
              <a href={`mailto:${portfolio.email}`} className="flex items-center gap-2 bg-surface-container-low px-4 py-2 rounded-full text-xs font-bold text-on-surface-variant hover:bg-primary/10 hover:text-primary transition-colors">
                <Mail size={14} /> {portfolio.email}
              </a>
            )}
            {portfolio.address && (
              <div className="flex items-center gap-2 bg-surface-container-low px-4 py-2 rounded-full text-xs font-bold text-on-surface-variant">
                <Home size={14} /> {portfolio.address}
              </div>
            )}
            {portfolio.homepage && (
              <a href={portfolio.homepage} target="_blank" rel="noopener noreferrer" className="flex items-center gap-2 bg-surface-container-low px-4 py-2 rounded-full text-xs font-bold text-on-surface-variant hover:bg-primary/10 hover:text-primary transition-colors">
                <Globe size={14} /> 홈페이지
              </a>
            )}
          </div>
        </section>

        {portfolio.skills && portfolio.skills.length > 0 && (
          <section className="space-y-4">
            <h3 className="text-lg font-black px-2 flex items-center gap-2"><Star size={20} className="text-primary" /> 보유 기술</h3>
            <div className="flex flex-wrap gap-2">
              {portfolio.skills.map((skill, i) => (
                <span key={i} className="bg-white px-4 py-2 rounded-2xl text-xs font-bold shadow-sm border border-white">{skill}</span>
              ))}
            </div>
          </section>
        )}

        {portfolio.experience && portfolio.experience.length > 0 && (
          <section className="space-y-4">
            <h3 className="text-lg font-black px-2 flex items-center gap-2"><Briefcase size={20} className="text-primary" /> 경력 사항</h3>
            <div className="space-y-4">
              {portfolio.experience.map((exp, i) => (
                <div key={i} className="bg-white p-6 rounded-3xl shadow-sm border border-white space-y-2">
                  <div className="flex justify-between items-start">
                    <div>
                      <h4 className="font-black text-on-surface">{exp.role}</h4>
                      <p className="text-sm font-bold text-primary">{exp.company}</p>
                    </div>
                    <span className="text-[10px] font-bold text-outline bg-surface-container-low px-2 py-1 rounded-lg">{exp.period}</span>
                  </div>
                  <p className="text-xs text-on-surface-variant leading-relaxed">{exp.description}</p>
                </div>
              ))}
            </div>
          </section>
        )}

        {portfolio.education && portfolio.education.length > 0 && (
          <section className="space-y-4">
            <h3 className="text-lg font-black px-2 flex items-center gap-2"><FileText size={20} className="text-primary" /> 학력 사항</h3>
            <div className="space-y-4">
              {portfolio.education.map((edu, i) => (
                <div key={i} className="bg-white p-6 rounded-3xl shadow-sm border border-white flex justify-between items-center">
                  <div>
                    <h4 className="font-black text-on-surface">{edu.school}</h4>
                    <p className="text-xs font-bold text-primary">{edu.degree}</p>
                  </div>
                  <span className="text-[10px] font-bold text-outline bg-surface-container-low px-2 py-1 rounded-lg">{edu.period}</span>
                </div>
              ))}
            </div>
          </section>
        )}
      </main>

      <footer className="mt-12 text-center pb-12">
        <p className="text-[10px] font-bold text-outline uppercase tracking-widest">Powered by LinkIn Business Card</p>
      </footer>
    </div>
  );
};

// ─── Main App ──────────────────────────────────────────────────────────────
export default function App() {
  const { user, role, subscription, loading } = useAuth();
  const [view, setView] = useState<View>('home');
  const [items, setItems] = useState<LinkQR[]>([]);
  const [products, setProducts] = useState<Product[]>([]);
  const [stats, setStats] = useState<Stats | null>(null);
  const [editingItem, setEditingItem] = useState<LinkQR | null>(null);
  const [createMode, setCreateMode] = useState<'qr' | 'link'>('qr');

  useEffect(() => {
    const params = new URLSearchParams(window.location.search);
    const viewParam = params.get('view') as View;
    if (viewParam && ['home', 'create', 'scan', 'library', 'diary', 'admin', 'settings', 'pricing', 'shopping'].includes(viewParam)) {
      setView(viewParam);
    }
  }, []);

  useEffect(() => {
    if (view !== 'create') { setEditingItem(null); setCreateMode('qr'); }
  }, [view]);

  // Load QRs
  useEffect(() => {
    if (!user) return;
    apiRequest('GET', '/qrs').then(setItems).catch(console.error);
  }, [user]);

  // Load Products
  useEffect(() => {
    if (!user) return;
    apiRequest('GET', '/products').then(setProducts).catch(console.error);
  }, [user]);

  // Load Stats (admin only)
  useEffect(() => {
    if (role !== 'admin') return;
    apiRequest('GET', '/stats').then(setStats).catch(console.error);
  }, [role]);

  // Poll for updates every 30 seconds
  useEffect(() => {
    if (!user) return;
    const interval = setInterval(() => {
      apiRequest('GET', '/qrs').then(setItems).catch(console.error);
      apiRequest('GET', '/products').then(setProducts).catch(console.error);
    }, 30000);
    return () => clearInterval(interval);
  }, [user]);

  if (loading) return (
    <div className="min-h-screen flex items-center justify-center bg-surface">
      <motion.div animate={{ rotate: 360 }} transition={{ repeat: Infinity, duration: 1 }} className="w-8 h-8 border-4 border-primary border-t-transparent rounded-full" />
    </div>
  );

  const params = new URLSearchParams(window.location.search);
  const publicUid = params.get('uid');
  const refUid = params.get('ref') || '';
  const isPublicPortfolio = params.get('view') === 'portfolio' && publicUid;
  const isPublicShop = params.get('view') === 'public-shop' && publicUid;
  if (isPublicPortfolio) return <PublicPortfolioScreen uid={publicUid} />;
  if (isPublicShop) return <PublicShopScreen uid={publicUid} />;

  if (!user) return (<><PWAInstallBanner /><LoginScreen sponsorUid={refUid} /></>);

  const isAdmin = role === 'admin';

  const refreshItems = () => {
    apiRequest('GET', '/qrs').then(setItems).catch(console.error);
    apiRequest('GET', '/products').then(setProducts).catch(console.error);
  };

  return (
    <div className="min-h-screen bg-surface font-sans">
      <AnimatePresence mode="wait">
        {view === 'home' && <HomeScreen key="home" viewKey="home" items={items} setView={setView} setCreateMode={setCreateMode} user={user} />}
        {view === 'create' && <CreateScreen key="create" viewKey="create" onBack={() => setView('home')} initialData={editingItem} setView={setView} initialMode={createMode} itemCount={items.length} onSaved={refreshItems} />}
        {view === 'scan' && <ScanScreen key="scan" viewKey="scan" onBack={() => setView('home')} onSaved={refreshItems} />}
        {view === 'library' && <LibraryScreen key="library" viewKey="library" items={items} setView={setView} setEditingItem={setEditingItem} onRefresh={refreshItems} />}
        {view === 'diary' && <DiaryScreen key="diary" viewKey="diary" items={items} onRefresh={refreshItems} />}
        {view === 'shopping' && <ShoppingScreen key="shopping" viewKey="shopping" products={products} onRefresh={refreshItems} />}
        {view === 'portfolio' && <PortfolioScreen key="portfolio" viewKey="portfolio" user={user} />}
        {view === 'admin' && isAdmin && <AdminScreen key="admin" viewKey="admin" stats={stats} />}
        {view === 'settings' && <SettingsScreen key="settings" viewKey="settings" user={user} onBack={() => setView('home')} setView={setView} />}
        {view === 'pricing' && <PricingScreen key="pricing" viewKey="pricing" onBack={() => setView('settings')} />}
      </AnimatePresence>
      <BottomNav currentView={view} setView={setView} isAdmin={isAdmin} />
      <PWAInstallBanner />
    </div>
  );
}

// ─── HomeScreen ────────────────────────────────────────────────────────────
const HomeScreen = ({ items, setView, viewKey, setCreateMode, user }: { items: LinkQR[]; setView: (v: View) => void; viewKey: string; setCreateMode: (m: 'qr' | 'link') => void; user: any }) => {
  const recentItems = items.slice(0, 5);
  const favorites = items.filter((i) => i.isFavorite);

  return (
    <motion.div key={viewKey} initial={{ opacity: 0 }} animate={{ opacity: 1 }} exit={{ opacity: 0 }} className="pb-32">
      <header className="fixed top-0 w-full bg-[#007B83] z-50 flex justify-between items-center px-6 py-4 text-white shadow-md">
        <div className="flex items-center gap-3">
          <div className="w-10 h-10 rounded-full overflow-hidden bg-white/20 border-2 border-white/30 flex items-center justify-center">
            {user?.photoURL ? (
              <img src={user.photoURL} alt="Profile" className="w-full h-full object-cover" />
            ) : (
              <UserIcon size={20} className="text-white" />
            )}
          </div>
          <span className="text-xl font-extrabold tracking-tight">LinkIn</span>
        </div>
        <div className="flex gap-2">
          <button onClick={() => setView('settings')} className="p-2 rounded-full hover:bg-white/10 transition-colors">
            <Settings size={24} />
          </button>
        </div>
      </header>

      <main className="pt-24 px-6 max-w-2xl mx-auto space-y-8">
        <section className="grid grid-cols-2 gap-4">
          <button onClick={() => { setCreateMode('qr'); setView('create'); }} className="flex flex-col items-start justify-between p-5 bg-primary text-white rounded-3xl shadow-lg hover:opacity-90 transition-all aspect-square">
            <div className="w-12 h-12 rounded-2xl bg-white/20 flex items-center justify-center"><Plus size={28} /></div>
            <div className="text-left"><p className="text-sm font-bold">QR 만들기</p><p className="text-[10px] opacity-70">URL, WiFi, 연락처 등</p></div>
          </button>
          <button onClick={() => { setCreateMode('link'); setView('create'); }} className="flex flex-col items-start justify-between p-5 bg-tertiary text-white rounded-3xl shadow-lg hover:opacity-90 transition-all aspect-square">
            <div className="w-12 h-12 rounded-2xl bg-white/20 flex items-center justify-center"><LinkIcon size={28} /></div>
            <div className="text-left"><p className="text-sm font-bold">링크 저장</p><p className="text-[10px] opacity-70">단순 URL 보관함</p></div>
          </button>
          <button onClick={() => setView('scan')} className="flex flex-col items-start justify-between p-5 bg-secondary text-white rounded-3xl shadow-lg hover:opacity-90 transition-all aspect-square">
            <div className="w-12 h-12 rounded-2xl bg-white/20 flex items-center justify-center"><Scan size={28} /></div>
            <div className="text-left"><p className="text-sm font-bold">QR 스캔</p><p className="text-[10px] opacity-70">카메라로 즉시 인식</p></div>
          </button>
          <button onClick={() => setView('shopping')} className="flex flex-col items-start justify-between p-5 bg-orange-500 text-white rounded-3xl shadow-lg hover:opacity-90 transition-all aspect-square">
            <div className="w-12 h-12 rounded-2xl bg-white/20 flex items-center justify-center"><ShoppingBag size={28} /></div>
            <div className="text-left"><p className="text-sm font-bold">쇼핑</p><p className="text-[10px] opacity-70">쿠팡 파트너스 관리</p></div>
          </button>
          <button onClick={() => setView('portfolio')} className="flex flex-col items-start justify-between p-5 bg-indigo-500 text-white rounded-3xl shadow-lg hover:opacity-90 transition-all aspect-square">
            <div className="w-12 h-12 rounded-2xl bg-white/20 flex items-center justify-center"><Briefcase size={28} /></div>
            <div className="text-left"><p className="text-sm font-bold">나의 프로필</p><p className="text-[10px] opacity-70">나의 이력서 & 프로필</p></div>
          </button>
          <button onClick={() => setView('library')} className="flex flex-col items-start justify-between p-5 bg-surface-container-highest text-on-surface rounded-3xl shadow-sm hover:bg-surface-container-high transition-all aspect-square border border-outline-variant">
            <div className="w-12 h-12 rounded-2xl bg-secondary/10 flex items-center justify-center text-secondary"><LinkIcon size={28} /></div>
            <div className="text-left"><p className="text-sm font-bold">보관함</p><p className="text-[10px] text-on-surface-variant">저장된 모든 자산 관리</p></div>
          </button>
        </section>

        {favorites.length > 0 && (
          <section>
            <div className="flex items-center justify-between mb-4">
              <h3 className="text-lg font-bold flex items-center gap-2"><Star size={20} className="text-tertiary fill-tertiary" /> 즐겨찾기</h3>
            </div>
            <div className="flex gap-4 overflow-x-auto pb-2 no-scrollbar">
              {favorites.map((item) => (
                <button key={item.id} onClick={() => window.open(item.content, '_blank')} className="bg-surface-container-lowest p-4 rounded-3xl min-w-[160px] shadow-sm border border-outline-variant space-y-3 text-left hover:scale-[1.02] transition-transform">
                  <div className="w-full aspect-square bg-surface-container-low rounded-2xl flex items-center justify-center">
                    <QRCodeSVG value={item.content || 'LinkIn'} size={100} fgColor={item.qrColor} />
                  </div>
                  <div>
                    <p className="text-xs font-bold truncate">{item.title}</p>
                    <p className="text-[10px] text-primary truncate">{item.content}</p>
                  </div>
                </button>
              ))}
            </div>
          </section>
        )}

        <section>
          <div className="flex items-center justify-between mb-4">
            <h3 className="text-lg font-bold">최근 활동</h3>
            <button onClick={() => setView('library')} className="text-primary text-sm font-bold">전체 보기</button>
          </div>
          <div className="space-y-3">
            {recentItems.map((item) => (
              <div key={item.id} className="bg-surface-container-lowest p-4 rounded-2xl flex gap-4 items-center shadow-sm hover:bg-surface-container-low transition-all cursor-pointer" onClick={() => window.open(item.content, '_blank')}>
                <div className="w-14 h-14 rounded-xl bg-surface-container-high flex items-center justify-center shrink-0">
                  {item.qrColor === '#000000' ? <LinkIcon size={20} className="text-primary" /> : <QRCodeSVG value={item.content || 'LinkIn'} size={40} fgColor={item.qrColor} />}
                </div>
                <div className="flex-1 min-w-0">
                  <h4 className="font-bold text-sm truncate">{item.title}</h4>
                  <p className="text-[10px] text-primary truncate">{item.content}</p>
                  <div className="flex items-center gap-2 mt-1">
                    <span className="text-[9px] font-bold px-1.5 py-0.5 bg-surface-container-high rounded text-outline">{item.category}</span>
                    <span className="text-[9px] text-on-surface-variant">{format(parseDate(item.createdAt), 'MM.dd HH:mm', { locale: ko })}</span>
                  </div>
                </div>
                <div className="flex flex-col items-end gap-1">
                  <ExternalLink size={16} className="text-outline" />
                  <span className="text-[10px] text-outline font-bold">{item.clickCount}</span>
                </div>
              </div>
            ))}
          </div>
        </section>
      </main>
    </motion.div>
  );
};

// ─── CreateScreen ──────────────────────────────────────────────────────────
const CreateScreen = ({ onBack, viewKey, initialData, setView, initialMode = 'qr', itemCount, onSaved }: { onBack: () => void; viewKey: string; initialData?: LinkQR | null; setView: (v: View) => void; initialMode?: 'qr' | 'link'; itemCount: number; onSaved: () => void }) => {
  const { subscription } = useAuth();
  const [type, setType] = useState<LinkQR['type']>(initialData?.type || 'url');
  const [title, setTitle] = useState(initialData?.title || '');
  const [content, setContent] = useState(initialData?.content || '');
  const [description, setDescription] = useState(initialData?.description || '');
  const [category, setCategory] = useState(initialData?.category || '일반');
  const [qrColor, setQrColor] = useState(initialData?.qrColor || '#006067');
  const [loading, setLoading] = useState(false);
  const [mode, setMode] = useState<'qr' | 'link'>(initialData ? (initialData.qrColor === '#000000' ? 'link' : 'qr') : initialMode);
  const [vcard, setVcard] = useState(initialData?.vcard || { name: '', phone: '', email: '', org: '', job: '', url: '' });

  useEffect(() => { if (!initialData) setCategory('일반'); }, [mode, initialData]);

  const generateVCard = (data: typeof vcard) =>
    `BEGIN:VCARD\nVERSION:3.0\nFN:${data.name}\nORG:${data.org}\nTITLE:${data.job}\nTEL;TYPE=CELL:${data.phone}\nEMAIL:${data.email}\nURL:${data.url}\nEND:VCARD`;

  const handleSave = async () => {
    if (!title) return alert('제목을 입력해주세요.');
    if (!initialData) {
      const limits: Record<string, number> = { free: 20, basic: 50, pro: 100, unlimited: Infinity };
      const currentLimit = limits[subscription.plan] ?? 20;
      if (itemCount >= currentLimit && subscription.status !== 'manual') {
        if (confirm(`현재 요금제(${subscription.plan})의 저장 한도(${currentLimit}개)에 도달했습니다. 요금제를 업그레이드하시겠습니까?`)) setView('pricing');
        return;
      }
    }

    let finalContent = content;
    if (type === 'vcard') {
      if (!vcard.name || !vcard.phone) return alert('이름과 전화번호는 필수입니다.');
      finalContent = generateVCard(vcard);
    } else if (!content) {
      return alert('내용을 입력해주세요.');
    }
    if (finalContent.length > 2000) return alert('내용이 너무 깁니다. (최대 2000자)');

    setLoading(true);
    try {
      const payload: any = {
        type: mode === 'link' ? 'url' : type,
        title,
        content: finalContent,
        description,
        category,
        qrColor: mode === 'link' ? '#000000' : qrColor,
        qrStyle: 'square',
        tags: [],
        isFavorite: false,
      };
      if (type === 'vcard') payload.vcard = vcard;

      if (initialData) {
        await apiRequest('PUT', `/qrs/${initialData.id}`, { ...payload, isFavorite: initialData.isFavorite });
        alert('수정되었습니다.');
      } else {
        await apiRequest('POST', '/qrs', payload);
        alert('보관함에 저장되었습니다.');
      }
      onSaved();
      setView('library');
    } catch (err: any) {
      alert(err.message || '저장에 실패했습니다.');
    } finally {
      setLoading(false);
    }
  };

  return (
    <motion.div key={viewKey} initial={{ opacity: 0, x: 20 }} animate={{ opacity: 1, x: 0 }} exit={{ opacity: 0, x: -20 }} className="pb-40">
      <header className="fixed top-0 w-full bg-[#007B83] z-50 flex justify-between items-center px-6 py-4 text-white shadow-md">
        <div className="flex items-center gap-4">
          <button onClick={onBack} className="p-2 rounded-full hover:bg-white/10 transition-colors"><ArrowLeft size={24} /></button>
          <h1 className="text-xl font-extrabold tracking-tight">{initialData ? '수정하기' : mode === 'qr' ? 'QR 만들기' : '링크 저장'}</h1>
        </div>
        <button onClick={handleSave} disabled={loading} className="bg-white text-[#007B83] px-6 py-2 rounded-xl font-bold hover:bg-white/90 disabled:opacity-50 transition-all shadow-md">
          {loading ? '저장 중...' : initialData ? '수정 완료' : '저장'}
        </button>
      </header>

      <main className="pt-24 px-6 max-w-2xl mx-auto space-y-8">
        <div className="flex bg-surface-container-low rounded-2xl p-1">
          <button onClick={() => setMode('qr')} className={cn('flex-1 py-3 rounded-xl text-sm font-bold transition-all', mode === 'qr' ? 'bg-white shadow-sm text-primary' : 'text-on-surface-variant')}>QR 코드 생성</button>
          <button onClick={() => setMode('link')} className={cn('flex-1 py-3 rounded-xl text-sm font-bold transition-all', mode === 'link' ? 'bg-white shadow-sm text-primary' : 'text-on-surface-variant')}>단순 링크 저장</button>
        </div>

        <section className="space-y-6">
          {mode === 'qr' && (
            <div className="flex gap-2 overflow-x-auto pb-2 no-scrollbar">
              {['url', 'text', 'vcard', 'wifi'].map((t) => (
                <button key={t} onClick={() => setType(t as any)} className={cn('px-4 py-2 rounded-full text-xs font-bold whitespace-nowrap transition-all border', type === t ? 'bg-primary text-white border-primary shadow-md' : 'bg-white text-on-surface-variant border-outline-variant')}>
                  {t === 'vcard' ? '디지털 프로필' : t.toUpperCase()}
                </button>
              ))}
            </div>
          )}

          <div className="bg-surface-container-lowest p-6 rounded-3xl shadow-sm space-y-6 border border-outline-variant">
            <div className="space-y-2">
              <label className="text-xs font-bold text-on-surface-variant">제목</label>
              <input value={title} onChange={(e) => setTitle(e.target.value)} type="text" placeholder="예: 나의 블로그, 회사 와이파이" className="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary/20" />
            </div>

            {type === 'vcard' && mode === 'qr' ? (
              <div className="space-y-4">
                <p className="text-xs font-bold text-primary">프로필 정보 입력</p>
                <div className="grid grid-cols-2 gap-3">
                  <input value={vcard.name} onChange={(e) => setVcard({ ...vcard, name: e.target.value })} placeholder="이름 *" className="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm" />
                  <input value={vcard.phone} onChange={(e) => setVcard({ ...vcard, phone: e.target.value })} placeholder="전화번호 *" className="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm" />
                </div>
                <input value={vcard.email} onChange={(e) => setVcard({ ...vcard, email: e.target.value })} placeholder="이메일" className="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm" />
                <div className="grid grid-cols-2 gap-3">
                  <input value={vcard.org} onChange={(e) => setVcard({ ...vcard, org: e.target.value })} placeholder="회사/조직" className="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm" />
                  <input value={vcard.job} onChange={(e) => setVcard({ ...vcard, job: e.target.value })} placeholder="직책" className="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm" />
                </div>
                <input value={vcard.url} onChange={(e) => setVcard({ ...vcard, url: e.target.value })} placeholder="웹사이트 (https://...)" className="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm" />
              </div>
            ) : (
              <div className="space-y-2">
                <label className="text-xs font-bold text-on-surface-variant">{mode === 'link' || type === 'url' ? 'URL 주소' : '내용'}</label>
                <textarea value={content} onChange={(e) => setContent(e.target.value)} placeholder={mode === 'link' || type === 'url' ? 'https://...' : '텍스트 내용을 입력하세요 (최대 2000자)'} rows={type === 'text' ? 6 : 3} className="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary/20 resize-none" />
                {type === 'text' && <p className="text-[10px] text-right text-outline">{content.length} / 2000</p>}
              </div>
            )}

            <div className="grid grid-cols-2 gap-4">
              <div className="space-y-2">
                <label className="text-xs font-bold text-on-surface-variant">카테고리</label>
                <select value={category} onChange={(e) => setCategory(e.target.value)} className="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary/20 appearance-none">
                  <option>일반</option><option>업무</option><option>개인</option><option>쇼핑</option><option>기타</option>
                </select>
              </div>
              {mode === 'qr' && (
                <div className="space-y-2">
                  <label className="text-xs font-bold text-on-surface-variant">QR 색상</label>
                  <input type="color" value={qrColor} onChange={(e) => setQrColor(e.target.value)} className="w-full h-[46px] bg-surface-container-low border-none rounded-xl px-2 py-1" />
                </div>
              )}
            </div>
          </div>
        </section>

        {mode === 'qr' && (
          <section className="flex flex-col items-center gap-4 p-8 bg-white rounded-3xl shadow-inner border border-surface-container-low">
            <p className="text-[10px] font-bold uppercase tracking-widest text-outline">실시간 미리보기</p>
            <div className="p-4 bg-white rounded-2xl shadow-sm border border-outline-variant">
              <QRCodeSVG value={type === 'vcard' ? generateVCard(vcard) : (content || 'LinkIn')} size={180} fgColor={qrColor} />
            </div>
            <p className="text-xs text-on-surface-variant text-center">{type === 'vcard' ? '스캔 시 연락처에 바로 저장됩니다.' : '저장 전 QR 코드가 올바르게 작동하는지 확인하세요.'}</p>
          </section>
        )}
      </main>
    </motion.div>
  );
};

// generateVCard helper (module scope)
function generateVCard(vcard: { name: string; phone: string; email: string; org: string; job: string; url: string }) {
  return `BEGIN:VCARD\nVERSION:3.0\nFN:${vcard.name}\nORG:${vcard.org}\nTITLE:${vcard.job}\nTEL;TYPE=CELL:${vcard.phone}\nEMAIL:${vcard.email}\nURL:${vcard.url}\nEND:VCARD`;
}

// ─── ScanScreen ─────────────────────────────────────────────────────────────
const ScanScreen = ({ onBack, onSaved }: {
  onBack: () => void; viewKey?: string; onSaved: () => void;
}) => {
  const [phase,      setPhase]      = useState<'idle'|'loading'|'scanning'|'error'|'result'>('idle');
  const [result,     setResult]     = useState<string|null>(null);
  const [camErr,     setCamErr]     = useState<string|null>(null);
  const [saving,     setSaving]     = useState(false);
  const [saveMsg,    setSaveMsg]    = useState<string|null>(null);
  const [dbg,        setDbg]        = useState<string[]>([]);
  const [showLog,    setShowLog]    = useState(false);
  const [facingMode, setFacingMode] = useState<'environment'|'user'>('environment');
  const [scanCount,  setScanCount]  = useState(0);

  const videoRef   = useRef<HTMLVideoElement>(null);
  const canvasRef  = useRef<HTMLCanvasElement>(null);
  const streamRef  = useRef<MediaStream|null>(null);
  const rafRef     = useRef<number>(0);
  const activeRef  = useRef(false);
  const tokenRef   = useRef(0);
  const qrScannerRef = useRef<any>(null);  // qr-scanner instance

  const log = (msg: string) => {
    console.log('[QR]', msg);
    setDbg(prev => [`${new Date().toISOString().slice(11,19)} ${msg}`, ...prev].slice(0, 80));
  };

  const stopAll = useCallback(() => {
    activeRef.current = false;
    tokenRef.current  = -1;
    cancelAnimationFrame(rafRef.current);
    // qr-scanner 인스턴스 정지
    if (qrScannerRef.current) {
      try { qrScannerRef.current.stop(); qrScannerRef.current.destroy(); } catch(_) {}
      qrScannerRef.current = null;
    }
    if (streamRef.current) {
      streamRef.current.getTracks().forEach(t => t.stop());
      streamRef.current = null;
    }
    const v = videoRef.current;
    if (v) { try { v.srcObject = null; v.pause(); } catch(_) {} }
  }, []);

  const handleResult = useCallback((text: string) => {
    stopAll();
    setResult(text);
    setPhase('result');
    setScanCount(c => c + 1);
  }, [stopAll]);

  const startScanner = useCallback(async (face: 'environment'|'user' = 'environment') => {
    stopAll();
    setFacingMode(face);
    const myToken = Date.now();
    tokenRef.current = myToken;
    activeRef.current = true;
    setPhase('loading');
    setCamErr(null);
    setResult(null);
    setDbg([]);
    log(`카메라 시작 (${face})`);

    // ── 1. 카메라 획득 ─────────────────────────────────────────────────────
    let stream: MediaStream;
    try {
      stream = await navigator.mediaDevices.getUserMedia({
        video: { facingMode: { ideal: face }, width: { ideal: 1280 }, height: { ideal: 720 } },
        audio: false,
      });
    } catch(e: any) {
      if (tokenRef.current !== myToken) return;
      const name = String(e?.name ?? '');
      const msg  = String(e?.message ?? e).slice(0, 60);
      log('❌ 카메라 오류: ' + name + ' ' + msg);
      if (name === 'NotAllowedError' || name === 'PermissionDeniedError') {
        setCamErr('카메라 권한을 허용해 주세요');
      } else if (name === 'NotFoundError') {
        setCamErr('카메라를 찾을 수 없습니다');
      } else if (name === 'NotReadableError') {
        setCamErr('카메라가 다른 앱에서 사용 중입니다');
      } else {
        setCamErr('카메라 오류: ' + (name || msg).slice(0, 40));
      }
      setPhase('error');
      return;
    }
    if (tokenRef.current !== myToken) { stream.getTracks().forEach(t => t.stop()); return; }

    streamRef.current = stream;
    const vid = videoRef.current!;
    vid.srcObject = stream;
    vid.setAttribute('playsinline', 'true');
    vid.setAttribute('webkit-playsinline', 'true');
    vid.muted = true;
    try { await vid.play(); } catch(e: any) { log('video.play 오류: ' + String(e).slice(0,40)); }

    // 비디오 준비 대기
    await new Promise<void>(resolve => {
      if (vid.readyState >= 2) { resolve(); return; }
      const onReady = () => { vid.removeEventListener('loadeddata', onReady); resolve(); };
      vid.addEventListener('loadeddata', onReady);
      setTimeout(resolve, 3000);
    });
    if (tokenRef.current !== myToken) return;

    const track = stream.getVideoTracks()[0];
    const settings = track?.getSettings?.() ?? {};
    log(`카메라 연결: ${settings.width??'?'}x${settings.height??'?'}`);
    setPhase('scanning');

    // ── 2. BarcodeDetector (네이티브 – Chrome Android 등) ──────────────────
    const BD = (window as any).BarcodeDetector;
    if (typeof BD !== 'undefined') {
      try {
        const formats = await BD.getSupportedFormats?.() ?? ['qr_code'];
        if (formats.includes('qr_code')) {
          log('✅ BarcodeDetector 사용');
          const detector = new BD({ formats: ['qr_code'] });
          const bdLoop = async () => {
            if (!activeRef.current || tokenRef.current !== myToken) return;
            if (vid.readyState >= 2 && vid.videoWidth > 0) {
              try {
                const codes: any[] = await detector.detect(vid);
                if (codes.length > 0 && codes[0].rawValue) {
                  log('✅ BarcodeDetector 감지: ' + codes[0].rawValue.slice(0,60));
                  handleResult(codes[0].rawValue);
                  return;
                }
              } catch(e: any) {
                // 감지 실패는 무시하고 계속
              }
            }
            rafRef.current = requestAnimationFrame(bdLoop);
          };
          rafRef.current = requestAnimationFrame(bdLoop);
          return;
        }
      } catch(e) {
        log('BarcodeDetector 초기화 실패: ' + String(e).slice(0,40));
      }
    }

    // ── 3. jsQR (Canvas 기반) ────────────────────────────────────────────────
    let jsQRFn: ((data: Uint8ClampedArray, width: number, height: number, opts?: any) => any) | null = null;
    try {
      const mod: any = await import('jsqr');
      jsQRFn = mod.default ?? mod;
      if (typeof jsQRFn !== 'function') jsQRFn = null;
      if (jsQRFn) log('✅ jsQR 로드 완료');
      else log('⚠️ jsQR export 형식 오류');
    } catch(e) {
      log('jsQR 로드 실패: ' + String(e).slice(0,40));
    }

    if (jsQRFn) {
      if (tokenRef.current !== myToken) return;
      const cvs = document.createElement('canvas');
      canvasRef.current = cvs;
      log('jsQR 루프 시작');
      const loop = () => {
        if (!activeRef.current || tokenRef.current !== myToken) return;
        try {
          if (vid.readyState >= 2 && vid.videoWidth > 0 && vid.videoHeight > 0) {
            const vw = vid.videoWidth, vh = vid.videoHeight;
            const side = Math.floor(Math.min(vw, vh) * 0.85);
            const sx = Math.floor((vw - side) / 2), sy = Math.floor((vh - side) / 2);
            const dw = Math.min(side, 640), dh = dw;
            cvs.width = dw; cvs.height = dh;
            const ctx = cvs.getContext('2d', { willReadFrequently: true });
            if (ctx && jsQRFn) {
              ctx.drawImage(vid, sx, sy, side, side, 0, 0, dw, dh);
              const imgData = ctx.getImageData(0, 0, dw, dh);
              const code = jsQRFn(imgData.data, dw, dh, { inversionAttempts: 'attemptBoth' });
              if (code?.data) {
                log('✅ jsQR 감지: ' + code.data.slice(0,60));
                handleResult(code.data);
                return;
              }
            }
          }
        } catch(e: any) {
          log('jsQR 루프 오류: ' + String(e).slice(0,30));
        }
        rafRef.current = requestAnimationFrame(loop);
      };
      rafRef.current = requestAnimationFrame(loop);
      return;
    }

    // ── 4. qr-scanner (최후 fallback) ────────────────────────────────────────
    try {
      log('qr-scanner fallback 시도');
      const QS = (await import('qr-scanner')).default;
      const scanner = new QS(vid, res => {
        if (!activeRef.current || tokenRef.current !== myToken) return;
        const text = typeof res === 'string' ? res : (res as any)?.data ?? String(res);
        log('✅ qr-scanner 감지: ' + text.slice(0,60));
        handleResult(text);
      }, {
        preferredCamera: face,
        highlightScanRegion: false,
        returnDetailedScanResult: true,
      });
      qrScannerRef.current = scanner;
      await scanner.start();
      log('✅ qr-scanner 시작 완료');
      return;
    } catch(e2) {
      log('qr-scanner 실패: ' + String(e2).slice(0,40));
      setCamErr('QR 엔진을 로드할 수 없습니다');
      setPhase('error');
      return;
    }
  }, [stopAll, handleResult]);

  const scanFile = async (file: File) => {
    stopAll();
    setPhase('loading'); setCamErr(null); setResult(null); setDbg([]);
    log('이미지 파일 스캔 중...');

    // jsQR로 시도
    try {
      const mod: any = await import('jsqr');
      const jsQRFn = mod.default ?? mod;
      if (typeof jsQRFn === 'function') {
        const bmp = await createImageBitmap(file);
        const cvs = document.createElement('canvas');
        cvs.width = bmp.width; cvs.height = bmp.height;
        const ctx = cvs.getContext('2d');
        if (ctx) {
          ctx.drawImage(bmp, 0, 0);
          const img = ctx.getImageData(0, 0, cvs.width, cvs.height);
          const code = jsQRFn(img.data, img.width, img.height, { inversionAttempts: 'attemptBoth' });
          if (code?.data) { log('✅ jsQR 파일: ' + code.data.slice(0,60)); handleResult(code.data); return; }
        }
      }
    } catch(e) { log('jsQR 파일 실패: ' + String(e).slice(0,40)); }

    // qr-scanner로 시도
    try {
      const QS = (await import('qr-scanner')).default;
      const res = await QS.scanImage(file, { returnDetailedScanResult: true });
      const text = typeof res === 'string' ? res : (res as any)?.data ?? String(res);
      log('✅ qr-scanner 파일: ' + text.slice(0,60)); handleResult(text); return;
    } catch(e) { log('qr-scanner 파일 실패: ' + String(e).slice(0,40)); }

    // ZXing으로 시도
    try {
      const { BrowserQRCodeReader } = await import('@zxing/browser');
      const reader = new BrowserQRCodeReader();
      const url = URL.createObjectURL(file);
      try { const res = await reader.decodeFromImageUrl(url); log('✅ ZXing 파일'); handleResult(res.getText()); }
      finally { URL.revokeObjectURL(url); }
      return;
    } catch(e) { log('ZXing 파일 실패: ' + String(e).slice(0,40)); }

    log('❌ QR코드를 찾지 못했습니다');
    setCamErr('QR코드를 찾지 못했습니다'); setPhase('error');
  };

  const save = async () => {
    if (!result) return;
    setSaving(true);
    try {
      const isUrl = /^https?:\/\//i.test(result);
      await apiRequest('POST', '/qrs', {
        type: isUrl ? 'url' : 'text', title: result.slice(0,40),
        content: result, description: result, category: 'general', tags: [], image: '',
      });
      setSaveMsg('저장되었습니다'); setTimeout(() => setSaveMsg(null), 2000); onSaved();
    } catch(e: any) {
      setSaveMsg('저장 실패: ' + String(e?.message??e).slice(0,40));
      setTimeout(() => setSaveMsg(null), 2500);
    } finally { setSaving(false); }
  };

  useEffect(() => { startScanner('environment'); return stopAll; }, []);


  return (
    <motion.div
      initial={{ opacity: 0 }} animate={{ opacity: 1 }} exit={{ opacity: 0 }}
      style={{ position:'fixed', top:0, left:0, right:0, bottom:'84px', display:'flex', flexDirection:'column', background:'#0a0f1a', zIndex:40, fontFamily:'Manrope, sans-serif' }}
    >
      {/* ── 헤더 ── */}
      <div style={{
        position:'absolute', top:0, left:0, right:0, zIndex:20,
        padding:'16px 20px 12px',
        background:'linear-gradient(to bottom, rgba(0,96,103,0.95) 0%, rgba(0,96,103,0.0) 100%)',
        display:'flex', alignItems:'center', justifyContent:'space-between',
      }}>
        <div style={{ display:'flex', alignItems:'center', gap:'10px' }}>
          <div style={{ width:38, height:38, borderRadius:14, background:'rgba(255,255,255,0.15)', display:'flex', alignItems:'center', justifyContent:'center', backdropFilter:'blur(10px)' }}>
            <Scan size={20} color="#fff" />
          </div>
          <div>
            <p style={{ color:'#fff', fontSize:16, fontWeight:800, margin:0, letterSpacing:'-0.3px' }}>QR 스캔</p>
            <p style={{ color:'rgba(255,255,255,0.65)', fontSize:11, margin:0, fontWeight:500 }}>
              {phase === 'scanning' ? '코드를 박스 안에 맞춰주세요' : phase === 'loading' ? '카메라 준비 중...' : phase === 'result' ? '스캔 완료!' : phase === 'error' ? '오류 발생' : '준비'}
            </p>
          </div>
        </div>
        <div style={{ display:'flex', gap:8 }}>
          <button
            onClick={() => setShowLog(v => !v)}
            style={{ width:36, height:36, borderRadius:12, background:'rgba(255,255,255,0.12)', border:'none', cursor:'pointer', display:'flex', alignItems:'center', justifyContent:'center', backdropFilter:'blur(10px)' }}
          >
            <span style={{ fontSize:14 }}>{dbg.some(l => l.includes('❌')) ? '⚠️' : '📋'}</span>
          </button>
        </div>
      </div>

      {/* ── 카메라 뷰 ── */}
      <div style={{ position:'relative', flex:'1 1 0', overflow:'hidden' }}>
        <video ref={videoRef}
          style={{ position:'absolute', top:0, left:0, width:'100%', height:'100%', objectFit:'cover', background:'#0a0f1a' }}
          muted playsInline autoPlay
        />
        <canvas ref={canvasRef} style={{ display:'none' }} />

        {/* 스캔 가이드 박스 */}
        {phase === 'scanning' && (
          <div style={{ position:'absolute', inset:0, display:'flex', alignItems:'center', justifyContent:'center', paddingBottom:'60px' }}>
            {/* 어두운 오버레이 (박스 외부) */}
            <div style={{ position:'absolute', inset:0 }}>
              <div style={{ position:'absolute', inset:0, background:'rgba(0,0,0,0.5)' }} />
            </div>
            {/* 스캔 박스 */}
            <div style={{ position:'relative', width:'72vw', maxWidth:280, aspectRatio:'1', zIndex:2 }}>
              {/* 박스 외부 어둡게 */}
              <div style={{
                position:'absolute',
                inset:0,
                boxShadow:'0 0 0 200vw rgba(0,0,0,0.5)',
                borderRadius:20,
              }} />
              {/* 모서리 장식 */}
              {[
                { top:0, left:0,     borderTop:'3px solid #00c4ce', borderLeft:'3px solid #00c4ce',   borderTopLeftRadius:16 },
                { top:0, right:0,    borderTop:'3px solid #00c4ce', borderRight:'3px solid #00c4ce',  borderTopRightRadius:16 },
                { bottom:0, left:0,  borderBottom:'3px solid #00c4ce', borderLeft:'3px solid #00c4ce', borderBottomLeftRadius:16 },
                { bottom:0, right:0, borderBottom:'3px solid #00c4ce', borderRight:'3px solid #00c4ce', borderBottomRightRadius:16 },
              ].map((s, i) => (
                <div key={i} style={{ position:'absolute', width:32, height:32, ...s }} />
              ))}
              {/* 스캔 라인 애니메이션 */}
              <div style={{
                position:'absolute', left:4, right:4, height:2,
                background:'linear-gradient(90deg, transparent, #00c4ce, #006067, #00c4ce, transparent)',
                borderRadius:2,
                animation:'scanline 2s ease-in-out infinite',
                top:'50%',
              }} />
            </div>
            {/* 하단 안내 텍스트 */}
            <div style={{
              position:'absolute', bottom:'20px', left:0, right:0,
              display:'flex', justifyContent:'center',
            }}>
              <div style={{
                background:'rgba(0,96,103,0.75)', backdropFilter:'blur(12px)',
                borderRadius:20, padding:'8px 20px', border:'1px solid rgba(0,196,206,0.3)',
              }}>
                <p style={{ color:'#a7f3f7', fontSize:12, fontWeight:600, margin:0 }}>📷 QR코드를 박스 안에 맞춰주세요</p>
              </div>
            </div>
          </div>
        )}

        {/* 로딩 오버레이 */}
        {phase === 'loading' && (
          <div style={{ position:'absolute', inset:0, display:'flex', flexDirection:'column', alignItems:'center', justifyContent:'center', background:'rgba(10,15,26,0.7)', gap:16 }}>
            <div style={{ width:60, height:60, borderRadius:20, background:'rgba(0,96,103,0.6)', display:'flex', alignItems:'center', justifyContent:'center', border:'1px solid rgba(0,196,206,0.3)' }}>
              <Loader2 size={28} color="#00c4ce" style={{ animation:'spin 1s linear infinite' }} />
            </div>
            <p style={{ color:'#a7f3f7', fontSize:14, fontWeight:600, margin:0 }}>카메라 준비 중...</p>
          </div>
        )}

        {/* 로그 오버레이 */}
        <AnimatePresence>
          {showLog && (
            <motion.div
              initial={{ opacity:0 }} animate={{ opacity:1 }} exit={{ opacity:0 }}
              onClick={() => setShowLog(false)}
              style={{ position:'absolute', inset:0, background:'rgba(10,15,26,0.95)', overflowY:'auto', padding:'60px 16px 16px', zIndex:30 }}
            >
              <div style={{ display:'flex', alignItems:'center', justifyContent:'space-between', marginBottom:12 }}>
                <p style={{ color:'#00c4ce', fontSize:13, fontWeight:700, margin:0 }}>📋 디버그 로그</p>
                <p style={{ color:'#475569', fontSize:11, margin:0 }}>탭하면 닫힘</p>
              </div>
              {dbg.length === 0
                ? <p style={{ color:'#475569', fontSize:12 }}>로그 없음</p>
                : dbg.map((l, i) => (
                  <div key={i} style={{
                    color: l.includes('✅') ? '#4ade80' : l.includes('❌') ? '#f87171' : '#64748b',
                    fontSize:11, fontFamily:'monospace', lineHeight:1.8,
                    borderBottom:'1px solid #1e293b', paddingBottom:2,
                  }}>{l}</div>
                ))
              }
            </motion.div>
          )}
        </AnimatePresence>

        {/* 스캔 라인 CSS */}
        <style>{`
          @keyframes scanline {
            0%   { top: 10%; opacity: 0; }
            10%  { opacity: 1; }
            90%  { opacity: 1; }
            100% { top: 90%; opacity: 0; }
          }
          @keyframes spin {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
          }
          @keyframes pulse-ring {
            0%   { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(0,196,206,0.4); }
            70%  { transform: scale(1);    box-shadow: 0 0 0 12px rgba(0,196,206,0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(0,196,206,0); }
          }
        `}</style>
      </div>

      {/* ── 하단 컨트롤 패널 ── */}
      <div style={{
        flex:'0 0 auto',
        background:'linear-gradient(to top, #0a0f1a 0%, rgba(10,15,26,0.97) 100%)',
        padding:'12px 16px 16px',
        borderTop:'1px solid rgba(255,255,255,0.06)',
      }}>

        {/* 에러 상태 */}
        {phase === 'error' && (
          <motion.div
            initial={{ opacity:0, y:8 }} animate={{ opacity:1, y:0 }}
            style={{
              background:'rgba(239,68,68,0.1)', border:'1px solid rgba(239,68,68,0.25)',
              borderRadius:16, padding:'12px 14px', marginBottom:10,
              display:'flex', alignItems:'center', gap:10,
            }}
          >
            <div style={{ width:36, height:36, borderRadius:12, background:'rgba(239,68,68,0.15)', display:'flex', alignItems:'center', justifyContent:'center', flexShrink:0 }}>
              <span style={{ fontSize:18 }}>⚠️</span>
            </div>
            <p style={{ color:'#fca5a5', fontSize:12, fontWeight:600, margin:0, flex:1 }}>{camErr}</p>
            <button
              onClick={() => startScanner(facingMode)}
              style={{ padding:'7px 14px', borderRadius:10, border:'none', background:'rgba(239,68,68,0.2)', color:'#fca5a5', fontSize:12, cursor:'pointer', fontWeight:700, whiteSpace:'nowrap' }}
            >재시도</button>
          </motion.div>
        )}

        {/* 결과 상태 */}
        {phase === 'result' && result && (
          <motion.div
            initial={{ opacity:0, y:10 }} animate={{ opacity:1, y:0 }}
            style={{
              background:'linear-gradient(135deg, rgba(0,96,103,0.25), rgba(0,123,131,0.15))',
              border:'1px solid rgba(0,196,206,0.25)',
              borderRadius:20, padding:'14px 16px', marginBottom:10,
            }}
          >
            <div style={{ display:'flex', alignItems:'center', gap:10, marginBottom:10 }}>
              <div style={{ width:36, height:36, borderRadius:12, background:'rgba(0,196,206,0.15)', display:'flex', alignItems:'center', justifyContent:'center', flexShrink:0, animation:'pulse-ring 2s infinite' }}>
                <Check size={18} color="#00c4ce" />
              </div>
              <div style={{ flex:1, minWidth:0 }}>
                <p style={{ color:'#a7f3f7', fontSize:11, fontWeight:700, margin:'0 0 2px', textTransform:'uppercase', letterSpacing:'0.5px' }}>인식 완료</p>
                <p style={{ color:'#e2e8f0', fontSize:12, margin:0, overflow:'hidden', textOverflow:'ellipsis', whiteSpace:'nowrap' }}>{result}</p>
              </div>
            </div>
            {saveMsg && (
              <p style={{ color: saveMsg.includes('실패') ? '#f87171' : '#4ade80', fontSize:11, fontWeight:600, margin:'0 0 8px', textAlign:'center' }}>{saveMsg}</p>
            )}
            <div style={{ display:'flex', gap:8 }}>
              {/^https?:\/\//i.test(result) && (
                <a href={result} target="_blank" rel="noopener noreferrer"
                  style={{ flex:1, padding:'10px', borderRadius:12, background:'rgba(0,96,103,0.4)', color:'#a7f3f7', textDecoration:'none', fontSize:12, fontWeight:700, textAlign:'center', border:'1px solid rgba(0,196,206,0.2)' }}
                >🔗 열기</a>
              )}
              <button onClick={save} disabled={saving}
                style={{ flex:1, padding:'10px', borderRadius:12, border:'none', background:'linear-gradient(135deg,#006067,#007b83)', color:'#fff', fontSize:12, cursor:'pointer', fontWeight:700 }}
              >{saving ? '저장 중...' : '💾 저장'}</button>
              <button onClick={() => startScanner(facingMode)}
                style={{ padding:'10px 14px', borderRadius:12, border:'1px solid rgba(255,255,255,0.1)', background:'rgba(255,255,255,0.06)', color:'#94a3b8', fontSize:12, cursor:'pointer', fontWeight:600 }}
              >재스캔</button>
            </div>
          </motion.div>
        )}

        {/* 카메라 전환 + 이미지 버튼 */}
        <div style={{ display:'flex', gap:10, justifyContent:'center' }}>
          <button
            onClick={() => startScanner('environment')}
            style={{
              flex:1, padding:'12px 8px', borderRadius:16, border:'none', cursor:'pointer', fontWeight:700, fontSize:12,
              background: facingMode === 'environment' ? 'linear-gradient(135deg,#006067,#007b83)' : 'rgba(255,255,255,0.07)',
              color: facingMode === 'environment' ? '#fff' : '#64748b',
              boxShadow: facingMode === 'environment' ? '0 4px 16px rgba(0,96,103,0.4)' : 'none',
              border: facingMode === 'environment' ? 'none' : '1px solid rgba(255,255,255,0.08)',
              display:'flex', alignItems:'center', justifyContent:'center', gap:6,
              transition:'all 0.2s',
            }}
          >
            <Camera size={15} /> 후면
          </button>
          <button
            onClick={() => startScanner('user')}
            style={{
              flex:1, padding:'12px 8px', borderRadius:16, border:'none', cursor:'pointer', fontWeight:700, fontSize:12,
              background: facingMode === 'user' ? 'linear-gradient(135deg,#006067,#007b83)' : 'rgba(255,255,255,0.07)',
              color: facingMode === 'user' ? '#fff' : '#64748b',
              boxShadow: facingMode === 'user' ? '0 4px 16px rgba(0,96,103,0.4)' : 'none',
              border: facingMode === 'user' ? 'none' : '1px solid rgba(255,255,255,0.08)',
              display:'flex', alignItems:'center', justifyContent:'center', gap:6,
              transition:'all 0.2s',
            }}
          >
            <FlipHorizontal size={15} /> 전면
          </button>
          <label style={{ cursor:'pointer', flex:1 }}>
            <div style={{
              padding:'12px 8px', borderRadius:16, background:'rgba(255,255,255,0.07)',
              color:'#64748b', fontSize:12, fontWeight:700, textAlign:'center',
              border:'1px solid rgba(255,255,255,0.08)',
              display:'flex', alignItems:'center', justifyContent:'center', gap:6,
            }}>
              <ImageIcon size={15} /> 이미지
            </div>
            <input type="file" accept="image/*" onChange={e => { const f = e.target.files?.[0]; e.target.value=''; if(f) scanFile(f); }} style={{ display:'none' }} />
          </label>
        </div>
      </div>
    </motion.div>
  );
};


// ─── LibraryScreen ─────────────────────────────────────────────────────────
const LibraryScreen = ({ items, setView, viewKey, setEditingItem, onRefresh }: { items: LinkQR[]; setView: (v: View) => void; viewKey: string; setEditingItem: (item: LinkQR) => void; onRefresh: () => void }) => {
  const [search, setSearch] = useState('');
  const [filter, setFilter] = useState('전체');
  const [selectedItem, setSelectedItem] = useState<LinkQR | null>(null);
  const [sharingItem, setSharingItem] = useState<LinkQR | null>(null);
  const [isDropdownOpen, setIsDropdownOpen] = useState(false);
  const subCategories = ['전체', '일반', '업무', '개인', '쇼핑', '기타'];

  const handleEdit = (item: LinkQR) => { setEditingItem(item); setView('create'); };

  const filteredItems = items.filter((item) => {
    const matchesSearch = item.title.toLowerCase().includes(search.toLowerCase()) || item.content.toLowerCase().includes(search.toLowerCase());
    let matchesFilter = true;
    if (filter === '전체') matchesFilter = true;
    else if (filter === 'QR 보관함') matchesFilter = item.qrColor !== '#000000';
    else if (filter === '링크 보관함') matchesFilter = item.qrColor === '#000000';
    else matchesFilter = item.category === filter;
    return matchesSearch && matchesFilter;
  });

  const handleOpen = async (item: LinkQR) => {
    try {
      await fetch(`/api/qrs/${item.id}/click`, { method: 'PATCH', headers: authHeaders() });
      if (item.type === 'url') window.open(item.content.startsWith('http') ? item.content : `https://${item.content}`, '_blank');
      else setSelectedItem(item);
    } catch { setSelectedItem(item); }
  };

  const copyToClipboard = async (text: string) => {
    try {
      if (navigator.clipboard?.writeText) { await navigator.clipboard.writeText(text); alert('내용이 클립보드에 복사되었습니다.'); }
      else window.prompt('아래 내용을 복사하여 공유하세요:', text);
    } catch { window.prompt('아래 내용을 복사하여 공유하세요:', text); }
  };

  const executeNativeShare = async (item: LinkQR) => {
    const shareData = { title: item.title, text: item.description || item.title, url: item.type === 'url' ? (item.content.startsWith('http') ? item.content : `https://${item.content}`) : undefined };
    try { if (navigator.share) await navigator.share(shareData); else copyToClipboard(item.content); }
    catch { copyToClipboard(item.content); }
  };

  const handleDelete = async (id: string) => {
    if (!confirm('정말 삭제하시겠습니까?')) return;
    try {
      await apiRequest('DELETE', `/qrs/${id}`);
      setSelectedItem(null);
      onRefresh();
    } catch (err: any) { alert(err.message || '삭제에 실패했습니다.'); }
  };

  const handleToggleFavorite = async (item: LinkQR) => {
    try {
      await apiRequest('PATCH', `/qrs/${item.id}/favorite`);
      onRefresh();
      if (selectedItem?.id === item.id) setSelectedItem({ ...selectedItem, isFavorite: !selectedItem.isFavorite });
    } catch (err: any) { alert(err.message); }
  };

  return (
    <motion.div key={viewKey} initial={{ opacity: 0 }} animate={{ opacity: 1 }} exit={{ opacity: 0 }} className="pb-32">
      <header className="fixed top-0 w-full bg-[#007B83] z-50 px-6 py-4 space-y-4 text-white shadow-md">
        <div className="flex justify-between items-center">
          <h1 className="text-2xl font-extrabold tracking-tight">보관함</h1>
          <button onClick={() => setView('create')} className="p-2 bg-white text-[#007B83] rounded-xl shadow-lg"><Plus size={24} /></button>
        </div>
        <div className="relative">
          <Search className="absolute left-4 top-1/2 -translate-y-1/2 text-white/60" size={18} />
          <input value={search} onChange={(e) => setSearch(e.target.value)} type="text" placeholder="제목, 내용 검색..." className="w-full bg-white/20 border-none rounded-xl py-3 pl-12 pr-4 focus:ring-2 focus:ring-white/30 text-white placeholder:text-white/60" />
        </div>
        <div className="flex gap-2 items-center">
          <div className="relative shrink-0">
            <button onClick={() => setIsDropdownOpen(!isDropdownOpen)} className={cn('px-4 py-1.5 rounded-full text-xs font-bold whitespace-nowrap transition-all flex items-center gap-1 shadow-sm', subCategories.includes(filter) ? 'bg-white text-[#007B83]' : 'bg-white/20 text-white')}>
              {subCategories.includes(filter) ? filter : '전체'}<ChevronDown size={14} className={cn('transition-transform', isDropdownOpen && 'rotate-180')} />
            </button>
            <AnimatePresence>
              {isDropdownOpen && (
                <>
                  <div className="fixed inset-0 z-[60]" onClick={() => setIsDropdownOpen(false)} />
                  <motion.div initial={{ opacity: 0, y: 10 }} animate={{ opacity: 1, y: 0 }} exit={{ opacity: 0, y: 10 }} className="absolute left-0 mt-2 w-32 bg-white rounded-2xl shadow-2xl border border-outline-variant z-[70] py-2 overflow-hidden">
                    {subCategories.map((cat) => (
                      <button key={cat} onClick={() => { setFilter(cat); setIsDropdownOpen(false); }} className={cn('w-full text-left px-4 py-2.5 text-xs font-bold hover:bg-surface-container-low transition-colors', filter === cat ? 'text-primary bg-primary/5' : 'text-on-surface-variant')}>{cat}</button>
                    ))}
                  </motion.div>
                </>
              )}
            </AnimatePresence>
          </div>
          <div className="flex gap-2 items-center overflow-x-auto no-scrollbar flex-1">
            {['QR 보관함', '링크 보관함'].map((f) => (
              <button key={f} onClick={() => { setFilter(f); setIsDropdownOpen(false); }} className={cn('px-4 py-1.5 rounded-full text-xs font-bold whitespace-nowrap transition-all shadow-sm', filter === f ? 'bg-white text-[#007B83]' : 'bg-white/20 text-white')}>{f}</button>
            ))}
          </div>
        </div>
      </header>

      <main className="pt-44 px-6 max-w-2xl mx-auto">
        <div className="grid grid-cols-1 gap-4">
          {filteredItems.map((item) => (
            <div key={item.id} className="bg-surface-container-lowest p-4 rounded-3xl shadow-sm border border-surface-container-low flex gap-4 items-center group relative overflow-hidden active:scale-[0.98] transition-transform">
              <div className="flex-1 flex gap-4 items-center min-w-0 cursor-pointer" onClick={() => handleOpen(item)}>
                <div className="w-20 h-20 bg-surface-container-low rounded-2xl flex items-center justify-center shrink-0 overflow-hidden">
                  {item.image ? (
                    <img src={item.image} alt={item.title} className="w-full h-full object-cover" />
                  ) : item.qrColor === '#000000' ? (
                    <div className="w-12 h-12 bg-white rounded-xl flex items-center justify-center text-primary shadow-sm border border-outline-variant"><LinkIcon size={24} /></div>
                  ) : (
                    <QRCodeSVG value={item.content || 'LinkIn'} size={64} fgColor={item.qrColor} />
                  )}
                </div>
                <div className="flex-1 min-w-0 space-y-1">
                  <div className="flex items-center gap-2">
                    <h4 className="font-bold truncate text-sm">{item.title}</h4>
                    {item.isFavorite && <Star size={12} className="text-tertiary fill-tertiary" />}
                  </div>
                  <p className="text-[11px] text-primary truncate font-mono">{item.type === 'vcard' && item.vcard ? `${item.vcard.name} (${item.vcard.phone})` : item.content}</p>
                  <div className="flex items-center gap-3 mt-1">
                    <span className="text-[9px] font-bold px-1.5 py-0.5 bg-surface-container-high rounded text-outline">{item.category}</span>
                    <span className="text-[9px] text-outline flex items-center gap-1"><MousePointerClick size={10} /> {item.clickCount}</span>
                  </div>
                </div>
              </div>
              <div className="flex flex-col gap-2 border-l border-outline-variant pl-4">
                <button onClick={(e) => { e.stopPropagation(); setSharingItem(item); }} className="p-2 text-outline hover:text-primary transition-colors"><Share2 size={18} /></button>
                <button onClick={(e) => { e.stopPropagation(); setSelectedItem(item); }} className="p-2 text-outline hover:text-primary transition-colors"><MoreVertical size={18} /></button>
              </div>
            </div>
          ))}
          {filteredItems.length === 0 && (
            <div className="py-20 text-center space-y-4">
              <div className="w-16 h-16 bg-surface-container-low rounded-full flex items-center justify-center mx-auto text-outline opacity-50"><LinkIcon size={32} /></div>
              <p className="text-sm text-outline">저장된 항목이 없습니다.</p>
            </div>
          )}
        </div>
      </main>

      {/* Detail Modal */}
      <AnimatePresence>
        {selectedItem && (
          <div className="fixed inset-0 z-[100] flex items-end justify-center">
            <motion.div initial={{ opacity: 0 }} animate={{ opacity: 1 }} exit={{ opacity: 0 }} onClick={() => setSelectedItem(null)} className="absolute inset-0 bg-black/40 backdrop-blur-sm" />
            <motion.div initial={{ y: '100%' }} animate={{ y: 0 }} exit={{ y: '100%' }} className="relative w-full max-w-2xl bg-white rounded-t-[40px] p-8 space-y-6 shadow-2xl max-h-[90vh] flex flex-col">
              <div className="w-12 h-1.5 bg-outline-variant rounded-full mx-auto mb-2 shrink-0" />
              <div className="flex justify-between items-start shrink-0">
                <div className="space-y-1">
                  <h2 className="text-2xl font-bold">{selectedItem.title}</h2>
                  <p className="text-xs text-on-surface-variant">{selectedItem.category}</p>
                </div>
                <button onClick={() => setSelectedItem(null)} className="p-2 rounded-full hover:bg-surface-container-low transition-colors text-outline"><X size={24} /></button>
              </div>
              <div className="flex gap-2 shrink-0">
                <button onClick={() => handleEdit(selectedItem)} className="flex-1 p-3 rounded-2xl border border-outline-variant text-primary bg-primary/5 flex items-center justify-center gap-2 text-sm font-bold"><Edit size={18} /> 수정</button>
                <button onClick={() => handleToggleFavorite(selectedItem)} className={cn('flex-1 p-3 rounded-2xl border transition-all flex items-center justify-center gap-2 text-sm font-bold', selectedItem.isFavorite ? 'bg-tertiary/10 border-tertiary text-tertiary' : 'border-outline-variant text-outline')}>
                  <Star size={18} fill={selectedItem.isFavorite ? 'currentColor' : 'none'} /> 즐겨찾기
                </button>
                <button onClick={() => handleDelete(selectedItem.id)} className="p-3 rounded-2xl border border-red-100 text-red-500 bg-red-50"><Trash2 size={18} /></button>
                <button onClick={() => setSharingItem(selectedItem)} className="p-3 rounded-2xl border border-primary/20 text-primary bg-primary/5"><Share2 size={18} /></button>
              </div>
              <div className="flex-1 overflow-y-auto min-h-0 space-y-6 pr-2">
                {/* 선택된 항목 이미지 미리보기 */}
                {selectedItem.image ? (
                  <div className="bg-white rounded-3xl p-3 border border-outline-variant shadow-sm flex items-center justify-center">
                    <img src={selectedItem.image} alt={selectedItem.title} className="max-h-[280px] w-auto rounded-2xl object-contain" />
                  </div>
                ) : selectedItem.type !== 'vcard' && selectedItem.content ? (
                  <div className="bg-white rounded-3xl p-4 border border-outline-variant shadow-sm flex items-center justify-center">
                    <QRCodeSVG value={selectedItem.content} size={220} fgColor={selectedItem.qrColor && selectedItem.qrColor !== '#000000' ? selectedItem.qrColor : '#111827'} />
                  </div>
                ) : null}
                <div className="bg-surface-container-low p-6 rounded-3xl break-words text-sm font-medium text-on-surface leading-relaxed whitespace-pre-wrap border border-outline-variant">
                  {selectedItem.type === 'vcard' && selectedItem.vcard ? (
                    <div className="space-y-3">
                      <div className="flex items-center gap-3 pb-3 border-b border-outline-variant">
                        <div className="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center text-primary"><User size={24} /></div>
                        <div><p className="font-bold text-lg">{selectedItem.vcard.name}</p><p className="text-xs text-on-surface-variant">{selectedItem.vcard.job} @ {selectedItem.vcard.org}</p></div>
                      </div>
                      <div className="space-y-2 pt-2">
                        <p className="flex items-center gap-2 text-xs"><Phone size={14} className="text-outline" /> {selectedItem.vcard.phone}</p>
                        <p className="flex items-center gap-2 text-xs"><Mail size={14} className="text-outline" /> {selectedItem.vcard.email}</p>
                        {selectedItem.vcard.url && <p className="flex items-center gap-2 text-xs"><Globe size={14} className="text-outline" /> {selectedItem.vcard.url}</p>}
                      </div>
                    </div>
                  ) : selectedItem.content}
                </div>
                <div className="grid grid-cols-2 gap-4">
                  {selectedItem.type === 'url' ? (
                    <button onClick={() => handleOpen(selectedItem)} className="flex items-center justify-center gap-2 py-4 bg-primary text-white rounded-2xl font-bold shadow-lg"><ExternalLink size={20} /> 링크 열기</button>
                  ) : (
                    <button onClick={() => { navigator.clipboard.writeText(selectedItem.content); alert('내용이 복사되었습니다.'); }} className="flex items-center justify-center gap-2 py-4 bg-primary text-white rounded-2xl font-bold shadow-lg"><Clipboard size={20} /> 내용 복사</button>
                  )}
                </div>
                <div className="space-y-4 pb-4">
                  <p className="text-xs font-bold text-on-surface-variant uppercase tracking-widest">상세 정보</p>
                  <div className="space-y-2 text-sm text-on-surface">
                    <p className="opacity-70">{selectedItem.description || '설명이 없습니다.'}</p>
                    <p className="text-[10px] text-outline">생성일: {format(parseDate(selectedItem.createdAt), 'yyyy년 MM월 dd일 HH:mm', { locale: ko })}</p>
                  </div>
                </div>
              </div>
            </motion.div>
          </div>
        )}
      </AnimatePresence>

      {/* Share Modal */}
      <AnimatePresence>
        {sharingItem && (
          <div className="fixed inset-0 z-[110] flex items-center justify-center p-6">
            <motion.div initial={{ opacity: 0 }} animate={{ opacity: 1 }} exit={{ opacity: 0 }} onClick={() => setSharingItem(null)} className="absolute inset-0 bg-black/60 backdrop-blur-md" />
            <motion.div initial={{ scale: 0.9, opacity: 0 }} animate={{ scale: 1, opacity: 1 }} exit={{ scale: 0.9, opacity: 0 }} className="relative w-full max-w-sm bg-white rounded-[40px] p-8 space-y-8 shadow-2xl text-center">
              <button onClick={() => setSharingItem(null)} className="absolute top-6 right-6 p-2 rounded-full hover:bg-surface-container-low transition-colors text-outline"><X size={20} /></button>
              <div className="space-y-2"><h3 className="text-xl font-bold">공유하기</h3><p className="text-xs text-on-surface-variant">{sharingItem.title}</p></div>
              <div className="bg-white p-4 rounded-[32px] inline-block mx-auto border-4 border-white shadow-xl">
                {sharingItem.image ? (
                  <img src={sharingItem.image} alt={sharingItem.title} className="w-[220px] h-[220px] object-contain rounded-2xl bg-white" />
                ) : sharingItem.content ? (
                  <QRCodeSVG value={sharingItem.content || 'LinkIn'} size={220} fgColor={sharingItem.qrColor && sharingItem.qrColor !== '#000000' ? sharingItem.qrColor : '#111827'} />
                ) : (
                  <div className="w-[220px] h-[220px] bg-surface-container-low rounded-2xl flex items-center justify-center text-primary"><LinkIcon size={80} /></div>
                )}
              </div>
              <div className="grid grid-cols-1 gap-3">
                {sharingItem.type === 'url' && (
                  <button onClick={() => copyToClipboard(sharingItem.content.startsWith('http') ? sharingItem.content : `https://${sharingItem.content}`)} className="flex items-center justify-center gap-3 py-4 bg-tertiary text-white rounded-2xl font-bold shadow-lg"><LinkIcon size={20} /> 링크 복사하기</button>
                )}
                <button onClick={() => copyToClipboard(sharingItem.content)} className="flex items-center justify-center gap-3 py-4 bg-primary text-white rounded-2xl font-bold shadow-lg"><Clipboard size={20} /> 내용 복사하기</button>
                <button onClick={() => executeNativeShare(sharingItem)} className="flex items-center justify-center gap-3 py-4 bg-surface-container-highest rounded-2xl font-bold border border-outline-variant"><Share2 size={20} /> 다른 앱으로 공유</button>
              </div>
            </motion.div>
          </div>
        )}
      </AnimatePresence>
    </motion.div>
  );
};

// ─── DiaryScreen ───────────────────────────────────────────────────────────
const DiaryScreen = ({ items, viewKey, onRefresh }: { items: LinkQR[]; viewKey: string; onRefresh: () => void }) => {
  const [selectedId, setSelectedId] = useState<string | null>(null);
  const [diaryText, setDiaryText] = useState('');
  const [isSaving, setIsSaving] = useState(false);
  const selectedItem = items.find((i) => i.id === selectedId);

  useEffect(() => { if (selectedItem) setDiaryText(selectedItem.diary || ''); }, [selectedId]);

  const handleSaveDiary = async () => {
    if (!selectedId) return;
    setIsSaving(true);
    try {
      await apiRequest('PATCH', `/qrs/${selectedId}/diary`, { diary: diaryText });
      onRefresh();
      alert('기록이 저장되었습니다.');
    } catch (err: any) { alert(err.message || '저장에 실패했습니다.'); }
    finally { setIsSaving(false); }
  };

  return (
    <motion.div key={viewKey} initial={{ opacity: 0 }} animate={{ opacity: 1 }} exit={{ opacity: 0 }} className="pb-32">
      <header className="fixed top-0 w-full bg-[#007B83] z-50 px-6 py-4 text-white shadow-md">
        <h1 className="text-2xl font-extrabold tracking-tight">기록 & 일기</h1>
      </header>
      <main className="pt-24 px-6 max-w-2xl mx-auto space-y-8">
        <section className="space-y-4">
          <p className="text-xs font-bold text-on-surface-variant px-1">항목 선택</p>
          {items.length > 0 ? (
            <div className="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-3">
              {items.map((item) => (
                <button key={item.id} onClick={() => setSelectedId(item.id)} className={cn('flex flex-col items-center gap-2 p-3 rounded-2xl transition-all border w-full', selectedId === item.id ? 'bg-primary/10 border-primary shadow-sm scale-[1.02]' : 'bg-white border-outline-variant hover:border-primary/30')}>
                  <div className="w-12 h-12 bg-surface-container-low rounded-lg flex items-center justify-center shrink-0">
                    {item.qrColor === '#000000' ? <LinkIcon size={20} className="text-primary" /> : <QRCodeSVG value={item.content || 'LinkIn'} size={32} fgColor={item.qrColor} />}
                  </div>
                  <span className="text-[10px] font-bold truncate w-full text-center">{item.title}</span>
                </button>
              ))}
            </div>
          ) : (
            <div className="p-8 bg-surface-container-low rounded-3xl text-center">
              <p className="text-sm text-outline">저장된 항목이 없습니다.<br />먼저 QR이나 링크를 만들어보세요!</p>
            </div>
          )}
        </section>
        {selectedId ? (
          <section className="space-y-6">
            <div className="bg-surface-container-lowest p-6 rounded-3xl shadow-sm space-y-4">
              <div className="flex items-center gap-3">
                <Calendar size={18} className="text-primary" />
                <span className="text-sm font-bold">{format(new Date(), 'yyyy년 MM월 dd일 (EEEE)', { locale: ko })}</span>
              </div>
              <textarea value={diaryText} onChange={(e) => setDiaryText(e.target.value)} placeholder="이 링크나 QR에 대한 생각, 기록을 남겨보세요..." rows={10} className="w-full bg-surface-container-low border-none rounded-2xl px-4 py-4 focus:ring-2 focus:ring-primary/20 resize-none text-sm leading-relaxed" />
              <button onClick={handleSaveDiary} disabled={isSaving} className="w-full bg-primary text-white py-4 rounded-2xl font-bold flex items-center justify-center gap-2 hover:opacity-90 transition-all">
                <Save size={20} /> {isSaving ? '저장 중...' : '오늘의 기록 저장'}
              </button>
            </div>
          </section>
        ) : (
          <div className="py-20 text-center space-y-4">
            <div className="w-16 h-16 bg-surface-container-low rounded-full flex items-center justify-center mx-auto text-outline opacity-50"><Calendar size={32} /></div>
            <p className="text-sm text-outline">기록을 남길 항목을 선택해주세요.</p>
          </div>
        )}
      </main>
    </motion.div>
  );
};

// ─── AdminScreen ───────────────────────────────────────────────────────────
const AdminScreen = ({ stats, viewKey }: { stats: Stats | null; viewKey: string }) => {
  const [users, setUsers] = useState<any[]>([]);
  const [loading, setLoading] = useState(false);

  useEffect(() => {
    apiRequest('GET', '/admin/users').then(setUsers).catch(console.error);
  }, []);

  const handleToggleManualApproval = async (uid: string, currentStatus: string) => {
    setLoading(true);
    try {
      const newStatus = currentStatus === 'manual' ? 'active' : 'manual';
      const newPlan = newStatus === 'manual' ? 'unlimited' : 'free';
      await apiRequest('PUT', `/admin/users/${uid}/plan`, { plan: newPlan, planStatus: newStatus });
      const updated = await apiRequest('GET', '/admin/users');
      setUsers(updated);
    } catch (err: any) { alert(err.message || '업데이트에 실패했습니다.'); }
    finally { setLoading(false); }
  };

  return (
    <motion.div key={viewKey} initial={{ opacity: 0 }} animate={{ opacity: 1 }} exit={{ opacity: 0 }} className="pb-32">
      <header className="fixed top-0 w-full bg-[#007B83] z-50 px-6 py-4 text-white shadow-md">
        <h1 className="text-2xl font-extrabold tracking-tight flex items-center gap-2"><ShieldCheck size={28} /> 관리자 대시보드</h1>
      </header>
      <main className="pt-24 px-6 max-w-2xl mx-auto space-y-8">
        <div className="grid grid-cols-2 gap-4">
          {[
            { label: '전체 사용자', value: stats?.totalUsers || 0, icon: Users, color: 'bg-blue-500' },
            { label: '생성된 QR', value: stats?.totalQRs || 0, icon: QrIcon, color: 'bg-teal-500' },
            { label: '전체 클릭', value: stats?.totalClicks || 0, icon: MousePointerClick, color: 'bg-orange-500' },
            { label: '전체 스캔', value: stats?.totalScans || 0, icon: Scan, color: 'bg-purple-500' },
          ].map((stat, i) => (
            <div key={i} className="bg-white p-6 rounded-3xl shadow-sm border border-surface-container-low space-y-4">
              <div className={cn('w-10 h-10 rounded-2xl flex items-center justify-center text-white', stat.color)}><stat.icon size={20} /></div>
              <div><p className="text-[10px] font-bold text-outline uppercase tracking-widest">{stat.label}</p><h4 className="text-2xl font-extrabold">{stat.value.toLocaleString()}</h4></div>
            </div>
          ))}
        </div>
        <section className="space-y-4">
          <h3 className="font-bold flex items-center gap-2 px-1"><Users size={20} className="text-primary" /> 사용자 및 결제 관리</h3>
          <div className="space-y-3">
            {users.map((u) => (
              <div key={u.uid} className="bg-white p-4 rounded-2xl shadow-sm border border-surface-container-low flex flex-col gap-4">
                <div className="flex items-center gap-4">
                  <div className="w-12 h-12 rounded-full overflow-hidden bg-surface-container-low shrink-0 flex items-center justify-center">
                    {u.photoURL ? <img src={u.photoURL} alt="" className="w-full h-full object-cover" /> : <UserIcon size={24} className="text-outline" />}
                  </div>
                  <div className="flex-1 min-w-0">
                    <div className="flex items-center gap-2">
                      <h4 className="font-bold text-sm truncate">{u.displayName || '이름 없음'}</h4>
                      <span className={cn('text-[9px] px-1.5 py-0.5 rounded font-bold', u.role === 'admin' ? 'bg-red-100 text-red-600' : 'bg-blue-100 text-blue-600')}>{u.role === 'admin' ? '관리자' : '일반'}</span>
                    </div>
                    <p className="text-[10px] text-outline truncate">{u.email}</p>
                  </div>
                </div>
                <div className="flex items-center justify-between pt-3 border-t border-surface-container-low">
                  <div className="flex flex-col">
                    <span className="text-[10px] text-outline font-bold">현재 요금제</span>
                    <div className="flex items-center gap-2">
                      <span className={cn('text-xs font-bold uppercase', u.subscription?.plan === 'unlimited' ? 'text-purple-600' : u.subscription?.plan === 'pro' ? 'text-orange-600' : u.subscription?.plan === 'basic' ? 'text-blue-600' : 'text-outline')}>
                        {u.subscription?.plan || 'free'}
                      </span>
                      {u.subscription?.status === 'manual' && <span className="text-[9px] bg-purple-100 text-purple-600 px-1.5 py-0.5 rounded font-bold">수동 승인</span>}
                    </div>
                  </div>
                  <button onClick={() => handleToggleManualApproval(u.uid, u.subscription?.status)} disabled={loading} className={cn('px-4 py-2 rounded-xl text-xs font-bold transition-all', u.subscription?.status === 'manual' ? 'bg-red-50 text-red-600 border border-red-100' : 'bg-primary text-white shadow-sm')}>
                    {u.subscription?.status === 'manual' ? '승인 취소' : '무제한 승인'}
                  </button>
                </div>
              </div>
            ))}
          </div>
        </section>
        <section className="bg-surface-container-low p-6 rounded-3xl space-y-4">
          <h3 className="font-bold">시스템 상태</h3>
          <div className="space-y-3">
            <div className="flex justify-between items-center p-4 bg-white rounded-2xl"><span className="text-sm font-bold">데이터베이스</span><span className="text-xs font-bold text-green-500 flex items-center gap-1"><Check size={14} /> MySQL 정상</span></div>
            <div className="flex justify-between items-center p-4 bg-white rounded-2xl"><span className="text-sm font-bold">인증 서버</span><span className="text-xs font-bold text-green-500 flex items-center gap-1"><Check size={14} /> JWT 정상</span></div>
          </div>
        </section>
      </main>
    </motion.div>
  );
};

// ─── ShoppingScreen ────────────────────────────────────────────────────────
const ShoppingScreen = ({ products, viewKey, onRefresh }: { products: Product[]; viewKey: string; onRefresh: () => void }) => {
  const { user, subscription } = useAuth();
  const isSponsored = (subscription?.plan === 'free') && products.length > 0 && products.every((p: any) => p.__sponsored);
  const [isAdding, setIsAdding] = useState(false);
  const [isEditingSettings, setIsEditingSettings] = useState(false);
  const [shopSettings, setShopSettings] = useState<ShopSettings>({ shopName: '나의 쇼핑 보관함', shopIcon: '', shopNotice: '제가 찜한 상품들을 구경해보세요!' });
  const [editingId, setEditingId] = useState<string | null>(null);
  const [displayType, setDisplayType] = useState<'html' | 'featured' | 'list'>('featured');
  const [url, setUrl] = useState('');
  const [title, setTitle] = useState('');
  const [price, setPrice] = useState('');
  const [image, setImage] = useState('');
  const [htmlCode, setHtmlCode] = useState('');
  const [fetching, setFetching] = useState(false);
  const [uploading, setUploading] = useState(false);
  const [saving, setSaving] = useState(false);

  useEffect(() => {
    if (!user) return;
    fetch(`/api/shop-settings/${user.uid}`, { headers: authHeaders() })
      .then((r) => r.json())
      .then((data) => { if (!data.error) setShopSettings(data); })
      .catch(console.error);
  }, [user]);

  const handleImageUpload = (e: React.ChangeEvent<HTMLInputElement>, target: 'product' | 'shopIcon' = 'product') => {
    const file = e.target.files?.[0];
    if (!file) return;
    if (file.size > 800 * 1024) { alert('이미지 용량이 너무 큽니다. 800KB 이하의 이미지를 선택해주세요.'); return; }
    setUploading(true);
    const reader = new FileReader();
    reader.onloadend = () => {
      if (target === 'product') setImage(reader.result as string);
      else setShopSettings((prev) => ({ ...prev, shopIcon: reader.result as string }));
      setUploading(false);
    };
    reader.readAsDataURL(file);
  };

  const fetchMetadata = async () => {
    if (!url) return alert('URL을 입력해주세요.');
    setFetching(true);
    try {
      const res = await fetch(`/api/metadata?url=${encodeURIComponent(url)}`, { headers: authHeaders() });
      const data = await res.json();
      if (data.error) throw new Error(data.error);
      setTitle(data.title || '');
      setImage(data.image || '');
      setPrice(data.price || '');
    } catch { alert('정보를 가져오는데 실패했습니다. 직접 입력해주세요.'); }
    finally { setFetching(false); }
  };

  const handleSave = async () => {
    if (displayType === 'html' && !htmlCode) return alert('HTML 코드를 입력해주세요.');
    if (displayType !== 'html' && (!title || !url)) return alert('제목과 URL을 입력해주세요.');
    setSaving(true);
    try {
      const payload = {
        title: displayType === 'html' ? 'HTML 위젯' : title,
        price: displayType === 'html' ? '' : price,
        image: displayType === 'html' ? '' : image,
        url: displayType === 'html' ? '' : url,
        htmlCode: displayType === 'html' ? htmlCode : '',
        displayType,
      };
      if (editingId) await apiRequest('PUT', `/products/${editingId}`, payload);
      else await apiRequest('POST', '/products', payload);
      onRefresh();
      setIsAdding(false);
      setEditingId(null);
      setUrl(''); setTitle(''); setPrice(''); setImage(''); setHtmlCode('');
      setDisplayType('featured');
    } catch (err: any) { alert(err.message || '저장에 실패했습니다.'); }
    finally { setSaving(false); }
  };

  const handleSaveSettings = async () => {
    setSaving(true);
    try {
      await apiRequest('PUT', '/shop-settings', shopSettings);
      setIsEditingSettings(false);
    } catch (err: any) { alert(err.message || '저장에 실패했습니다.'); }
    finally { setSaving(false); }
  };

  const handleEdit = (product: Product) => {
    setEditingId(product.id);
    setDisplayType(product.displayType);
    setTitle(product.title);
    setPrice(product.price);
    setImage(product.image);
    setUrl(product.url);
    setHtmlCode(product.htmlCode || '');
    setIsAdding(true);
  };

  const handleDelete = async (id: string) => {
    if (!confirm('정말 삭제하시겠습니까?')) return;
    try { await apiRequest('DELETE', `/products/${id}`); onRefresh(); }
    catch (err: any) { alert(err.message || '삭제에 실패했습니다.'); }
  };

  const handleShare = async (product: Product) => {
    try {
      if (navigator.share) await navigator.share({ title: product.title, text: `${product.title} - ${product.price}`, url: product.url });
      else { await navigator.clipboard.writeText(product.url); alert('링크가 클립보드에 복사되었습니다.'); }
    } catch { }
  };

  const handleSharePage = async () => {
    const shareUrl = `${window.location.origin}/?view=public-shop&uid=${user?.uid || ''}&ref=${user?.uid || ''}`;
    try {
      if (navigator.share) await navigator.share({ title: '나의 쇼핑 보관함', text: '제가 찜한 상품들을 구경해보세요!', url: shareUrl });
      else { await navigator.clipboard.writeText(shareUrl); alert('쇼핑 페이지 링크가 클립보드에 복사되었습니다.'); }
    } catch { }
  };

  return (
    <motion.div key={viewKey} initial={{ opacity: 0 }} animate={{ opacity: 1 }} exit={{ opacity: 0 }} className="pb-32 bg-[#C1D6CC]/30 min-h-screen">
      <header className="fixed top-0 w-full bg-[#007B83] z-50 px-6 py-4 text-white shadow-md flex justify-between items-center">
        <h1 className="text-2xl font-extrabold tracking-tight flex items-center gap-2"><ShoppingBag size={28} /> 쇼핑</h1>
        <div className="flex items-center gap-2">
          <button onClick={handleSharePage} className="bg-white/10 text-white p-2 rounded-xl hover:bg-white/20 transition-all"><Share2 size={24} /></button>
          {!isSponsored && (
            <button onClick={() => setIsAdding(true)} className="bg-white text-primary p-2 rounded-xl shadow-sm hover:scale-105 transition-all"><Plus size={24} /></button>
          )}
        </div>
      </header>

      <main className="pt-24 space-y-8">
        {isSponsored && (
          <div className="px-6 pt-4">
            <div className="bg-gradient-to-br from-indigo-500 to-purple-600 text-white rounded-3xl p-5 shadow-md space-y-2">
              <p className="text-sm font-bold">🎁 공유받은 쇼핑 보관함</p>
              <p className="text-[11px] opacity-90">초대자의 상품 리스트를 그대로 이용 중입니다. 직접 관리하려면 유료 요금제를 구독하세요.</p>
            </div>
          </div>
        )}
        <section className="px-6 pt-4">
          <div className="bg-white rounded-[2.5rem] p-8 shadow-sm border border-white flex flex-col items-center text-center space-y-4 relative group">
            {!isSponsored && <button onClick={() => setIsEditingSettings(true)} className="absolute top-4 right-4 p-2 bg-surface-container-low text-outline rounded-full opacity-0 group-hover:opacity-100 transition-opacity"><Edit size={16} /></button>}
            <div className="w-20 h-20 bg-primary/10 rounded-full flex items-center justify-center overflow-hidden border-4 border-white shadow-md">
              {shopSettings.shopIcon ? <img src={shopSettings.shopIcon} alt="Shop Icon" className="w-full h-full object-cover" referrerPolicy="no-referrer" /> : <ShoppingBag size={32} className="text-primary" />}
            </div>
            <div className="space-y-1">
              <h2 className="text-2xl font-black tracking-tight text-on-surface">{shopSettings.shopName}</h2>
              <p className="text-sm text-outline font-medium">{shopSettings.shopNotice}</p>
            </div>
          </div>
        </section>

        {products.filter((p) => p.displayType === 'html').length > 0 && (
          <section className="space-y-4">
            <div className="px-6"><h3 className="text-lg font-black text-on-surface">추천 상품 (HTML)</h3></div>
            <div className="flex overflow-x-auto gap-4 px-6 pb-4 no-scrollbar">
              {products.filter((p) => p.displayType === 'html').map((product) => (
                <div key={product.id} className="relative group shrink-0">
                  {!isSponsored && (
                    <div className="absolute -top-2 -right-2 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity z-10">
                      <button onClick={() => handleEdit(product)} className="p-1.5 bg-blue-500 text-white rounded-full shadow-lg"><Edit size={12} /></button>
                      <button onClick={() => handleDelete(product.id)} className="p-1.5 bg-red-500 text-white rounded-full shadow-lg"><Trash2 size={12} /></button>
                    </div>
                  )}
                  <div className="bg-white rounded-2xl overflow-hidden shadow-sm" dangerouslySetInnerHTML={{ __html: product.htmlCode || '' }} />
                </div>
              ))}
            </div>
          </section>
        )}

        {products.filter((p) => p.displayType === 'featured').length > 0 && (
          <section className="space-y-4">
            <div className="px-6"><h3 className="text-lg font-black text-on-surface">인기 상품</h3></div>
            <div className="flex overflow-x-auto gap-4 px-6 pb-4 no-scrollbar">
              {products.filter((p) => p.displayType === 'featured').map((product) => (
                <div key={product.id} className="w-[160px] shrink-0 bg-white rounded-[2rem] shadow-sm overflow-hidden flex flex-col group relative border border-white">
                  <div className="absolute top-2 right-2 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity z-10">
                    <button onClick={() => handleShare(product)} className="p-1.5 bg-white/80 text-primary rounded-full shadow-sm"><Share2 size={12} /></button>
                    {!isSponsored && <button onClick={() => handleEdit(product)} className="p-1.5 bg-white/80 text-blue-500 rounded-full shadow-sm"><Edit size={12} /></button>}
                    {!isSponsored && <button onClick={() => handleDelete(product.id)} className="p-1.5 bg-white/80 text-red-500 rounded-full shadow-sm"><Trash2 size={12} /></button>}
                  </div>
                  <div className="aspect-[4/5] bg-surface-container-low relative overflow-hidden">
                    <img src={product.image} alt={product.title} className="w-full h-full object-cover" referrerPolicy="no-referrer" />
                  </div>
                  <div className="p-4 flex-1 flex flex-col justify-between space-y-2">
                    <h4 className="text-xs font-bold line-clamp-2 leading-tight h-8">{product.title}</h4>
                    <p className="text-primary font-black text-base">{product.price}</p>
                    <a href={product.url} target="_blank" rel="noopener noreferrer" className="w-full bg-primary/10 text-primary py-2 rounded-xl text-[10px] font-bold text-center">상세보기</a>
                  </div>
                </div>
              ))}
            </div>
          </section>
        )}

        {products.filter((p) => p.displayType === 'list').length > 0 && (
          <section className="px-6 space-y-4">
            <h3 className="text-lg font-black text-on-surface">전체 상품</h3>
            <div className="space-y-3">
              {products.filter((p) => p.displayType === 'list').map((product) => (
                <div key={product.id} className="bg-white rounded-3xl shadow-sm p-3 flex gap-4 group relative border border-white">
                  <div className="absolute -top-2 -right-2 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity z-10">
                    <button onClick={() => handleShare(product)} className="p-1.5 bg-white text-primary rounded-full shadow-lg border"><Share2 size={12} /></button>
                    {!isSponsored && <button onClick={() => handleEdit(product)} className="p-1.5 bg-white text-blue-500 rounded-full shadow-lg border"><Edit size={12} /></button>}
                    {!isSponsored && <button onClick={() => handleDelete(product.id)} className="p-1.5 bg-white text-red-500 rounded-full shadow-lg border"><Trash2 size={12} /></button>}
                  </div>
                  <div className="w-24 h-24 rounded-2xl overflow-hidden bg-surface-container-low shrink-0">
                    <img src={product.image} alt={product.title} className="w-full h-full object-cover" referrerPolicy="no-referrer" />
                  </div>
                  <div className="flex-1 flex flex-col justify-center py-1 space-y-2">
                    <h4 className="text-sm font-bold line-clamp-2">{product.title}</h4>
                    <div className="flex items-center justify-between">
                      <p className="text-primary font-black text-lg">{product.price}</p>
                      <a href={product.url} target="_blank" rel="noopener noreferrer" className="bg-primary text-white px-4 py-2 rounded-xl text-[10px] font-bold shadow-sm">구매하기</a>
                    </div>
                  </div>
                </div>
              ))}
            </div>
          </section>
        )}

        {products.length === 0 && (
          <div className="py-20 text-center space-y-4 px-6">
            <div className="w-20 h-20 bg-surface-container-low rounded-full flex items-center justify-center mx-auto text-outline"><ShoppingCart size={40} /></div>
            <p className="text-sm text-outline">등록된 상품이 없습니다.<br />레퍼럴 링크를 등록해보세요!</p>
          </div>
        )}
      </main>

      {/* Add/Edit Product Modal */}
      <AnimatePresence>
        {isAdding && (
          <motion.div initial={{ opacity: 0 }} animate={{ opacity: 1 }} exit={{ opacity: 0 }} className="fixed inset-0 bg-black/60 backdrop-blur-sm z-[100] flex items-end sm:items-center justify-center p-4">
            <motion.div initial={{ y: 100 }} animate={{ y: 0 }} exit={{ y: 100 }} className="bg-white w-full max-w-md rounded-t-[2.5rem] sm:rounded-[2.5rem] p-8 space-y-6 shadow-2xl">
              <div className="flex justify-between items-center">
                <h3 className="text-xl font-black">{editingId ? '상품 수정' : '상품 등록'}</h3>
                <button onClick={() => { setIsAdding(false); setEditingId(null); setUrl(''); setTitle(''); setPrice(''); setImage(''); setHtmlCode(''); }} className="p-2 rounded-full hover:bg-surface-container-low"><X size={24} /></button>
              </div>
              <div className="space-y-4">
                <div className="flex bg-surface-container-low p-1 rounded-2xl">
                  {[{ id: 'html', label: 'HTML 위젯' }, { id: 'featured', label: '인기 가로형' }, { id: 'list', label: '전체 세로형' }].map((type) => (
                    <button key={type.id} onClick={() => setDisplayType(type.id as any)} className={cn('flex-1 py-2 text-xs font-bold rounded-xl transition-all', displayType === type.id ? 'bg-white text-primary shadow-sm' : 'text-outline')}>{type.label}</button>
                  ))}
                </div>
                {displayType === 'html' ? (
                  <div className="space-y-2">
                    <label className="text-xs font-bold text-outline ml-1">HTML 코드 (쿠팡 파트너스 등)</label>
                    <textarea value={htmlCode} onChange={(e) => setHtmlCode(e.target.value)} placeholder="<iframe ...></iframe>" className="w-full bg-surface-container-low border-none rounded-2xl px-4 py-3 text-sm h-32 resize-none" />
                  </div>
                ) : (
                  <>
                    <div className="space-y-2">
                      <label className="text-xs font-bold text-outline ml-1">상품 링크 (쿠팡 등)</label>
                      <div className="flex gap-2">
                        <input value={url} onChange={(e) => setUrl(e.target.value)} placeholder="https://..." className="flex-1 bg-surface-container-low border-none rounded-2xl px-4 py-3 text-sm" />
                        <button onClick={fetchMetadata} disabled={fetching} className="bg-secondary text-white px-4 rounded-2xl font-bold text-xs disabled:opacity-50 flex items-center gap-2">
                          {fetching ? <Loader2 size={16} className="animate-spin" /> : '가져오기'}
                        </button>
                      </div>
                    </div>
                    <div className="space-y-2">
                      <label className="text-xs font-bold text-outline ml-1">상품명</label>
                      <input value={title} onChange={(e) => setTitle(e.target.value)} placeholder="상품 이름을 입력하세요" className="w-full bg-surface-container-low border-none rounded-2xl px-4 py-3 text-sm" />
                    </div>
                    <div className="grid grid-cols-2 gap-4">
                      <div className="space-y-2">
                        <label className="text-xs font-bold text-outline ml-1">가격</label>
                        <input value={price} onChange={(e) => setPrice(e.target.value)} placeholder="29,900원" className="w-full bg-surface-container-low border-none rounded-2xl px-4 py-3 text-sm" />
                      </div>
                      <div className="space-y-2">
                        <label className="text-xs font-bold text-outline ml-1">이미지 등록</label>
                        <label className="flex-1 bg-secondary/10 text-secondary border border-secondary/20 rounded-2xl px-3 py-3 text-[10px] font-bold cursor-pointer hover:bg-secondary/20 transition-all flex items-center justify-center gap-1">
                          <Upload size={14} /> {uploading ? '업로드 중...' : '파일 선택'}
                          <input type="file" accept="image/*" onChange={handleImageUpload} className="hidden" />
                        </label>
                      </div>
                    </div>
                    <div className="space-y-2">
                      <label className="text-xs font-bold text-outline ml-1">이미지 URL</label>
                      <input value={image.startsWith('data:') ? '파일 업로드됨' : image} onChange={(e) => setImage(e.target.value)} placeholder="https://..." disabled={image.startsWith('data:')} className="w-full bg-surface-container-low border-none rounded-2xl px-4 py-3 text-sm disabled:opacity-50" />
                      {image.startsWith('data:') && <button onClick={() => setImage('')} className="text-[10px] text-red-500 font-bold ml-1">업로드 취소</button>}
                    </div>
                    {image && <div className="aspect-video rounded-2xl overflow-hidden border border-outline-variant bg-surface-container-low"><img src={image} alt="Preview" className="w-full h-full object-contain" referrerPolicy="no-referrer" /></div>}
                  </>
                )}
              </div>
              <button onClick={handleSave} disabled={saving || (displayType === 'html' ? !htmlCode : !title || !url)} className="w-full bg-primary text-white py-4 rounded-2xl font-bold shadow-lg hover:opacity-90 disabled:opacity-50 transition-all flex items-center justify-center gap-2">
                {saving ? <Loader2 size={20} className="animate-spin" /> : '등록 완료'}
              </button>
            </motion.div>
          </motion.div>
        )}
      </AnimatePresence>

      {/* Shop Settings Modal */}
      <AnimatePresence>
        {isEditingSettings && (
          <motion.div initial={{ opacity: 0 }} animate={{ opacity: 1 }} exit={{ opacity: 0 }} className="fixed inset-0 bg-black/60 backdrop-blur-sm z-[100] flex items-end sm:items-center justify-center p-4">
            <motion.div initial={{ y: 100 }} animate={{ y: 0 }} exit={{ y: 100 }} className="bg-white w-full max-w-md rounded-t-[2.5rem] sm:rounded-[2.5rem] p-8 space-y-6 shadow-2xl">
              <div className="flex justify-between items-center">
                <h3 className="text-xl font-black">쇼핑몰 정보 설정</h3>
                <button onClick={() => setIsEditingSettings(false)} className="p-2 rounded-full hover:bg-surface-container-low"><X size={24} /></button>
              </div>
              <div className="space-y-4">
                <div className="space-y-2">
                  <label className="text-xs font-bold text-outline ml-1">상호명</label>
                  <input value={shopSettings.shopName} onChange={(e) => setShopSettings({ ...shopSettings, shopName: e.target.value })} placeholder="상호명을 입력하세요" className="w-full bg-surface-container-low border-none rounded-2xl px-4 py-3 text-sm" />
                </div>
                <div className="space-y-2">
                  <label className="text-xs font-bold text-outline ml-1">안내 문구</label>
                  <textarea value={shopSettings.shopNotice} onChange={(e) => setShopSettings({ ...shopSettings, shopNotice: e.target.value })} placeholder="방문자에게 보여줄 안내 문구" className="w-full bg-surface-container-low border-none rounded-2xl px-4 py-3 text-sm h-24 resize-none" />
                </div>
                <div className="space-y-2">
                  <label className="text-xs font-bold text-outline ml-1">아이콘 이미지 등록</label>
                  <label className="flex-1 bg-secondary/10 text-secondary border border-secondary/20 rounded-2xl px-3 py-3 text-[10px] font-bold cursor-pointer hover:bg-secondary/20 transition-all flex items-center justify-center gap-1">
                    <Upload size={14} /> {uploading ? '업로드 중...' : '파일 선택'}
                    <input type="file" accept="image/*" onChange={(e) => handleImageUpload(e, 'shopIcon')} className="hidden" />
                  </label>
                </div>
                <div className="space-y-2">
                  <label className="text-xs font-bold text-outline ml-1">아이콘 이미지 URL</label>
                  <input value={shopSettings.shopIcon.startsWith('data:') ? '파일 업로드됨' : shopSettings.shopIcon} onChange={(e) => setShopSettings({ ...shopSettings, shopIcon: e.target.value })} placeholder="https://..." disabled={shopSettings.shopIcon.startsWith('data:')} className="w-full bg-surface-container-low border-none rounded-2xl px-4 py-3 text-sm disabled:opacity-50" />
                  {shopSettings.shopIcon.startsWith('data:') && <button onClick={() => setShopSettings({ ...shopSettings, shopIcon: '' })} className="text-[10px] text-red-500 font-bold ml-1">업로드 취소</button>}
                </div>
              </div>
              <button onClick={handleSaveSettings} disabled={saving || !shopSettings.shopName} className="w-full bg-primary text-white py-4 rounded-2xl font-bold shadow-lg hover:opacity-90 disabled:opacity-50 transition-all flex items-center justify-center gap-2">
                {saving ? <Loader2 size={20} className="animate-spin" /> : '설정 저장'}
              </button>
            </motion.div>
          </motion.div>
        )}
      </AnimatePresence>
    </motion.div>
  );
};

// ─── SettingsScreen ────────────────────────────────────────────────────────
const SettingsScreen = ({ user, onBack, viewKey, setView }: { user: any; onBack: () => void; viewKey: string; setView: (v: View) => void }) => {
  const { subscription, logout } = useAuth();

  const handleLogout = () => {
    logout();
  };

  return (
    <motion.div key={viewKey} initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} exit={{ opacity: 0, y: 20 }} className="pb-32">
      <header className="fixed top-0 w-full bg-[#007B83] z-50 flex items-center px-6 py-4 gap-4 text-white shadow-md">
        <button onClick={onBack} className="p-2 rounded-full hover:bg-white/10 transition-colors text-white"><ArrowLeft size={24} /></button>
        <h1 className="text-xl font-extrabold tracking-tight">설정</h1>
      </header>
      <main className="pt-24 px-6 max-w-2xl mx-auto space-y-8">
        <section className="flex flex-col items-center gap-4 py-8">
          <div className="w-24 h-24 rounded-full overflow-hidden border-4 border-primary/20 shadow-lg bg-surface-container-low flex items-center justify-center">
            {user.photoURL ? <img src={user.photoURL} alt="Profile" className="w-full h-full object-cover" /> : <UserIcon size={48} className="text-outline" />}
          </div>
          <div className="text-center">
            <h2 className="text-xl font-bold">{user.displayName || '사용자'}</h2>
            <p className="text-sm text-on-surface-variant">{user.email}</p>
          </div>
        </section>
        <section className="bg-primary/5 p-6 rounded-3xl border border-primary/10 flex items-center justify-between">
          <div>
            <p className="text-[10px] font-bold text-primary uppercase tracking-widest">현재 요금제</p>
            <h3 className="text-xl font-extrabold uppercase">{subscription.plan}</h3>
          </div>
          <button onClick={() => setView('pricing')} className="bg-primary text-white px-6 py-3 rounded-2xl font-bold text-sm shadow-md hover:opacity-90 transition-all">요금제 변경</button>
        </section>
        <section className="space-y-3">
          <button className="w-full p-5 bg-white rounded-2xl shadow-sm flex items-center justify-between group">
            <div className="flex items-center gap-4">
              <div className="w-10 h-10 rounded-xl bg-surface-container-low flex items-center justify-center text-on-surface-variant group-hover:text-primary transition-colors"><UserIcon size={20} /></div>
              <span className="text-sm font-bold">프로필 수정</span>
            </div>
            <ChevronRight size={18} className="text-outline" />
          </button>
          <button className="w-full p-5 bg-white rounded-2xl shadow-sm flex items-center justify-between group">
            <div className="flex items-center gap-4">
              <div className="w-10 h-10 rounded-xl bg-surface-container-low flex items-center justify-center text-on-surface-variant group-hover:text-primary transition-colors"><Tag size={20} /></div>
              <span className="text-sm font-bold">카테고리 관리</span>
            </div>
            <ChevronRight size={18} className="text-outline" />
          </button>
          <button onClick={handleLogout} className="w-full p-5 bg-red-50 text-red-600 rounded-2xl shadow-sm flex items-center justify-between group">
            <div className="flex items-center gap-4">
              <div className="w-10 h-10 rounded-xl bg-red-100 flex items-center justify-center"><LogOut size={20} /></div>
              <span className="text-sm font-bold">로그아웃</span>
            </div>
            <ChevronRight size={18} className="opacity-50" />
          </button>
        </section>
        <div className="text-center py-10">
          <p className="text-[10px] font-bold text-outline uppercase tracking-widest">LinkIn v2.0.0 · MySQL Edition</p>
        </div>
      </main>
    </motion.div>
  );
};

// ─── PortfolioScreen ───────────────────────────────────────────────────────
const PortfolioScreen = ({ viewKey, user }: { viewKey: string; user: any }) => {
  const [isEditing, setIsEditing] = useState(false);
  const [portfolio, setPortfolio] = useState<Portfolio | null>(null);
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);
  const [aiLoading, setAiLoading] = useState(false);
  const [uploading, setUploading] = useState(false);
  const fileInputRef = useRef<HTMLInputElement>(null);
  const profileRef = useRef<HTMLDivElement>(null);

  const [formData, setFormData] = useState<Partial<Portfolio>>({
    name: '', title: '', bio: '', email: '', phone: '',
    phones: [], address: '', homepage: '', profileImage: '',
    links: [], experience: [], education: [], skills: [],
  });

  useEffect(() => {
    if (!user) return;
    fetch(`/api/portfolio/${user.uid}`, { headers: authHeaders() })
      .then((r) => r.json())
      .then((data) => {
        if (!data.error) { setPortfolio(data); setFormData(data); }
      })
      .finally(() => setLoading(false));
  }, [user]);

  const handleSave = async () => {
    if (!formData.name) return alert('이름은 필수 입력 항목입니다.');
    setSaving(true);
    try {
      const data = await apiRequest('PUT', '/portfolio', { ...formData, uid: user.uid });
      setPortfolio(data);
      setIsEditing(false);
    } catch (err: any) { alert(err.message || '저장에 실패했습니다.'); }
    finally { setSaving(false); }
  };

  const downloadImage = async () => {
    if (!profileRef.current) return;
    try {
      const dataUrl = await toPng(profileRef.current, { cacheBust: true, backgroundColor: '#f8fafb' });
      const link = document.createElement('a');
      link.download = `${portfolio?.name || '나'}_프로필.png`;
      link.href = dataUrl;
      link.click();
    } catch { alert('이미지 다운로드에 실패했습니다.'); }
  };

  const handleAIParse = async (fileData?: { data: string; mimeType: string }, text?: string) => {
    setAiLoading(true);
    try {
      const { GoogleGenAI, Type } = await import('@google/genai');
      const ai = new GoogleGenAI({ apiKey: import.meta.env.VITE_GEMINI_API_KEY || '' });
      const prompt = `다음 파일 또는 텍스트에서 포트폴리오 정보를 추출하여 JSON 형식으로 응답해줘. 추출할 정보: 이름, 직함, 자기소개, 이메일, 연락처, 주소, 홈페이지, 기술 스택, 경력 사항, 학력 사항.`;
      const parts: any[] = [{ text: prompt }];
      if (fileData) parts.push({ inlineData: { data: fileData.data.split(',')[1], mimeType: fileData.mimeType } });
      else if (text) parts.push({ text: `텍스트 내용: ${text}` });

      const response = await ai.models.generateContent({
        model: 'gemini-2.0-flash-exp',
        contents: [{ role: 'user', parts }],
        config: {
          responseMimeType: 'application/json',
          responseSchema: {
            type: Type.OBJECT,
            properties: {
              name: { type: Type.STRING }, title: { type: Type.STRING }, bio: { type: Type.STRING },
              email: { type: Type.STRING }, phone: { type: Type.STRING }, address: { type: Type.STRING },
              homepage: { type: Type.STRING }, skills: { type: Type.ARRAY, items: { type: Type.STRING } },
              experience: { type: Type.ARRAY, items: { type: Type.OBJECT, properties: { company: { type: Type.STRING }, role: { type: Type.STRING }, period: { type: Type.STRING }, description: { type: Type.STRING } } } },
              education: { type: Type.ARRAY, items: { type: Type.OBJECT, properties: { school: { type: Type.STRING }, degree: { type: Type.STRING }, period: { type: Type.STRING } } } },
            },
          },
        },
      });
      const parsed = JSON.parse(response.text);
      setFormData((prev) => ({ ...prev, ...parsed, links: prev.links || [], profileImage: prev.profileImage || '' }));
      alert('AI가 정보를 성공적으로 분석하여 입력란을 채웠습니다!');
    } catch { alert('AI 분석 중 오류가 발생했습니다. (PDF 또는 텍스트 파일을 권장합니다)'); }
    finally { setAiLoading(false); }
  };

  const handleFileUpload = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = async (event) => {
      const result = event.target?.result as string;
      if (file.type === 'text/plain') await handleAIParse(undefined, result);
      else await handleAIParse({ data: result, mimeType: file.type || 'application/octet-stream' });
    };
    if (file.type === 'text/plain') reader.readAsText(file);
    else reader.readAsDataURL(file);
  };

  const handleProfileImageUpload = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file) return;
    if (file.size > 800 * 1024) { alert('이미지 용량이 너무 큽니다. 800KB 이하의 이미지를 선택해주세요.'); return; }
    setUploading(true);
    const reader = new FileReader();
    reader.onloadend = () => { setFormData((prev) => ({ ...prev, profileImage: reader.result as string })); setUploading(false); };
    reader.readAsDataURL(file);
  };

  const handleShare = async () => {
    const shareUrl = `${window.location.origin}/?view=portfolio&uid=${user?.uid || ''}`;
    try {
      if (navigator.share) await navigator.share({ title: `${formData.name}의 프로필`, text: formData.title || '저의 프로필을 확인해보세요!', url: shareUrl });
      else { await navigator.clipboard.writeText(shareUrl); alert('프로필 링크가 클립보드에 복사되었습니다.'); }
    } catch { }
  };

  if (loading) return <div className="min-h-screen flex items-center justify-center"><Loader2 className="animate-spin text-primary" /></div>;

  return (
    <motion.div key={viewKey} initial={{ opacity: 0 }} animate={{ opacity: 1 }} exit={{ opacity: 0 }} className="pb-32 bg-surface min-h-screen">
      <header className="fixed top-0 w-full bg-[#007B83] z-50 px-6 py-4 text-white shadow-md flex justify-between items-center">
        <h1 className="text-2xl font-extrabold tracking-tight flex items-center gap-2"><Briefcase size={28} /> 프로필</h1>
        <div className="flex items-center gap-2">
          {portfolio && !isEditing && (
            <button onClick={downloadImage} className="bg-white/10 text-white p-2 rounded-xl hover:bg-white/20 transition-all"><ImageIcon size={24} /></button>
          )}
          {portfolio && (
            <button onClick={handleShare} className="bg-white/10 text-white p-2 rounded-xl hover:bg-white/20 transition-all"><Share2 size={24} /></button>
          )}
          <button onClick={() => setIsEditing(!isEditing)} className="bg-white text-primary p-2 rounded-xl shadow-sm hover:scale-105 transition-all">
            {isEditing ? <X size={24} /> : <Edit size={24} />}
          </button>
        </div>
      </header>

      <main ref={profileRef} className="pt-24 px-6 max-w-2xl mx-auto space-y-8 bg-surface">
        {isEditing ? (
          <div className="space-y-8 animate-in fade-in slide-in-from-bottom-4">
            <div className="bg-primary/5 border-2 border-dashed border-primary/20 rounded-[2.5rem] p-8 text-center space-y-4">
              <div className="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto text-primary"><Sparkles size={32} /></div>
              <div className="space-y-1">
                <h3 className="text-lg font-black text-primary">AI 자동 완성</h3>
                <p className="text-xs text-on-surface-variant font-medium">기존 이력서(PDF, TXT, HWP 등)를 업로드하면 AI가 분석하여 내용을 채워줍니다.</p>
              </div>
              <label className="inline-block bg-primary text-white px-6 py-3 rounded-2xl font-bold text-sm cursor-pointer hover:opacity-90 transition-all">
                {aiLoading ? <Loader2 className="animate-spin" /> : '파일 업로드'}
                <input type="file" accept=".txt,.pdf,.hwp" onChange={handleFileUpload} className="hidden" disabled={aiLoading} />
              </label>
            </div>

            <div className="bg-white rounded-[2.5rem] p-8 shadow-sm border border-white space-y-6">
              <div className="flex flex-col items-center space-y-4">
                <div onClick={() => fileInputRef.current?.click()} className="w-24 h-24 bg-surface-container-low rounded-full flex items-center justify-center overflow-hidden border-4 border-white shadow-md relative group cursor-pointer">
                  {formData.profileImage ? <img src={formData.profileImage} alt="Profile" className="w-full h-full object-cover" /> : <UserIcon size={40} className="text-outline" />}
                  <div className="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity"><Upload size={20} className="text-white" /></div>
                  <input type="file" ref={fileInputRef} accept="image/*" onChange={handleProfileImageUpload} className="hidden" />
                </div>
                <button onClick={() => fileInputRef.current?.click()} className="text-[10px] font-bold text-primary uppercase bg-primary/10 px-3 py-1 rounded-full">사진 변경하기</button>
              </div>

              <div className="space-y-4">
                <div className="space-y-2"><label className="text-xs font-bold text-outline ml-1">이름 *</label><input value={formData.name} onChange={(e) => setFormData({ ...formData, name: e.target.value })} placeholder="홍길동" className="w-full bg-surface-container-low border-none rounded-2xl px-4 py-3 text-sm" /></div>
                <div className="space-y-2"><label className="text-xs font-bold text-outline ml-1">직함 / 한 줄 소개</label><input value={formData.title} onChange={(e) => setFormData({ ...formData, title: e.target.value })} placeholder="UI/UX 디자이너" className="w-full bg-surface-container-low border-none rounded-2xl px-4 py-3 text-sm" /></div>
                <div className="space-y-2"><label className="text-xs font-bold text-outline ml-1">자기소개</label><textarea value={formData.bio} onChange={(e) => setFormData({ ...formData, bio: e.target.value })} placeholder="간단한 자기소개를 입력하세요" className="w-full bg-surface-container-low border-none rounded-2xl px-4 py-3 text-sm h-32 resize-none" /></div>

                <div className="space-y-3">
                  <div className="flex justify-between items-center ml-1">
                    <label className="text-xs font-bold text-outline">연락처 (최대 3개)</label>
                    {(!formData.phones || formData.phones.length < 2) && (
                      <button onClick={() => setFormData({ ...formData, phones: [...(formData.phones || []), ''] })} className="text-[10px] font-bold text-primary flex items-center gap-1 bg-primary/10 px-2 py-1 rounded-lg"><Plus size={12} /> 추가하기</button>
                    )}
                  </div>
                  <input value={formData.phone} onChange={(e) => setFormData({ ...formData, phone: e.target.value })} placeholder="연락처 1 (대표)" className="w-full bg-surface-container-low border-none rounded-2xl px-4 py-3 text-sm" />
                  {formData.phones?.map((p, i) => (
                    <div key={i} className="flex items-center gap-2">
                      <input value={p} onChange={(e) => { const np = [...(formData.phones || [])]; np[i] = e.target.value; setFormData({ ...formData, phones: np }); }} placeholder={`연락처 ${i + 2}`} className="flex-1 bg-surface-container-low border-none rounded-2xl px-4 py-3 text-sm" />
                      <button onClick={() => setFormData({ ...formData, phones: formData.phones?.filter((_, idx) => idx !== i) })} className="p-2 text-outline hover:text-red-500 transition-colors"><Trash2 size={18} /></button>
                    </div>
                  ))}
                </div>

                <div className="space-y-2"><label className="text-xs font-bold text-outline ml-1">이메일</label><input value={formData.email} onChange={(e) => setFormData({ ...formData, email: e.target.value })} placeholder="example@email.com" className="w-full bg-surface-container-low border-none rounded-2xl px-4 py-3 text-sm" /></div>
                <div className="space-y-2"><label className="text-xs font-bold text-outline ml-1">주소</label><input value={formData.address} onChange={(e) => setFormData({ ...formData, address: e.target.value })} placeholder="서울특별시 강남구..." className="w-full bg-surface-container-low border-none rounded-2xl px-4 py-3 text-sm" /></div>
                <div className="space-y-2"><label className="text-xs font-bold text-outline ml-1">홈페이지 주소</label><input value={formData.homepage} onChange={(e) => setFormData({ ...formData, homepage: e.target.value })} placeholder="https://yourwebsite.com" className="w-full bg-surface-container-low border-none rounded-2xl px-4 py-3 text-sm" /></div>
              </div>

              <button onClick={handleSave} disabled={saving || !formData.name} className="w-full bg-primary text-white py-4 rounded-2xl font-bold shadow-lg hover:opacity-90 disabled:opacity-50 transition-all flex items-center justify-center gap-2">
                {saving ? <Loader2 className="animate-spin" /> : '프로필 저장'}
              </button>
            </div>
          </div>
        ) : portfolio ? (
          <div className="space-y-8 animate-in fade-in slide-in-from-bottom-4">
            <section className="bg-white rounded-[2.5rem] p-10 shadow-sm border border-white flex flex-col items-center text-center space-y-6">
              <div className="w-32 h-32 bg-surface-container-low rounded-full flex items-center justify-center overflow-hidden border-4 border-white shadow-xl">
                {portfolio.profileImage ? <img src={portfolio.profileImage} alt={portfolio.name} className="w-full h-full object-cover" /> : <UserIcon size={64} className="text-outline/20" />}
              </div>
              <div className="space-y-2">
                <h2 className="text-3xl font-black tracking-tight text-on-surface">{portfolio.name}</h2>
                <p className="text-lg font-bold text-primary">{portfolio.title}</p>
                <p className="text-sm text-on-surface-variant font-medium max-w-md mx-auto leading-relaxed">{portfolio.bio}</p>
              </div>
              <div className="flex flex-wrap justify-center gap-3">
                {portfolio.phone && <a href={`tel:${portfolio.phone}`} className="flex items-center gap-2 bg-surface-container-low px-4 py-2 rounded-full text-xs font-bold text-on-surface-variant hover:bg-primary/10 transition-colors"><Phone size={14} /> {portfolio.phone}</a>}
                {portfolio.phones?.map((p, i) => p && <a key={i} href={`tel:${p}`} className="flex items-center gap-2 bg-surface-container-low px-4 py-2 rounded-full text-xs font-bold text-on-surface-variant hover:bg-primary/10 transition-colors"><Phone size={14} /> {p}</a>)}
                {portfolio.email && <div className="flex items-center gap-2 bg-surface-container-low px-4 py-2 rounded-full text-xs font-bold text-on-surface-variant"><Mail size={14} /> {portfolio.email}</div>}
                {portfolio.address && <div className="flex items-center gap-2 bg-surface-container-low px-4 py-2 rounded-full text-xs font-bold text-on-surface-variant"><Home size={14} /> {portfolio.address}</div>}
                {portfolio.homepage && <a href={portfolio.homepage} target="_blank" rel="noopener noreferrer" className="flex items-center gap-2 bg-surface-container-low px-4 py-2 rounded-full text-xs font-bold text-on-surface-variant hover:bg-primary/10 transition-colors"><Globe size={14} /> 홈페이지</a>}
              </div>
            </section>

            <section className="bg-white rounded-[2.5rem] p-8 shadow-sm border border-white flex flex-col items-center space-y-4">
              <h3 className="text-sm font-black text-outline uppercase tracking-widest">내 프로필 QR</h3>
              <div className="p-4 bg-white rounded-3xl shadow-inner border border-surface-container-low">
                <QRCodeSVG value={`${window.location.origin}/?view=portfolio&uid=${user?.uid}`} size={160} level="H" includeMargin={false} />
              </div>
              <button onClick={handleShare} className="flex items-center gap-2 bg-surface-container-low px-4 py-2 rounded-xl text-xs font-bold text-on-surface-variant hover:bg-primary/10 transition-colors"><LinkIcon size={14} /> 링크 복사하기</button>
              <p className="text-[10px] text-outline font-bold">이 QR을 스캔하면 바로 프로필로 연결됩니다.</p>
            </section>

            {portfolio.skills && portfolio.skills.length > 0 && (
              <section className="space-y-4">
                <h3 className="text-lg font-black px-2 flex items-center gap-2"><Star size={20} className="text-primary" /> 보유 기술</h3>
                <div className="flex flex-wrap gap-2">{portfolio.skills.map((skill, i) => <span key={i} className="bg-white px-4 py-2 rounded-2xl text-xs font-bold shadow-sm border border-white">{skill}</span>)}</div>
              </section>
            )}

            {portfolio.experience && portfolio.experience.length > 0 && (
              <section className="space-y-4">
                <h3 className="text-lg font-black px-2 flex items-center gap-2"><Briefcase size={20} className="text-primary" /> 경력 사항</h3>
                <div className="space-y-4">
                  {portfolio.experience.map((exp, i) => (
                    <div key={i} className="bg-white p-6 rounded-3xl shadow-sm border border-white space-y-2">
                      <div className="flex justify-between items-start">
                        <div><h4 className="font-black text-on-surface">{exp.role}</h4><p className="text-sm font-bold text-primary">{exp.company}</p></div>
                        <span className="text-[10px] font-bold text-outline bg-surface-container-low px-2 py-1 rounded-lg">{exp.period}</span>
                      </div>
                      <p className="text-xs text-on-surface-variant leading-relaxed">{exp.description}</p>
                    </div>
                  ))}
                </div>
              </section>
            )}

            {portfolio.education && portfolio.education.length > 0 && (
              <section className="space-y-4">
                <h3 className="text-lg font-black px-2 flex items-center gap-2"><FileText size={20} className="text-primary" /> 학력 사항</h3>
                <div className="space-y-4">
                  {portfolio.education.map((edu, i) => (
                    <div key={i} className="bg-white p-6 rounded-3xl shadow-sm border border-white flex justify-between items-center">
                      <div><h4 className="font-black text-on-surface">{edu.school}</h4><p className="text-xs font-bold text-primary">{edu.degree}</p></div>
                      <span className="text-[10px] font-bold text-outline bg-surface-container-low px-2 py-1 rounded-lg">{edu.period}</span>
                    </div>
                  ))}
                </div>
              </section>
            )}
          </div>
        ) : (
          <div className="flex flex-col items-center justify-center py-20 text-center space-y-6">
            <div className="w-24 h-24 bg-surface-container-low rounded-full flex items-center justify-center text-outline/20"><Briefcase size={48} /></div>
            <div className="space-y-2">
              <h3 className="text-xl font-black">아직 프로필이 없습니다</h3>
              <p className="text-sm text-on-surface-variant max-w-xs mx-auto">나를 소개하는 멋진 프로필을 작성하고 링크로 간편하게 공유해보세요.</p>
            </div>
            <button onClick={() => setIsEditing(true)} className="bg-primary text-white px-8 py-4 rounded-2xl font-bold shadow-lg hover:scale-105 transition-all">프로필 만들기</button>
          </div>
        )}
      </main>
    </motion.div>
  );
};

// ─── PricingScreen ─────────────────────────────────────────────────────────
const PricingScreen = ({ onBack, viewKey }: { onBack: () => void; viewKey: string }) => {
  const { subscription, refreshUser } = useAuth();
  const [loading, setLoading] = useState<string | null>(null);

  const plans = [
    { id: 'free', name: 'Free', price: '무료', limit: 20, features: ['최대 20개 저장', '기본 QR 스타일', '기본 통계', '나의 쇼핑 자동 공유 수신'] },
    { id: 'basic', name: 'Basic', price: '3,300원', limit: 50, features: ['최대 50개 저장', '모든 QR 스타일', '상세 클릭 통계', '내 쇼핑 직접 관리'] },
    { id: 'pro', name: 'Pro', price: '5,500원', limit: 100, features: ['최대 100개 저장', '맞춤형 카테고리', '우선 고객 지원', '내 쇼핑 직접 관리'] },
    { id: 'unlimited', name: 'Unlimited', price: '9,900원', limit: 300, features: ['최대 300개 저장', '모든 프리미엄 기능', '광고 제거', '내 쇼핑 직접 관리'] },
  ];

  const handleSubscribe = async (planId: string) => {
    if (planId === subscription.plan) return;
    setLoading(planId);
    try {
      await apiRequest('PUT', '/subscription', { plan: planId });
      await refreshUser();
      alert(`${planId.toUpperCase()} 요금제로 변경되었습니다.`);
    } catch (err: any) { alert(err.message || '결제 처리에 실패했습니다.'); }
    finally { setLoading(null); }
  };

  return (
    <motion.div key={viewKey} initial={{ opacity: 0, x: 20 }} animate={{ opacity: 1, x: 0 }} exit={{ opacity: 0, x: -20 }} className="pb-32">
      <header className="fixed top-0 w-full bg-[#007B83] z-50 flex items-center px-6 py-4 gap-4 text-white shadow-md">
        <button onClick={onBack} className="p-2 rounded-full hover:bg-white/10 transition-colors text-white"><ArrowLeft size={24} /></button>
        <h1 className="text-xl font-extrabold tracking-tight">요금제 선택</h1>
      </header>
      <main className="pt-24 px-6 max-w-2xl mx-auto space-y-8">
        <div className="text-center space-y-2 py-4">
          <h2 className="text-2xl font-black text-primary">더 많은 링크를 관리하세요</h2>
          <p className="text-sm text-on-surface-variant">필요에 맞는 최적의 플랜을 선택하세요.</p>
        </div>
        <div className="space-y-4">
          {plans.map((plan) => (
            <div key={plan.id} className={cn('bg-white p-6 rounded-[2.5rem] shadow-sm border-2 transition-all relative overflow-hidden', subscription.plan === plan.id ? 'border-primary bg-primary/5' : 'border-outline-variant')}>
              {subscription.plan === plan.id && <div className="absolute top-0 right-0 bg-primary text-white px-4 py-1 rounded-bl-2xl text-[10px] font-bold">현재 이용 중</div>}
              <div className="flex justify-between items-start mb-6">
                <div>
                  <h3 className="text-lg font-black uppercase tracking-tight">{plan.name}</h3>
                  <p className="text-2xl font-black text-primary mt-1">{plan.price}<span className="text-xs font-bold text-outline ml-1">/ 월</span></p>
                </div>
                <div className="w-12 h-12 bg-surface-container-low rounded-2xl flex items-center justify-center text-primary">
                  {plan.id === 'unlimited' ? <ShieldCheck size={28} /> : <QrCode size={28} />}
                </div>
              </div>
              <ul className="space-y-3 mb-8">
                {plan.features.map((feature, i) => (
                  <li key={i} className="flex items-center gap-3 text-sm font-medium text-on-surface-variant"><Check size={16} className="text-primary shrink-0" /> {feature}</li>
                ))}
              </ul>
              <button onClick={() => handleSubscribe(plan.id)} disabled={loading !== null || subscription.plan === plan.id} className={cn('w-full py-4 rounded-2xl font-bold transition-all shadow-md', subscription.plan === plan.id ? 'bg-surface-container-high text-outline cursor-default' : 'bg-primary text-white hover:opacity-90')}>
                {loading === plan.id ? '처리 중...' : subscription.plan === plan.id ? '사용 중' : '구독하기'}
              </button>
            </div>
          ))}
        </div>
        <div className="bg-surface-container-low p-6 rounded-3xl space-y-3">
          <p className="text-xs text-on-surface-variant leading-relaxed">* 모든 요금제는 부가세 포함 가격입니다.<br />* 구독 해지는 설정 페이지에서 언제든지 가능합니다.<br />* 결제 관련 문의는 고객센터로 연락주시기 바랍니다.</p>
        </div>
      </main>
    </motion.div>
  );
};
