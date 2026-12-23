#!/bin/bash
# pushbatch.sh out_dir ID... : copies the built JSON + covers to tmpup/ and pushes; prints the sha
set -e; O=$1; shift; R=$(git rev-parse --show-toplevel); mkdir -p $R/tmpup; L=()
for i in "$@"; do for l in fr de nl; do f=$O/$i.$l.json; c=$(python3 -c "import json,sys;print(json.load(open('$f'))['_cover'])"); cp $f $O/$c $R/tmpup/; done; done
cd $R; git add --sparse tools/translate-patterns tmpup; git commit -qm "translate batch $*"; git pull -q --rebase origin main; git push -q origin HEAD:main; git rev-parse HEAD
