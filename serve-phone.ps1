$ErrorActionPreference = 'Stop'

$projectRoot = Split-Path -Parent $MyInvocation.MyCommand.Path
$php = 'C:\xampp\php\php.exe'

if (-not (Test-Path $php)) {
    $phpCommand = Get-Command php -ErrorAction Stop
    $php = $phpCommand.Source
}

$ipconfigText = ipconfig | Out-String
$wifiBlock = [regex]::Match(
    $ipconfigText,
    '(?s)Wireless LAN adapter Wi-Fi:(.*?)(?:\r?\n(?:Ethernet|Wireless LAN) adapter [^:\r\n]+:|\z)'
).Groups[1].Value
$ipMatch = [regex]::Match($wifiBlock, 'IPv4 Address[^\r\n]*:\s*(\d{1,3}(?:\.\d{1,3}){3})')
$ipAddress = $ipMatch.Groups[1].Value

if (-not $ipAddress -or $ipAddress -like '169.254.*') {
    throw 'Could not find a usable Wi-Fi IPv4 address. Connect this computer to Wi-Fi and try again.'
}

$port = 8001
while (netstat -ano | Select-String -Pattern ":$port\s+.*LISTENING") {
    $port++
}

$env:APP_URL = "http://${ipAddress}:$port"
Write-Host "Phone URL: $($env:APP_URL)/"
Write-Host 'Keep this window open while using Kalakalan on your phone. Press Ctrl+C to stop.'

Push-Location $projectRoot
try {
    & $php artisan serve --host=0.0.0.0 --port=$port
}
finally {
    Pop-Location
}
