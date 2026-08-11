# Sync HeadlessNext Connector plugin files into WordPress.org SVN repo (trunk, tags/<version>, assets).
# Repository checked out at: C:\xampp\htdocs\headlessnext-connector-svn

$ErrorActionPreference = 'Stop'
$root = Split-Path -Parent $PSScriptRoot
$source = Join-Path $root 'headlessnext-connector'
$assetsSource = Join-Path $root 'wp-org-assets\headlessnext-connector'
$svnBase = 'C:\xampp\htdocs\headlessnext-connector-svn'

if (-not (Test-Path $source)) { throw "Source folder not found: $source" }

# Extract version from readme.txt or plugin header
$readmePath = Join-Path $source 'readme.txt'
$version = (Select-String -Path $readmePath -Pattern '^Stable tag:\s*([0-9.]+)' | ForEach-Object { $_.Matches[0].Groups[1].Value })
if (-not $version) { $version = '1.0.0' }

Write-Host "Syncing HeadlessNext Connector version $version to SVN..."

if (-not (Test-Path $svnBase)) {
    Write-Host "Checking out SVN repository..."
    & "C:\Program Files\SlikSvn\bin\svn.exe" checkout "https://plugins.svn.wordpress.org/headlessnext-connector" $svnBase
}

$trunkDir = Join-Path $svnBase 'trunk'
$tagDir = Join-Path $svnBase "tags\$version"
$assetsDir = Join-Path $svnBase 'assets'

# Ensure directories exist
if (-not (Test-Path $trunkDir)) { New-Item -ItemType Directory -Path $trunkDir -Force | Out-Null }
if (-not (Test-Path $tagDir)) { New-Item -ItemType Directory -Path $tagDir -Force | Out-Null }
if (-not (Test-Path $assetsDir)) { New-Item -ItemType Directory -Path $assetsDir -Force | Out-Null }

$exclude = @('.git', '.gitignore', 'node_modules', '.DS_Store', 'Thumbs.db', '*.zip')

function Copy-Filtered-Directory ($src, $dest) {
    Get-ChildItem -Path $src -Force | Where-Object {
        $name = $_.Name
        foreach ($pattern in $exclude) { if ($name -like $pattern) { return $false } }
        return $true
    } | ForEach-Object {
        $targetPath = Join-Path $dest $_.Name
        if ($_.PSIsContainer) {
            if (Test-Path $targetPath) { Remove-Item $targetPath -Recurse -Force }
            Copy-Item -Path $_.FullName -Destination $targetPath -Recurse -Force
        } else {
            Copy-Item -Path $_.FullName -Destination $targetPath -Force
        }
    }
}

# 1. Sync to trunk
Copy-Filtered-Directory $source $trunkDir

# 2. Sync to tags/<version>
Copy-Filtered-Directory $source $tagDir

# 3. Sync assets if exists
if (Test-Path $assetsSource) {
    Copy-Filtered-Directory $assetsSource $assetsDir
}

Write-Host "Files copied to trunk, tags/$version, and assets."

# 4. Stage in SVN
$svn = 'C:\Program Files\SlikSvn\bin\svn.exe'
Push-Location $svnBase
try {
    & $svn add --force trunk tags assets
    Write-Host "`nSVN status:"
    & $svn status
} finally {
    Pop-Location
}

Write-Host "`n------------------------------------------------------------"
Write-Host "Next Step to Publish Plugin Live on WordPress.org:"
Write-Host "Run the commit command:"
Write-Host "  cd C:\xampp\htdocs\headlessnext-connector-svn"
Write-Host "  & '$svn' commit -m \"Initial commit for HeadlessNext Connector $version\""
Write-Host "------------------------------------------------------------"
