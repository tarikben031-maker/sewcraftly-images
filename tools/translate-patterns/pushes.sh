#!/bin/bash
# pushes.sh out_dir ID... : Spanish drafts, built JSON + cover to tmpup/, pushes, prints the sha
set -e; O=$1; shift; R=$(git rev-parse --show-toplevel); mkdir -p $R/tmpup
for i in "$@"; do f=$O/$i.es.json; c=$(python3 -c "import json;print(json.load(open('$f'))['_cover'])"); cp $f $O/$c $R/tmpup/; done
cd $R; git add --sparse tools/translate-patterns tmpup; git commit -qm "ES drafts $*"; git pull -q --rebase origin main; git push -q origin HEAD:main; git rev-parse HEAD
