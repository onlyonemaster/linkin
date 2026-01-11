#!/usr/bin/env python3
from PIL import Image, ImageDraw, ImageFont
import os

# 512x512 아이콘 생성
size = 512
img = Image.new('RGBA', (size, size), (0, 0, 0, 0))
draw = ImageDraw.Draw(img)

# 그라디언트 배경 (파란색 → 보라색)
for y in range(size):
    r = int(79 + (138 - 79) * (y / size))
    g = int(70 + (43 - 70) * (y / size))
    b = int(229 + (226 - 229) * (y / size))
    draw.rectangle([(0, y), (size, y+1)], fill=(r, g, b, 255))

# 둥근 모서리 마스크
mask = Image.new('L', (size, size), 0)
mask_draw = ImageDraw.Draw(mask)
mask_draw.rounded_rectangle([(0, 0), (size, size)], radius=80, fill=255)
img.putalpha(mask)

# AI 텍스트
try:
    font = ImageFont.truetype("/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf", 180)
except:
    font = ImageFont.load_default()

text = "AI"
bbox = draw.textbbox((0, 0), text, font=font)
text_width = bbox[2] - bbox[0]
text_height = bbox[3] - bbox[1]
x = (size - text_width) // 2
y = (size - text_height) // 2 - 20

# 텍스트 그림자
draw.text((x+4, y+4), text, font=font, fill=(0, 0, 0, 100))
# 텍스트
draw.text((x, y), text, font=font, fill=(255, 255, 255, 255))

# 저장
img.save('assets/icon.png', 'PNG')
print("✅ PNG icon created: assets/icon.png")

# Windows ICO 생성 (여러 크기)
img_256 = img.resize((256, 256), Image.Resampling.LANCZOS)
img_128 = img.resize((128, 128), Image.Resampling.LANCZOS)
img_64 = img.resize((64, 64), Image.Resampling.LANCZOS)
img_48 = img.resize((48, 48), Image.Resampling.LANCZOS)
img_32 = img.resize((32, 32), Image.Resampling.LANCZOS)
img_16 = img.resize((16, 16), Image.Resampling.LANCZOS)

img.save('assets/icon.ico', format='ICO', sizes=[(16,16), (32,32), (48,48), (64,64), (128,128), (256,256)])
print("✅ ICO icon created: assets/icon.ico")

# macOS ICNS는 추후 빌드 시 자동 생성됨
print("✅ Icons ready for build!")
