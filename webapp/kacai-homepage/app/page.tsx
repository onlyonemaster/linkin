export default function HomePage() {
  return (
    <div className="min-h-screen bg-gradient-to-br from-blue-50 via-white to-purple-50">
      {/* Header */}
      <header className="bg-white shadow-sm border-b border-gray-200">
        <div className="container mx-auto px-6 py-4">
          <div className="flex items-center justify-between">
            <div className="flex items-center space-x-4">
              <div className="text-2xl font-bold text-blue-600">
                국민AI역량진흥문화원
              </div>
              <div className="text-sm text-gray-500">
                National AI Competency Promotion Culture Center
              </div>
            </div>
            <nav className="hidden md:flex items-center space-x-8">
              <a href="#about" className="text-gray-700 hover:text-blue-600 transition">법인소개</a>
              <a href="#business" className="text-gray-700 hover:text-blue-600 transition">사업안내</a>
              <a href="#programs" className="text-gray-700 hover:text-blue-600 transition">프로그램</a>
              <a href="#contact" className="text-gray-700 hover:text-blue-600 transition">문의하기</a>
            </nav>
          </div>
        </div>
      </header>

      {/* Hero Section */}
      <section className="container mx-auto px-6 py-20">
        <div className="text-center max-w-4xl mx-auto">
          <h1 className="text-5xl md:text-6xl font-bold text-gray-900 mb-6">
            AI가 일하는 시대<br />
            <span className="text-blue-600">인간은 방향을 설계합니다</span>
          </h1>
          <p className="text-xl text-gray-600 mb-8">
            단순한 기술 사용자를 넘어, AI를 통해 문제를 정의하고<br />
            새로운 가치를 창출하는 주체적인 인간 역량을 진흥합니다
          </p>
          <div className="flex justify-center gap-4">
            <button className="px-8 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-lg font-medium">
              사업 소개 보기
            </button>
            <button className="px-8 py-3 border-2 border-blue-600 text-blue-600 rounded-lg hover:bg-blue-50 transition text-lg font-medium">
              프로그램 신청
            </button>
          </div>
        </div>
      </section>

      {/* 법인 진화 역사 */}
      <section className="bg-white py-20">
        <div className="container mx-auto px-6">
          <h2 className="text-4xl font-bold text-center mb-12">법인의 3단계 진화</h2>
          <div className="grid md:grid-cols-3 gap-8">
            <div className="bg-blue-50 p-8 rounded-xl">
              <div className="text-4xl mb-4">📚</div>
              <div className="text-sm text-blue-600 font-medium mb-2">2011-2020</div>
              <h3 className="text-2xl font-bold mb-4">독서 인재 개발</h3>
              <p className="text-gray-600">
                원페이지북, 독서코칭을 통한<br />
                독서역량 강화 및 인재 양성
              </p>
            </div>
            <div className="bg-purple-50 p-8 rounded-xl">
              <div className="text-4xl mb-4">🧠</div>
              <div className="text-sm text-purple-600 font-medium mb-2">2021-2023</div>
              <h3 className="text-2xl font-bold mb-4">독서+인지 문화</h3>
              <p className="text-gray-600">
                3KEY 인지코칭을 통한<br />
                인지역량과 문화 확산
              </p>
            </div>
            <div className="bg-pink-50 p-8 rounded-xl">
              <div className="text-4xl mb-4">🤖</div>
              <div className="text-sm text-pink-600 font-medium mb-2">2024-현재</div>
              <h3 className="text-2xl font-bold mb-4">AI 역량 진흥</h3>
              <p className="text-gray-600">
                AI 시대의 인간 핵심역량<br />
                개발 및 문화 조성
              </p>
            </div>
          </div>
        </div>
      </section>

      {/* 핵심 사업 */}
      <section className="py-20">
        <div className="container mx-auto px-6">
          <h2 className="text-4xl font-bold text-center mb-4">우리가 하는 일</h2>
          <p className="text-center text-gray-600 mb-12">AI 시대 인재 양성을 위한 4가지 핵심 사업</p>
          <div className="grid md:grid-cols-2 gap-8">
            <div className="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition">
              <div className="flex items-start space-x-4">
                <div className="text-4xl">🎓</div>
                <div>
                  <h3 className="text-2xl font-bold mb-3">AI 역량 교육</h3>
                  <p className="text-gray-600 mb-4">
                    AI 프롬프트 엔지니어링, AI 활용 실무 교육,<br />
                    기업·학교 맞춤형 교육 프로그램
                  </p>
                  <ul className="space-y-2 text-sm text-gray-600">
                    <li>✓ AI 프롬프트 기초~고급 과정</li>
                    <li>✓ 직무별 AI 활용 실무</li>
                    <li>✓ 강사 양성 프로그램</li>
                  </ul>
                </div>
              </div>
            </div>

            <div className="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition">
              <div className="flex items-start space-x-4">
                <div className="text-4xl">🔬</div>
                <div>
                  <h3 className="text-2xl font-bold mb-3">연구 개발</h3>
                  <p className="text-gray-600 mb-4">
                    AI 시대 인간 역량 연구, 교육 콘텐츠 개발,<br />
                    원페이지북 AI 융합 연구
                  </p>
                  <ul className="space-y-2 text-sm text-gray-600">
                    <li>✓ 인지코칭 × AI 융합 연구</li>
                    <li>✓ AI 시대 핵심역량 모델</li>
                    <li>✓ 교육 콘텐츠 R&D</li>
                  </ul>
                </div>
              </div>
            </div>

            <div className="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition">
              <div className="flex items-start space-x-4">
                <div className="text-4xl">🎤</div>
                <div>
                  <h3 className="text-2xl font-bold mb-3">행사 운영</h3>
                  <p className="text-gray-600 mb-4">
                    AI 컨퍼런스, 세미나, 워크숍 등<br />
                    대국민 인식 확산 행사
                  </p>
                  <ul className="space-y-2 text-sm text-gray-600">
                    <li>✓ AI 역량 컨퍼런스</li>
                    <li>✓ 독서 × AI 융합 세미나</li>
                    <li>✓ 기업·학교 특강</li>
                  </ul>
                </div>
              </div>
            </div>

            <div className="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition">
              <div className="flex items-start space-x-4">
                <div className="text-4xl">🤝</div>
                <div>
                  <h3 className="text-2xl font-bold mb-3">협력 네트워크</h3>
                  <p className="text-gray-600 mb-4">
                    기업, 학교, 지자체와의 협력을 통한<br />
                    AI 역량 생태계 구축
                  </p>
                  <ul className="space-y-2 text-sm text-gray-600">
                    <li>✓ 교육 기관 제휴</li>
                    <li>✓ 기업 맞춤형 컨설팅</li>
                    <li>✓ 지자체 공공 사업</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* 핵심 프로그램 */}
      <section className="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-20">
        <div className="container mx-auto px-6">
          <h2 className="text-4xl font-bold text-center mb-12">핵심 프로그램</h2>
          <div className="grid md:grid-cols-3 gap-8">
            <div className="bg-white/10 backdrop-blur p-6 rounded-xl">
              <h3 className="text-2xl font-bold mb-4">📖 원페이지북 (OPB)</h3>
              <p className="mb-4">
                한 권의 책을 한 장으로 요약하는 독서 방법론
              </p>
              <p className="text-sm opacity-90">
                2009년 개발, 250기+ 독서교사 양성, AI 시대 필수 정보 처리 역량
              </p>
            </div>

            <div className="bg-white/10 backdrop-blur p-6 rounded-xl">
              <h3 className="text-2xl font-bold mb-4">🔑 3KEY 인지코칭</h3>
              <p className="mb-4">
                생각의 방향성, 연결성, 목적성을 키우는 인지역량 프로그램
              </p>
              <p className="text-sm opacity-90">
                AI 시대 인간 고유의 사고력 강화, 문제 정의 및 방향 설계 역량
              </p>
            </div>

            <div className="bg-white/10 backdrop-blur p-6 rounded-xl">
              <h3 className="text-2xl font-bold mb-4">🤖 AI 프롬프트 마스터</h3>
              <p className="mb-4">
                AI를 효과적으로 활용하는 프롬프트 엔지니어링 교육
              </p>
              <p className="text-sm opacity-90">
                ChatGPT, Claude 등 생성 AI 실무 활용, 직무별 맞춤 프롬프트 설계
              </p>
            </div>
          </div>
        </div>
      </section>

      {/* 이사장 소개 */}
      <section className="py-20">
        <div className="container mx-auto px-6">
          <div className="max-w-4xl mx-auto bg-white rounded-xl shadow-lg p-10">
            <div className="text-center mb-8">
              <h2 className="text-3xl font-bold mb-2">이사장 인사말</h2>
              <p className="text-gray-600">송조은 이사장</p>
            </div>
            <div className="grid md:grid-cols-3 gap-8 mb-8">
              <div className="md:col-span-1">
                <div className="w-48 h-48 bg-gray-200 rounded-lg mx-auto mb-4"></div>
                <p className="text-center font-medium">송조은 교수</p>
                <p className="text-center text-sm text-gray-600">
                  국민AI역량진흥문화원 이사장<br />
                  PCU대학 3KEY인지코칭학 교수
                </p>
              </div>
              <div className="md:col-span-2">
                <p className="text-gray-700 leading-relaxed mb-4">
                  "AI가 일하는 시대, 인간은 방향을 설계합니다."
                </p>
                <p className="text-gray-700 leading-relaxed mb-4">
                  1994년부터 독서교육 연구를 시작하여 30년간 인재 개발에 헌신해왔습니다. 
                  원페이지북(OPB), 3KEY 인지코칭 등 독자적인 교육 방법론을 개발하고, 
                  250기 이상의 독서교사를 양성했습니다.
                </p>
                <p className="text-gray-700 leading-relaxed">
                  이제 AI 시대를 맞아, 단순한 기술 사용자가 아닌 AI를 통해 문제를 정의하고 
                  새로운 가치를 창출하는 주체적 인간 역량 개발에 집중하고 있습니다.
                </p>
              </div>
            </div>
            <div className="border-t pt-6">
              <h3 className="font-bold mb-3">주요 경력</h3>
              <ul className="grid md:grid-cols-2 gap-3 text-sm text-gray-700">
                <li>✓ 1994년 독서교사 양성과정 개발</li>
                <li>✓ 1998년 꿈의학교 설립 (5년간 교장 역임)</li>
                <li>✓ 2009년 원페이지북(OPB) 개발</li>
                <li>✓ 2011년 (사)국민독서인재개발원 설립</li>
                <li>✓ 2013년 PCU대학 교수 취임</li>
                <li>✓ 2024년 AI역량진흥 법인으로 전환</li>
              </ul>
            </div>
          </div>
        </div>
      </section>

      {/* CTA Section */}
      <section className="bg-gray-900 text-white py-20">
        <div className="container mx-auto px-6 text-center">
          <h2 className="text-4xl font-bold mb-6">AI 시대, 함께 준비하시겠습니까?</h2>
          <p className="text-xl mb-8 text-gray-300">
            교육 프로그램 문의, 강사 양성, 기업 제휴 등<br />
            다양한 협력 방안을 제안합니다
          </p>
          <div className="flex justify-center gap-4">
            <button className="px-8 py-3 bg-blue-600 hover:bg-blue-700 rounded-lg transition text-lg font-medium">
              프로그램 문의하기
            </button>
            <button className="px-8 py-3 bg-white text-gray-900 hover:bg-gray-100 rounded-lg transition text-lg font-medium">
              사업 제안서 다운로드
            </button>
          </div>
        </div>
      </section>

      {/* Footer */}
      <footer className="bg-gray-100 py-12">
        <div className="container mx-auto px-6">
          <div className="grid md:grid-cols-4 gap-8 mb-8">
            <div>
              <h3 className="font-bold text-lg mb-4">법인 정보</h3>
              <p className="text-sm text-gray-600 mb-2">사단법인 국민AI역량진흥문화원</p>
              <p className="text-sm text-gray-600">설립: 2011년 9월 20일</p>
              <p className="text-sm text-gray-600">법인등록번호: 140-82-03053</p>
            </div>
            <div>
              <h3 className="font-bold text-lg mb-4">연락처</h3>
              <p className="text-sm text-gray-600 mb-2">서울 송파구 양재대로60길 3-17</p>
              <p className="text-sm text-gray-600">태경빌딩 2층</p>
              <p className="text-sm text-gray-600">Tel: 02-2060-1882</p>
              <p className="text-sm text-gray-600">Email: 1pagebook@naver.com</p>
            </div>
            <div>
              <h3 className="font-bold text-lg mb-4">바로가기</h3>
              <ul className="space-y-2 text-sm text-gray-600">
                <li><a href="#" className="hover:text-blue-600">법인 소개</a></li>
                <li><a href="#" className="hover:text-blue-600">사업 안내</a></li>
                <li><a href="#" className="hover:text-blue-600">프로그램</a></li>
                <li><a href="#" className="hover:text-blue-600">공시/투명경영</a></li>
              </ul>
            </div>
            <div>
              <h3 className="font-bold text-lg mb-4">법적 고지</h3>
              <ul className="space-y-2 text-sm text-gray-600">
                <li><a href="#" className="hover:text-blue-600">개인정보처리방침</a></li>
                <li><a href="#" className="hover:text-blue-600">이용약관</a></li>
                <li><a href="#" className="hover:text-blue-600">이메일무단수집거부</a></li>
              </ul>
            </div>
          </div>
          <div className="border-t pt-8 text-center text-sm text-gray-600">
            <p>&copy; 2024 국민AI역량진흥문화원. All rights reserved.</p>
            <p className="mt-2">National AI Competency Promotion Culture Center</p>
          </div>
        </div>
      </footer>
    </div>
  );
}
