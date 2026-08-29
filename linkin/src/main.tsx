import {StrictMode} from 'react';
import {createRoot} from 'react-dom/client';
import App from './App.tsx';
import './index.css';

import { AuthProvider } from './AuthContext.tsx';
import { initFont } from './lib/theme';

// 저장된 사용자 폰트를 렌더 이전에 적용해 깜빡임(FOUC) 방지
initFont();

createRoot(document.getElementById('root')!).render(
  <StrictMode>
    <AuthProvider>
      <App />
    </AuthProvider>
  </StrictMode>,
);
