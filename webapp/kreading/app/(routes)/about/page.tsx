import Container from '@/app/components/layout/Container';
import Section from '@/app/components/layout/Section';
import Card from '@/app/components/ui/Card';
import Badge from '@/app/components/ui/Badge';

export const metadata = {
  title: '기관 소개 - 국민독서인지문화원',
  description: 'AI시대 인간 핵심역량개발을 선도하는 국민독서인지문화원을 소개합니다.',
};

export default function AboutPage() {
  return (
    <main>
      {/* 헤더 섹션 */}
      <Section className="bg-gradient-to-r from-primary-600 to-primary-800 text-white">
        <Container>
          <div className="py-16 text-center">
            <h1 className="text-4xl md:text-5xl font-bold mb-4">기관 소개</h1>
            <p className="text-xl text-primary-100 max-w-2xl mx-auto">
              AI시대 인간 핵심역량개발을 선도하는 국민독서인지문화원
            </p>
          </div>
        </Container>
      </Section>

      {/* 비전 섹션 */}
      <Section>
        <Container>
          <div className="text-center mb-12">
            <h2 className="text-3xl font-bold mb-4">비전</h2>
            <p className="text-xl text-gray-600">
              AI시대 인간 핵심역량개발의 선도기관
            </p>
          </div>
          
          <div className="grid md:grid-cols-3 gap-8">
            <Card padding="lg" shadow="lg" hover>
              <div className="text-center">
                <div className="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                  <span className="text-3xl">🎯</span>
                </div>
                <h3 className="text-xl font-bold mb-2">미션</h3>
                <p className="text-gray-600">
                  AI시대를 살아가는 데 필요한 인간 핵심역량을 개발하고 보급
                </p>
              </div>
            </Card>
            
            <Card padding="lg" shadow="lg" hover>
              <div className="text-center">
                <div className="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                  <span className="text-3xl">💡</span>
                </div>
                <h3 className="text-xl font-bold mb-2">핵심가치</h3>
                <p className="text-gray-600">
                  창의성, 비판적 사고, 협업, 소통 능력 개발
                </p>
              </div>
            </Card>
            
            <Card padding="lg" shadow="lg" hover>
              <div className="text-center">
                <div className="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                  <span className="text-3xl">🚀</span>
                </div>
                <h3 className="text-xl font-bold mb-2">목표</h3>
                <p className="text-gray-600">
                  전국 단위 역량개발 네트워크 구축 및 확산
                </p>
              </div>
            </Card>
          </div>
        </Container>
      </Section>

      {/* 연혁 섹션 */}
      <Section className="bg-gray-50">
        <Container>
          <h2 className="text-3xl font-bold text-center mb-12">주요 연혁</h2>
          
          <div className="max-w-3xl mx-auto space-y-8">
            <div className="flex gap-4">
              <div className="flex-shrink-0">
                <Badge variant="primary" size="lg">2023</Badge>
              </div>
              <div>
                <h3 className="text-xl font-bold mb-2">사단법인 설립</h3>
                <p className="text-gray-600">
                  국민독서인지문화원 정식 출범
                </p>
              </div>
            </div>
            
            <div className="flex gap-4">
              <div className="flex-shrink-0">
                <Badge variant="primary" size="lg">2024</Badge>
              </div>
              <div>
                <h3 className="text-xl font-bold mb-2">주요 프로그램 론칭</h3>
                <p className="text-gray-600">
                  독서토론 프로그램, AI시대 핵심역량 개발 프로그램 등 론칭
                </p>
              </div>
            </div>
            
            <div className="flex gap-4">
              <div className="flex-shrink-0">
                <Badge variant="primary" size="lg">2025</Badge>
              </div>
              <div>
                <h3 className="text-xl font-bold mb-2">전국 네트워크 확대</h3>
                <p className="text-gray-600">
                  전국 주요 도시 거점 센터 설립 및 운영
                </p>
              </div>
            </div>
          </div>
        </Container>
      </Section>

      {/* 조직 구조 섹션 */}
      <Section>
        <Container>
          <h2 className="text-3xl font-bold text-center mb-12">조직 구조</h2>
          
          <div className="max-w-4xl mx-auto">
            <Card padding="lg" shadow="lg">
              <div className="text-center mb-8">
                <h3 className="text-2xl font-bold mb-2">원장</h3>
                <p className="text-gray-600">대표이사</p>
              </div>
              
              <div className="grid md:grid-cols-3 gap-6">
                <div className="text-center">
                  <div className="bg-primary-50 rounded-lg p-4 mb-2">
                    <h4 className="font-bold">교육사업부</h4>
                  </div>
                  <ul className="text-sm text-gray-600 space-y-1">
                    <li>프로그램 개발</li>
                    <li>교육 운영</li>
                    <li>강사 관리</li>
                  </ul>
                </div>
                
                <div className="text-center">
                  <div className="bg-primary-50 rounded-lg p-4 mb-2">
                    <h4 className="font-bold">연구개발부</h4>
                  </div>
                  <ul className="text-sm text-gray-600 space-y-1">
                    <li>콘텐츠 연구</li>
                    <li>교재 개발</li>
                    <li>품질 관리</li>
                  </ul>
                </div>
                
                <div className="text-center">
                  <div className="bg-primary-50 rounded-lg p-4 mb-2">
                    <h4 className="font-bold">운영지원부</h4>
                  </div>
                  <ul className="text-sm text-gray-600 space-y-1">
                    <li>행정 관리</li>
                    <li>재무 관리</li>
                    <li>홍보 마케팅</li>
                  </ul>
                </div>
              </div>
            </Card>
          </div>
        </Container>
      </Section>

      {/* 찾아오시는 길 섹션 */}
      <Section className="bg-gray-50">
        <Container>
          <h2 className="text-3xl font-bold text-center mb-12">찾아오시는 길</h2>
          
          <div className="grid md:grid-cols-2 gap-8">
            <Card padding="lg">
              <h3 className="text-xl font-bold mb-4">주소 및 연락처</h3>
              <div className="space-y-3 text-gray-600">
                <div>
                  <strong className="text-gray-900">주소:</strong>
                  <p className="mt-1">서울특별시 송파구 양재대로 60길 13-17</p>
                </div>
                <div>
                  <strong className="text-gray-900">전화:</strong>
                  <p className="mt-1">031-764-1883</p>
                </div>
                <div>
                  <strong className="text-gray-900">이메일:</strong>
                  <p className="mt-1">1pagebook@naver.com</p>
                </div>
                <div>
                  <strong className="text-gray-900">운영시간:</strong>
                  <p className="mt-1">평일 09:00 - 18:00 (주말 및 공휴일 휴무)</p>
                </div>
              </div>
            </Card>
            
            <Card padding="lg">
              <h3 className="text-xl font-bold mb-4">오시는 방법</h3>
              <div className="space-y-3 text-gray-600">
                <div>
                  <strong className="text-gray-900">지하철:</strong>
                  <p className="mt-1">8호선 가락시장역 3번 출구에서 도보 8분</p>
                  <p className="mt-1">3호선/8호선 가락시장역 또는 8호선 문정역 이용 가능</p>
                </div>
                <div>
                  <strong className="text-gray-900">버스:</strong>
                  <p className="mt-1">간선: 30, 340, 350, 360</p>
                  <p className="mt-1">지선: 3217, 3316, 3411, 3414, 3422</p>
                  <p className="mt-1 text-sm">※ 가락시장역 또는 문정동 정류장 하차</p>
                </div>
                <div>
                  <strong className="text-gray-900">주차:</strong>
                  <p className="mt-1">건물 인근 공영주차장 이용 가능</p>
                  <p className="mt-1 text-sm">※ 방문 전 전화 문의 권장</p>
                </div>
              </div>
            </Card>
          </div>
        </Container>
      </Section>
    </main>
  );
}
