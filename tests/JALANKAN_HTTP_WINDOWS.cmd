@echo off
cd /d "%~dp0.."
set "PHP_BIN=C:\xampp\php\php.exe"
python tests\http_smoke.py
