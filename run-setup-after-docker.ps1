# Jalankan script ini SETELAH "docker compose up -d --build" selesai dan container euginebill-app running.
# Usage: .\run-setup-after-docker.ps1

$ErrorActionPreference = "Stop"
Set-Location $PSScriptRoot

Write-Host "Cek container euginebill-app..." -ForegroundColor Cyan
$running = docker ps -q -f "name=euginebill-app" 2>$null
if (-not $running) {
    Write-Host "Container euginebill-app belum ada atau belum running." -ForegroundColor Red
    Write-Host "Jalankan dulu: docker compose up -d --build" -ForegroundColor Yellow
    Write-Host "Tunggu sampai build selesai (bisa 5-10 menit), lalu jalankan script ini lagi." -ForegroundColor Yellow
    exit 1
}

Write-Host "Menunggu MySQL siap (max 90 detik)..." -ForegroundColor Cyan
$max = 18  # 18 * 5 = 90 detik
$n = 0
do {
    # Peringatan mysql (-p) jangan sampai ke PowerShell; cek di dalam container
    docker compose exec -T db sh -c "mysql -uroot -psecret -e 'SELECT 1' 2>/dev/null"
    if ($LASTEXITCODE -eq 0) { break }
    Start-Sleep -Seconds 5
    $n++
} while ($n -lt $max)
if ($n -ge $max) {
    Write-Host "MySQL belum siap. Coba jalankan script ini lagi dalam 1-2 menit." -ForegroundColor Yellow
    exit 1
}
Write-Host "MySQL siap." -ForegroundColor Green

# Jika vendor belum ada (volume mount menimpa isi container), jalankan composer install dulu
if (-not (Test-Path "vendor\autoload.php")) {
    Write-Host "Menjalankan composer install (vendor di volume)..." -ForegroundColor Cyan
    docker compose exec -T app composer install --no-interaction --prefer-dist --optimize-autoloader
    if ($LASTEXITCODE -ne 0) { Write-Host "composer install gagal" -ForegroundColor Red; exit 1 }
}
Write-Host "Generate APP_KEY..." -ForegroundColor Cyan
docker compose exec -T app php artisan key:generate --force
if ($LASTEXITCODE -ne 0) { Write-Host "key:generate gagal" -ForegroundColor Red; exit 1 }

Write-Host "Migrasi database..." -ForegroundColor Cyan
docker compose exec -T app php artisan migrate --force
if ($LASTEXITCODE -ne 0) { Write-Host "migrate gagal" -ForegroundColor Red; exit 1 }

Write-Host "Seed data (admin, paket, dll)..." -ForegroundColor Cyan
docker compose exec -T app php artisan db:seed --force
if ($LASTEXITCODE -ne 0) { Write-Host "db:seed gagal" -ForegroundColor Red; exit 1 }

Write-Host "Build assets di HOST (container tidak punya Node)..." -ForegroundColor Cyan
if (-not (Test-Path "node_modules")) { npm install }
npm run build
if ($LASTEXITCODE -ne 0) {
    Write-Host "npm run build gagal - cek Node/npm terpasang." -ForegroundColor Yellow
} else {
    Write-Host "Assets selesai." -ForegroundColor Green
}

Write-Host ""
Write-Host "Setup selesai." -ForegroundColor Green
Write-Host "Buka browser: http://localhost:8080" -ForegroundColor Green
Write-Host "Login admin: admin@euginebill.com / admin123" -ForegroundColor Green
Write-Host "phpMyAdmin: http://localhost:8081" -ForegroundColor Gray
