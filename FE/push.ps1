# GitHub push script for Windows PowerShell
# Usage: .\push.ps1 -Token "your_github_token"

param(
    [Parameter(Mandatory=$true)]
    [string]$Token
)

if ([string]::IsNullOrEmpty($Token)) {
    Write-Host "Usage: .\push.ps1 -Token `"your_github_token`""
    Write-Host ""
    Write-Host "Huong dan:"
    Write-Host "1. Tao token tai: https://github.com/settings/tokens"
    Write-Host "2. Chay: .\push.ps1 -Token 'your_token_here'"
    exit 1
}

cd $PSScriptRoot
$url = "https://tmcmanhcuong:$Token@github.com/tmcmanhcuong/CDIO_4-SE447_HTQuanLyPhongKhamThuY.git"
git remote set-url origin $url
git push origin Petty_VCMS_FE

# Reset URL sau khi push xong (để bảo mật)
git remote set-url origin "https://github.com/tmcmanhcuong/CDIO_4-SE447_HTQuanLyPhongKhamThuY.git"
Write-Host "Done! Remote URL da reset."
