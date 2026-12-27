#!/usr/bin/env bash
# Unelte pentru montaj și transcriere, în mediul de lucru (nu pe server): auto-editor și Whisper.
# Mediul se resetează între sesiuni, deci scriptul se rulează din nou când lipsesc:  bash tools/media-setup.sh
set -euo pipefail
python3 -m pip install -q auto-editor
# torch doar pentru procesor (fără pachetele de placă video, mult mai mic)
python3 -m pip install -q torch --index-url https://download.pytorch.org/whl/cpu
python3 -m pip install -q openai-whisper
auto-editor --version
whisper --help | head -1
