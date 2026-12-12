$ErrorActionPreference = 'Stop'
$root = Split-Path -Parent $PSScriptRoot
$folder = Join-Path $root 'public\images\products'
$manifest = Get-Content (Join-Path $folder 'sources.json') -Encoding UTF8 -Raw | ConvertFrom-Json
[Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12
$agent = 'ECommerceStudentProject/1.0 (educational product photo download)'
function Test-Photo([string]$path) {
    if (!(Test-Path -LiteralPath $path)) { return $false }
    $bytes = [System.IO.File]::ReadAllBytes($path)
    if ($bytes.Length -lt 512) { return $false }
    return (($bytes[0] -eq 255 -and $bytes[1] -eq 216 -and $bytes[2] -eq 255) -or ($bytes[0] -eq 137 -and $bytes[1] -eq 80 -and $bytes[2] -eq 78 -and $bytes[3] -eq 71))
}
$failed = @()
$ok = 0
foreach ($entry in $manifest.PSObject.Properties) {
    $target = Join-Path $folder $entry.Name
    if (Test-Photo $target) { Write-Host "OK (already downloaded): $($entry.Name)" -ForegroundColor Green; $ok++; continue }
    $temp = "$target.part"
    $success = $false
    # Try the standard thumbnail first. If not available, use the source file.
    foreach ($url in @($entry.Value.url, $entry.Value.original)) {
        try {
            Invoke-WebRequest -Uri $url -UserAgent $agent -UseBasicParsing -TimeoutSec 45 -OutFile $temp
            if (!(Test-Photo $temp)) { throw 'Invalid image response' }
            Move-Item -LiteralPath $temp -Destination $target -Force
            $success = $true; $ok++
            Write-Host "OK: $($entry.Name)" -ForegroundColor Green
            break
        } catch {
            Remove-Item -LiteralPath $temp -ErrorAction SilentlyContinue
        }
    }
    if (!$success) {
        $failed += $entry.Name
        Write-Warning "Download failed: $($entry.Name). Source: $($entry.Value.source)"
    }
    Start-Sleep -Seconds 1
}
Write-Host "Photos available: $ok / $($manifest.PSObject.Properties.Count)"
if ($failed.Count -gt 0) {
    Write-Warning 'Open the indicated source pages and save the original photo under the corresponding filename in public/images/products. The website has a fallback.'
    exit 1
}
