# Build WordPress.org-ready HeadlessNext theme ZIP.
# Internal folder must be "headlessnext" (theme slug), not headlessnext-theme.

$ErrorActionPreference = 'Stop'
$root = Split-Path -Parent $PSScriptRoot
$source = Join-Path $root 'headlessnext-theme'
$staging = Join-Path $env:TEMP 'headlessnext-wporg-build'
$slugDir = Join-Path $staging 'headlessnext'
$dist = Join-Path $root 'dist'
$version = (Select-String -Path (Join-Path $source 'style.css') -Pattern '^Version:\s*([0-9.]+)' | ForEach-Object { $_.Matches[0].Groups[1].Value })

if (-not $version) {
    throw 'Could not read Version from style.css'
}

if (-not (Test-Path $source)) {
    throw "Theme source not found: $source"
}

if (Test-Path $staging) {
    Remove-Item $staging -Recurse -Force
}

New-Item -ItemType Directory -Path $slugDir -Force | Out-Null

$exclude = @(
    '.git',
    '.gitignore',
    'node_modules',
    '.DS_Store',
    'Thumbs.db',
    '*.zip'
)

Get-ChildItem -Path $source -Force | Where-Object {
    $name = $_.Name
    foreach ($pattern in $exclude) {
        if ($name -like $pattern) { return $false }
    }
    return $true
} | ForEach-Object {
    Copy-Item -Path $_.FullName -Destination $slugDir -Recurse -Force
}

if (-not (Test-Path $dist)) {
    New-Item -ItemType Directory -Path $dist -Force | Out-Null
}

$zipPath = Join-Path $dist "headlessnext-$version.zip"
if (Test-Path $zipPath) {
    Remove-Item $zipPath -Force
}

Compress-Archive -Path $slugDir -DestinationPath $zipPath -Force

Remove-Item $staging -Recurse -Force

Write-Host "Built: $zipPath"
Write-Host "Version: $version"
Write-Host "Verify top-level folder inside ZIP is: headlessnext"
