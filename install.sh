#!/usr/bin/env bash
set -euo pipefail

repo_owner="RoseStudio-COCONUT"
repo_name="Rose-studio-paymentertheme"
branch="main"
theme_name="petal-cloud"
paymenter_root="${1:-$PWD}"

if ! paymenter_root="$(cd "$paymenter_root" && pwd -P)"; then
    echo "Paymenter directory not found: ${1:-$PWD}" >&2
    exit 1
fi

if [[ ! -f "$paymenter_root/artisan" || ! -f "$paymenter_root/package.json" ]]; then
    echo "Run this from your Paymenter app directory (the directory containing artisan and package.json)." >&2
    echo "Usage: bash install.sh /path/to/paymenter" >&2
    exit 1
fi

for command in curl unzip npm; do
    if ! command -v "$command" >/dev/null 2>&1; then
        echo "Required command not found: $command" >&2
        exit 1
    fi
done

work_dir="$(mktemp -d)"
trap 'rm -rf "$work_dir"' EXIT

archive_url="https://github.com/${repo_owner}/${repo_name}/archive/refs/heads/${branch}.zip"
curl --fail --location --silent --show-error "$archive_url" --output "$work_dir/theme.zip"
unzip -q "$work_dir/theme.zip" -d "$work_dir"

source_dir="$work_dir/${repo_name}-${branch}"
if [[ ! -f "$source_dir/theme.php" || ! -f "$source_dir/vite.config.js" ]]; then
    echo "Downloaded archive is missing the expected theme files." >&2
    exit 1
fi

theme_dir="$paymenter_root/themes/$theme_name"
if [[ -L "$theme_dir" ]]; then
    echo "Refusing to replace a symlink: $theme_dir" >&2
    exit 1
fi

mkdir -p "$paymenter_root/themes"

if [[ -e "$theme_dir" ]]; then
    backup_dir="${theme_dir}.backup-$(date +%Y%m%d-%H%M%S)"
    if [[ -e "$backup_dir" ]]; then
        echo "Backup path already exists: $backup_dir" >&2
        exit 1
    fi
    mv "$theme_dir" "$backup_dir"
    echo "Backed up the previous theme to: $backup_dir"
fi

mkdir -p "$theme_dir"
cp -a "$source_dir/." "$theme_dir/"

cd "$paymenter_root"
npm run build "$theme_name"

echo "Petal Cloud is installed at $theme_dir"
echo "Select Petal Cloud in Paymenter's theme settings if it is not already active."
