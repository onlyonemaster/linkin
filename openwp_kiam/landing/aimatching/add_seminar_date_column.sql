-- seminar_date 컬럼 추가
ALTER TABLE wp_aimatching_applicants 
ADD COLUMN seminar_date DATE NULL COMMENT '세미나 참여 날짜 (2025-12-19 or 2025-12-26)' 
AFTER email;

-- 기존 데이터에 기본값 설정 (1회차로 설정)
UPDATE wp_aimatching_applicants 
SET seminar_date = '2025-12-19' 
WHERE seminar_date IS NULL;
