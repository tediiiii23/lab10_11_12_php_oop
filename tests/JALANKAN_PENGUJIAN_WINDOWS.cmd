@echo off
setlocal EnableExtensions
cd /d "%~dp0.." || goto :failed
set "PHP=C:\xampp\php\php.exe"
if not exist "%PHP%" (
  echo [GAGAL] PHP XAMPP tidak ditemukan: %PHP%
  exit /b 1
)
echo === PEMERIKSAAN SINTAKS SELURUH PHP ===
for /r %%F in (*.php) do (
  "%PHP%" -l "%%F"
  if errorlevel 1 goto :failed
)
echo === TEST OOP ===
"%PHP%" -d zend.assertions=1 -d assert.exception=1 "%CD%\tests\test_oop.php"
if errorlevel 1 goto :failed
echo === TEST AUTH ===
"%PHP%" -d zend.assertions=1 -d assert.exception=1 "%CD%\tests\test_auth.php"
if errorlevel 1 goto :failed
echo === TEST KEAMANAN ===
"%PHP%" -d zend.assertions=1 -d assert.exception=1 "%CD%\tests\test_keamanan.php"
if errorlevel 1 goto :failed
echo.
echo [BERHASIL] SEMUA PENGUJIAN CLI SELESAI TANPA ERROR.
exit /b 0
:failed
echo [GAGAL] Pengujian terhenti. Periksa pesan di atas.
exit /b 1
