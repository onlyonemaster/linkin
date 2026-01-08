from fastapi import APIRouter, Depends, HTTPException
from sqlalchemy.orm import Session
from pydantic import BaseModel
from datetime import datetime, timedelta
import uuid
from app.core.database import get_db
from app.models.user import User, Payment, Subscription
from app.api.v1.auth import get_current_user
from app.services.toss_payments import confirm_payment

router = APIRouter()

PLAN_PRICING = {
    "free": 0,
    "starter": 5900,
    "pro": 12900,
    "business": 29900
}

PLAN_FEATURES = {
    "free": {"tokens": 100, "voice_minutes": 0},
    "starter": {"tokens": 10000, "voice_minutes": 60},
    "pro": {"tokens": 50000, "voice_minutes": 300},
    "business": {"tokens": 200000, "voice_minutes": 1200}
}

class PaymentPrepare(BaseModel):
    plan: str
    amount: int

class PaymentConfirm(BaseModel):
    payment_key: str
    order_id: str
    amount: int

@router.post("/prepare")
def prepare_payment(
    payment_data: PaymentPrepare,
    current_user: User = Depends(get_current_user),
    db: Session = Depends(get_db)
):
    if payment_data.plan not in PLAN_PRICING:
        raise HTTPException(status_code=400, detail="Invalid plan")
    
    if PLAN_PRICING[payment_data.plan] != payment_data.amount:
        raise HTTPException(status_code=400, detail="Invalid amount")
    
    order_id = f"ORDER_{current_user.id}_{uuid.uuid4().hex[:8]}"
    
    new_payment = Payment(
        user_id=current_user.id,
        order_id=order_id,
        amount=payment_data.amount,
        status="pending"
    )
    db.add(new_payment)
    db.commit()
    
    return {
        "order_id": order_id,
        "amount": payment_data.amount,
        "plan": payment_data.plan
    }

@router.post("/confirm")
def confirm_payment_endpoint(
    payment_data: PaymentConfirm,
    current_user: User = Depends(get_current_user),
    db: Session = Depends(get_db)
):
    payment = db.query(Payment).filter(
        Payment.order_id == payment_data.order_id,
        Payment.user_id == current_user.id
    ).first()
    
    if not payment:
        raise HTTPException(status_code=404, detail="Payment not found")
    
    result = confirm_payment(payment_data.payment_key, payment_data.order_id, payment_data.amount)
    
    if "error" in result or result.get("status") != "DONE":
        raise HTTPException(status_code=400, detail="Payment confirmation failed")
    
    payment.payment_key = payment_data.payment_key
    payment.status = "completed"
    payment.approved_at = datetime.utcnow()
    payment.payment_method = result.get("method")
    
    plan_name = result.get("orderName", "starter").split()[0].lower()
    features = PLAN_FEATURES.get(plan_name, PLAN_FEATURES["starter"])
    
    subscription = Subscription(
        user_id=current_user.id,
        plan_name=plan_name,
        tokens=features["tokens"],
        voice_transcription_minutes=features["voice_minutes"],
        start_date=datetime.utcnow(),
        end_date=datetime.utcnow() + timedelta(days=30),
        is_active=True
    )
    db.add(subscription)
    payment.subscription_id = subscription.id
    
    db.commit()
    
    return {
        "message": "Payment confirmed successfully",
        "payment_id": payment.id,
        "subscription": {
            "plan": plan_name,
            "tokens": features["tokens"],
            "voice_minutes": features["voice_minutes"]
        }
    }

@router.get("/history")
def get_payment_history(
    current_user: User = Depends(get_current_user),
    db: Session = Depends(get_db)
):
    payments = db.query(Payment).filter(
        Payment.user_id == current_user.id
    ).order_by(Payment.created_at.desc()).limit(20).all()
    
    return [{
        "id": p.id,
        "order_id": p.order_id,
        "amount": p.amount,
        "status": p.status,
        "created_at": p.created_at,
        "approved_at": p.approved_at
    } for p in payments]
