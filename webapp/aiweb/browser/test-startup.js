/**
 * 브라우저 시작 테스트
 * Electron 없이 로직 검증
 */

console.log('=== AI Pin & Fit Browser Startup Test ===\n');

// 1. 패키지 정보 확인
const packageJson = require('./package.json');
console.log('✓ Package name:', packageJson.name);
console.log('✓ Version:', packageJson.version);
console.log('✓ Main file:', packageJson.main);
console.log();

// 2. 파일 존재 확인
const fs = require('fs');
const files = [
  './main.js',
  './preload.js',
  './renderer/index.html',
  './renderer/sidebar.html',
  './renderer/css/main.css',
  './renderer/css/sidebar.css',
  './renderer/js/main.js',
  './renderer/js/sidebar.js',
  './renderer/js/api-client.js'
];

console.log('File checks:');
files.forEach(file => {
  const exists = fs.existsSync(file);
  console.log(exists ? '✓' : '✗', file);
});
console.log();

// 3. 구문 검사
console.log('Syntax checks:');
try {
  require('./main.js');
  console.log('✗ main.js (Electron required)');
} catch (e) {
  if (e.message.includes('electron')) {
    console.log('✓ main.js (syntax OK, Electron not loaded)');
  } else {
    console.log('✗ main.js error:', e.message);
  }
}
console.log();

// 4. 의존성 확인
console.log('Dependencies:');
const deps = Object.keys(packageJson.dependencies || {});
deps.forEach(dep => {
  try {
    require.resolve(dep);
    console.log('✓', dep);
  } catch (e) {
    console.log('✗', dep, '(not installed)');
  }
});
console.log();

console.log('=== Test Complete ===');
console.log('To run the browser in development mode, use:');
console.log('  npm run dev');
console.log();
console.log('Note: This requires a desktop environment with display.');

