#!/bin/bash
# GitHub push script
# Usage: ./push.sh "your_github_token"

if [ -z "$1" ]; then
    echo "Usage: $0 <github_token>"
    echo ""
    echo "Hướng dẫn:"
    echo "1. Tạo token tại: https://github.com/settings/tokens"
    echo "2. Chạy: $0 your_token_here"
    exit 1
fi

cd "$(dirname "$0")" || exit
git remote set-url origin "https://tmcmanhcuong:$1@github.com/tmcmanhcuong/CDIO_4-SE447_HTQuanLyPhongKhamThuY.git"
git push origin Petty_VCMS_FE
