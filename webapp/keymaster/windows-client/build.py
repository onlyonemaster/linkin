#!/usr/bin/env python3
"""
KeyMaster Windows Client Build Script
Complete PyInstaller build and NSIS installer generation
"""

import sys
import os
import shutil
import subprocess
from pathlib import Path

# =============================================================================
# 1. Environment Validation
# =============================================================================

def check_python_version():
    """Check Python version 3.9+"""
    if sys.version_info < (3, 9):
        print(f"❌ Python 3.9 or higher is required (current: {sys.version})")
        sys.exit(1)
    print(f"✅ Python version: {sys.version}")

def check_pyinstaller():
    """Check PyInstaller installation"""
    try:
        import PyInstaller
        print(f"✅ PyInstaller installed: {PyInstaller.__version__}")
        return True
    except ImportError:
        print("❌ PyInstaller is not installed")
        print("   Install command: pip install PyInstaller")
        return False

def check_dependencies():
    """Check required dependencies"""
    required = ['PyQt6', 'pynput', 'pyperclip', 'requests', 'python-jose']
    missing = []

    for dep in required:
        try:
            __import__(dep.replace('-', '_'))
            print(f"✅ {dep} installed")
        except ImportError:
            missing.append(dep)
            print(f"❌ {dep} not installed")

    if missing:
        print(f"\nWarning: {', '.join(missing)} installation needed")
        print(f"Install command: pip install {' '.join(missing)}")
        return False
    return True

# =============================================================================
# 2. Resource File Validation
# =============================================================================

def check_resources():
    """Check resource files (icon, license)"""
    resources = {
        'keymaster.ico': 'Windows icon file',
        'LICENSE.txt': 'MIT License'
    }

    missing = []
    for filename, description in resources.items():
        if os.path.exists(filename):
            print(f"✅ {filename} ({description}) exists")
        else:
            print(f"⚠️ {filename} ({description}) missing")
            missing.append(filename)

    return missing

def create_license():
    """Create MIT license template"""
    license_text = """MIT License

Copyright (c) 2025 KeyMaster Project

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
"""

    if not os.path.exists('LICENSE.txt'):
        with open('LICENSE.txt', 'w', encoding='utf-8') as f:
            f.write(license_text)
        print("✅ LICENSE.txt created")
    else:
        print("✅ LICENSE.txt exists")

# =============================================================================
# 3. PyInstaller Build
# =============================================================================

def build_executable():
    """Build executable with PyInstaller"""
    print("\n" + "="*70)
    print("PyInstaller build starting...")
    print("="*70)

    import PyInstaller.__main__

    build_args = [
        'main.py',
        '--name=KeyMaster',
        '--onefile',
        '--windowed',
        '--distpath=./dist',
        '--buildpath=./build',
        '--specpath=./build',
        '--clean',
        '--noconfirm',
    ]

    # Add icon if available
    if os.path.exists('keymaster.ico'):
        build_args.append('--icon=keymaster.ico')

    # Add data files
    data_files = [
        ('config.py', '.'),
        ('api_client.py', '.'),
        ('converter.py', '.'),
    ]

    for src, dst in data_files:
        if os.path.exists(src):
            build_args.append(f'--add-data={src}{os.pathsep}{dst}')

    # Add hidden imports
    hidden_imports = [
        'PyQt6',
        'PyQt6.QtCore',
        'PyQt6.QtGui',
        'PyQt6.QtWidgets',
        'pynput',
        'pynput.keyboard',
        'pynput.mouse',
        'pyperclip',
        'requests',
        'python_jose',
    ]

    for imp in hidden_imports:
        build_args.append(f'--hidden-import={imp}')

    try:
        PyInstaller.__main__.run(build_args)
        print("\n✅ PyInstaller build successful")
        return True
    except Exception as e:
        print(f"\n❌ PyInstaller build failed: {e}")
        return False

# =============================================================================
# 4. Build Cleanup
# =============================================================================

def cleanup_build_artifacts():
    """Clean up build artifacts"""
    dirs_to_clean = ['build', '__pycache__']

    print("\nCleaning up build artifacts...")
    for dir_name in dirs_to_clean:
        if os.path.exists(dir_name):
            try:
                shutil.rmtree(dir_name)
                print(f"  Deleted: {dir_name}/")
            except Exception as e:
                print(f"  Warning: Failed to delete {dir_name}/ - {e}")

