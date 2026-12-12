$ErrorActionPreference = 'Stop'
$folder = Join-Path (Split-Path -Parent $PSScriptRoot) 'public\images\products'
$sources = Get-Content (Join-Path $folder 'sources.json') -Raw -Encoding UTF8 | ConvertFrom-Json
Add-Type -AssemblyName System.Drawing
function Test-Photo([string]$path) {
    if (!(Test-Path -LiteralPath $path -PathType Leaf)) { return $false }
    try {
        $img = [System.Drawing.Image]::FromFile($path)
        try { return ($img.Width -gt 0 -and $img.Height -gt 0) } finally { $img.Dispose() }
    } catch { return $false }
}
$items = @($sources.PSObject.Properties)
$ok = 0
foreach ($item in $items) {
    $target = Join-Path $folder $item.Name
    if (Test-Photo $target) {
        Write-Host "OK (already available): $($item.Name)" -ForegroundColor Green
        $ok++
        continue
    }
    $temp = "$target.part"
    try {
        & curl.exe --fail --location --silent --show-error --connect-timeout 12 --max-time 60 --user-agent 'ECommerceStudentProject/2.1 (local educational catalogue)' --output $temp $item.Value.original
        if ($LASTEXITCODE -ne 0) { throw "curl exit code $LASTEXITCODE" }
        if (!(Test-Photo $temp)) { throw 'Downloaded file is not a valid photo.' }
        Move-Item -LiteralPath $temp -Destination $target -Force
        Write-Host "OK: $($item.Name)" -ForegroundColor Green
        $ok++
    } catch {
        Write-Host "FAILED: $($item.Name) - $($_.Exception.Message)" -ForegroundColor Red
    } finally {
        if (Test-Path -LiteralPath $temp) { Remove-Item -LiteralPath $temp -Force }
    }
    Start-Sleep -Seconds 2
}
Write-Host "Photos available: $ok / $($items.Count)"
