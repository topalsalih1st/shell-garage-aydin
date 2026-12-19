@echo off
cd /d "%~dp0"

if not exist .gitignore (
    echo UYARI: .gitignore bulunamadi! vendor ve .env dosyalarinin yuklenmemesi icin once kontrol edin.
    pause
    exit /b
)

git init
git add .
git commit -m "Sprint 1 and Sprint 2: catalog, profile, address, cart and order checkout"
git branch -M main
git remote remove origin 2>nul
git remote add origin https://github.com/topalsalih1st/shell-garage-aydin.git
git push -u origin main

pause