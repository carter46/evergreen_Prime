# Start local MariaDB (port 3308) + PHP built-in server for Evergreen Prime
# Port 3308 leaves 3307 free for other local apps (e.g. ClikEssence).
$ErrorActionPreference = 'Stop'
$root = Split-Path -Parent $PSScriptRoot
$base = Join-Path $env:LOCALAPPDATA 'evergreen_prime_mariadb'
$mariadbd = 'C:\Program Files\MariaDB 13.0\bin\mariadbd.exe'
$mysql = 'C:\Program Files\MariaDB 13.0\bin\mysql.exe'
$dbPort = 3308

if (-not (Test-Path $mariadbd)) {
    Write-Error "MariaDB not found at $mariadbd"
}

$running = Get-Process mariadbd -ErrorAction SilentlyContinue
if (-not $running) {
    if (-not (Test-Path (Join-Path $base 'my.ini'))) {
        Write-Error "Local MariaDB config missing at $base\my.ini. Re-run local DB setup."
    }
    Write-Host "Starting MariaDB on 127.0.0.1:$dbPort..."
    Start-Process -FilePath $mariadbd -ArgumentList "--defaults-file=`"$base\my.ini`"" -WindowStyle Hidden
    Start-Sleep -Seconds 4
}

& $mysql -h 127.0.0.1 -P $dbPort -u root --protocol=tcp -e "SELECT 1" 2>$null | Out-Null
if ($LASTEXITCODE -ne 0) {
    Write-Error "Cannot connect to MariaDB on $dbPort"
}

Write-Host "Starting PHP server at http://localhost:8080"
Write-Host "Login: admin@evergreen.local / AdminDemo123!"
Set-Location $root
php -S localhost:8080 router.php
