#!/usr/bin/env bash
#
# Builds both installable files, named with the version they carry.
#
# A zip called techrato-next.zip tells nobody which build it is; after a few
# rounds there are several of them in a downloads folder and no way to tell
# them apart. The version comes from the files themselves, so the name can
# never disagree with what is inside.
#
# Usage: ./package.sh
set -euo pipefail

cd "$( dirname "$0" )"

theme_version=$( grep -m1 '^Version:' techrato-next/style.css | sed 's/^Version:[[:space:]]*//' )
plugin_version=$( grep -m1 ' \* Version:' techrato-next/plugin/techrato-next-preview/techrato-next-preview.php \
	| sed 's/^.*Version:[[:space:]]*//' )

if [ -z "$theme_version" ] || [ -z "$plugin_version" ]; then
	echo "نسخه پیدا نشد" >&2
	exit 1
fi

theme_zip="techrato-next-${theme_version}.zip"
plugin_zip="techrato-next-preview-${plugin_version}.zip"

rm -f techrato-next-*.zip techrato-next-preview-*.zip

# The harness and the plugin do not belong on a live server: the harness is a
# development tool and the plugin installs separately, as a plugin.
zip -rq "$theme_zip" techrato-next \
	-x "*.DS_Store" "techrato-next/tests/*" "techrato-next/plugin/*" "techrato-next/.gitignore"

( cd techrato-next/plugin && zip -rq "../../${plugin_zip}" techrato-next-preview -x "*.DS_Store" )

printf 'پوسته:  %s  (%s)\n' "$theme_zip" "$( du -h "$theme_zip" | cut -f1 )"
printf 'افزونه: %s  (%s)\n' "$plugin_zip" "$( du -h "$plugin_zip" | cut -f1 )"
