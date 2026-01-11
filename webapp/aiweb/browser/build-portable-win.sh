#!/bin/bash
# Windows Portable 버전 생성 스크립트
# Linux에서 직접 Windows용 portable 버전 생성

echo "🔧 Creating Windows portable version..."

# 기존 빌드 폴더 확인
if [ ! -d "dist/win-unpacked" ]; then
    echo "❌ Windows unpacked build not found. Building first..."
    npm run build:win -- --dir
fi

# portable 버전 생성
cd dist
if [ -d "win-unpacked" ]; then
    echo "📦 Packaging portable version..."
    zip -r "AI-Pin-Fit-Browser-1.0.0-Portable-Win.zip" win-unpacked/
    echo "✅ Portable version created: dist/AI-Pin-Fit-Browser-1.0.0-Portable-Win.zip"
    ls -lh "AI-Pin-Fit-Browser-1.0.0-Portable-Win.zip"
else
    echo "❌ Build folder not found"
    exit 1
fi
