php artisan optimize:clear
Remove-Item storage\logs\*.log -Force -ErrorAction SilentlyContinue
Remove-Item .git -Recurse -Force -ErrorAction SilentlyContinue
git init
git add .
git commit -m "🚀 EugineBill v1.0.0: The Enterprise ISP Revolution (Clean State)"
git branch -M main
git remote add origin https://github.com/Ak3ww/EugineBillNew.git
git push -u origin main -f
