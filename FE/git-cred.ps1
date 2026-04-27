# Git credential helper for GitHub
# Usage: git config --global credential.helper 'C:\xampp\htdocs\PETTY_VCMS_FE\git-cred.ps1'

$operation = $args[0]

if ($operation -eq "get") {
    Write-Host "protocol=https"
    Write-Host "host=github.com"
    Write-Host "username=tmcmanhcuong"
    # Use your GitHub token or password here
    # For security, it's better to read from environment variable
    $token = $env:GITHUB_TOKEN
    if ($token) {
        Write-Host "password=$token"
    }
} elseif ($operation -eq "store") {
    # Store credentials (optional)
}