# =============================================================================
# 5. NSIS Installer Generation (Optional)
# =============================================================================

def check_nsis():
    """Check if NSIS is installed"""
    try:
        result = subprocess.run(['makensis', '-VERSION'], capture_output=True)
        return result.returncode == 0
    except FileNotFoundError:
        return False

def build_nsis_installer():
    """Generate NSIS installer"""
    if not check_nsis():
        print("\n💡 NSIS is not installed - skipping installer generation")
        print("   To create Windows installer, install NSIS:")
        print("   https://nsis.sourceforge.io/")
        return True

    print("\n" + "="*70)
    print("Generating NSIS installer...")
    print("="*70)

    nsis_script = r"""
; KeyMaster NSIS Installer Script
Name "KeyMaster"
OutFile "KeyMaster_Setup.exe"
InstallDir "$PROGRAMFILES\KeyMaster"
RequestExecutionLevel admin

Section "Install"
  SetOutPath "$INSTDIR"
  File "dist\KeyMaster.exe"
  File "LICENSE.txt"

  CreateDirectory "$SMPROGRAMS\KeyMaster"
  CreateShortcut "$SMPROGRAMS\KeyMaster\KeyMaster.lnk" "$INSTDIR\KeyMaster.exe"
  CreateShortcut "$DESKTOP\KeyMaster.lnk" "$INSTDIR\KeyMaster.exe"
SectionEnd

Section "Uninstall"
  RMDir /r "$INSTDIR"
  RMDir /r "$SMPROGRAMS\KeyMaster"
  Delete "$DESKTOP\KeyMaster.lnk"
SectionEnd
"""

    nsis_file = 'keymaster_installer.nsi'
    try:
        with open(nsis_file, 'w', encoding='utf-8') as f:
            f.write(nsis_script)

        result = subprocess.run(['makensis', nsis_file], capture_output=True)
        if result.returncode == 0:
            print("✅ NSIS installer generated: KeyMaster_Setup.exe")
            os.remove(nsis_file)
            return True
        else:
            print(f"❌ NSIS generation failed: {result.stderr.decode()}")
            return False
    except Exception as e:
        print(f"❌ NSIS error: {e}")
        return False

# =============================================================================
# 6. Main Build Function
# =============================================================================

def main():
    """Main build process"""
    print("="*70)
    print("KeyMaster Windows Client Build")
    print("="*70)

    # Environment validation
    print("\n[Step 1] Validating environment...")
    check_python_version()

    if not check_pyinstaller():
        print("\n❌ Required tools missing. Install and try again.")
        sys.exit(1)

    if not check_dependencies():
        print("\n⚠️ Warning: Some dependencies are missing.")

    # Resource file validation
    print("\n[Step 2] Checking resource files...")
    missing = check_resources()

    if 'LICENSE.txt' in missing:
        print("\nGenerating MIT license...")
        create_license()

    if 'keymaster.ico' in missing:
        print("\n💡 Icon file is missing.")
        print("   Generate icon from: https://convertio.co/png-ico/")
        print("⚠️ Building without default icon.")

    # PyInstaller build
    print("\n[Step 3] PyInstaller build...")
    if not build_executable():
        print("\n❌ Build failed")
        sys.exit(1)

    # Check build result
    exe_path = './dist/KeyMaster.exe'
    if os.path.exists(exe_path):
        exe_size = os.path.getsize(exe_path) / (1024 * 1024)  # MB
        print(f"\n✅ Executable created: {exe_path}")
        print(f"   File size: {exe_size:.2f} MB")
    else:
        print(f"\n❌ Executable not created: {exe_path}")
        sys.exit(1)

    # Cleanup
    print("\n[Step 4] Cleaning up build artifacts...")
    cleanup_build_artifacts()

    # NSIS installer
    print("\n[Step 5] Generating installer...")
    build_nsis_installer()

    print("\n" + "="*70)
    print("✅ Build Complete!")
    print("="*70)
    print("\nGenerated files:")
    print(f"  • dist/KeyMaster.exe - Executable")
    if os.path.exists('KeyMaster_Setup.exe'):
        print(f"  • KeyMaster_Setup.exe - Installer")
    print(f"\nNext steps:")
    print(f"  1. Run dist/KeyMaster.exe or")
    print(f"  2. Use KeyMaster_Setup.exe to install")

if __name__ == "__main__":
    main()
