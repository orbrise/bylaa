#!/bin/bash
# Test listing routes: /ads, /{category-slug}, /{location-slug}
# Run from project root. Requires: APP_URL or use default http://localhost:8000
BASE="${APP_URL:-http://localhost:8000}"

echo "=== Testing listing routes (category + location) ==="
echo "Base: $BASE"
echo ""

test_url() {
  local path="$1"
  local code
  code=$(curl -s -o /dev/null -w "%{http_code}" "$BASE$path")
  if [ "$code" = "200" ]; then
    echo "  OK $path -> $code"
  else
    echo "  -- $path -> $code"
  fi
}

echo "--- Core ---"
test_url "/"
test_url "/ads"

echo "--- Categories (from DB: main/parent) ---"
test_url "/classes"
test_url "/events"
test_url "/for-sale"
test_url "/jobs"
test_url "/real-estate"
test_url "/services"
test_url "/vehicles"

echo "--- Subcategory (example) ---"
test_url "/classes-art-music-dance-classes"

echo "--- Locations: state/city (from DB) ---"
test_url "/dubai"
test_url "/abu-dhabi"
test_url "/ajman"
test_url "/balochistan"

echo "--- City area (from DB) ---"
test_url "/lahore"
test_url "/askari"

echo ""
echo "Done. 200 = page loads; 404 = slug not found in DB."
