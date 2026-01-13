from fastapi import APIRouter, Depends, HTTPException, UploadFile, File
from fastapi.responses import FileResponse
from sqlalchemy.orm import Session
import os
import shutil
from pathlib import Path
from app.core.database import get_db
from app.api.v1.auth import get_current_user
from app.models.user import User

router = APIRouter()

DOWNLOADS_DIR = "/var/www/webapp/keymaster/downloads"
MAX_FILE_SIZE = 100 * 1024 * 1024  # 100MB

@router.get("/latest")
def get_latest_download():
    if not os.path.exists(DOWNLOADS_DIR):
        os.makedirs(DOWNLOADS_DIR)
    
    files = [f for f in os.listdir(DOWNLOADS_DIR) if f.endswith(".exe")]
    if not files:
        return {
            "filename": None,
            "size": 0,
            "download_url": None
        }
    
    latest_file = sorted(files, key=lambda x: os.path.getmtime(os.path.join(DOWNLOADS_DIR, x)), reverse=True)[0]
    file_path = os.path.join(DOWNLOADS_DIR, latest_file)
    file_size = os.path.getsize(file_path)
    
    return {
        "filename": latest_file,
        "size": file_size,
        "download_url": f"/api/v1/downloads/file/{latest_file}"
    }

@router.get("/file/{filename}")
def download_file(filename: str):
    file_path = os.path.join(DOWNLOADS_DIR, filename)
    
    if not os.path.exists(file_path):
        raise HTTPException(status_code=404, detail="File not found")
    
    if not filename.endswith(".exe"):
        raise HTTPException(status_code=400, detail="Invalid file type")
    
    return FileResponse(
        path=file_path,
        filename=filename,
        media_type="application/octet-stream"
    )

@router.post("/upload")
async def upload_file(
    file: UploadFile = File(...),
    current_user: User = Depends(get_current_user),
    db: Session = Depends(get_db)
):
    if not file.filename.endswith(".exe"):
        raise HTTPException(status_code=400, detail="Only .exe files are allowed")
    
    if not os.path.exists(DOWNLOADS_DIR):
        os.makedirs(DOWNLOADS_DIR)
    
    file_path = os.path.join(DOWNLOADS_DIR, file.filename)
    
    with open(file_path, "wb") as buffer:
        content = await file.read()
        if len(content) > MAX_FILE_SIZE:
            raise HTTPException(status_code=400, detail="File too large (max 100MB)")
        buffer.write(content)
    
    return {
        "message": "File uploaded successfully",
        "filename": file.filename,
        "size": len(content)
    }

@router.get("/list")
def list_downloads(current_user: User = Depends(get_current_user)):
    if not os.path.exists(DOWNLOADS_DIR):
        return []
    
    files = [f for f in os.listdir(DOWNLOADS_DIR) if f.endswith(".exe")]
    
    return [{
        "filename": f,
        "size": os.path.getsize(os.path.join(DOWNLOADS_DIR, f)),
        "download_url": f"/api/v1/downloads/file/{f}"
    } for f in sorted(files, key=lambda x: os.path.getmtime(os.path.join(DOWNLOADS_DIR, x)), reverse=True)]
