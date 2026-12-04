@echo off
setlocal
set "SMARTQI_ROOT=%~dp0"
set "NO_BROWSER=0"
if /I "%~1"=="--no-browser" set "NO_BROWSER=1"

powershell -NoProfile -ExecutionPolicy Bypass -Command ^
  "$ErrorActionPreference = 'Stop';" ^
  "function Test-Port([int]$p) { try { $c = New-Object System.Net.Sockets.TcpClient; $ar = $c.BeginConnect('127.0.0.1', $p, $null, $null); $ok = $ar.AsyncWaitHandle.WaitOne(150); if ($ok) { $c.EndConnect($ar); $c.Close(); return $true }; $c.Close(); return $false } catch { return $false } };" ^
  "$root = $env:SMARTQI_ROOT.TrimEnd('\');" ^
  "$phpExe = if (Get-Command php -ErrorAction SilentlyContinue) { (Get-Command php).Source } elseif (Test-Path 'C:\xampp\php\php.exe') { 'C:\xampp\php\php.exe' } else { throw 'PHP executable not found in PATH or C:\xampp\php\php.exe' };" ^
  "$mysqlExe = if (Get-Command mysqld -ErrorAction SilentlyContinue) { (Get-Command mysqld).Source } elseif (Test-Path 'C:\xampp\mysql\bin\mysqld.exe') { 'C:\xampp\mysql\bin\mysqld.exe' } else { $null };" ^
  "if (-not (Test-Port 3306) -and $mysqlExe) {" ^
  "  Write-Host '[SMART QI] Starting MySQL...';" ^
  "  $myIni = Join-Path (Split-Path $mysqlExe) 'my.ini';" ^
  "  $mArgs = if (Test-Path $myIni) { '--defaults-file=' + [char]34 + $myIni + [char]34 + ' --standalone' } else { '--standalone' };" ^
  "  Start-Process -FilePath $mysqlExe -ArgumentList $mArgs -WindowStyle Hidden;" ^
  "  for ($i = 0; $i -lt 30; $i++) { if (Test-Port 3306) { break }; Start-Sleep -Milliseconds 250 }" ^
  "};" ^
  "if (-not (Test-Port 8000)) {" ^
  "  Write-Host '[SMART QI] Starting PHP server at http://127.0.0.1:8000 ...';" ^
  "  $pub = Join-Path $root 'public';" ^
  "  $pArgs = '-S 127.0.0.1:8000 -t ' + [char]34 + $pub + [char]34;" ^
  "  Start-Process -FilePath $phpExe -ArgumentList $pArgs -WorkingDirectory $root -WindowStyle Hidden;" ^
  "  for ($i = 0; $i -lt 25; $i++) { if (Test-Port 8000) { break }; Start-Sleep -Milliseconds 200 }" ^
  "};" ^
  "if (-not (Test-Port 8000)) { Write-Error 'Failed to start PHP server on port 8000.'; exit 1 };" ^
  "Write-Host '[SMART QI] Running at http://127.0.0.1:8000';"

if errorlevel 1 exit /b 1
if "%NO_BROWSER%"=="0" start "" "http://127.0.0.1:8000"
exit /b 0
