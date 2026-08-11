# Sync built theme into WordPress.org review SVN (version folders, not trunk).
# Checkout: svn co https://themes.svn.wordpress.org/headlessnext C:\xampp\htdocs\headlessnext-svn\headlessnext

$ErrorActionPreference = 'Stop'
$root = Split-Path -Parent $PSScriptRoot
$source = Join-Path $root 'headlessnext-theme'
$version = (Select-String -Path (Join-Path $source 'style.css') -Pattern '^Version:\s*([0-9.]+)' | ForEach-Object { $_.Matches[0].Groups[1].Value })
$svnBase = 'C:\xampp\htdocs\headlessnext-svn\headlessnext'
$svnDir = Join-Path $svnBase $version

if (-not $version) { throw 'Could not read Version from style.css' }
if (-not (Test-Path $svnBase)) {
    throw "SVN checkout not found. Run: svn co https://themes.svn.wordpress.org/headlessnext $svnBase"
}

if (-not (Test-Path $svnDir)) { New-Item -ItemType Directory -Path $svnDir -Force | Out-Null }

$exclude = @('.git', '.gitignore', 'node_modules', '.DS_Store', 'Thumbs.db', '*.zip')
Get-ChildItem -Path $source -Force | Where-Object {
    $name = $_.Name
    foreach ($pattern in $exclude) { if ($name -like $pattern) { return $false } }
    return $true
} | ForEach-Object {
    $dest = Join-Path $svnDir $_.Name
    if ($_.PSIsContainer) {
        if (Test-Path $dest) { Remove-Item $dest -Recurse -Force }
        Copy-Item -Path $_.FullName -Destination $dest -Recurse -Force
    } else {
        Copy-Item -Path $_.FullName -Destination $dest -Force
    }
}

Write-Host "Synced to SVN folder: $svnDir"
$svn = 'C:\Program Files\SlikSvn\bin\svn.exe'
Write-Host "Next:"
Write-Host "  cd $svnBase"
Write-Host "  & '$svn' add --force $version"
Write-Host "  & '$svn' commit -m \"Release $version: keyboard submenu navigation and long title overflow\""

