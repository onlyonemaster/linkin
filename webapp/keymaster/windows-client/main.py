import sys
import pyperclip
from PyQt6.QtWidgets import (QApplication, QMainWindow, QWidget, QVBoxLayout,
                             QHBoxLayout, QLabel, QLineEdit, QPushButton, QMessageBox,
                             QSystemTrayIcon, QMenu)
from PyQt6.QtCore import Qt, QThread, pyqtSignal
from PyQt6.QtGui import QIcon, QAction
from pynput import keyboard
from api_client import APIClient
from converter import KoreanEngConverter

class KeyboardListener(QThread):
    convert_triggered = pyqtSignal()
    
    def __init__(self):
        super().__init__()
        self.converter = KoreanEngConverter()
        self.running = True
        
    def run(self):
        def on_activate():
            self.convert_triggered.emit()
        
        hotkey = keyboard.HotKey(
            keyboard.HotKey.parse("<ctrl>+<space>"),
            on_activate
        )
        
        def for_canonical(f):
            return lambda k: f(listener.canonical(k))
        
        with keyboard.Listener(
            on_press=for_canonical(hotkey.press),
            on_release=for_canonical(hotkey.release)
        ) as listener:
            while self.running:
                listener.join(0.1)
    
    def stop(self):
        self.running = False

class LoginWindow(QMainWindow):
    def __init__(self, api_client):
        super().__init__()
        self.api_client = api_client
        self.init_ui()
        
    def init_ui(self):
        self.setWindowTitle("KeyMaster 로그인")
        self.setGeometry(100, 100, 400, 300)
        
        central_widget = QWidget()
        self.setCentralWidget(central_widget)
        
        layout = QVBoxLayout()
        layout.setSpacing(15)
        layout.setContentsMargins(30, 30, 30, 30)
        
        title = QLabel("KeyMaster")
        title.setAlignment(Qt.AlignmentFlag.AlignCenter)
        title.setStyleSheet("font-size: 24px; font-weight: bold; margin-bottom: 20px;")
        layout.addWidget(title)
        
        email_label = QLabel("이메일:")
        self.email_input = QLineEdit()
        self.email_input.setPlaceholderText("example@email.com")
        layout.addWidget(email_label)
        layout.addWidget(self.email_input)
        
        password_label = QLabel("비밀번호:")
        self.password_input = QLineEdit()
        self.password_input.setEchoMode(QLineEdit.EchoMode.Password)
        self.password_input.setPlaceholderText("비밀번호를 입력하세요")
        self.password_input.returnPressed.connect(self.login)
        layout.addWidget(password_label)
        layout.addWidget(self.password_input)
        
        self.login_btn = QPushButton("로그인")
        self.login_btn.setStyleSheet("padding: 10px; font-size: 14px;")
        self.login_btn.clicked.connect(self.login)
        layout.addWidget(self.login_btn)
        
        register_btn = QPushButton("회원가입")
        register_btn.setStyleSheet("padding: 10px; font-size: 12px;")
        register_btn.clicked.connect(self.show_register)
        layout.addWidget(register_btn)
        
        layout.addStretch()
        central_widget.setLayout(layout)
    
    def login(self):
        email = self.email_input.text().strip()
        password = self.password_input.text().strip()
        
        if not email or not password:
            QMessageBox.warning(self, "입력 오류", "이메일과 비밀번호를 입력하세요.")
            return
        
        self.login_btn.setText("로그인 중...")
        self.login_btn.setEnabled(False)
        
        result = self.api_client.login(email, password)
        
        if result["success"]:
            QMessageBox.information(self, "성공", "로그인되었습니다!")
            self.hide()
            self.parent().show_main_app()
        else:
            QMessageBox.critical(self, "실패", f"로그인 실패: {result["error"]}")
            self.login_btn.setText("로그인")
            self.login_btn.setEnabled(True)
    
    def show_register(self):
        QMessageBox.information(self, "회원가입", 
                              "웹사이트(https://keyon.kiam.kr)에서 회원가입을 진행하세요.")

class MainApp(QApplication):
    def __init__(self, argv):
        super().__init__(argv)
        self.api_client = APIClient()
        self.converter = KoreanEngConverter()
        
        self.login_window = LoginWindow(self.api_client)
        self.tray_icon = None
        self.setup_tray()
        
        self.keyboard_listener = KeyboardListener()
        self.keyboard_listener.convert_triggered.connect(self.perform_convert)
        
        if self.api_client.token:
            result = self.api_client.get_user_info()
            if result["success"]:
                self.show_main_app()
            else:
                self.login_window.show()
        else:
            self.login_window.show()
    
    def setup_tray(self):
        self.tray_icon = QSystemTrayIcon(self)
        self.tray_icon.setIcon(self.style().standardIcon(self.style().StandardPixmap.SP_ComputerIcon))
        
        tray_menu = QMenu()
        
        show_action = QAction("열기", self)
        show_action.triggered.connect(self.show_login)
        tray_menu.addAction(show_action)
        
        stats_action = QAction("통계 보기", self)
        stats_action.triggered.connect(self.show_stats)
        tray_menu.addAction(stats_action)
        
        tray_menu.addSeparator()
        
        quit_action = QAction("종료", self)
        quit_action.triggered.connect(self.quit_app)
        tray_menu.addAction(quit_action)
        
        self.tray_icon.setContextMenu(tray_menu)
        self.tray_icon.setToolTip("KeyMaster - 한영 변환")
        self.tray_icon.show()
    
    def show_main_app(self):
        self.keyboard_listener.start()
        self.tray_icon.showMessage(
            "KeyMaster 시작",
            "Ctrl+Space를 눌러 한영 변환을 사용하세요.",
            QSystemTrayIcon.MessageIcon.Information,
            3000
        )
    
    def show_login(self):
        self.login_window.show()
        self.login_window.activateWindow()
    
    def show_stats(self):
        result = self.api_client.get_stats()
        if result["success"]:
            stats = result["stats"]
            total = stats["total"]
            msg = f"""총 변환 횟수: {total["converts"]}
AI 감지 횟수: {total["ai_detects"]}
음성 변환 횟수: {total["voice_transcriptions"]}"""
            QMessageBox.information(None, "사용 통계", msg)
        else:
            QMessageBox.warning(None, "오류", "통계를 불러올 수 없습니다.")
    
    def perform_convert(self):
        try:
            text = pyperclip.paste()
            
            if not text:
                return
            
            converted = self.converter.auto_convert(text)
            pyperclip.copy(converted)
            self.api_client.log_usage("convert")
            
            self.tray_icon.showMessage(
                "변환 완료",
                f"{text[:20]}... → {converted[:20]}...",
                QSystemTrayIcon.MessageIcon.Information,
                2000
            )
        except Exception as e:
            print(f"변환 오류: {e}")
    
    def quit_app(self):
        self.keyboard_listener.stop()
        self.tray_icon.hide()
        self.quit()

def main():
    app = MainApp(sys.argv)
    sys.exit(app.exec())

if __name__ == "__main__":
    main()
