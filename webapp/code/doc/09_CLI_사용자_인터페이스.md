# OnlyCode CLI 사용자 인터페이스

> **명령줄 도구**

---

## 💻 CLI 설계

### 기본 명령어

```bash
# 프로젝트 초기화
onlycode init

# 작업 실행
onlycode exec "Flask TODO 앱 만들기"

# 상태 확인
onlycode status

# 기억 조회
onlycode memory search "Flask"

# 로그 확인
onlycode logs --follow
```

### Click 기반 구현

```python
import click

@click.group()
def cli():
    """OnlyCode CLI"""
    pass

@cli.command()
@click.argument('request')
def exec(request: str):
    """작업 실행"""
    orchestrator = get_orchestrator()
    result = orchestrator.process_request(UserRequest(text=request))
    click.echo(f"Result: {result}")

if __name__ == '__main__':
    cli()
```

---

**이전 문서**: [← 08_API_인터페이스.md](./08_API_인터페이스.md)  
**다음 문서**: [10_보안_실행환경.md →](./10_보안_실행환경.md)
