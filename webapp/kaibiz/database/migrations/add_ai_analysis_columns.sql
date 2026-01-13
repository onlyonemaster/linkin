-- Add AI analysis columns to policy_applications
ALTER TABLE policy_applications 
ADD COLUMN IF NOT EXISTS ai_analysis TEXT DEFAULT NULL,
ADD COLUMN IF NOT EXISTS ai_analyzed_at DATETIME DEFAULT NULL;

-- Add AI analysis columns to match_proposals  
ALTER TABLE match_proposals
ADD COLUMN IF NOT EXISTS ai_analysis TEXT DEFAULT NULL,
ADD COLUMN IF NOT EXISTS ai_analyzed_at DATETIME DEFAULT NULL;
