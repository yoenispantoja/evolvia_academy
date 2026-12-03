$ErrorActionPreference = 'Stop'
$academyPublic = [IO.Path]::GetFullPath((Join-Path $PSScriptRoot '..\backend\public'))
$academyRouter = [IO.Path]::GetFullPath((Join-Path $PSScriptRoot '..\backend\vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php'))
Push-Location -LiteralPath $academyPublic
try {
    & php -d upload_max_filesize=512M -d post_max_size=520M -d memory_limit=768M -S localhost:8000 $academyRouter
} finally {
    Pop-Location
}
