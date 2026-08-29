import { ShoppingBag, ShoppingCart, Share2, Edit, Trash2 } from 'lucide-react';
import { cn } from '../lib/utils';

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

interface ShopPreviewProps {
  products: Product[];
  shopSettings: ShopSettings;
  isSponsored: boolean;
  /** 편집 컨트롤(수정/삭제 버튼, 설정 편집)을 표시할지. 미리보기(공개형)에서는 false */
  editable?: boolean;
  /** 상단 쇼핑몰 프로필 카드 표시 여부(공개 페이지는 자체 프로필이 있어 false로 숨김) */
  showProfile?: boolean;
  onEditSettings?: () => void;
  onEditProduct?: (p: Product) => void;
  onDeleteProduct?: (id: string) => void;
  onShareProduct?: (p: Product) => void;
}

/**
 * 쇼핑 페이지의 "보여지는 화면"만 렌더링하는 재사용 컴포넌트.
 * - 데스크톱: 오른쪽 폰 목업 안 미리보기로 사용 (editable=false)
 * - 모바일: 단일 컬럼 실제 화면으로 사용 (editable=true)
 */
export default function ShopPreview({
  products,
  shopSettings,
  isSponsored,
  editable = false,
  showProfile = true,
  onEditSettings,
  onEditProduct,
  onDeleteProduct,
  onShareProduct,
}: ShopPreviewProps) {
  const htmlItems = products.filter((p) => p.displayType === 'html');
  const featuredItems = products.filter((p) => p.displayType === 'featured');
  const listItems = products.filter((p) => p.displayType === 'list');

  return (
    <div className="space-y-8">
      {/* 쇼핑몰 프로필 카드 */}
      {showProfile && (
      <section className="px-5 pt-4">
        <div className="bg-white rounded-[2rem] p-7 shadow-soft border border-white flex flex-col items-center text-center space-y-3 relative group">
          {editable && !isSponsored && onEditSettings && (
            <button
              onClick={onEditSettings}
              className="absolute top-4 right-4 p-2 bg-surface-container-low text-outline rounded-full opacity-0 group-hover:opacity-100 transition-opacity"
            >
              <Edit size={16} />
            </button>
          )}
          <div className="w-20 h-20 bg-primary/10 rounded-full flex items-center justify-center overflow-hidden border-4 border-white shadow-md">
            {shopSettings.shopIcon ? (
              <img src={shopSettings.shopIcon} alt="Shop Icon" className="w-full h-full object-cover" referrerPolicy="no-referrer" />
            ) : (
              <ShoppingBag size={32} className="text-primary" />
            )}
          </div>
          <div className="space-y-1">
            <h2 className="text-xl font-black tracking-tight text-on-surface break-keep">{shopSettings.shopName || '나의 쇼핑 보관함'}</h2>
            <p className="text-sm text-outline font-medium break-keep">{shopSettings.shopNotice}</p>
          </div>
        </div>
      </section>
      )}

      {/* HTML 위젯 */}
      {htmlItems.length > 0 && (
        <section className="space-y-4">
          <div className="px-5"><h3 className="text-base font-black text-on-surface">추천 상품 (HTML)</h3></div>
          <div className="flex overflow-x-auto gap-4 px-5 pb-4 no-scrollbar">
            {htmlItems.map((product) => (
              <div key={product.id} className="relative group shrink-0">
                {editable && !isSponsored && (
                  <div className="absolute -top-2 -right-2 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity z-10">
                    <button onClick={() => onEditProduct?.(product)} className="p-1.5 bg-blue-500 text-white rounded-full shadow-lg"><Edit size={12} /></button>
                    <button onClick={() => onDeleteProduct?.(product.id)} className="p-1.5 bg-red-500 text-white rounded-full shadow-lg"><Trash2 size={12} /></button>
                  </div>
                )}
                <div className="bg-white rounded-2xl overflow-hidden shadow-soft" dangerouslySetInnerHTML={{ __html: product.htmlCode || '' }} />
              </div>
            ))}
          </div>
        </section>
      )}

      {/* 인기(가로형) */}
      {featuredItems.length > 0 && (
        <section className="space-y-4">
          <div className="px-5"><h3 className="text-base font-black text-on-surface">인기 상품</h3></div>
          <div className="flex overflow-x-auto gap-4 px-5 pb-4 no-scrollbar">
            {featuredItems.map((product) => (
              <div key={product.id} className="w-[150px] shrink-0 bg-white rounded-[1.75rem] shadow-soft overflow-hidden flex flex-col group relative border border-white">
                <div className="absolute top-2 right-2 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity z-10">
                  <button onClick={() => onShareProduct?.(product)} className="p-1.5 bg-white/80 text-primary rounded-full shadow-sm"><Share2 size={12} /></button>
                  {editable && !isSponsored && <button onClick={() => onEditProduct?.(product)} className="p-1.5 bg-white/80 text-blue-500 rounded-full shadow-sm"><Edit size={12} /></button>}
                  {editable && !isSponsored && <button onClick={() => onDeleteProduct?.(product.id)} className="p-1.5 bg-white/80 text-red-500 rounded-full shadow-sm"><Trash2 size={12} /></button>}
                </div>
                <div className="aspect-[4/5] bg-surface-container-low relative overflow-hidden">
                  <img src={product.image} alt={product.title} className="w-full h-full object-cover" referrerPolicy="no-referrer" />
                </div>
                <div className="p-3.5 flex-1 flex flex-col justify-between space-y-2">
                  <h4 className="text-xs font-bold line-clamp-2 leading-tight h-8">{product.title}</h4>
                  <p className="text-primary font-black text-sm">{product.price}</p>
                  <a href={product.url} target="_blank" rel="noopener noreferrer" className="w-full bg-primary/10 text-primary py-2 rounded-xl text-[10px] font-bold text-center press">상세보기</a>
                </div>
              </div>
            ))}
          </div>
        </section>
      )}

      {/* 전체(세로형) */}
      {listItems.length > 0 && (
        <section className="px-5 space-y-4">
          <h3 className="text-base font-black text-on-surface">전체 상품</h3>
          <div className="space-y-3">
            {listItems.map((product) => (
              <div key={product.id} className="bg-white rounded-3xl shadow-soft p-3 flex gap-4 group relative border border-white">
                <div className="absolute -top-2 -right-2 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity z-10">
                  <button onClick={() => onShareProduct?.(product)} className="p-1.5 bg-white text-primary rounded-full shadow-lg border"><Share2 size={12} /></button>
                  {editable && !isSponsored && <button onClick={() => onEditProduct?.(product)} className="p-1.5 bg-white text-blue-500 rounded-full shadow-lg border"><Edit size={12} /></button>}
                  {editable && !isSponsored && <button onClick={() => onDeleteProduct?.(product.id)} className="p-1.5 bg-white text-red-500 rounded-full shadow-lg border"><Trash2 size={12} /></button>}
                </div>
                <div className="w-20 h-20 rounded-2xl overflow-hidden bg-surface-container-low shrink-0">
                  <img src={product.image} alt={product.title} className="w-full h-full object-cover" referrerPolicy="no-referrer" />
                </div>
                <div className="flex-1 flex flex-col justify-center py-1 space-y-2 min-w-0">
                  <h4 className="text-sm font-bold line-clamp-2 break-keep">{product.title}</h4>
                  <div className="flex items-center justify-between gap-2">
                    <p className="text-primary font-black text-base">{product.price}</p>
                    <a href={product.url} target="_blank" rel="noopener noreferrer" className="bg-primary text-white px-3.5 py-2 rounded-xl text-[10px] font-bold shadow-sm shrink-0 press">구매하기</a>
                  </div>
                </div>
              </div>
            ))}
          </div>
        </section>
      )}

      {products.length === 0 && (
        <div className="py-16 text-center space-y-4 px-5">
          <div className="w-20 h-20 bg-surface-container-low rounded-full flex items-center justify-center mx-auto text-outline"><ShoppingCart size={40} /></div>
          <p className="text-sm text-outline">등록된 상품이 없습니다.<br />레퍼럴 링크를 등록해보세요!</p>
        </div>
      )}
    </div>
  );
}
