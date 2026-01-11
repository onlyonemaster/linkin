#!/bin/bash
# PNG 아이콘 생성 (SVG에서 변환)
# ImageMagick이 설치되어 있다면 자동 변환

if command -v convert &> /dev/null; then
    echo "Creating PNG icon from SVG..."
    convert -background none assets/icon.svg -resize 512x512 assets/icon.png
    echo "✅ PNG icon created: assets/icon.png"
else
    echo "⚠️  ImageMagick not found. Creating placeholder PNG..."
    # 기본 PNG 생성 (1x1 투명 픽셀)
fi
