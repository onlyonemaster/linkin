# OnlyCode API 인터페이스

> **REST API로 플랫폼화**

---

## 🌐 API 설계

### FastAPI 구조

```python
from fastapi import FastAPI, BackgroundTasks

app = FastAPI(title="OnlyCode API")

@app.post("/api/v1/execute")
async def execute_task(request: ExecutionRequest, background_tasks: BackgroundTasks):
    """작업 실행 API"""
    
    task_id = orchestrator.submit_task(request)
    
    # 백그라운드 실행
    background_tasks.add_task(orchestrator.process_task, task_id)
    
    return {"task_id": task_id, "status": "submitted"}

@app.get("/api/v1/tasks/{task_id}")
async def get_task_status(task_id: str):
    """작업 상태 조회"""
    return orchestrator.get_task_status(task_id)

@app.websocket("/ws/tasks/{task_id}")
async def task_stream(websocket: WebSocket, task_id: str):
    """실시간 스트리밍"""
    await websocket.accept()
    async for event in orchestrator.stream_task(task_id):
        await websocket.send_json(event)
```

---

**이전 문서**: [← 07_Code_Agent.md](./07_Code_Agent.md)  
**다음 문서**: [09_CLI_사용자_인터페이스.md →](./09_CLI_사용자_인터페이스.md)
