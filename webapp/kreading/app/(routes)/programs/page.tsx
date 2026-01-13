import Container from '@/app/components/layout/Container';
import Section from '@/app/components/layout/Section';
import Card from '@/app/components/ui/Card';
import Button from '@/app/components/ui/Button';
import Badge from '@/app/components/ui/Badge';

export const metadata = {
  title: '프로그램 안내 - 국민독서인지문화원',
  description: 'AI시대 핵심역량을 개발하는 다양한 교육 프로그램을 소개합니다.',
};

export default function ProgramsPage() {
  const programs = [
    {
      id: 1,
      category: '독서교육',
      title: '독서토론 프로그램',
      description: '비판적 사고력과 소통 능력을 기르는 독서토론 프로그램',
      duration: '12주 과정',
      target: '초등 4학년 ~ 중학생',
      features: [
        '주 1회 2시간 독서토론',
        '전문 독서토론 리더 진행',
        '다양한 주제의 도서 활용',
        '발표 및 글쓰기 피드백',
      ],
      color: 'primary',
    },
    {
      id: 2,
      category: 'AI교육',
      title: 'AI시대 핵심역량 개발',
      description: 'AI와 협업하는 시대를 준비하는 역량 개발 프로그램',
      duration: '8주 과정',
      target: '중학생 ~ 성인',
      features: [
        'AI 리터러시 교육',
        '창의적 문제해결 실습',
        '협업 프로젝트 수행',
        '디지털 시민성 함양',
      ],
      color: 'success',
    },
    {
      id: 3,
      category: '리더십',
      title: '청소년 리더십 캠프',
      description: '미래 리더로 성장하는 청소년 리더십 집중 프로그램',
      duration: '2박 3일',
      target: '중학생 ~ 고등학생',
      features: [
        '리더십 이론 및 실습',
        '팀 빌딩 활동',
        '비전 수립 워크숍',
        '멘토링 세션',
      ],
      color: 'warning',
    },
    {
      id: 4,
      category: '글쓰기',
      title: '창의적 글쓰기 워크숍',
      description: '생각을 표현하고 공유하는 창의적 글쓰기 프로그램',
      duration: '10주 과정',
      target: '초등 고학년 ~ 성인',
      features: [
        '다양한 장르의 글쓰기',
        '1:1 첨삭 지도',
        '작품 발표회',
        '출판 기회 제공',
      ],
      color: 'info',
    },
    {
      id: 5,
      category: '진로',
      title: '진로탐색 프로그램',
      description: '적성과 흥미를 발견하는 체계적 진로탐색 프로그램',
      duration: '6주 과정',
      target: '중학생 ~ 고등학생',
      features: [
        '심리검사 및 상담',
        '직업 체험 활동',
        '멘토 특강',
        '포트폴리오 작성',
      ],
      color: 'danger',
    },
    {
      id: 6,
      category: '학부모',
      title: '학부모 교육 아카데미',
      description: 'AI시대 자녀교육을 위한 학부모 역량 강화 프로그램',
      duration: '4주 과정',
      target: '학부모',
      features: [
        '자녀 이해 및 소통법',
        'AI시대 교육 트렌드',
        '가정 내 독서환경 조성',
        '진로 코칭 방법',
      ],
      color: 'primary',
    },
  ];

  return (
    <main>
      {/* 헤더 섹션 */}
      <Section className="bg-gradient-to-r from-primary-600 to-primary-800 text-white">
        <Container>
          <div className="py-16 text-center">
            <h1 className="text-4xl md:text-5xl font-bold mb-4">프로그램 안내</h1>
            <p className="text-xl text-primary-100 max-w-2xl mx-auto">
              AI시대 핵심역량을 개발하는 다양한 교육 프로그램
            </p>
          </div>
        </Container>
      </Section>

      {/* 프로그램 목록 섹션 */}
      <Section>
        <Container>
          <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            {programs.map((program) => (
              <Card key={program.id} padding="lg" shadow="lg" hover>
                <div>
                  <Badge variant={program.color as any} className="mb-4">
                    {program.category}
                  </Badge>
                  
                  <h3 className="text-2xl font-bold mb-3">{program.title}</h3>
                  <p className="text-gray-600 mb-4">{program.description}</p>
                  
                  <div className="space-y-2 mb-4 text-sm text-gray-600">
                    <div className="flex items-center gap-2">
                      <span>⏱️</span>
                      <span>{program.duration}</span>
                    </div>
                    <div className="flex items-center gap-2">
                      <span>👥</span>
                      <span>{program.target}</span>
                    </div>
                  </div>
                  
                  <div className="border-t pt-4 mb-4">
                    <h4 className="font-bold mb-2 text-sm">프로그램 특징</h4>
                    <ul className="space-y-1 text-sm text-gray-600">
                      {program.features.map((feature, index) => (
                        <li key={index} className="flex items-start gap-2">
                          <span className="text-primary-600">✓</span>
                          <span>{feature}</span>
                        </li>
                      ))}
                    </ul>
                  </div>
                  
                  <Button variant="primary" size="md" fullWidth>
                    신청하기
                  </Button>
                </div>
              </Card>
            ))}
          </div>
        </Container>
      </Section>

      {/* 신청 안내 섹션 */}
      <Section className="bg-gray-50">
        <Container>
          <div className="max-w-3xl mx-auto">
            <h2 className="text-3xl font-bold text-center mb-8">신청 안내</h2>
            
            <Card padding="lg" shadow="lg">
              <div className="space-y-6">
                <div>
                  <h3 className="text-xl font-bold mb-3">신청 방법</h3>
                  <ol className="list-decimal list-inside space-y-2 text-gray-600">
                    <li>원하는 프로그램 선택</li>
                    <li>신청서 작성 및 제출</li>
                    <li>접수 확인 및 안내 (이메일/문자)</li>
                    <li>수강료 납부</li>
                    <li>프로그램 참여</li>
                  </ol>
                </div>
                
                <div>
                  <h3 className="text-xl font-bold mb-3">환불 규정</h3>
                  <ul className="space-y-2 text-gray-600">
                    <li>• 개강 7일 전까지: 전액 환불</li>
                    <li>• 개강 3일 전까지: 50% 환불</li>
                    <li>• 개강 이후: 환불 불가 (단, 부득이한 사유 시 개별 협의)</li>
                  </ul>
                </div>
                
                <div>
                  <h3 className="text-xl font-bold mb-3">문의</h3>
                  <div className="space-y-2 text-gray-600">
                    <p>전화: 02-1234-5678</p>
                    <p>이메일: program@krcc.kiam.kr</p>
                    <p>운영시간: 평일 09:00 - 18:00</p>
                  </div>
                </div>
              </div>
            </Card>
          </div>
        </Container>
      </Section>
    </main>
  );
}
