#!/bin/sh
# Export the cheatsheet to a single self-contained HTML file (CSS and highlighting embedded)
cd "$(dirname "$0")" || exit 1

pandoc php-cheatsheet.md \
  --from gfm \
  --standalone \
  --embed-resources \
  --syntax-highlighting=tango \
  --css cheatsheet.css \
  --metadata pagetitle="PHP Cheatsheet" \
  --output php-cheatsheet.html
