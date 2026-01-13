import { Metadata } from 'next';

export const metadata: Metadata = {
  title: '개인정보처리방침 - 국민독서인지문화원',
  description: '국민독서인지문화원의 개인정보처리방침을 확인하세요.',
};

export default function PrivacyPage() {
  return (
    <main>
      <section className="bg-white py-16 md:py-24 bg-gradient-to-r from-primary-600 to-primary-800 text-white">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="py-16 text-center">
            <h1 className="text-4xl md:text-5xl font-bold mb-4">개인정보처리방침</h1>
            <p className="text-xl text-primary-100">최종 업데이트: 2025년 1월 1일</p>
          </div>
        </div>
      </section>

      <section className="bg-white py-16 md:py-24">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-4xl">
          <div className="prose prose-lg max-w-none">
            <p className="text-lg text-gray-700 mb-8">
              국민독서인지문화원(이하 "문화원")은 개인정보 보호법 제30조에 따라 정보주체의 개인정보를 보호하고 이와 관련한 고충을 신속하고 원활하게 처리할 수 있도록 다음과 같이 개인정보 처리방침을 수립·공개합니다.
            </p>

            <h2 className="text-2xl font-bold text-gray-900 mt-8 mb-4">제1조 (개인정보의 처리 목적)</h2>
            <p className="text-gray-700 mb-4">
              문화원은 다음의 목적을 위하여 개인정보를 처리합니다. 처리하고 있는 개인정보는 다음의 목적 이외의 용도로는 이용되지 않으며, 이용 목적이 변경되는 경우에는 개인정보 보호법 제18조에 따라 별도의 동의를 받는 등 필요한 조치를 이행할 예정입니다.
            </p>
            <ul className="list-disc pl-6 mb-6 text-gray-700">
              <li>프로그램 신청 및 운영</li>
              <li>회원 가입 및 관리</li>
              <li>교육 서비스 제공</li>
              <li>공지사항 및 행사 안내</li>
              <li>불만 처리 및 민원 처리</li>
            </ul>

            <h2 className="text-2xl font-bold text-gray-900 mt-8 mb-4">제2조 (개인정보의 처리 및 보유 기간)</h2>
            <p className="text-gray-700 mb-4">
              문화원은 법령에 따른 개인정보 보유·이용기간 또는 정보주체로부터 개인정보를 수집 시에 동의받은 개인정보 보유·이용기간 내에서 개인정보를 처리·보유합니다.
            </p>
            <ul className="list-disc pl-6 mb-6 text-gray-700">
              <li>회원정보: 회원 탈퇴 시까지</li>
              <li>프로그램 신청 정보: 프로그램 종료 후 3년</li>
              <li>민원 처리 기록: 처리 완료 후 1년</li>
            </ul>

            <h2 className="text-2xl font-bold text-gray-900 mt-8 mb-4">제3조 (처리하는 개인정보의 항목)</h2>
            <p className="text-gray-700 mb-4">문화원은 다음의 개인정보 항목을 처리하고 있습니다.</p>
            <ul className="list-disc pl-6 mb-6 text-gray-700">
              <li>필수항목: 성명, 연락처(전화번호, 이메일)</li>
              <li>선택항목: 주소, 생년월일, 소속</li>
              <li>자동 수집 항목: 접속 IP, 쿠키, 방문 일시</li>
            </ul>

            <h2 className="text-2xl font-bold text-gray-900 mt-8 mb-4">제4조 (개인정보의 제3자 제공)</h2>
            <p className="text-gray-700 mb-4">
              문화원은 정보주체의 동의, 법률의 특별한 규정 등 개인정보 보호법 제17조 및 제18조에 해당하는 경우에만 개인정보를 제3자에게 제공합니다.
            </p>

            <h2 className="text-2xl font-bold text-gray-900 mt-8 mb-4">제5조 (개인정보의 파기)</h2>
            <p className="text-gray-700 mb-4">
              문화원은 개인정보 보유기간의 경과, 처리목적 달성 등 개인정보가 불필요하게 되었을 때에는 지체없이 해당 개인정보를 파기합니다.
            </p>

            <h2 className="text-2xl font-bold text-gray-900 mt-8 mb-4">제6조 (정보주체의 권리·의무 및 행사방법)</h2>
            <p className="text-gray-700 mb-4">
              정보주체는 문화원에 대해 언제든지 다음 각 호의 개인정보 보호 관련 권리를 행사할 수 있습니다.
            </p>
            <ul className="list-disc pl-6 mb-6 text-gray-700">
              <li>개인정보 열람 요구</li>
              <li>오류 등이 있을 경우 정정 요구</li>
              <li>삭제 요구</li>
              <li>처리정지 요구</li>
            </ul>

            <h2 className="text-2xl font-bold text-gray-900 mt-8 mb-4">제7조 (개인정보 보호책임자)</h2>
            <div className="bg-gray-50 p-6 rounded-lg mb-6">
              <p className="text-gray-700 mb-2">
                <strong>개인정보 보호책임자</strong>
              </p>
              <ul className="text-gray-700 space-y-1">
                <li>담당부서: 운영지원부</li>
                <li>연락처: 02-1234-5678</li>
                <li>이메일: privacy@krcc.kiam.kr</li>
              </ul>
            </div>

            <h2 className="text-2xl font-bold text-gray-900 mt-8 mb-4">제8조 (개인정보의 안전성 확보 조치)</h2>
            <p className="text-gray-700 mb-4">
              문화원은 개인정보의 안전성 확보를 위해 다음과 같은 조치를 취하고 있습니다.
            </p>
            <ul className="list-disc pl-6 mb-6 text-gray-700">
              <li>개인정보 취급 직원의 최소화 및 교육</li>
              <li>개인정보에 대한 접근 제한</li>
              <li>접속기록의 보관 및 위변조 방지</li>
              <li>개인정보의 암호화</li>
              <li>보안프로그램 설치 및 주기적 갱신·점검</li>
            </ul>

            <p className="text-gray-600 mt-8">
              본 개인정보처리방침은 2025년 1월 1일부터 적용됩니다.
            </p>
          </div>
        </div>
      </section>
    </main>
  );
}
