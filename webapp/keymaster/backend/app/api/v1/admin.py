from fastapi import APIRouter, Depends, HTTPException, Query
from sqlalchemy.orm import Session
from sqlalchemy import func, desc
from pydantic import BaseModel
from typing import Optional
from datetime import datetime, timedelta
from app.core.database import get_db
from app.models.user import User, Subscription, Payment, UsageLog
from app.api.v1.auth import get_current_user

router = APIRouter()

def check_admin(current_user: User = Depends(get_current_user)):
    if not current_user.is_admin:
        raise HTTPException(status_code=403, detail="Admin access required")
    return current_user

@router.get("/dashboard")
def get_admin_dashboard(admin: User = Depends(check_admin), db: Session = Depends(get_db)):
    total_users = db.query(func.count(User.id)).scalar()
    active_users = db.query(func.count(User.id)).filter(User.is_active == True).scalar()
    total_revenue = db.query(func.sum(Payment.amount)).filter(Payment.status == "completed").scalar() or 0
    
    now = datetime.utcnow()
    month_start = now.replace(day=1, hour=0, minute=0, second=0, microsecond=0)
    monthly_revenue = db.query(func.sum(Payment.amount)).filter(
        Payment.status == "completed", Payment.approved_at >= month_start
    ).scalar() or 0
    
    total_converts = db.query(func.count(UsageLog.id)).filter(UsageLog.action_type == "convert").scalar() or 0
    
    return {
        "total_users": total_users,
        "active_users": active_users,
        "total_revenue": float(total_revenue),
        "monthly_revenue": float(monthly_revenue),
        "total_converts": total_converts
    }

@router.get("/users")
def get_all_users(admin: User = Depends(check_admin), db: Session = Depends(get_db), page: int = Query(1, ge=1), limit: int = Query(20, ge=1, le=100)):
    query = db.query(User)
    total = query.count()
    users = query.order_by(desc(User.created_at)).offset((page - 1) * limit).limit(limit).all()
    
    return {
        "total": total,
        "page": page,
        "limit": limit,
        "users": [{"id": u.id, "email": u.email, "username": u.username, "is_active": u.is_active, "created_at": u.created_at} for u in users]
    }

@router.get("/payments")
def get_all_payments(admin: User = Depends(check_admin), db: Session = Depends(get_db), page: int = Query(1, ge=1), limit: int = Query(20, ge=1, le=100)):
    query = db.query(Payment)
    total = query.count()
    payments = query.order_by(desc(Payment.created_at)).offset((page - 1) * limit).limit(limit).all()
    
    return {
        "total": total,
        "page": page,
        "limit": limit,
        "payments": [{"id": p.id, "user_id": p.user_id, "amount": float(p.amount), "status": p.status, "created_at": p.created_at} for p in payments]
    }


# ============= 새로운 관리자 엔드포인트 =============

# 1. 사용자 활성화/비활성화
@router.put("/users/{user_id}/activate")
def toggle_user_activation(
    user_id: int,
    active: bool,
    admin: User = Depends(check_admin),
    db: Session = Depends(get_db)
):
    """사용자 활성화 상태 변경"""
    user = db.query(User).filter(User.id == user_id).first()
    if not user:
        raise HTTPException(status_code=404, detail="User not found")
    
    if user.id == admin.id:
        raise HTTPException(status_code=400, detail="Cannot change own activation status")
    
    user.is_active = active
    db.commit()
    return {"message": f"User {user.email} activation status changed to {active}"}


# 2. Admin 권한 부여/회수
@router.put("/users/{user_id}/admin")
def toggle_admin_role(
    user_id: int,
    is_admin: bool,
    admin: User = Depends(check_admin),
    db: Session = Depends(get_db)
):
    """Admin 권한 변경"""
    user = db.query(User).filter(User.id == user_id).first()
    if not user:
        raise HTTPException(status_code=404, detail="User not found")
    
    if user.id == admin.id:
        raise HTTPException(status_code=400, detail="Cannot change own admin role")
    
    user.is_admin = is_admin
    db.commit()
    return {"message": f"User {user.email} admin status changed to {is_admin}"}


# 3. 전체 구독 목록 조회
@router.get("/subscriptions")
def get_all_subscriptions(
    admin: User = Depends(check_admin),
    db: Session = Depends(get_db),
    page: int = Query(1, ge=1),
    limit: int = Query(20, ge=1, le=100)
):
    """전체 구독 목록 (페이지네이션)"""
    query = db.query(Subscription)
    total = query.count()
    subscriptions = query.order_by(desc(Subscription.start_date)).offset((page - 1) * limit).limit(limit).all()
    
    return {
        "total": total,
        "page": page,
        "limit": limit,
        "subscriptions": [
            {
                "id": s.id,
                "user_id": s.user_id,
                "plan_name": s.plan_name,
                "tokens": s.tokens,
                "voice_transcription_minutes": s.voice_transcription_minutes,
                "is_active": s.is_active,
                "start_date": s.start_date,
                "end_date": s.end_date
            }
            for s in subscriptions
        ]
    }


# 4. 구독 토큰 수정
@router.put("/subscriptions/{sub_id}")
def update_subscription_tokens(
    sub_id: int,
    tokens: int,
    admin: User = Depends(check_admin),
    db: Session = Depends(get_db)
):
    """구독 토큰 수정 (양수만 허용)"""
    if tokens < 0:
        raise HTTPException(status_code=400, detail="Tokens must be non-negative")
    
    subscription = db.query(Subscription).filter(Subscription.id == sub_id).first()
    if not subscription:
        raise HTTPException(status_code=404, detail="Subscription not found")
    
    subscription.tokens = tokens
    db.commit()
    return {
        "message": "Subscription tokens updated",
        "subscription_id": subscription.id,
        "user_id": subscription.user_id,
        "tokens": subscription.tokens
    }


# 5. 사용자 상세 정보
@router.get("/users/{user_id}")
def get_user_detail(
    user_id: int,
    admin: User = Depends(check_admin),
    db: Session = Depends(get_db)
):
    """사용자 상세 정보 (구독, 결제, 사용 로그 포함)"""
    user = db.query(User).filter(User.id == user_id).first()
    if not user:
        raise HTTPException(status_code=404, detail="User not found")
    
    # 구독 정보
    subscriptions = db.query(Subscription).filter(Subscription.user_id == user_id).all()
    
    # 결제 정보
    payments = db.query(Payment).filter(Payment.user_id == user_id).order_by(desc(Payment.created_at)).limit(10).all()
    
    # 사용 로그 (최근 10개)
    usage_logs = db.query(UsageLog).filter(UsageLog.user_id == user_id).order_by(desc(UsageLog.created_at)).limit(10).all()
    
    return {
        "user": {
            "id": user.id,
            "email": user.email,
            "username": user.username,
            "is_active": user.is_active,
            "is_admin": user.is_admin,
            "created_at": user.created_at
        },
        "subscriptions": [
            {
                "id": s.id,
                "plan_name": s.plan_name,
                "tokens": s.tokens,
                "voice_transcription_minutes": s.voice_transcription_minutes,
                "is_active": s.is_active,
                "start_date": s.start_date,
                "end_date": s.end_date
            }
            for s in subscriptions
        ],
        "payments": [
            {
                "id": p.id,
                "amount": float(p.amount),
                "status": p.status,
                "order_id": p.order_id,
                "created_at": p.created_at
            }
            for p in payments
        ],
        "usage_logs": [
            {
                "id": u.id,
                "action_type": u.action_type,
                "tokens_used": u.tokens_used,
                "created_at": u.created_at
            }
            for u in usage_logs
        ]
    }
