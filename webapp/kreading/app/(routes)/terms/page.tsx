import { Metadata } from 'next';

export const metadata: Metadata = {
  title: '이용약관 - 국민독서인지문화원',
  description: '국민독서인지문화원의 이용약관을 확인하세요.',
};

export default function TermsPage() {
  return (
    <main>
      <section className="bg-white py-16 md:py-24 bg-gradient-to-r from-primary-600 to-primary-800 text-white">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="py-16 text-center">
            <h1 className="text-4xl md:text-5xl font-bold mb-4">이용약관</h1>
            <p className="text-xl text-primary-100">최종 업데이트: 2025년 1월 1일</p>
          </div>
        </div>
      </section>

      <section className="bg-white py-16 md:py-24">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-4xl">
          <div className="prose prose-lg max-w-none">
            <h2 className="text-2xl font-bold text-gray-900 mb-4">제1조 (목적)</h2>
            <p className="text-gray-700 mb-6">
              본 약관은 국민독서인지문화원(이하 "문화원")이 제공하는 모든 서비스의 이용조건 및 절차, 이용자와 문화원의 권리, 의무, 책임사항과 기타 필요한 사항을 규정함을 목적으로 합니다.
            </p>

            <h2 className="text-2xl font-bold text-gray-900 mt-8 mb-4">제2조 (용어의 정의)</h2>
            <p className="text-gray-700 mb-2">본 약관에서 사용하는 용어의 정의는 다음과 같습니다.</p>
            <ul className="list-disc pl-6 mb-6 text-gray-700">
              <li>"서비스"라 함은 문화원이 제공하는 교육 프로그램, 온라인 컨텐츠, 커뮤니티 등 모든 서비스를 말합니다.</li>
              <li>"회원"이라 함은 문화원과 서비스 이용계약을 체결하고 문화원이 제공하는 서비스를 이용하는 자를 말합니다.</li>
              <li>"아이디(ID)"라 함은 회원의 식별과 서비스 이용을 위하여 회원이 설정하고 문화원이 승인한 문자와 숫자의 조합을 말합니다.</li>
              <li>"비밀번호"라 함은 회원이 부여받은 아이디와 일치된 회원임을 확인하고 회원의 권익 보호를 위하여 회원이 설정한 문자, 숫자 또는 특수문자의 조합을 말합니다.</li>
            </ul>

            <h2 className="text-2xl font-bold text-gray-900 mt-8 mb-4">제3조 (약관의 효력 및 변경)</h2>
            <p className="text-gray-700 mb-6">
              본 약관은 서비스를 이용하고자 하는 모든 회원에 대하여 그 효력을 발생합니다. 문화원은 필요한 경우 관련 법령을 위배하지 않는 범위에서 본 약관을 변경할 수 있으며, 변경된 약관은 공지사항을 통해 공지합니다.
            </p>

            <h2 className="text-2xl font-bold text-gray-900 mt-8 mb-4">제4조 (회원가입)</h2>
            <p className="text-gray-700 mb-2">회원가입은 다음과 같은 절차로 이루어집니다.</p>
            <ul className="list-disc pl-6 mb-6 text-gray-700">
              <li>이용자가 본 약관의 내용에 동의한 후 회원가입 신청을 하고, 문화원이 이를 승인함으로써 회원가입이 완료됩니다.</li>
              <li>문화원은 다음 각 호에 해당하는 경우 회원가입 신청을 거부할 수 있습니다.
                <ul className="list-circle pl-6 mt-2">
                  <li>타인의 명의를 사용한 경우</li>
                  <li>허위의 정보를 기재한 경우</li>
                  <li>사회의 안녕질서 또는 미풍양속을 저해할 목적으로 신청한 경우</li>
                </ul>
              </li>
            </ul>

            <h2 className="text-2xl font-bold text-gray-900 mt-8 mb-4">제5조 (서비스의 제공)</h2>
            <p className="text-gray-700 mb-2">문화원은 다음과 같은 서비스를 제공합니다.</p>
            <ul className="list-disc pl-6 mb-6 text-gray-700">
              <li>AI 교육 프로그램</li>
              <li>독서 문화 활동</li>
              <li>연구 및 개발 프로그램</li>
              <li>온라인 컨텐츠 및 자료 제공</li>
              <li>커뮤니티 및 네트워킹 서비스</li>
              <li>기타 문화원이 정하는 서비스</li>
            </ul>

            <h2 className="text-2xl font-bold text-gray-900 mt-8 mb-4">제6조 (서비스의 중단)</h2>
            <p className="text-gray-700 mb-6">
              문화원은 컴퓨터 등 정보통신설비의 보수점검, 교체 및 고장, 통신의 두절 등의 사유가 발생한 경우에는 서비스의 제공을 일시적으로 중단할 수 있습니다.
            </p>

            <h2 className="text-2xl font-bold text-gray-900 mt-8 mb-4">제7조 (회원의 의무)</h2>
            <p className="text-gray-700 mb-2">회원은 다음 행위를 하여서는 안 됩니다.</p>
            <ul className="list-disc pl-6 mb-6 text-gray-700">
              <li>신청 또는 변경 시 허위내용의 등록</li>
              <li>타인의 정보 도용</li>
              <li>문화원에 게시된 정보의 변경</li>
              <li>문화원이 정한 정보 이외의 정보(컴퓨터 프로그램 등) 등의 송신 또는 게시</li>
              <li>문화원과 기타 제3자의 저작권 등 지적재산권에 대한 침해</li>
              <li>문화원 및 기타 제3자의 명예를 손상시키거나 업무를 방해하는 행위</li>
            </ul>

            <h2 className="text-2xl font-bold text-gray-900 mt-8 mb-4">제8조 (문화원의 의무)</h2>
            <p className="text-gray-700 mb-6">
              문화원은 법령과 본 약관이 금지하거나 미풍양속에 반하는 행위를 하지 않으며, 계속적이고 안정적으로 서비스를 제공하기 위하여 최선을 다하여 노력합니다.
            </p>

            <h2 className="text-2xl font-bold text-gray-900 mt-8 mb-4">제9조 (저작권의 귀속 및 이용제한)</h2>
            <p className="text-gray-700 mb-6">
              문화원이 작성한 저작물에 대한 저작권 기타 지적재산권은 문화원에 귀속합니다. 이용자는 서비스를 이용함으로써 얻은 정보 중 문화원에게 지적재산권이 귀속된 정보를 문화원의 사전 승낙 없이 복제, 송신, 출판, 배포, 방송 기타 방법에 의하여 영리목적으로 이용하거나 제3자에게 이용하게 하여서는 안됩니다.
            </p>

            <h2 className="text-2xl font-bold text-gray-900 mt-8 mb-4">제10조 (분쟁의 해결)</h2>
            <p className="text-gray-700 mb-6">
              문화원과 이용자는 서비스와 관련하여 발생한 분쟁을 원만하게 해결하기 위하여 필요한 모든 노력을 하여야 합니다. 본 약관에 명시되지 않은 사항은 관계법령 및 상관례에 따릅니다.
            </p>

            <div className="bg-gray-50 p-6 rounded-lg mt-8">
              <p className="text-gray-700 mb-2">
                <strong>문의사항</strong>
              </p>
              <ul className="text-gray-700 space-y-1">
                <li>연락처: 02-1234-5678</li>
                <li>이메일: info@krcc.kiam.kr</li>
                <li>주소: 서울특별시 강남구 테헤란로 123</li>
              </ul>
            </div>

            <p className="text-gray-600 mt-8">
              본 이용약관은 2025년 1월 1일부터 적용됩니다.
            </p>
          </div>
        </div>
      </section>
    </main>
  );
}
