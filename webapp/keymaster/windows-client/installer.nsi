; KeyMaster Installer Script
!include "MUI2.nsh"

; 기본 설정
Name "KeyMaster"
OutFile "KeyMaster_Setup.exe"
InstallDir "$PROGRAMFILES\KeyMaster"
InstallDirRegKey HKLM "Software\KeyMaster" "Install_Dir"
RequestExecutionLevel admin

; 인터페이스 설정
!define MUI_ABORTWARNING
!define MUI_ICON "keymaster.ico"
!define MUI_UNICON "keymaster.ico"

; 페이지 설정
!insertmacro MUI_PAGE_LICENSE "LICENSE.txt"
!insertmacro MUI_PAGE_COMPONENTS
!insertmacro MUI_PAGE_DIRECTORY
!insertmacro MUI_PAGE_INSTFILES
!insertmacro MUI_PAGE_FINISH

!insertmacro MUI_UNPAGE_CONFIRM
!insertmacro MUI_UNPAGE_INSTFILES

; 언어
!insertmacro MUI_LANGUAGE "Korean"
!insertmacro MUI_LANGUAGE "English"

; 인스톨러 섹션
Section "KeyMaster (필수)" SecMain
    SectionIn RO
    
    ; 설치 디렉토리 설정
    SetOutPath "$INSTDIR"
    
    ; 파일 복사
    File "dist\KeyMaster.exe"
    File "requirements.txt"
    File "README.md"
    
    ; 레지스트리에 설치 정보 저장
    WriteRegStr HKLM "Software\KeyMaster" "Install_Dir" "$INSTDIR"
    
    ; 제거 프로그램 등록
    WriteRegStr HKLM "Software\Microsoft\Windows\CurrentVersion\Uninstall\KeyMaster" "DisplayName" "KeyMaster"
    WriteRegStr HKLM "Software\Microsoft\Windows\CurrentVersion\Uninstall\KeyMaster" "UninstallString" "\"$INSTDIR\uninstall.exe\""
    WriteRegStr HKLM "Software\Microsoft\Windows\CurrentVersion\Uninstall\KeyMaster" "DisplayIcon" "$INSTDIR\KeyMaster.exe"
    WriteRegStr HKLM "Software\Microsoft\Windows\CurrentVersion\Uninstall\KeyMaster" "Publisher" "KeyMaster Team"
    WriteRegStr HKLM "Software\Microsoft\Windows\CurrentVersion\Uninstall\KeyMaster" "DisplayVersion" "1.0.0"
    WriteRegDWORD HKLM "Software\Microsoft\Windows\CurrentVersion\Uninstall\KeyMaster" "NoModify" 1
    WriteRegDWORD HKLM "Software\Microsoft\Windows\CurrentVersion\Uninstall\KeyMaster" "NoRepair" 1
    
    ; 언인스톨러 생성
    WriteUninstaller "$INSTDIR\uninstall.exe"
SectionEnd

; 시작 메뉴 바로가기 섹션
Section "시작 메뉴 바로가기" SecStartMenu
    CreateDirectory "$SMPROGRAMS\KeyMaster"
    CreateShortcut "$SMPROGRAMS\KeyMaster\KeyMaster.lnk" "$INSTDIR\KeyMaster.exe"
    CreateShortcut "$SMPROGRAMS\KeyMaster\제거.lnk" "$INSTDIR\uninstall.exe"
SectionEnd

; 데스크톱 바로가기 섹션
Section "데스크톱 바로가기" SecDesktop
    CreateShortcut "$DESKTOP\KeyMaster.lnk" "$INSTDIR\KeyMaster.exe"
SectionEnd

; 시작 프로그램 등록 섹션
Section "시작 프로그램 등록" SecStartup
    CreateShortcut "$SMSTARTUP\KeyMaster.lnk" "$INSTDIR\KeyMaster.exe"
SectionEnd

; 섹션 설명
!insertmacro MUI_FUNCTION_DESCRIPTION_BEGIN
    !insertmacro MUI_DESCRIPTION_TEXT ${SecMain} "KeyMaster 프로그램 파일 (필수)"
    !insertmacro MUI_DESCRIPTION_TEXT ${SecStartMenu} "시작 메뉴에 바로가기를 추가합니다."
    !insertmacro MUI_DESCRIPTION_TEXT ${SecDesktop} "바탕화면에 바로가기를 추가합니다."
    !insertmacro MUI_DESCRIPTION_TEXT ${SecStartup} "Windows 시작 시 자동으로 실행됩니다."
!insertmacro MUI_FUNCTION_DESCRIPTION_END

; 언인스톨러 섹션
Section "Uninstall"
    ; 파일 삭제
    Delete "$INSTDIR\KeyMaster.exe"
    Delete "$INSTDIR\requirements.txt"
    Delete "$INSTDIR\README.md"
    Delete "$INSTDIR\uninstall.exe"
    
    ; 디렉토리 삭제
    RMDir "$INSTDIR"
    
    ; 바로가기 삭제
    Delete "$SMPROGRAMS\KeyMaster\*.*"
    RMDir "$SMPROGRAMS\KeyMaster"
    Delete "$DESKTOP\KeyMaster.lnk"
    Delete "$SMSTARTUP\KeyMaster.lnk"
    
    ; 레지스트리 삭제
    DeleteRegKey HKLM "Software\Microsoft\Windows\CurrentVersion\Uninstall\KeyMaster"
    DeleteRegKey HKLM "Software\KeyMaster"
SectionEnd
