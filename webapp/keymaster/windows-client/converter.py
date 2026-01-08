from config import ENGLISH_TO_KOREAN, CHOSUNG, JUNGSUNG, JONGSUNG, HANGUL_START, HANGUL_END

class KoreanEngConverter:
    """한영 변환 클래스"""
    
    def __init__(self):
        # 영어 → 한글 매핑
        self.eng_to_kor = ENGLISH_TO_KOREAN
        
        # 한글 → 영어 매핑 (역변환)
        self.kor_to_eng = {v: k for k, v in ENGLISH_TO_KOREAN.items() if len(k) == 1}
        
    def is_hangul(self, char):
        """한글 문자 여부 확인"""
        return HANGUL_START <= ord(char) <= HANGUL_END
    
    def decompose_hangul(self, char):
        """한글 음절을 초성, 중성, 종성으로 분해"""
        if not self.is_hangul(char):
            return None
        
        code = ord(char) - HANGUL_START
        jong = code % 28
        jung = ((code - jong) // 28) % 21
        cho = ((code - jong) // 28) // 21
        
        return CHOSUNG[cho], JUNGSUNG[jung], JONGSUNG[jong]
    
    def compose_hangul(self, cho, jung, jong=''):
        """초성, 중성, 종성을 한글 음절로 조합"""
        try:
            cho_idx = CHOSUNG.index(cho)
            jung_idx = JUNGSUNG.index(jung)
            jong_idx = JONGSUNG.index(jong) if jong else 0
            
            code = HANGUL_START + (cho_idx * 21 * 28) + (jung_idx * 28) + jong_idx
            return chr(code)
        except:
            return None
    
    def convert_eng_to_kor(self, text):
        """영타를 한글로 변환"""
        result = []
        i = 0
        
        while i < len(text):
            # 긴 매핑부터 확인 (복합 자모)
            found = False
            for length in [3, 2, 1]:
                if i + length <= len(text):
                    substr = text[i:i+length]
                    if substr in self.eng_to_kor:
                        result.append(self.eng_to_kor[substr])
                        i += length
                        found = True
                        break
            
            if not found:
                result.append(text[i])
                i += 1
        
        return ''.join(result)
    
    def convert_kor_to_eng(self, text):
        """한글을 영타로 변환"""
        result = []
        
        for char in text:
            if self.is_hangul(char):
                decomposed = self.decompose_hangul(char)
                if decomposed:
                    cho, jung, jong = decomposed
                    # 초성 변환
                    for eng, kor in self.eng_to_kor.items():
                        if kor == cho:
                            result.append(eng)
                            break
                    # 중성 변환
                    for eng, kor in self.eng_to_kor.items():
                        if kor == jung:
                            result.append(eng)
                            break
                    # 종성 변환
                    if jong:
                        for eng, kor in self.eng_to_kor.items():
                            if kor == jong:
                                result.append(eng)
                                break
            elif char in self.kor_to_eng:
                # 자모 단독 변환
                result.append(self.kor_to_eng[char])
            else:
                result.append(char)
        
        return ''.join(result)
    
    def auto_convert(self, text):
        """자동 변환: 한글이면 영어로, 영어면 한글로"""
        # 한글이 더 많으면 영어로 변환
        hangul_count = sum(1 for c in text if self.is_hangul(c))
        if hangul_count > len(text) / 2:
            return self.convert_kor_to_eng(text)
        else:
            return self.convert_eng_to_kor(text)
