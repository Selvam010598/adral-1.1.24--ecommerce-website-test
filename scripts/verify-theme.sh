#!/usr/bin/env sh
set -eu

find wp-content/themes/techzone -type f -name '*.php' -exec php -l {} \;
grep -q '^Theme Name: TechZone$' wp-content/themes/techzone/style.css
grep -q '^Text Domain: techzone$' wp-content/themes/techzone/style.css
