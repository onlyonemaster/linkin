# 📱 KIAM.KR 폰문자 인증 관리 시스템 상세 분석 보고서 (실제 소스코드 기반)

**작성일**: 2026-01-04  
**서버 정보**: 222.239.248.226:10022 (iam-main)  
**분석 대상**: /home/kiam/admin/phone_check_list.php 및 연관 시스템

---

## 📋 목차
1. [시스템 개요](#1-시스템-개요)
2. [실제 파일 및 경로 구조](#2-실제-파일-및-경로-구조)
3. [기술 스택 (확인됨)](#3-기술-스택-확인됨)
4. [데이터베이스 구조 (실제)](#4-데이터베이스-구조-실제)
5. [소스코드 상세 분석](#5-소스코드-상세-분석)
6. [핵심 기능 분석](#6-핵심-기능-분석)
7. [보안 취약점 분석](#7-보안-취약점-분석)
8. [문제점 및 개선 사항](#8-문제점-및-개선-사항)
9. [추가 개발 필요 항목](#9-추가-개발-필요-항목)

---

## 1. 시스템 개요

### 1.1 서버 환경
```
- 호스트명: iam-main
- OS: CentOS Linux 7 (Core)
- 커널: 3.10.0-1160.102.1.el7.x86_64
- IP: 222.239.248.226
- SSH 포트: 10022
```

### 1.2 시스템 목적
**폰문자 인증 관리 시스템**은 온리원아이엠(OnlyOne IAM) 플랫폼의 핵심 기능으로, 회원의 폰번호 인증 및 문자 발송 서비스를 관리하는 백오피스 시스템입니다.

---

## 2. 실제 파일 및 경로 구조

### 2.1 프로젝트 루트
```
Document Root: /home/kiam/
웹 접근 URL: https://kiam.kr/
```

### 2.2 핵심 파일 구조
```
/home/kiam/
├── admin/                                    # 관리자 영역
│   ├── phone_check_list.php                 # 폰문자 인증 목록 (메인)
│   ├── phone_check_detail.php               # 폰문자 인증 상세/등록
│   ├── ajax/
│   │   └── phone_check.php                  # Ajax 처리 (CRUD)
│   ├── include/
│   │   ├── admin_header.inc.php             # 관리자 헤더
│   │   ├── admin_header_menu.inc.php        # 상단 메뉴
│   │   ├── admin_left_menu.inc.php          # 좌측 메뉴
│   │   └── admin_footer.inc.php             # 푸터
│   └── [기타 관리 페이지들]
├── lib/                                      # 공통 라이브러리
│   ├── rlatjd_fun.php                       # 공통 함수 (SQL 방어 포함)
│   ├── db_config.php                        # DB 연결 설정
│   ├── common_class.php                     # 클래스 로더
│   ├── common_var.php                       # 공통 변수
│   ├── common_env.php                       # 환경 설정
│   ├── class.image.php                      # 이미지 처리
│   ├── class.rediscache.php                 # Redis 캐시
│   ├── class.sendmail.php                   # 메일 발송
│   └── class.logs.php                       # 로그 관리
├── iam/                                      # IAM 모듈
│   ├── join.php                             # 회원가입
│   ├── login.php                            # 로그인
│   └── pay.php                              # 결제
├── ajax/                                     # Ajax 처리
├── api/                                      # API 엔드포인트
├── _session/                                 # 세션 저장소
├── mms/                                      # MMS 관련
├── css/, js/, images/                        # 정적 리소스
└── [기타 모듈들]
```

### 2.3 핵심 파일 상세

#### phone_check_list.php (579줄)
- **경로**: `/home/kiam/admin/phone_check_list.php`
- **역할**: 폰문자 인증 정보 목록 조회 및 관리
- **주요 기능**:
  - 인증 내역 목록 표시 (페이징)
  - 검색 (아이디, 회사명, 담당자)
  - 개별/일괄 삭제
  - 상태 변경 (사용/미사용)
  - 인증 방식 변경 (폰문자/웹문자)
  - 발송 통계 표시

#### phone_check_detail.php (95줄)
- **경로**: `/home/kiam/admin/phone_check_detail.php`
- **역할**: 폰문자 인증 정보 등록/수정
- **주요 기능**:
  - 회원 ID 입력
  - 회사명, 담당자 정보
  - 적용 도메인 설정
  - 기본료/추가료 설정
  - API KEY 자동 생성 (32자)

#### ajax/phone_check.php (82줄)
- **경로**: `/home/kiam/admin/ajax/phone_check.php`
- **역할**: Ajax 요청 처리 (CRUD)
- **지원 모드**:
  - `creat`: 신규 등록
  - `updat`: 정보 수정
  - `del`: 삭제 (단일/다중)
  - `modify_phone_check_status`: 사용 여부 변경
  - `modify_phone_check_type`: 인증 방식 변경

---

## 3. 기술 스택 (확인됨)

### 3.1 백엔드

| 구성 요소 | 버전 | 상세 정보 |
|----------|------|----------|
| **OS** | CentOS 7 | Linux 3.10.0-1160.102.1.el7.x86_64 |
| **웹 서버** | Apache | /opt/apache/bin/httpd |
| **PHP** | 8.2.20 | CLI (NTS gcc x86_64), Zend OPcache v8.2.20 |
| **데이터베이스** | MySQL 8.0 | Socket: /home/kiamdb/mysql.sock |
| **세션 저장** | 파일 시스템 | /home/kiam/_session/ |
| **캐시** | Redis | class.rediscache.php 사용 |

### 3.2 프론트엔드

```javascript
// JavaScript 라이브러리
- jQuery (버전 미확인)
- jquery.lightbox_me.js    // 레이어 팝업
- Bootstrap (AdminLTE 테마)
- Font Awesome            // 아이콘

// CSS 프레임워크
- Bootstrap 기반 AdminLTE
- Custom CSS (sticky header 등)
```

### 3.3 보안 기능

#### SQL Injection 방어
```php
// /home/kiam/lib/rlatjd_fun.php
define('G5_ESCAPE_PATTERN', '/(and|or).*(union|select|insert|update|delete|from|where|limit|create|drop).*/i');
define('G5_ESCAPE_REPLACE', '');
define('G5_ESCAPE_FUNCTION', 'sql_escape_string');

// 모든 입력값에 자동 적용
$_POST = array_map_deep(G5_ESCAPE_FUNCTION, $_POST);
$_GET = array_map_deep(G5_ESCAPE_FUNCTION, $_GET);
```

#### 세션 보안
```php
// 세션 쿠키 설정
session_set_cookie_params(array(
    'lifetime' => 0,
    'path' => '/',
    'domain' => '.kiam.kr',
    'secure' => true,
    'samesite' => 'None'
));
```

---

## 4. 데이터베이스 구조 (실제)

### 4.1 핵심 테이블: gn_check_phone

```sql
CREATE TABLE `gn_check_phone` (
  `no` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `mem_id` varchar(255) NOT NULL,
  `main_price` int NOT NULL,
  `sub_price` int NOT NULL,
  `api_key` varchar(32) NOT NULL,
  `reg_date` datetime NOT NULL,
  `status` enum('Y','N') NOT NULL DEFAULT 'Y',
  `company` varchar(255) DEFAULT NULL,
  `manager` varchar(255) DEFAULT NULL,
  `check_type` varchar(32) NOT NULL DEFAULT 'phone',
  `domain` varchar(255) DEFAULT NULL
);
```

**컬럼 설명**:
- `no`: 고유 번호 (PK, AUTO_INCREMENT)
- `mem_id`: 회원 ID (Gn_Member 테이블 참조)
- `main_price`: 기본료 (예: 30000원)
- `sub_price`: 추가 건당 요금 (예: 5원)
- `api_key`: API 인증 키 (32자, 자동 생성)
- `reg_date`: 등록 일시
- `status`: 사용 여부 (Y/N)
- `company`: 회사명
- `manager`: 담당자명
- `check_type`: 인증 방식 (phone/web)
- `domain`: 적용 도메인 (예: kiam.kr)

**샘플 데이터**:
```
no: 1
mem_id: onlysong
main_price: 30000
sub_price: 5
api_key: 7ueWJd5Iiw6syUwl
reg_date: 2023-09-08 17:00:46
status: Y
company: onlyone
manager: song
check_type: phone
domain: kiam.kr
```

### 4.2 연관 테이블: Gn_Member

```sql
-- 회원 정보 테이블 (추정)
CREATE TABLE `Gn_Member` (
  `mem_code` int PRIMARY KEY,
  `mem_id` varchar(100) UNIQUE KEY,
  `mem_name` varchar(50),
  `mem_phone` varchar(20),
  `sendnum` varchar(20),
  `site` varchar(50),
  `site_iam` varchar(50),
  -- 기타 필드들
);
```

### 4.3 연관 테이블: Gn_MMS_Number

**발송 전화번호 관리 테이블** (34개 컬럼)

주요 컬럼:
```sql
idx               -- PK
mem_id            -- 회원 ID
sendnum           -- 발송 전화번호
max_cnt           -- 최대 발송 건수 (기본: 400)
user_cnt          -- 사용자 발송 건수
month_cnt         -- 월 발송 건수
today_cnt         -- 당일 발송 건수
over_cnt          -- 초과 건수
phone_kind        -- 회원폰/추가폰
daily_limit_cnt   -- 일일 제한 (기본: 500)
daily_min_cnt     -- 일일 최소 (기본: 200)
monthly_receive_cnt -- 월 수신 제한 (기본: 3000)
reg_date          -- 등록일
cnt1, cnt2        -- 카운터 (10, 20이면 제외)
```

### 4.4 연관 테이블: Gn_MMS

**문자 발송 내역 테이블** (30+ 컬럼)

주요 컬럼:
```sql
idx               -- PK
uni_id            -- 고유 ID (PK)
mem_id            -- 회원 ID
send_num          -- 발신 번호
recv_num          -- 수신 번호 (longtext, 다수 가능)
recv_num_cnt      -- 수신자 수
content           -- 내용 (text)
title             -- 제목
type              -- 타입 (10: 일반 등)
result            -- 발송 결과 (0: 성공, 1: 대기 등)
reg_date          -- 등록일
reservation       -- 예약 발송 시간
agreement_yn      -- 수신 동의 여부
```

---

## 5. 소스코드 상세 분석

### 5.1 phone_check_list.php 핵심 로직

#### 5.1.1 페이지 초기화
```php
include_once $_SERVER['DOCUMENT_ROOT']."/lib/rlatjd_fun.php";
include_once $_SERVER['DOCUMENT_ROOT']."/admin/include/admin_header.inc.php";
extract($_GET);

$date_today = date("Y-m-d");
$date_month = date("Y-m");
```

#### 5.1.2 검색 및 페이징
```php
$nowPage = $_REQUEST['nowPage'] ? $_REQUEST['nowPage'] : 1;
$startPage = $nowPage ? $nowPage : 1;
$pageCnt = 20;  // 페이지당 20건

// 검색 조건
$searchStr .= $search_key ? " AND (a.mem_id LIKE '%".$search_key."%' 
                                 or a.company like '%".$search_key."%' 
                                 or a.manager like '%".$search_key."%')" : null;

// 쿼리 실행
$query = "SELECT SQL_CALC_FOUND_ROWS * FROM gn_check_phone a WHERE 1=1 $searchStr";
$query .= " ORDER BY a.reg_date $dir LIMIT ".(($startPage-1)*$pageCnt).", ".$pageCnt;
```

#### 5.1.3 발송 통계 계산
```php
// 발송폰 개수 계산
$sql = "SELECT count(*) FROM Gn_MMS_Number 
        WHERE (not (cnt1 = 10 AND cnt2 = 20)) 
        AND mem_id = '{$row['mem_id']}'";
$res_result = mysqli_query($self_con, $sql);
$num_res = mysqli_fetch_row($res_result);
$row['tcnt'] = $num_res[0];

// 당월 발송 건수 계산
$row['send_extra'] = 0;
$phone_sql = "SELECT sendnum FROM Gn_MMS_Number 
              WHERE (not (cnt1 = 10 AND cnt2 = 20)) 
              AND mem_id = '{$row['mem_id']}'";
$phone_res = mysqli_query($self_con, $phone_sql);

while($phone_row = mysqli_fetch_array($phone_res)) {
    $sql_result_g = "SELECT SUM(recv_num_cnt) FROM Gn_MMS 
                     WHERE send_num='{$phone_row['sendnum']}' 
                     AND (reg_date like '$date_month%' or reservation like '$date_month%') 
                     AND type=10 AND result = 0";
    $res_result_g = mysqli_query($self_con, $sql_result_g);
    $row_result_g = mysqli_fetch_array($res_result_g);
    $row['send_extra'] += $row_result_g[0];
}
```

#### 5.1.4 화면 출력
```php
<tr>
    <td><input type="checkbox" class="check" value="<?=$row['no']?>"><?=$i + $number?></td>
    <td>
        <a href="phone_check_detail.php?no=<?=$row['no']?>">수정</a> /
        <a href="javascript:deleteRow('<?=$row['no']?>')">삭제</a>
    </td>
    <td><?=$mem_row['site']?>/<?=$mem_row['site_iam']?></td>
    <td><?=$mem_row['mem_id']?>/<?=$mem_row['mem_name']?></td>
    <td><?=$row['company']?>/<?=$row['manager']?></td>
    <td><?=$row['domain']?></td>
    <td><?=가입폰 번호?></td>
    <td onclick="page_view('<?=$row['mem_id']?>');" style="cursor:pointer"><?=$row['tcnt']?></td>
    <td style="text-align:right"><?=$row['main_price']?>원</td>
    <td style="text-align:right"><?=$row['sub_price']?>원</td>
    <td style="text-align:right"><?=$row['send_extra'] * $row['sub_price']?>원</td>
    <td style="text-align:right"><?=$row["send_extra"]?></td>
    <td><?=$row['api_key']?></td>
    <td>
        <select onchange="change_type(this,'<?=$row['no']?>')">
            <option value="phone" <?=$row['check_type'] == "phone" ? "selected" : ""?>>폰문자인증</option>
            <option value="web" <?=$row['check_type'] == 'web' ? "selected" : ""?>>웹문자인증</option>
        </select>
    </td>
    <td>
        <label class="switch">
            <input type="checkbox" class="chkagree" id="<?=$row['no'];?>" 
                   <?=$row['status']=="Y" ? "checked" : ""?>>
            <span class="slider round"></span>
        </label>
    </td>
    <td><?=$row['reg_date']?></td>
</tr>
```

### 5.2 phone_check_detail.php 핵심 로직

#### 5.2.1 데이터 로드
```php
if($no) {
    // 수정 모드
    $query = "SELECT * FROM gn_check_phone WHERE no='$no'";
    $res = mysqli_query($self_con, $query);
    $data = mysqli_fetch_array($res);
} else {
    // 신규 등록 모드
    $data['api_key'] = generateRandomString(32);  // 32자 랜덤 문자열
    $data['main_price'] = 30000;  // 기본값
    $data['sub_price'] = 5;       // 기본값
}
```

#### 5.2.2 폼 출력
```php
<form method="post" action="/admin/ajax/phone_check.php">
    <input type="hidden" name="no" value="<?=$data['no']?>" />
    <input type="hidden" name="mode" value="<?=$data['no'] ? "updat" : "creat"?>" />
    
    <table>
        <tr>
            <th>아이디</th>
            <td><input type="text" name="mem_id" value="<?=$data['mem_id']?>"></td>
        </tr>
        <tr>
            <th>회사명</th>
            <td><input type="text" name="company" value="<?=$data['company']?>"></td>
        </tr>
        <tr>
            <th>담당자</th>
            <td><input type="text" name="manager" value="<?=$data['manager']?>"></td>
        </tr>
        <tr>
            <th>적용도메인</th>
            <td><input type="text" name="domain" value="<?=$data['domain']?>"></td>
        </tr>
        <tr>
            <th>기본료 설정</th>
            <td><input type="text" name="main_price" value="<?=$data['main_price']?>">원</td>
        </tr>
        <tr>
            <th>추가료 설정</th>
            <td><input type="text" name="sub_price" value="<?=$data['sub_price']?>">원</td>
        </tr>
        <tr>
            <th>API KEY</th>
            <td><input type="text" name="api_key" value="<?=$data['api_key']?>" readonly></td>
        </tr>
    </table>
    
    <button onclick="form_save();">저장</button>
    <button onclick="location='phone_check_list.php';">목록</button>
</form>
```

### 5.3 ajax/phone_check.php 핵심 로직

#### 5.3.1 신규 등록 (creat)
```php
if($_POST['mode'] == "creat") {
    // 회원 존재 여부 확인
    $query = "SELECT count(mem_code) FROM Gn_Member use index(mem_id) WHERE mem_id = '$mem_id'";
    $res = mysqli_query($self_con, $query);
    $row = mysqli_fetch_array($res);
    
    if($row[0] == 0) {
        echo "<script>alert('아이디가 존재하지 않습니다.');history.back(-1);</script>";
    } else {
        // 중복 등록 확인
        $query = "SELECT count(no) FROM gn_check_phone WHERE mem_id='$mem_id'";
        $res = mysqli_query($self_con, $query);
        $row = mysqli_fetch_array($res);
        
        if($row[0] == 0) {
            // 등록 실행
            $query = "INSERT INTO gn_check_phone SET 
                        mem_id='$mem_id',
                        company = '$company',
                        manager = '$manager',
                        domain = '$domain',
                        main_price = '$main_price',
                        sub_price = '$sub_price',
                        api_key = '$api_key',
                        reg_date = NOW()";
            mysqli_query($self_con, $query);
            echo "<script>alert('저장되었습니다.');location='/admin/phone_check_list.php';</script>";
        } else {
            echo "<script>alert('아이디가 이미 등록되어있습니다.');history.back(-1);</script>";
        }
    }
}
```

#### 5.3.2 수정 (updat)
```php
else if($_POST['mode'] == "updat") {
    $query = "UPDATE gn_check_phone SET 
                mem_id='$mem_id',
                company = '$company',
                manager = '$manager',
                domain = '$domain',
                main_price = '$main_price',
                sub_price = '$sub_price',
                api_key = '$api_key',
                reg_date = NOW()
              WHERE no = $no";
    mysqli_query($self_con, $query);
    echo "<script>alert('저장되었습니다.');location='/admin/phone_check_list.php';</script>";
}
```

#### 5.3.3 삭제 (del)
```php
else if($_POST['mode'] == "del") {
    $no_arr = array();
    if(strpos($no, ",") !== false) {
        $no_arr = explode(",", $no);  // 다중 삭제
    } else {
        $no_arr[0] = $no;  // 단일 삭제
    }
    
    for($i = 0; $i < count($no_arr); $i++) {
        $query = "DELETE FROM gn_check_phone WHERE no='$no_arr[$i]'";
        mysqli_query($self_con, $query);
    }
    echo json_encode(array("result"=>"success"));
    exit;
}
```

#### 5.3.4 상태 변경 (modify_phone_check_status)
```php
else if($_POST['mode'] == "modify_phone_check_status") {
    $query = "UPDATE gn_check_phone SET status='$status' WHERE no = $idx";
    mysqli_query($self_con, $query);
    echo json_encode(array("result"=>"success"));
    exit;
}
```

#### 5.3.5 인증 방식 변경 (modify_phone_check_type)
```php
else if($_POST['mode'] == "modify_phone_check_type") {
    $query = "UPDATE gn_check_phone SET check_type='$type' WHERE no = $idx";
    mysqli_query($self_con, $query);
    echo json_encode(array("result"=>"success"));
    exit;
}
```

### 5.4 JavaScript 주요 함수

#### 5.4.1 삭제 함수
```javascript
function deleteRow(idx) {
    var msg = confirm('정말로 삭제하시겠습니까?');
    if(msg) {
        $.ajax({
            type: "POST",
            url: "/admin/ajax/phone_check.php",
            data: {mode: "del", no: idx},
            dataType: "json",
            success: function(data) {
                if(data.result == "success") {
                    alert('삭제되었습니다.');
                    refresh_page();
                } else {
                    alert('삭제 실패');    
                }
            },
            error: function() {
                alert('삭제 실패');
            }
        });
    } else {
        return false;
    }
}
```

#### 5.4.2 일괄 삭제
```javascript
function deleteMultiRow() {
    var check_array = $("#example1").children().find(".check");
    var no_array = [];
    var index = 0;
    
    check_array.each(function() {
        if($(this).prop("checked") && $(this).val() > 0)
            no_array[index++] = $(this).val();
    });

    if(no_array.length == 0) {
        alert("삭제할 업체를 선택하세요.");
        return;
    }
    
    if(confirm('삭제하시겠습니까?')) {
        $.ajax({
            type: "POST",
            url: "/admin/ajax/phone_check.php",
            dataType: "json",
            data: {mode: "del", no: no_array.toString()},
            success: function(data) {
                if(data.result == "success") {
                    alert('삭제 되었습니다.');
                    refresh_page();
                } else {
                    alert('삭제 실패');
                }
            }
        })
    }
}
```

#### 5.4.3 상태 토글
```javascript
$(function() {
    $('.chkagree').change(function() {
        var id = $(this)[0].id;
        var checkable = $(this)[0].checked ? "Y" : "N";
        $.ajax({
            type: "POST",
            url: "/admin/ajax/phone_check.php",
            dataType: "json",
            data: {
                mode: "modify_phone_check_status",
                idx: id,
                status: checkable
            },
            success: function(data) {
                // 성공 처리
            },
            error: function() {
                alert('변경 실패');
            }
        });
    });
});
```

#### 5.4.4 인증 방식 변경
```javascript
function change_type(obj, no) {
    var val = $(obj).val();
    $.ajax({
        type: "POST",
        url: "/admin/ajax/phone_check.php",
        dataType: "json",
        data: {
            mode: "modify_phone_check_type",
            idx: no,
            type: val
        },
        success: function(data) {
            // 성공 처리
        },
        error: function() {
            alert('변경 실패');
        }
    });
}
```

#### 5.4.5 발송폰 팝업
```javascript
function page_view(mem_id) {
    $('.ad_layer1').lightbox_me({
        centered: true,
        onLoad: function() {
            $.ajax({
                type: "POST",
                url: "/admin/ajax/member_list_page1.php",
                data: {mem_id: mem_id},
                dataType: 'html',
                success: function(data) {
                    $('#phone_list').html(data);
                },
                error: function() {
                    alert('로딩 실패');
                }
            });
        }
    });
    $('.ad_layer1').css({"overflow-y": "auto", "height": "300px"});
}
```

---

## 6. 핵심 기능 분석

### 6.1 폰문자 인증 관리

#### 기능 목록
1. **목록 조회**
   - 페이징 (20건/페이지)
   - 검색 (회원 ID, 회사명, 담당자)
   - 정렬 (등록일 기준)
   
2. **상세 정보 표시**
   - 소속 (셀링/IAM)
   - 회원 정보 (ID/이름)
   - 회사명/담당자
   - 적용 도메인
   - 가입폰/발송폰 개수
   - 요금 정보 (기본료/추가료)
   - 당월 발송 통계
   - API 키
   - 인증 방식
   - 사용 여부
   - 등록일

3. **등록/수정**
   - 회원 ID 입력 (중복 체크)
   - 회사 정보 입력
   - 도메인 설정
   - 요금 설정
   - API 키 자동 생성

4. **삭제**
   - 단일 삭제
   - 일괄 삭제 (체크박스)

5. **실시간 수정**
   - 사용 여부 토글 (스위치)
   - 인증 방식 변경 (드롭다운)

### 6.2 발송 통계 계산

#### 로직 설명
```
1. 회원 ID로 Gn_MMS_Number에서 발송폰 목록 조회
   조건: cnt1 ≠ 10 OR cnt2 ≠ 20 (정상 폰만)

2. 각 발송폰별 당월 발송 건수 계산
   - Gn_MMS 테이블에서 조회
   - 조건: 
     * send_num = 발송폰 번호
     * (reg_date OR reservation) LIKE '2026-01%'
     * type = 10 (일반 문자)
     * result = 0 (성공)
   - SUM(recv_num_cnt): 수신자 수 합계

3. 금액 계산
   - 기본료: main_price (고정)
   - 추가료: send_extra × sub_price
   - 합계: 기본료 + 추가료
```

### 6.3 API 키 생성

#### generateRandomString() 함수 (추정)
```php
function generateRandomString($length = 32) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}
```

### 6.4 인증 방식

#### phone (폰문자 인증)
- 사용자 폰에 앱 설치
- 앱을 통해 인증번호 수신
- 폰 번호 검증

#### web (웹문자 인증)
- 웹 페이지에서 인증번호 입력
- SMS Gateway를 통해 발송
- 서버에서 검증

---

## 7. 보안 취약점 분석

### 7.1 🔴 심각한 취약점

#### 1. SQL Injection 위험 (부분 방어)
**문제점**:
```php
// lib/rlatjd_fun.php에서 방어 시도
$_POST = array_map_deep(G5_ESCAPE_FUNCTION, $_POST);

// 하지만 phone_check.php에서 직접 변수 삽입
$query = "INSERT INTO gn_check_phone SET mem_id='$mem_id', ...";
```

**취약성**:
- Prepared Statement 미사용
- 정규식 패턴 우회 가능
- `addslashes()`만으로는 불충분

**개선 방안**:
```php
// Prepared Statement 사용
$stmt = $self_con->prepare(
    "INSERT INTO gn_check_phone SET mem_id=?, company=?, manager=?, domain=?, main_price=?, sub_price=?, api_key=?, reg_date=NOW()"
);
$stmt->bind_param("ssssiis", $mem_id, $company, $manager, $domain, $main_price, $sub_price, $api_key);
$stmt->execute();
```

#### 2. 인증 체크 미확인
**문제점**:
```php
// phone_check_list.php 상단에 인증 체크 없음
include_once $_SERVER['DOCUMENT_ROOT']."/lib/rlatjd_fun.php";
include_once $_SERVER['DOCUMENT_ROOT']."/admin/include/admin_header.inc.php";
```

**예상 위치**:
- admin_header.inc.php에서 세션 체크하는 것으로 추정
- 하지만 해당 파일 소스 미확인

**개선 방안**:
```php
// 명시적 인증 체크
session_start();
if(!isset($_SESSION['admin_id'])) {
    echo "<script>alert('접근 권한이 없습니다.');location='/admin/login.php';</script>";
    exit;
}
```

#### 3. CSRF 방어 없음
**문제점**:
```php
// ajax/phone_check.php에서 토큰 검증 없음
if($_POST['mode'] == "del") {
    $query = "DELETE FROM gn_check_phone WHERE no='$no_arr[$i]'";
    mysqli_query($self_con, $query);
}
```

**위험성**:
- 공격자가 악의적 링크를 통해 삭제 요청 전송 가능
- 관리자가 로그인된 상태에서 클릭 시 실행됨

**개선 방안**:
```php
// 토큰 생성 (phone_check_list.php)
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
<input type="hidden" name="csrf_token" value="<?=$_SESSION['csrf_token']?>">

// 토큰 검증 (ajax/phone_check.php)
if($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    echo json_encode(array("result"=>"error", "message"=>"Invalid CSRF token"));
    exit;
}
```

#### 4. XSS 취약점
**문제점**:
```php
// 사용자 입력을 그대로 출력
<td><?=$row['company']?>/<?=$row['manager']?></td>
<td><?=$row['domain']?></td>
```

**개선 방안**:
```php
<td><?=htmlspecialchars($row['company'], ENT_QUOTES, 'UTF-8')?></td>
<td><?=htmlspecialchars($row['manager'], ENT_QUOTES, 'UTF-8')?></td>
<td><?=htmlspecialchars($row['domain'], ENT_QUOTES, 'UTF-8')?></td>
```

### 7.2 🟡 중간 수준 취약점

#### 5. 비밀번호 평문 노출
**문제점**:
```php
// db_config.php
$mysql_password = 'onlyKiamdb12!@';  // 평문 저장
```

**개선 방안**:
```php
// 환경 변수 사용
$mysql_password = getenv('MYSQL_PASSWORD');

// 또는 별도 설정 파일 (.env)
DB_PASSWORD=onlyKiamdb12!@
```

#### 6. 에러 메시지 노출
**문제점**:
```php
mysqli_query($self_con, $query) or die(mysqli_error($self_con));
```

**개선 방안**:
```php
$result = mysqli_query($self_con, $query);
if(!$result) {
    error_log("Database error: " . mysqli_error($self_con));
    echo json_encode(array("result"=>"error", "message"=>"처리 중 오류가 발생했습니다."));
    exit;
}
```

#### 7. Rate Limiting 없음
**문제점**:
- Ajax 요청에 대한 제한 없음
- 무한 삭제/수정 요청 가능

**개선 방안**:
```php
// Redis를 이용한 Rate Limiting
$redis = new Redis();
$redis->connect('127.0.0.1', 6379);

$key = "rate_limit:admin:" . $_SESSION['admin_id'];
$count = $redis->incr($key);

if($count == 1) {
    $redis->expire($key, 60);  // 1분간 유효
}

if($count > 100) {  // 1분에 100회 제한
    echo json_encode(array("result"=>"error", "message"=>"요청이 너무 많습니다."));
    exit;
}
```

### 7.3 🟢 낮은 수준 이슈

#### 8. 세션 고정 방어 미확인
```php
// 로그인 시 세션 재생성 필요
session_regenerate_id(true);
```

#### 9. 로그 기록 없음
```php
// 중요 작업에 대한 로그 필요
$log_query = "INSERT INTO admin_log SET admin_id='{$_SESSION['admin_id']}', 
              action='delete', target='gn_check_phone', target_id='$no', 
              ip='{$_SERVER['REMOTE_ADDR']}', created_at=NOW()";
mysqli_query($self_con, $log_query);
```

---

## 8. 문제점 및 개선 사항

### 8.1 코드 품질 문제

#### 1. 중복 코드
**문제**:
```php
// phone_check_list.php에서 반복적인 쿼리
while($phone_row = mysqli_fetch_array($phone_res)) {
    $sql_result_g = "SELECT SUM(recv_num_cnt) FROM Gn_MMS ...";
    // 매 회원마다 N번 쿼리 실행
}
```

**개선안**:
```php
// JOIN을 사용한 단일 쿼리
SELECT 
    a.*,
    m.mem_name,
    m.mem_phone,
    COUNT(DISTINCT n.idx) as phone_cnt,
    IFNULL(SUM(mms.recv_num_cnt), 0) as send_extra
FROM gn_check_phone a
LEFT JOIN Gn_Member m ON a.mem_id = m.mem_id
LEFT JOIN Gn_MMS_Number n ON a.mem_id = n.mem_id AND NOT (n.cnt1 = 10 AND n.cnt2 = 20)
LEFT JOIN Gn_MMS mms ON n.sendnum = mms.send_num 
    AND (mms.reg_date LIKE '$date_month%' OR mms.reservation LIKE '$date_month%')
    AND mms.type = 10 AND mms.result = 0
WHERE 1=1 $searchStr
GROUP BY a.no
ORDER BY a.reg_date $dir
LIMIT $limitStr
```

#### 2. 마법의 숫자 (Magic Numbers)
**문제**:
```php
// 의미 불명확한 숫자들
AND NOT (cnt1 = 10 AND cnt2 = 20)
AND type = 10
AND result = 0
```

**개선안**:
```php
// 상수 정의
define('MMS_NUMBER_STATUS_INACTIVE_CNT1', 10);
define('MMS_NUMBER_STATUS_INACTIVE_CNT2', 20);
define('MMS_TYPE_NORMAL', 10);
define('MMS_RESULT_SUCCESS', 0);

// 사용
AND NOT (cnt1 = MMS_NUMBER_STATUS_INACTIVE_CNT1 AND cnt2 = MMS_NUMBER_STATUS_INACTIVE_CNT2)
AND type = MMS_TYPE_NORMAL
AND result = MMS_RESULT_SUCCESS
```

#### 3. 에러 처리 부족
**문제**:
```php
$res = mysqli_query($self_con, $query);
$row = mysqli_fetch_array($res);  // $res가 false일 수 있음
```

**개선안**:
```php
$res = mysqli_query($self_con, $query);
if(!$res) {
    error_log("Query failed: " . mysqli_error($self_con));
    // 에러 처리
}
$row = mysqli_fetch_array($res);
```

### 8.2 성능 문제

#### 1. N+1 쿼리 문제
**현재**: 목록 조회 시 각 행마다 추가 쿼리 3~5개 실행
```
- 회원 정보 조회: 20회
- 발송폰 개수 조회: 20회
- 발송폰 목록 조회: 20회
- 발송 건수 조회: 20 × N회 (발송폰 개수만큼)
```

**개선**: JOIN을 사용하여 단일 쿼리로 변경 (위 참조)

#### 2. 인덱스 부족
**확인 필요**:
```sql
-- 인덱스 확인
SHOW INDEX FROM gn_check_phone;
SHOW INDEX FROM Gn_MMS_Number;
SHOW INDEX FROM Gn_MMS;
```

**추천 인덱스**:
```sql
-- gn_check_phone
CREATE INDEX idx_mem_id ON gn_check_phone(mem_id);
CREATE INDEX idx_status ON gn_check_phone(status);
CREATE INDEX idx_reg_date ON gn_check_phone(reg_date);

-- Gn_MMS_Number
CREATE INDEX idx_mem_id_cnt ON Gn_MMS_Number(mem_id, cnt1, cnt2);

-- Gn_MMS
CREATE INDEX idx_send_num_date ON Gn_MMS(send_num, reg_date);
CREATE INDEX idx_type_result ON Gn_MMS(type, result);
```

### 8.3 UX/UI 문제

#### 1. 에러 메시지 부족
**문제**:
```javascript
error: function() {
    alert('삭제 실패');
}
```

**개선**:
```javascript
error: function(xhr, status, error) {
    alert('삭제 실패: ' + error + '\n관리자에게 문의하세요.');
    console.error('Error details:', xhr.responseText);
}
```

#### 2. 로딩 인디케이터 없음
**개선**:
```javascript
$.ajax({
    beforeSend: function() {
        $('#loading').show();
    },
    complete: function() {
        $('#loading').hide();
    },
    // ...
});
```

#### 3. 검색 기능 제한
**현재**: 단순 LIKE 검색만 가능
**개선**: 
- 날짜 범위 검색
- 상태 필터
- 인증 방식 필터
- 금액 범위 검색

---

## 9. 추가 개발 필요 항목

### 9.1 긴급 (1주일 내)

#### 1. 보안 패치
```php
// Priority 1: Prepared Statement 전환
// 파일: admin/ajax/phone_check.php

class PhoneCheckManager {
    private $conn;
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    public function create($data) {
        $stmt = $this->conn->prepare(
            "INSERT INTO gn_check_phone 
            (mem_id, company, manager, domain, main_price, sub_price, api_key, reg_date) 
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())"
        );
        $stmt->bind_param("ssssiss", 
            $data['mem_id'], 
            $data['company'], 
            $data['manager'], 
            $data['domain'], 
            $data['main_price'], 
            $data['sub_price'], 
            $data['api_key']
        );
        return $stmt->execute();
    }
    
    public function update($no, $data) {
        $stmt = $this->conn->prepare(
            "UPDATE gn_check_phone 
            SET mem_id=?, company=?, manager=?, domain=?, main_price=?, sub_price=?, api_key=? 
            WHERE no=?"
        );
        $stmt->bind_param("ssssissi", 
            $data['mem_id'], 
            $data['company'], 
            $data['manager'], 
            $data['domain'], 
            $data['main_price'], 
            $data['sub_price'], 
            $data['api_key'],
            $no
        );
        return $stmt->execute();
    }
    
    public function delete($no) {
        $stmt = $this->conn->prepare("DELETE FROM gn_check_phone WHERE no=?");
        $stmt->bind_param("i", $no);
        return $stmt->execute();
    }
}
```

#### 2. CSRF 토큰 구현
```php
// lib/csrf_helper.php
function generate_csrf_token() {
    if(!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    if(!isset($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

// phone_check_list.php
<input type="hidden" name="csrf_token" value="<?=generate_csrf_token()?>">

// ajax/phone_check.php
if(!verify_csrf_token($_POST['csrf_token'])) {
    echo json_encode(array("result"=>"error", "message"=>"Invalid token"));
    exit;
}
```

#### 3. XSS 방어
```php
// lib/xss_helper.php
function escape_html($str) {
    return htmlspecialchars($str, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

// phone_check_list.php
<td><?=escape_html($row['company'])?></td>
<td><?=escape_html($row['manager'])?></td>
<td><?=escape_html($row['domain'])?></td>
```

### 9.2 단기 (1개월 내)

#### 1. 로그 시스템 구축
```sql
-- 관리자 활동 로그 테이블
CREATE TABLE admin_activity_log (
    log_id BIGINT PRIMARY KEY AUTO_INCREMENT,
    admin_id VARCHAR(100) NOT NULL,
    action VARCHAR(50) NOT NULL,  -- 'create', 'update', 'delete', 'status_change', 'type_change'
    target_table VARCHAR(50) NOT NULL,
    target_id INT,
    before_data JSON,
    after_data JSON,
    ip_address VARCHAR(45),
    user_agent VARCHAR(500),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_admin_id (admin_id),
    INDEX idx_action (action),
    INDEX idx_created_at (created_at)
);
```

```php
// lib/class.logs.php 확장
class AdminLogger {
    private $conn;
    
    public function log($action, $target_table, $target_id, $before_data = null, $after_data = null) {
        $stmt = $this->conn->prepare(
            "INSERT INTO admin_activity_log 
            (admin_id, action, target_table, target_id, before_data, after_data, ip_address, user_agent) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        
        $admin_id = $_SESSION['admin_id'] ?? 'unknown';
        $ip = $_SERVER['REMOTE_ADDR'];
        $user_agent = $_SERVER['HTTP_USER_AGENT'];
        $before_json = json_encode($before_data);
        $after_json = json_encode($after_data);
        
        $stmt->bind_param("sssissss", 
            $admin_id, 
            $action, 
            $target_table, 
            $target_id, 
            $before_json, 
            $after_json, 
            $ip, 
            $user_agent
        );
        
        return $stmt->execute();
    }
}

// 사용 예시
$logger = new AdminLogger($self_con);
$logger->log('delete', 'gn_check_phone', $no, $old_data, null);
```

#### 2. 대시보드 추가
```php
// admin/phone_check_dashboard.php
<?php
include_once $_SERVER['DOCUMENT_ROOT']."/lib/rlatjd_fun.php";
include_once $_SERVER['DOCUMENT_ROOT']."/admin/include/admin_header.inc.php";

$date_month = date("Y-m");

// 통계 쿼리
$stats = array();

// 총 등록 건수
$query = "SELECT COUNT(*) as total FROM gn_check_phone WHERE status='Y'";
$res = mysqli_query($self_con, $query);
$stats['total'] = mysqli_fetch_array($res)['total'];

// 당월 발송 건수
$query = "SELECT SUM(mms.recv_num_cnt) as total_sent
          FROM gn_check_phone cp
          JOIN Gn_MMS_Number mn ON cp.mem_id = mn.mem_id
          JOIN Gn_MMS mms ON mn.sendnum = mms.send_num
          WHERE cp.status='Y' 
          AND (mms.reg_date LIKE '$date_month%' OR mms.reservation LIKE '$date_month%')
          AND mms.type=10 AND mms.result=0";
$res = mysqli_query($self_con, $query);
$stats['total_sent'] = mysqli_fetch_array($res)['total_sent'] ?? 0;

// 당월 예상 매출
$query = "SELECT 
            SUM(cp.main_price) as base_revenue,
            SUM(mms_count.sent * cp.sub_price) as extra_revenue
          FROM gn_check_phone cp
          LEFT JOIN (
              SELECT mn.mem_id, SUM(mms.recv_num_cnt) as sent
              FROM Gn_MMS_Number mn
              JOIN Gn_MMS mms ON mn.sendnum = mms.send_num
              WHERE (mms.reg_date LIKE '$date_month%' OR mms.reservation LIKE '$date_month%')
              AND mms.type=10 AND mms.result=0
              GROUP BY mn.mem_id
          ) mms_count ON cp.mem_id = mms_count.mem_id
          WHERE cp.status='Y'";
$res = mysqli_query($self_con, $query);
$revenue = mysqli_fetch_array($res);
$stats['revenue'] = ($revenue['base_revenue'] ?? 0) + ($revenue['extra_revenue'] ?? 0);
?>

<section class="content">
    <div class="row">
        <div class="col-lg-3 col-xs-6">
            <div class="small-box bg-aqua">
                <div class="inner">
                    <h3><?=number_format($stats['total'])?></h3>
                    <p>총 등록 건수</p>
                </div>
                <div class="icon"><i class="fa fa-users"></i></div>
            </div>
        </div>
        
        <div class="col-lg-3 col-xs-6">
            <div class="small-box bg-green">
                <div class="inner">
                    <h3><?=number_format($stats['total_sent'])?></h3>
                    <p>당월 발송 건수</p>
                </div>
                <div class="icon"><i class="fa fa-envelope"></i></div>
            </div>
        </div>
        
        <div class="col-lg-3 col-xs-6">
            <div class="small-box bg-yellow">
                <div class="inner">
                    <h3><?=number_format($stats['revenue'])?>원</h3>
                    <p>당월 예상 매출</p>
                </div>
                <div class="icon"><i class="fa fa-krw"></i></div>
            </div>
        </div>
        
        <div class="col-lg-3 col-xs-6">
            <div class="small-box bg-red">
                <div class="inner">
                    <h3><?=date('Y-m')?></h3>
                    <p>기준 월</p>
                </div>
                <div class="icon"><i class="fa fa-calendar"></i></div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-12">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">일별 발송 통계</h3>
                </div>
                <div class="box-body">
                    <canvas id="dailyChart" height="50"></canvas>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Chart.js를 이용한 그래프 생성
var ctx = document.getElementById('dailyChart').getContext('2d');
var chart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['1일', '2일', '3일', '...'],
        datasets: [{
            label: '발송 건수',
            data: [/* Ajax로 데이터 로드 */],
            borderColor: 'rgb(75, 192, 192)',
            tension: 0.1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});
</script>
```

#### 3. 고급 검색 기능
```php
// phone_check_list.php 검색 폼 개선
<form method="get" name="search_form" id="search_form">
    <div class="row">
        <div class="col-md-3">
            <label>검색어</label>
            <input type="text" name="search_key" class="form-control" 
                   placeholder="아이디, 회사명, 담당자" value="<?=$search_key?>">
        </div>
        <div class="col-md-2">
            <label>상태</label>
            <select name="status" class="form-control">
                <option value="">전체</option>
                <option value="Y" <?=$status=='Y'?'selected':''?>>사용</option>
                <option value="N" <?=$status=='N'?'selected':''?>>미사용</option>
            </select>
        </div>
        <div class="col-md-2">
            <label>인증방식</label>
            <select name="check_type" class="form-control">
                <option value="">전체</option>
                <option value="phone" <?=$check_type=='phone'?'selected':''?>>폰문자</option>
                <option value="web" <?=$check_type=='web'?'selected':''?>>웹문자</option>
            </select>
        </div>
        <div class="col-md-2">
            <label>시작일</label>
            <input type="date" name="start_date" class="form-control" value="<?=$start_date?>">
        </div>
        <div class="col-md-2">
            <label>종료일</label>
            <input type="date" name="end_date" class="form-control" value="<?=$end_date?>">
        </div>
        <div class="col-md-1">
            <label>&nbsp;</label>
            <button type="submit" class="btn btn-primary btn-block">검색</button>
        </div>
    </div>
</form>

<?php
// 검색 조건 생성
$searchStr = " WHERE 1=1 ";

if($search_key) {
    $searchStr .= " AND (a.mem_id LIKE '%$search_key%' 
                      OR a.company LIKE '%$search_key%' 
                      OR a.manager LIKE '%$search_key%')";
}

if($status) {
    $searchStr .= " AND a.status = '$status'";
}

if($check_type) {
    $searchStr .= " AND a.check_type = '$check_type'";
}

if($start_date && $end_date) {
    $searchStr .= " AND a.reg_date BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59'";
} elseif($start_date) {
    $searchStr .= " AND a.reg_date >= '$start_date 00:00:00'";
} elseif($end_date) {
    $searchStr .= " AND a.reg_date <= '$end_date 23:59:59'";
}
?>
```

#### 4. Excel 내보내기
```php
// admin/phone_check_excel.php
<?php
include_once $_SERVER['DOCUMENT_ROOT']."/lib/rlatjd_fun.php";
include_once $_SERVER['DOCUMENT_ROOT']."/admin/include/admin_header.inc.php";

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=phone_check_".date('YmdHis').".xls");
header("Pragma: no-cache");
header("Expires: 0");

$query = "SELECT 
            a.*,
            m.mem_name,
            m.site,
            m.site_iam
          FROM gn_check_phone a
          LEFT JOIN Gn_Member m ON a.mem_id = m.mem_id
          ORDER BY a.reg_date DESC";
$res = mysqli_query($self_con, $query);
?>
<table border="1">
    <thead>
        <tr>
            <th>번호</th>
            <th>아이디</th>
            <th>이름</th>
            <th>회사명</th>
            <th>담당자</th>
            <th>도메인</th>
            <th>기본료</th>
            <th>추가료</th>
            <th>API KEY</th>
            <th>인증방식</th>
            <th>상태</th>
            <th>등록일</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $i = 1;
        while($row = mysqli_fetch_array($res)) {
        ?>
        <tr>
            <td><?=$i++?></td>
            <td><?=$row['mem_id']?></td>
            <td><?=$row['mem_name']?></td>
            <td><?=$row['company']?></td>
            <td><?=$row['manager']?></td>
            <td><?=$row['domain']?></td>
            <td><?=$row['main_price']?></td>
            <td><?=$row['sub_price']?></td>
            <td><?=$row['api_key']?></td>
            <td><?=$row['check_type']?></td>
            <td><?=$row['status']?></td>
            <td><?=$row['reg_date']?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>
```

### 9.3 중기 (3개월 내)

#### 1. RESTful API 구축
```php
// api/v1/phone_check.php
<?php
header('Content-Type: application/json');
include_once $_SERVER['DOCUMENT_ROOT']."/lib/rlatjd_fun.php";

// API 인증 체크
$api_key = $_SERVER['HTTP_X_API_KEY'] ?? '';
if(!validate_api_key($api_key)) {
    http_response_code(401);
    echo json_encode(array("error" => "Unauthorized"));
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path_parts = explode('/', trim($path, '/'));

// 라우팅
switch($method) {
    case 'GET':
        if(isset($path_parts[4])) {
            // GET /api/v1/phone_check/{id}
            get_phone_check($path_parts[4]);
        } else {
            // GET /api/v1/phone_check
            list_phone_checks();
        }
        break;
        
    case 'POST':
        // POST /api/v1/phone_check
        create_phone_check();
        break;
        
    case 'PUT':
        // PUT /api/v1/phone_check/{id}
        update_phone_check($path_parts[4]);
        break;
        
    case 'DELETE':
        // DELETE /api/v1/phone_check/{id}
        delete_phone_check($path_parts[4]);
        break;
        
    default:
        http_response_code(405);
        echo json_encode(array("error" => "Method not allowed"));
        break;
}

function list_phone_checks() {
    global $self_con;
    
    $page = $_GET['page'] ?? 1;
    $per_page = $_GET['per_page'] ?? 20;
    $offset = ($page - 1) * $per_page;
    
    $query = "SELECT * FROM gn_check_phone LIMIT $per_page OFFSET $offset";
    $res = mysqli_query($self_con, $query);
    
    $data = array();
    while($row = mysqli_fetch_assoc($res)) {
        $data[] = $row;
    }
    
    echo json_encode(array(
        "data" => $data,
        "page" => $page,
        "per_page" => $per_page
    ));
}

function get_phone_check($id) {
    global $self_con;
    
    $stmt = $self_con->prepare("SELECT * FROM gn_check_phone WHERE no=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    
    if($row = $res->fetch_assoc()) {
        echo json_encode($row);
    } else {
        http_response_code(404);
        echo json_encode(array("error" => "Not found"));
    }
}

// 기타 함수들...
```

#### 2. 알림 시스템
```php
// lib/class.notification.php
class NotificationManager {
    private $conn;
    
    public function sendEmail($to, $subject, $body) {
        // 이메일 발송 로직
    }
    
    public function sendSlack($channel, $message) {
        $webhook_url = "https://hooks.slack.com/services/YOUR/WEBHOOK/URL";
        
        $data = array(
            "channel" => $channel,
            "text" => $message,
            "username" => "KIAM Admin Bot"
        );
        
        $ch = curl_init($webhook_url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        
        $result = curl_exec($ch);
        curl_close($ch);
        
        return $result;
    }
    
    public function notifyAnomalousActivity($admin_id, $action, $details) {
        $message = "⚠️ 비정상 활동 감지\n";
        $message .= "관리자: {$admin_id}\n";
        $message .= "행동: {$action}\n";
        $message .= "상세: {$details}\n";
        $message .= "시간: " . date('Y-m-d H:i:s');
        
        $this->sendSlack('#admin-alerts', $message);
    }
}

// 사용 예시
$notifier = new NotificationManager($self_con);
$notifier->notifyAnomalousActivity(
    $_SESSION['admin_id'],
    'bulk_delete',
    "50건 이상의 레코드를 한번에 삭제 시도"
);
```

#### 3. 캐싱 전략
```php
// lib/class.rediscache.php 활용
class PhoneCheckCache {
    private $redis;
    private $prefix = 'phone_check:';
    private $ttl = 300; // 5분
    
    public function __construct() {
        $this->redis = new Redis();
        $this->redis->connect('127.0.0.1', 6379);
    }
    
    public function get($key) {
        $data = $this->redis->get($this->prefix . $key);
        return $data ? json_decode($data, true) : null;
    }
    
    public function set($key, $value) {
        return $this->redis->setex(
            $this->prefix . $key, 
            $this->ttl, 
            json_encode($value)
        );
    }
    
    public function delete($key) {
        return $this->redis->del($this->prefix . $key);
    }
    
    public function flush() {
        $keys = $this->redis->keys($this->prefix . '*');
        if($keys) {
            return $this->redis->del($keys);
        }
        return true;
    }
}

// 사용 예시
$cache = new PhoneCheckCache();

// 목록 조회 시 캐시 확인
$cache_key = "list:page{$page}:search{$search_key}";
$data = $cache->get($cache_key);

if(!$data) {
    // DB에서 조회
    $data = query_phone_check_list();
    // 캐시에 저장
    $cache->set($cache_key, $data);
}

// 데이터 변경 시 캐시 무효화
$cache->flush();
```

### 9.4 장기 (6개월 이상)

#### 1. 마이크로서비스 아키텍처
```
┌─────────────────────────────────────────────────────────┐
│                     API Gateway (Nginx)                  │
└────────────┬────────────────────────────────────────────┘
             │
     ┌───────┴───────┐
     │               │
┌────▼────┐    ┌────▼────┐
│ Auth    │    │ Admin   │
│ Service │    │ Service │
└────┬────┘    └────┬────┘
     │              │
     │    ┌─────────▼─────────┐
     │    │ Phone Check       │
     │    │ Service           │
     │    └─────────┬─────────┘
     │              │
┌────▼──────────────▼────┐
│   Message Queue (RabbitMQ)│
└────────────┬────────────┘
             │
        ┌────▼────┐
        │ SMS     │
        │ Service │
        └─────────┘
```

#### 2. 이상 탐지 시스템
```python
# scripts/anomaly_detection.py
import pymysql
import numpy as np
from sklearn.ensemble import IsolationForest
import json
from datetime import datetime, timedelta

class AnomalyDetector:
    def __init__(self):
        self.conn = pymysql.connect(
            host='localhost',
            user='root',
            password='onlyKiamdb12!@',
            database='kiam'
        )
    
    def get_hourly_stats(self, days=7):
        """최근 N일간 시간대별 통계"""
        cursor = self.conn.cursor()
        query = """
            SELECT 
                DATE_FORMAT(created_at, '%Y-%m-%d %H:00:00') as hour,
                COUNT(*) as count,
                action
            FROM admin_activity_log
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL %s DAY)
            GROUP BY hour, action
            ORDER BY hour
        """
        cursor.execute(query, (days,))
        return cursor.fetchall()
    
    def detect_anomalies(self):
        """이상 행동 탐지"""
        stats = self.get_hourly_stats()
        
        # 특징 추출
        features = []
        for hour, count, action in stats:
            features.append([count, self._action_to_weight(action)])
        
        # Isolation Forest 적용
        clf = IsolationForest(contamination=0.1, random_state=42)
        predictions = clf.fit_predict(features)
        
        # 이상치 추출
        anomalies = []
        for i, pred in enumerate(predictions):
            if pred == -1:  # 이상치
                anomalies.append({
                    'hour': stats[i][0],
                    'count': stats[i][1],
                    'action': stats[i][2]
                })
        
        return anomalies
    
    def _action_to_weight(self, action):
        weights = {
            'delete': 3,
            'update': 2,
            'create': 1,
            'view': 0.5
        }
        return weights.get(action, 1)
    
    def send_alert(self, anomalies):
        """알림 발송"""
        if not anomalies:
            return
        
        message = "🚨 이상 행동 감지\n\n"
        for a in anomalies:
            message += f"시간: {a['hour']}\n"
            message += f"행동: {a['action']}\n"
            message += f"건수: {a['count']}\n\n"
        
        # Slack 전송
        # ...

if __name__ == '__main__':
    detector = AnomalyDetector()
    anomalies = detector.detect_anomalies()
    if anomalies:
        detector.send_alert(anomalies)
```

#### 3. 실시간 모니터링 대시보드
```javascript
// admin/phone_check_monitor.php
<script src="https://cdn.socket.io/4.5.4/socket.io.min.js"></script>
<script>
const socket = io('https://monitor.kiam.kr');

socket.on('phone_check_created', (data) => {
    showNotification('새 인증 등록', data.mem_id);
    updateDashboard();
});

socket.on('phone_check_deleted', (data) => {
    showNotification('인증 삭제', data.mem_id);
    updateDashboard();
});

socket.on('sms_sent', (data) => {
    updateSmsCounter(data.count);
});

function showNotification(title, message) {
    if (Notification.permission === "granted") {
        new Notification(title, {
            body: message,
            icon: '/images/logo.png'
        });
    }
}

function updateDashboard() {
    $.ajax({
        url: '/api/v1/phone_check/stats',
        success: function(data) {
            $('#total_count').text(data.total);
            $('#active_count').text(data.active);
            $('#today_sent').text(data.today_sent);
        }
    });
}

setInterval(updateDashboard, 5000); // 5초마다 갱신
</script>
```

---

## 10. 결론 및 권장사항

### 10.1 시스템 현황 종합 평가

#### ✅ 강점
1. **명확한 구조**: 파일 구조가 명확하고 관리가 용이
2. **기본 보안**: SQL Injection 방어 시도 (패턴 필터링)
3. **확장성**: 모듈화된 구조로 확장 가능
4. **실시간 업데이트**: Ajax를 통한 실시간 상태 변경
5. **통계 기능**: 발송 건수 및 금액 자동 계산

#### ⚠️ 개선 필요
1. **보안 강화**: Prepared Statement, CSRF, XSS 방어 필수
2. **성능 최적화**: N+1 쿼리 문제 해결, 캐싱 도입
3. **에러 처리**: 명확한 에러 메시지 및 로깅
4. **테스트**: 단위 테스트 및 통합 테스트 부재
5. **문서화**: API 문서 및 개발자 가이드 필요

### 10.2 우선순위별 로드맵

#### Phase 1: 긴급 보안 패치 (1주일)
- [ ] Prepared Statement 전환
- [ ] CSRF 토큰 구현
- [ ] XSS 방어 강화
- [ ] 입력 검증 강화

#### Phase 2: 기능 개선 (1개월)
- [ ] 로그 시스템 구축
- [ ] 대시보드 추가
- [ ] 고급 검색 기능
- [ ] Excel 내보내기

#### Phase 3: 성능 최적화 (3개월)
- [ ] N+1 쿼리 해결
- [ ] 인덱스 최적화
- [ ] Redis 캐싱 도입
- [ ] RESTful API 구축

#### Phase 4: 고도화 (6개월+)
- [ ] 마이크로서비스 전환
- [ ] 이상 탐지 시스템
- [ ] 실시간 모니터링
- [ ] AI 기반 예측 분석

### 10.3 즉시 적용 가능한 개선 사항

```php
// 1. 환경 변수로 민감 정보 관리
// .env
DB_HOST=localhost
DB_USER=root
DB_PASSWORD=onlyKiamdb12!@
DB_NAME=kiam

// db_config.php
$mysql_host = getenv('DB_HOST');
$mysql_user = getenv('DB_USER');
$mysql_password = getenv('DB_PASSWORD');
$mysql_db = getenv('DB_NAME');

// 2. 에러 로깅
ini_set('log_errors', 1);
ini_set('error_log', '/home/kiam/logs/php_errors.log');

// 3. 함수화
function sanitize_input($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function validate_phone_check_data($data) {
    $errors = array();
    
    if(empty($data['mem_id'])) {
        $errors[] = "회원 ID는 필수입니다.";
    }
    
    if(!is_numeric($data['main_price']) || $data['main_price'] < 0) {
        $errors[] = "기본료는 0 이상의 숫자여야 합니다.";
    }
    
    if(!is_numeric($data['sub_price']) || $data['sub_price'] < 0) {
        $errors[] = "추가료는 0 이상의 숫자여야 합니다.";
    }
    
    return $errors;
}
```

---

## 📊 부록

### A. 테이블 관계도

```
┌─────────────────┐
│   Gn_Member     │
│─────────────────│
│ mem_code (PK)   │
│ mem_id (UQ)     │
│ mem_name        │
│ mem_phone       │
│ sendnum         │
└────────┬────────┘
         │
         │ 1:1
         │
┌────────▼────────┐
│ gn_check_phone  │
│─────────────────│
│ no (PK)         │
│ mem_id (FK)     │◄───────────┐
│ main_price      │            │
│ sub_price       │            │
│ api_key         │            │
│ status          │            │
│ check_type      │            │
└─────────────────┘            │
                               │
                               │ 1:N
                               │
┌──────────────────┐           │
│ Gn_MMS_Number    │           │
│──────────────────│           │
│ idx (PK)         │           │
│ mem_id (FK)      ├───────────┘
│ sendnum          │
│ max_cnt          │
│ daily_limit_cnt  │
└────────┬─────────┘
         │
         │ 1:N
         │
┌────────▼─────────┐
│   Gn_MMS         │
│──────────────────│
│ idx (PK)         │
│ uni_id (PK)      │
│ mem_id           │
│ send_num (FK)    │
│ recv_num         │
│ content          │
│ result           │
│ reg_date         │
└──────────────────┘
```

### B. API 엔드포인트 명세 (제안)

```yaml
# OpenAPI 3.0 Specification
openapi: 3.0.0
info:
  title: KIAM Phone Check API
  version: 1.0.0
  description: 폰문자 인증 관리 API

servers:
  - url: https://kiam.kr/api/v1
    description: Production server

paths:
  /phone-check:
    get:
      summary: 인증 목록 조회
      parameters:
        - name: page
          in: query
          schema:
            type: integer
            default: 1
        - name: per_page
          in: query
          schema:
            type: integer
            default: 20
        - name: search
          in: query
          schema:
            type: string
      responses:
        '200':
          description: 성공
          content:
            application/json:
              schema:
                type: object
                properties:
                  data:
                    type: array
                    items:
                      $ref: '#/components/schemas/PhoneCheck'
                  total:
                    type: integer
                  page:
                    type: integer
                  per_page:
                    type: integer
    
    post:
      summary: 인증 등록
      requestBody:
        required: true
        content:
          application/json:
            schema:
              $ref: '#/components/schemas/PhoneCheckInput'
      responses:
        '201':
          description: 등록 성공
          content:
            application/json:
              schema:
                $ref: '#/components/schemas/PhoneCheck'
        '400':
          description: 잘못된 요청
        '409':
          description: 중복된 회원 ID

  /phone-check/{id}:
    get:
      summary: 인증 상세 조회
      parameters:
        - name: id
          in: path
          required: true
          schema:
            type: integer
      responses:
        '200':
          description: 성공
          content:
            application/json:
              schema:
                $ref: '#/components/schemas/PhoneCheck'
        '404':
          description: 찾을 수 없음
    
    put:
      summary: 인증 수정
      parameters:
        - name: id
          in: path
          required: true
          schema:
            type: integer
      requestBody:
        required: true
        content:
          application/json:
            schema:
              $ref: '#/components/schemas/PhoneCheckInput'
      responses:
        '200':
          description: 수정 성공
        '404':
          description: 찾을 수 없음
    
    delete:
      summary: 인증 삭제
      parameters:
        - name: id
          in: path
          required: true
          schema:
            type: integer
      responses:
        '204':
          description: 삭제 성공
        '404':
          description: 찾을 수 없음

components:
  schemas:
    PhoneCheck:
      type: object
      properties:
        no:
          type: integer
        mem_id:
          type: string
        company:
          type: string
        manager:
          type: string
        domain:
          type: string
        main_price:
          type: integer
        sub_price:
          type: integer
        api_key:
          type: string
        status:
          type: string
          enum: [Y, N]
        check_type:
          type: string
          enum: [phone, web]
        reg_date:
          type: string
          format: date-time
    
    PhoneCheckInput:
      type: object
      required:
        - mem_id
        - main_price
        - sub_price
      properties:
        mem_id:
          type: string
        company:
          type: string
        manager:
          type: string
        domain:
          type: string
        main_price:
          type: integer
          minimum: 0
        sub_price:
          type: integer
          minimum: 0

  securitySchemes:
    ApiKeyAuth:
      type: apiKey
      in: header
      name: X-API-Key

security:
  - ApiKeyAuth: []
```

### C. 참고 자료

1. **PHP 보안 가이드**
   - OWASP PHP Security Cheat Sheet
   - https://cheatsheetseries.owasp.org/cheatsheets/PHP_Configuration_Cheat_Sheet.html

2. **MySQL 성능 최적화**
   - MySQL Performance Tuning Guide
   - https://dev.mysql.com/doc/refman/8.0/en/optimization.html

3. **AdminLTE 테마**
   - https://adminlte.io/

4. **Chart.js**
   - https://www.chartjs.org/

---

**보고서 작성**: AI Assistant  
**분석 기반**: 실제 서버 소스코드 (222.239.248.226:10022)  
**최종 수정일**: 2026-01-04
