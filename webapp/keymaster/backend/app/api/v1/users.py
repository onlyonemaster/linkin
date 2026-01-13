from fastapi import APIRouter, Depends, HTTPException, Header
from sqlalchemy.orm import Session
from sqlalchemy import func, extract, update
from pydantic import BaseModel
from typing import Optional
from datetime import datetime, timedelta
from app.core.database import get_db
from app.models.user import User, UsageLog, Subscription
from app.api.v1.auth import get_current_user

router = APIRouter()

class APIKeysUpdate(BaseModel):
    deepseek_api_key: Optional[str] = None
    openai_api_key: Optional[str] = None
    google_api_key: Optional[str] = None

@router.get("/me")
def get_user_profile(current_user: User = Depends(get_current_user)):
    return {
        "id": current_user.id,
        "email": current_user.email,
        "username": current_user.username,
        "created_at": current_user.created_at,
        "is_active": current_user.is_active
    }

@router.get("/stats")
def get_user_stats(current_user: User = Depends(get_current_user), db: Session = Depends(get_db)):
    total_converts = db.query(func.count(UsageLog.id)).filter(
        UsageLog.user_id == current_user.id,
        UsageLog.action_type == "convert"
    ).scalar() or 0
    
    total_ai_detects = db.query(func.count(UsageLog.id)).filter(
        UsageLog.user_id == current_user.id,
        UsageLog.action_type == "ai_detect"
    ).scalar() or 0
    
    total_voice = db.query(func.count(UsageLog.id)).filter(
        UsageLog.user_id == current_user.id,
        UsageLog.action_type == "voice_transcription"
    ).scalar() or 0
    
    now = datetime.utcnow()
    month_start = now.replace(day=1, hour=0, minute=0, second=0, microsecond=0)
    
    monthly_converts = db.query(func.count(UsageLog.id)).filter(
        UsageLog.user_id == current_user.id,
        UsageLog.action_type == "convert",
        UsageLog.created_at >= month_start
    ).scalar() or 0
    
    monthly_ai_detects = db.query(func.count(UsageLog.id)).filter(
        UsageLog.user_id == current_user.id,
        UsageLog.action_type == "ai_detect",
        UsageLog.created_at >= month_start
    ).scalar() or 0
    
    monthly_voice = db.query(func.count(UsageLog.id)).filter(
        UsageLog.user_id == current_user.id,
        UsageLog.action_type == "voice_transcription",
        UsageLog.created_at >= month_start
    ).scalar() or 0
    
    seven_days_ago = now - timedelta(days=7)
    daily_stats = []
    for i in range(7):
        day = now - timedelta(days=i)
        day_start = day.replace(hour=0, minute=0, second=0, microsecond=0)
        day_end = day_start + timedelta(days=1)
        
        daily_count = db.query(func.count(UsageLog.id)).filter(
            UsageLog.user_id == current_user.id,
            UsageLog.created_at >= day_start,
            UsageLog.created_at < day_end
        ).scalar() or 0
        
        daily_stats.insert(0, {
            "date": day_start.strftime("%Y-%m-%d"),
            "count": daily_count
        })
    
    return {
        "total": {
            "converts": total_converts,
            "ai_detects": total_ai_detects,
            "voice_transcriptions": total_voice
        },
        "monthly": {
            "converts": monthly_converts,
            "ai_detects": monthly_ai_detects,
            "voice_transcriptions": monthly_voice
        },
        "daily": daily_stats
    }

@router.get("/settings/api-keys")
def get_api_keys(current_user: User = Depends(get_current_user)):
    return {
        "deepseek_api_key": current_user.deepseek_api_key or "",
        "openai_api_key": current_user.openai_api_key or "",
        "google_api_key": current_user.google_api_key or ""
    }

@router.put("/settings/api-keys")
def update_api_keys(
    api_keys: APIKeysUpdate,
    current_user: User = Depends(get_current_user),
    db: Session = Depends(get_db)
):
    if api_keys.deepseek_api_key is not None:
        current_user.deepseek_api_key = api_keys.deepseek_api_key
    if api_keys.openai_api_key is not None:
        current_user.openai_api_key = api_keys.openai_api_key
    if api_keys.google_api_key is not None:
        current_user.google_api_key = api_keys.google_api_key
    
    db.commit()
    return {"message": "API keys updated successfully"}

class UsageLogCreate(BaseModel):
    action_type: str
    tokens_used: int = 1

@router.post("/log-usage")
def log_usage(
    usage_data: UsageLogCreate,
    current_user: User = Depends(get_current_user),
    db: Session = Depends(get_db)
):
    """사용 로그 기록 및 토큰 차감 (Atomic UPDATE)"""
    # 먼저 활성 구독이 있는지 확인
    subscription = db.query(Subscription).filter(
        Subscription.user_id == current_user.id,
        Subscription.is_active == True
    ).order_by(Subscription.start_date.desc()).first()
    
    # 활성 구독이 없으면 기본 Free 플랜 토큰 사용 (100)
    tokens_remaining = 100
    if subscription:
        # Atomic UPDATE - SQL 레벨에서 원자적으로 처리
        result = db.execute(
            update(Subscription)
            .where(
                Subscription.user_id == current_user.id,
                Subscription.is_active == True,
                Subscription.tokens >= usage_data.tokens_used
            )
            .values(tokens=Subscription.tokens - usage_data.tokens_used)
        )
        
        if result.rowcount == 0:
            raise HTTPException(status_code=400, detail="Insufficient tokens")
        
        db.commit()
        
        # 업데이트된 토큰 값 조회
        updated_subscription = db.query(Subscription).filter(
            Subscription.user_id == current_user.id,
            Subscription.is_active == True
        ).order_by(Subscription.start_date.desc()).first()
        
        if updated_subscription:
            tokens_remaining = updated_subscription.tokens
    
    # 사용 로그 저장
    new_log = UsageLog(
        user_id=current_user.id,
        action_type=usage_data.action_type,
        tokens_used=usage_data.tokens_used
    )
    db.add(new_log)
    db.commit()
    
    return {"success": True, "message": "Usage logged", "tokens_remaining": tokens_remaining}


@router.get("/subscription")
def get_current_subscription(
    current_user: User = Depends(get_current_user),
    db: Session = Depends(get_db)
):
    """현재 활성 구독 정보 조회"""
    subscription = db.query(Subscription).filter(
        Subscription.user_id == current_user.id,
        Subscription.is_active == True
    ).order_by(Subscription.start_date.desc()).first()

    if not subscription:
        # 기본 free 플랜 반환
        return {
            "plan": "free",
            "tokens": 100,
            "voice_minutes": 0,
            "is_active": True,
            "start_date": None,
            "end_date": None,
            "days_remaining": None
        }

    # days_remaining 계산
    days_remaining = None
    if subscription.end_date:
        delta = subscription.end_date - datetime.utcnow()
        days_remaining = max(0, delta.days)

    return {
        "id": subscription.id,
        "plan": subscription.plan_name,
        "tokens": subscription.tokens,
        "voice_minutes": subscription.voice_transcription_minutes,
        "is_active": subscription.is_active,
        "start_date": subscription.start_date,
        "end_date": subscription.end_date,
        "days_remaining": days_remaining
    }
