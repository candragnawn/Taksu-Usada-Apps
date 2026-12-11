#!/usr/bin/env bash
set -euo pipefail

export CI=true
FLUTTER_DIR="$HOME/flutter"

if [ ! -d "$FLUTTER_DIR" ]; then
  git clone https://github.com/flutter/flutter.git -b stable --depth 1 "$FLUTTER_DIR"
fi

git config --global --add safe.directory "$FLUTTER_DIR" || true
export PATH="$FLUTTER_DIR/bin:$PATH"

if [ -d "mobile" ]; then
  cd mobile
fi

flutter config --no-analytics
flutter pub get

API_URL="${API_BASE_URL:-https://taksu-usada-apps-production-6adc21f7.up.railway.app/api}"
flutter build web --release --no-wasm-dry-run --dart-define=ADMIN_PORTAL=true --dart-define=API_BASE_URL="$API_URL"
