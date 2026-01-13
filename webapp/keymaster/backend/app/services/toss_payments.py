import requests
import base64
from app.core.config import settings

def confirm_payment(payment_key: str, order_id: str, amount: int):
    url = "https://api.tosspayments.com/v1/payments/confirm"
    auth_string = f"{settings.TOSS_SECRET_KEY}:"
    auth_bytes = auth_string.encode('utf-8')
    auth_b64 = base64.b64encode(auth_bytes).decode('utf-8')
    
    headers = {
        "Authorization": f"Basic {auth_b64}",
        "Content-Type": "application/json"
    }
    
    data = {
        "paymentKey": payment_key,
        "orderId": order_id,
        "amount": amount
    }
    
    try:
        response = requests.post(url, json=data, headers=headers)
        return response.json()
    except Exception as e:
        return {"error": str(e)}

def cancel_payment(payment_key: str, cancel_reason: str):
    url = f"https://api.tosspayments.com/v1/payments/{payment_key}/cancel"
    auth_string = f"{settings.TOSS_SECRET_KEY}:"
    auth_bytes = auth_string.encode('utf-8')
    auth_b64 = base64.b64encode(auth_bytes).decode('utf-8')
    
    headers = {
        "Authorization": f"Basic {auth_b64}",
        "Content-Type": "application/json"
    }
    
    data = {"cancelReason": cancel_reason}
    
    try:
        response = requests.post(url, json=data, headers=headers)
        return response.json()
    except Exception as e:
        return {"error": str(e)}
