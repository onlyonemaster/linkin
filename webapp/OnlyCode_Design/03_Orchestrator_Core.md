# OnlyCode Orchestrator Core

> **전체 시스템을 조율하는 AI CEO**

---

## 📋 목차

1. [Orchestrator 개요](#orchestrator-개요)
2. [핵심 책임](#핵심-책임)
3. [상세 설계](#상세-설계)
4. [작업 플로우](#작업-플로우)
5. [실패 처리](#실패-처리)
6. [성능 최적화](#성능-최적화)

---

## 🎯 Orchestrator 개요

### 역할 정의

Orchestrator는 OnlyCode의 **두뇌이자 지휘자**입니다.

```
Orchestrator = AI CEO
- 전체 시스템 조율
- 에이전트 관리
- 작업 흐름 제어
- 실패 감지 및 복구
- 결과 취합 및 보고
```

---

## 🏗️ 핵심 아키텍처

```python
class Orchestrator:
    """
    OnlyCode의 중앙 지휘자
    Protocol 0 (표준 작업 플로우) 구현체
    """
    
    def __init__(self, config: Dict):
        # 핵심 컴포넌트
        self.request_analyzer = RequestAnalyzer()
        self.context_builder = ContextBuilder()
        self.planner = PlannerEngine()
        self.agent_coordinator = AgentCoordinator()
        self.failure_detector = FailureDetector()
        self.handoff_manager = HandoffManager()
        self.result_aggregator = ResultAggregator()
        
        # 에이전트
        self.agents = {
            'planner': PlannerAgent('planner', config),
            'code': CodeAgent('code', config),
            'verifier': VerifierAgent('verifier', config),
            'memory': MemoryAgent('memory', config),
            'generalist': GeneralistAgent('generalist', config)
        }
        
        # 상태 관리
        self.state = OrchestratorState()
        self.queue = TaskQueue()
        
    async def process_request(self, request: UserRequest) -> OrchestratorResult:
        """
        Protocol 0 실행
        사용자 요청을 받아 완료까지 전체 조율
        """
        
        trace_id = self._generate_trace_id()
        
        try:
            # 1. RECEIVE (수신)
            parsed = await self._receive(request, trace_id)
            
            # 2. UNDERSTAND (이해)
            context = await self._understand(parsed, trace_id)
            
            # 3. PLAN (계획)
            plan = await self._plan(context, trace_id)
            
            # 4. EXECUTE (실행)
            result = await self._execute(plan, context, trace_id)
            
            # 5. VERIFY (검증)
            verified = await self._verify(result, context, trace_id)
            
            # 6. HANDOFF (협업, 필요시)
            if self.failure_detector.is_failed(verified):
                result = await self._handoff(verified, context, trace_id)
                
            # 7. MEMORIZE (기억 저장)
            await self._memorize(result, context, trace_id)
            
            # 8. REPORT (결과 보고)
            return await self._report(result, trace_id)
            
        except Exception as e:
            logger.error(f"Orchestrator error: {e}", extra={'trace_id': trace_id})
            return OrchestratorResult(
                success=False,
                error=str(e),
                trace_id=trace_id
            )
```

---

## 📊 Protocol 0 상세 구현

### 1. RECEIVE (수신)

```python
async def _receive(self, request: UserRequest, trace_id: str) -> ParsedRequest:
    """
    사용자 요청 수신 및 파싱
    """
    
    logger.info(f"Receiving request", extra={'trace_id': trace_id})
    
    # 요청 검증
    if not self.request_analyzer.is_valid(request):
        raise ValueError("Invalid request format")
        
    # 자연어 → 구조화된 요청
    parsed = await self.request_analyzer.parse(request)
    
    # 메타데이터 추가
    parsed.metadata['trace_id'] = trace_id
    parsed.metadata['timestamp'] = datetime.now()
    
    return parsed


class RequestAnalyzer:
    """요청 분석기"""
    
    def __init__(self):
        self.llm = self._init_llm()
        
    async def parse(self, request: UserRequest) -> ParsedRequest:
        """자연어 요청을 구조화"""
        
        prompt = f"""
        다음 사용자 요청을 분석하여 JSON으로 변환하세요:
        
        요청: {request.text}
        
        출력 형식:
        {{
            "intent": "주요 의도",
            "action_type": "create|update|debug|analyze",
            "domain": "web|api|cli|data",
            "requirements": ["요구사항 목록"],
            "constraints": ["제약사항 목록"],
            "success_criteria": ["성공 기준"]
        }}
        """
        
        response = await self.llm.generate(prompt)
        data = json.loads(response)
        
        return ParsedRequest(
            intent=data['intent'],
            action_type=data['action_type'],
            domain=data['domain'],
            requirements=data['requirements'],
            constraints=data.get('constraints', []),
            success_criteria=data.get('success_criteria', []),
            raw_request=request.text
        )
```

---

### 2. UNDERSTAND (이해)

```python
async def _understand(self, parsed: ParsedRequest, trace_id: str) -> Context:
    """
    요청 이해 및 컨텍스트 구성
    """
    
    logger.info(f"Understanding request", extra={'trace_id': trace_id})
    
    # 프로젝트 컨텍스트 로드
    project_context = await self.context_builder.load_project_context(
        project_id=parsed.metadata.get('project_id')
    )
    
    # 기억 회상
    memories = await self.agents['memory'].execute({
        'action': 'recall',
        'query': parsed.intent,
        'limit': 5
    }, {'project_id': project_context.project_id})
    
    # 전체 컨텍스트 구성
    context = Context(
        request=parsed,
        project=project_context,
        memories=memories.data['memories'],
        trace_id=trace_id
    )
    
    return context


class ContextBuilder:
    """컨텍스트 구성기"""
    
    async def load_project_context(self, project_id: str) -> ProjectContext:
        """프로젝트 컨텍스트 로드"""
        
        return ProjectContext(
            project_id=project_id,
            directory=self._get_project_dir(project_id),
            files=await self._scan_files(project_id),
            git_status=await self._get_git_status(project_id),
            dependencies=await self._analyze_dependencies(project_id),
            structure=await self._analyze_structure(project_id)
        )
```

---

### 3. PLAN (계획)

```python
async def _plan(self, context: Context, trace_id: str) -> ExecutionPlan:
    """
    실행 계획 수립
    """
    
    logger.info(f"Creating execution plan", extra={'trace_id': trace_id})
    
    # Planner Agent에게 작업 분해 요청
    plan_result = await self.agents['planner'].execute(
        task={
            'type': 'plan',
            'request': context.request.intent,
            'requirements': context.request.requirements
        },
        context=context.to_dict()
    )
    
    if not plan_result.success:
        raise PlanningError(f"Failed to create plan: {plan_result.error}")
        
    plan = plan_result.data
    
    # 플랜 검증
    self._validate_plan(plan)
    
    # 플랜 최적화
    optimized_plan = await self.planner.optimize(plan, context)
    
    return optimized_plan


class PlannerEngine:
    """계획 엔진"""
    
    async def optimize(self, plan: ExecutionPlan, context: Context) -> ExecutionPlan:
        """플랜 최적화"""
        
        # 병렬 실행 가능 작업 그룹화
        parallelizable = self._find_parallelizable_tasks(plan.tasks)
        
        # 의존성 순서 최적화
        sorted_tasks = self._topological_sort(plan.tasks, plan.dependencies)
        
        # 리소스 할당
        for task in sorted_tasks:
            task.resources = self._allocate_resources(task)
            
        return ExecutionPlan(
            tasks=sorted_tasks,
            dependencies=plan.dependencies,
            parallel_groups=parallelizable,
            estimated_time=self._recalculate_time(sorted_tasks)
        )
```

---

### 4. EXECUTE (실행)

```python
async def _execute(self, plan: ExecutionPlan, context: Context, trace_id: str) -> ExecutionResult:
    """
    계획 실행
    """
    
    logger.info(f"Executing plan", extra={'trace_id': trace_id})
    
    results = []
    
    for task_group in plan.parallel_groups:
        # 병렬 실행 가능한 작업들
        if len(task_group) > 1:
            group_results = await self._execute_parallel(task_group, context, trace_id)
        else:
            group_results = [await self._execute_single(task_group[0], context, trace_id)]
            
        results.extend(group_results)
        
        # 중간 검증
        if not all(r.success for r in group_results):
            # 실패 처리
            failed_tasks = [r for r in group_results if not r.success]
            logger.warning(f"Tasks failed: {failed_tasks}", extra={'trace_id': trace_id})
            
            # 재시도 또는 중단 결정
            if not self._should_continue(failed_tasks, plan):
                break
                
    return ExecutionResult(
        task_results=results,
        success=all(r.success for r in results)
    )


async def _execute_single(self, task: Task, context: Context, trace_id: str) -> TaskResult:
    """단일 작업 실행"""
    
    # 적절한 에이전트 선택
    agent = self._select_agent(task)
    
    # 최대 재시도 횟수
    max_retries = 3
    retry_count = 0
    
    while retry_count < max_retries:
        try:
            result = await agent.execute(task.to_dict(), context.to_dict())
            
            if result.success:
                return TaskResult(
                    task_id=task.id,
                    success=True,
                    data=result.data,
                    retry_count=retry_count
                )
            else:
                retry_count += 1
                logger.warning(f"Task failed, retry {retry_count}/{max_retries}")
                
        except Exception as e:
            retry_count += 1
            logger.error(f"Task error: {e}")
            
    return TaskResult(
        task_id=task.id,
        success=False,
        error="Max retries exceeded",
        retry_count=retry_count
    )


async def _execute_parallel(self, tasks: List[Task], context: Context, trace_id: str) -> List[TaskResult]:
    """병렬 작업 실행"""
    
    results = await asyncio.gather(*[
        self._execute_single(task, context, trace_id)
        for task in tasks
    ], return_exceptions=True)
    
    return [r if not isinstance(r, Exception) else TaskResult(success=False, error=str(r)) for r in results]
```

---

### 5. VERIFY (검증)

```python
async def _verify(self, result: ExecutionResult, context: Context, trace_id: str) -> VerificationResult:
    """
    실행 결과 검증
    """
    
    logger.info(f"Verifying results", extra={'trace_id': trace_id})
    
    # Verifier Agent에게 검증 요청
    verification = await self.agents['verifier'].execute(
        task={
            'type': 'verify',
            'verification_type': 'all',
            'results': result.task_results,
            'success_criteria': context.request.success_criteria
        },
        context=context.to_dict()
    )
    
    return VerificationResult(
        passed=verification.success,
        details=verification.data,
        execution_result=result
    )
```

---

### 6. HANDOFF (협업)

```python
async def _handoff(self, verified: VerificationResult, context: Context, trace_id: str) -> ExecutionResult:
    """
    실패 시 AI 협업
    """
    
    logger.info(f"Initiating handoff", extra={'trace_id': trace_id})
    
    # 협업 패킷 생성
    handoff_packet = await self.handoff_manager.create_packet(
        verification_result=verified,
        context=context
    )
    
    # Generalist Agent 호출
    solution = await self.agents['generalist'].execute(
        task={
            'type': 'handoff',
            'handoff_packet': handoff_packet
        },
        context=context.to_dict()
    )
    
    if not solution.success:
        raise CollaborationError("Failed to get solution from generalist")
        
    # 새로운 플랜 생성
    new_plan = await self._create_recovery_plan(solution.data, context)
    
    # 재실행
    return await self._execute(new_plan, context, trace_id)


class HandoffManager:
    """협업 관리자"""
    
    async def create_packet(self, verification_result: VerificationResult, context: Context) -> Dict:
        """협업 패킷 생성"""
        
        failed_tasks = [
            r for r in verification_result.execution_result.task_results
            if not r.success
        ]
        
        return {
            'situation': self._describe_situation(context),
            'problem': self._describe_problem(failed_tasks),
            'attempts': self._collect_attempts(failed_tasks),
            'context': {
                'project': context.project.to_dict(),
                'request': context.request.to_dict()
            },
            'request': self._formulate_request(failed_tasks)
        }
        
    def _describe_situation(self, context: Context) -> str:
        """현재 상황 설명"""
        return f"""
        프로젝트: {context.project.project_id}
        작업: {context.request.intent}
        진행 단계: 실행 중 실패 발생
        """
        
    def _describe_problem(self, failed_tasks: List[TaskResult]) -> str:
        """문제 설명"""
        errors = [f"- {t.task_id}: {t.error}" for t in failed_tasks]
        return "\n".join(errors)
        
    def _collect_attempts(self, failed_tasks: List[TaskResult]) -> List[str]:
        """시도한 방법들"""
        return [
            f"작업 {t.task_id}: {t.retry_count}회 재시도, 모두 실패"
            for t in failed_tasks
        ]
```

---

### 7. MEMORIZE (기억 저장)

```python
async def _memorize(self, result: ExecutionResult, context: Context, trace_id: str):
    """
    작업 내역 기억
    """
    
    logger.info(f"Storing memory", extra={'trace_id': trace_id})
    
    # 기억할 내용 구성
    memory_content = {
        'request': context.request.to_dict(),
        'plan': context.plan.to_dict() if hasattr(context, 'plan') else None,
        'result': result.to_dict(),
        'success': result.success,
        'lessons': self._extract_lessons(result)
    }
    
    # Memory Agent에게 저장 요청
    await self.agents['memory'].execute(
        task={
            'action': 'store',
            'content': memory_content,
            'metadata': {
                'trace_id': trace_id,
                'project_id': context.project.project_id,
                'timestamp': datetime.now().isoformat()
            }
        },
        context=context.to_dict()
    )


def _extract_lessons(self, result: ExecutionResult) -> List[str]:
    """교훈 추출"""
    
    lessons = []
    
    # 성공 패턴
    if result.success:
        lessons.append(f"성공 패턴: {self._identify_success_pattern(result)}")
        
    # 실패 패턴
    failed = [r for r in result.task_results if not r.success]
    if failed:
        lessons.append(f"실패 패턴: {self._identify_failure_pattern(failed)}")
        
    return lessons
```

---

### 8. REPORT (결과 보고)

```python
async def _report(self, result: ExecutionResult, trace_id: str) -> OrchestratorResult:
    """
    최종 결과 보고
    """
    
    logger.info(f"Reporting results", extra={'trace_id': trace_id})
    
    # 결과 취합
    aggregated = await self.result_aggregator.aggregate(result)
    
    return OrchestratorResult(
        success=result.success,
        data=aggregated,
        trace_id=trace_id,
        metadata={
            'total_tasks': len(result.task_results),
            'successful_tasks': sum(1 for r in result.task_results if r.success),
            'failed_tasks': sum(1 for r in result.task_results if not r.success)
        }
    )
```

---

## 🔧 에이전트 조율

```python
class AgentCoordinator:
    """에이전트 조율자"""
    
    def __init__(self, agents: Dict[str, BaseAgent]):
        self.agents = agents
        self.queue = asyncio.Queue()
        
    def select_agent(self, task: Task) -> BaseAgent:
        """작업에 적합한 에이전트 선택"""
        
        task_type = task.type
        
        # 작업 타입별 에이전트 매핑
        mapping = {
            'plan': 'planner',
            'code': 'code',
            'file': 'code',
            'git': 'code',
            'test': 'verifier',
            'verify': 'verifier',
            'memory': 'memory',
            'handoff': 'generalist'
        }
        
        agent_id = mapping.get(task_type)
        
        if not agent_id:
            raise ValueError(f"No agent for task type: {task_type}")
            
        return self.agents[agent_id]
        
    async def execute_with_coordination(self, tasks: List[Task], context: Context) -> List[TaskResult]:
        """조율된 실행"""
        
        results = []
        
        for task in tasks:
            agent = self.select_agent(task)
            
            # 에이전트 상태 확인
            if agent.status != AgentStatus.IDLE:
                await self._wait_for_agent(agent)
                
            # 실행
            result = await agent.execute(task.to_dict(), context.to_dict())
            results.append(result)
            
        return results
```

---

## ⚡ 성능 최적화

### 1. 캐싱

```python
class OrchestratorCache:
    """Orchestrator 캐시"""
    
    def __init__(self):
        self.cache = TTLCache(maxsize=1000, ttl=300)  # 5분
        
    def get_plan(self, request_hash: str) -> Optional[ExecutionPlan]:
        """플랜 캐시 조회"""
        return self.cache.get(f"plan:{request_hash}")
        
    def set_plan(self, request_hash: str, plan: ExecutionPlan):
        """플랜 캐시 저장"""
        self.cache[f"plan:{request_hash}"] = plan
```

### 2. 병렬 처리

```python
async def _execute_parallel_optimized(self, tasks: List[Task], context: Context) -> List[TaskResult]:
    """최적화된 병렬 실행"""
    
    # CPU 바운드 vs IO 바운드 분류
    cpu_tasks = [t for t in tasks if t.is_cpu_bound]
    io_tasks = [t for t in tasks if not t.is_cpu_bound]
    
    # 각각 다른 전략으로 실행
    cpu_results = await self._execute_with_process_pool(cpu_tasks, context)
    io_results = await self._execute_with_async(io_tasks, context)
    
    return cpu_results + io_results
```

---

## 📊 모니터링

```python
class OrchestratorMonitor:
    """Orchestrator 모니터링"""
    
    def __init__(self):
        self.metrics = MetricsCollector()
        
    async def track_request(self, request: UserRequest):
        """요청 추적"""
        self.metrics.increment('requests_total')
        self.metrics.histogram('request_size', len(request.text))
        
    async def track_execution(self, duration: float, success: bool):
        """실행 추적"""
        self.metrics.histogram('execution_duration_seconds', duration)
        self.metrics.increment('executions_total', labels={'success': success})
```

---

**이전 문서**: [← 02_AI_에이전트_조직.md](./02_AI_에이전트_조직.md)  
**다음 문서**: [04_장기기억_시스템.md →](./04_장기기억_시스템.md)
