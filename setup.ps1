# Run this in the Laragon Terminal, inside C:\laragon\www
#   powershell -ExecutionPolicy Bypass -File .\sso-pack\setup.ps1
param([string]$Name = "sso-login-app")

$ErrorActionPreference = "Stop"
$pack = $PSScriptRoot

Write-Host "1/6 Creating Laravel project '$Name'..."
composer create-project laravel/laravel $Name
Set-Location $Name

Write-Host "2/6 Installing Socialite..."
composer require laravel/socialite

Write-Host "3/6 Copying practicum files..."
Copy-Item -Path (Join-Path $pack "files\*") -Destination . -Recurse -Force
Remove-Item "tests\Feature\ExampleTest.php" -ErrorAction SilentlyContinue   # it expects '/' to return 200

Write-Host "4/6 Updating .env..."
function Set-Env($key, $value) {
    $text = Get-Content .env -Raw
    $line = "$key=$value"
    if ($text -match "(?m)^#?\s*$key=") {
        $text = [regex]::Replace($text, "(?m)^#?\s*$key=.*$", [System.Text.RegularExpressions.MatchEvaluator]{ param($m) $line })
    } else {
        $text = $text.TrimEnd() + "`r`n" + $line + "`r`n"
    }
    Set-Content .env $text -NoNewline
}
Set-Env "APP_NAME" '"SSO Login App"'
Set-Env "APP_URL" "http://localhost:8000"
Set-Env "APP_TIMEZONE" "Asia/Jakarta"
Set-Env "QUEUE_CONNECTION" "database"
Set-Env "MAIL_MAILER" "smtp"
Set-Env "MAIL_SCHEME" "null"
Set-Env "MAIL_HOST" "127.0.0.1"
Set-Env "MAIL_PORT" "1025"
Set-Env "MAIL_USERNAME" "null"
Set-Env "MAIL_PASSWORD" "null"
Set-Env "MAIL_FROM_ADDRESS" '"no-reply@ssologin.test"'
Set-Env "MAIL_FROM_NAME" '"${APP_NAME}"'
Set-Env "GOOGLE_CLIENT_ID" "PASTE_CLIENT_ID_HERE"
Set-Env "GOOGLE_CLIENT_SECRET" "PASTE_CLIENT_SECRET_HERE"
Set-Env "GOOGLE_REDIRECT_URI" '"${APP_URL}/auth/google/callback"'
Set-Env "GOOGLE_ALLOWED_DOMAIN" "mail.ugm.ac.id"

Write-Host "5/6 Migrating and seeding..."
php artisan config:clear
php artisan migrate --force
php artisan db:seed --force

Write-Host "6/6 Done."
Write-Host ""
Write-Host "Next: open .env and paste GOOGLE_CLIENT_ID and GOOGLE_CLIENT_SECRET."
Write-Host "Then run the 3 terminals from README.md (serve, queue:work, mailpit)."
