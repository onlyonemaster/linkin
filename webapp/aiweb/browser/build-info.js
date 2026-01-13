const packageJson = require('./package.json');

console.log('=== Build Configuration ===\n');

console.log('App Information:');
console.log('  Name:', packageJson.build.productName);
console.log('  ID:', packageJson.build.appId);
console.log('  Version:', packageJson.version);
console.log();

console.log('Build Targets:');
console.log('  Windows:', packageJson.build.win.target.join(', '));
console.log('  macOS:', packageJson.build.mac.target.join(', '));
console.log('  Linux:', packageJson.build.linux.target.join(', '));
console.log();

console.log('Output Directory:', packageJson.build.directories.output);
console.log();

console.log('Build Commands:');
console.log('  npm run build        - Build for current platform');
console.log('  npm run build:win    - Build for Windows');
console.log('  npm run build:mac    - Build for macOS');
console.log('  npm run build:linux  - Build for Linux');
console.log();

console.log('Note: Building requires:');
console.log('  - Desktop environment for Linux builds');
console.log('  - Proper platform for native builds');
console.log('  - Or use Docker/CI for cross-platform builds');

