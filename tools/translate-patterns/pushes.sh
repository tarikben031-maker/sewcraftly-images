#!/bin/bash
# [L=it] ./pushes.sh out_dir ID... : drafts in language L (default es), built JSON + cover to tmpup/, pushes, prints the sha
set -e; L=${L:-es}; O=$1; shift; R=$(git rev-parse --show-toplevel); mkdir -p $R/tmpup
for i in "$@"; do f=$O/$i.$L.json; c=$(python3 -c "import json;print(json.load(open('$f'))['_cover'])"); cp $f $O/$c $R/tmpup/; done
cd $R; git add --sparse tools/translate-patterns tmpup; git commit -qm "$L drafts $*"; git pull -q --rebase origin main; git push -q origin HEAD:main; git rev-parse HEAD
