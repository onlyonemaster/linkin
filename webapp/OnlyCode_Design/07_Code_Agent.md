# OnlyCode Code Agent

> **OpenCode 기반 실행 엔진**

---

## 🛠️ Code Agent 개요

Code Agent는 OpenCode를 래핑하여 OnlyCode 시스템에 통합합니다.

### 아키텍처

```python
class CodeAgent(BaseAgent):
    """OpenCode 래퍼"""
    
    def __init__(self, config: Dict):
        self.opencode = OpenCodeWrapper(config)
        self.sandbox = SandboxRunner(config)
        self.git = GitManager(config)
        
    async def execute(self, task: Dict, context: Dict) -> AgentResult:
        """코드 작업 실행"""
        
        if task['type'] == 'code':
            return await self._execute_code(task, context)
        elif task['type'] == 'file':
            return await self._execute_file_op(task, context)
        elif task['type'] == 'git':
            return await self._execute_git(task, context)
```

### OpenCode 통합

```python
class OpenCodeWrapper:
    """OpenCode 통합"""
    
    async def execute(self, prompt: str) -> CodeResult:
        """OpenCode 실행"""
        result = await self.opencode_client.generate_code(prompt)
        return CodeResult(
            code=result.code,
            files=result.files,
            explanation=result.explanation
        )
```

---

**이전 문서**: [← 06_실패감지_자기개선.md](./06_실패감지_자기개선.md)  
**다음 문서**: [08_API_인터페이스.md →](./08_API_인터페이스.md)
