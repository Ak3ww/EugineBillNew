$files = Get-ChildItem -Path "f:\BillingISP\gembok-lara" -Recurse -File -Exclude vendor,node_modules,storage,.git,*.png,*.webp,*.jpg,*.sqlite,*.pdf,*.sql,*.lock
foreach ($file in $files) {
    if ($file.Extension -notin ".json", ".php", ".js", ".css", ".env", ".example", ".md", ".conf", ".yaml", ".yml") {
        continue
    }
    
    $content = Get-Content $file.FullName -Raw
    if ($content -match "(?i)gembok") {
        $content = $content -creplace "Gembok-Lara", "EugineBill"
        $content = $content -creplace "gembok-lara", "euginebill"
        $content = $content -creplace "Gembok_Lara", "EugineBill"
        $content = $content -creplace "gembok_lara", "euginebill"
        $content = $content -creplace "Gembok", "EugineBill"
        $content = $content -creplace "gembok", "euginebill"
        $content = $content -creplace "GEMBOK", "EUGINEBILL"
        Set-Content -Path $file.FullName -Value $content -NoNewline
    }
}
Rename-Item -Path "f:\BillingISP\gembok-lara\docker\nginx\gembok-lara.conf" -NewName "euginebill.conf" -ErrorAction SilentlyContinue
Write-Output "Rebrand Completed!"
