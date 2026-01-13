import { useRef } from 'react';
import Hero from './components/Hero';
import TargetSelector from './components/TargetSelector';
import RegistrationForm from './components/RegistrationForm';

function App() {
  const targetSelectorRef = useRef(null);
  const registrationRef = useRef(null);

  const scrollToTargets = () => {
    targetSelectorRef.current?.scrollIntoView({ behavior: 'smooth' });
  };

  const scrollToForm = () => {
    registrationRef.current?.scrollIntoView({ behavior: 'smooth' });
  };

  const handleTargetSelect = (targetId) => {
    console.log('Selected target:', targetId);
    scrollToForm();
  };

  return (
    <div className="min-h-screen bg-white">
      <Hero 
        onScrollToTargets={scrollToTargets}
        onScrollToForm={scrollToForm}
      />
      
      <div ref={targetSelectorRef}>
        <TargetSelector onTargetSelect={handleTargetSelect} />
      </div>
      
      <div ref={registrationRef}>
        <RegistrationForm />
      </div>

      {/* Footer */}
      <footer className="bg-gray-900 text-white py-12">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
              <h3 className="text-xl font-bold mb-4 gradient-text">AI 코딩 페스티벌</h3>
              <p className="text-gray-400">
                기업, 개발자, 교육생이 하나되는 AI 코딩 플랫폼
              </p>
            </div>
            <div>
              <h4 className="text-lg font-semibold mb-4">연락처</h4>
              <ul className="space-y-2 text-gray-400">
                <li>📧 contact@example.com</li>
                <li>📱 010-1234-5678</li>
                <li>🏢 서울시 강남구</li>
              </ul>
            </div>
            <div>
              <h4 className="text-lg font-semibold mb-4">소셜 미디어</h4>
              <div className="flex gap-4">
                <a href="#" className="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-white/20 transition-colors">
                  <span>📘</span>
                </a>
                <a href="#" className="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-white/20 transition-colors">
                  <span>📷</span>
                </a>
                <a href="#" className="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-white/20 transition-colors">
                  <span>🐦</span>
                </a>
              </div>
            </div>
          </div>
          <div className="mt-8 pt-8 border-t border-gray-800 text-center text-gray-400">
            <p>&copy; 2025 AI Coding Festival. All rights reserved.</p>
          </div>
        </div>
      </footer>
    </div>
  );
}

export default App;
