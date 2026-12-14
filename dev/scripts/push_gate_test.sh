#!/bin/sh
# Test of the master push gate: dev/scripts/check_all_stamp.sh and dev/hooks/pre-push, in a
# throwaway repository with a worktree. Seconds; touches nothing outside its temp dir.
#
# Copyright 2009 Thomas Gail Haws
# Licensed under GNU GPL v3.0 or later
#
#   sh dev/scripts/push_gate_test.sh      (temp dir under $TMPDIR, else /tmp; removed on exit)
set -u
ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
STAMP="$ROOT/dev/scripts/check_all_stamp.sh"
HOOK="$ROOT/dev/hooks/pre-push"
T=$(mktemp -d "${TMPDIR:-/tmp}/push-gate-test.XXXXXX") || exit 2
trap 'rm -rf "$T"' EXIT
fails=0
ok()  { echo "  ok    $1"; }
bad() { echo "  FAIL  $1"; fails=$((fails + 1)); }
# expect <description> <expected exit> <command...>
expect() {
	d="$1"; want="$2"; shift 2
	"$@" >"$T/out" 2>&1; got=$?
	if [ "$got" = "$want" ]; then ok "$d"; else bad "$d (exit $got, wanted $want)"; sed 's/^/        /' "$T/out"; fi
}
push_master() { printf 'refs/heads/master %s refs/heads/master %s\n' "$1" 0000000000000000000000000000000000000000 | sh "$HOOK"; }
g() { git -c user.name=t -c user.email=t@t -c commit.gpgsign=false "$@"; }

R="$T/repo"; W="$T/wt"
git init -q -b master "$R" && cd "$R" || exit 2
echo a > a.txt; g add a.txt; g commit -qm A
g branch feat
g worktree add -q "$W" feat
LIST="$R/.git/check-all-passed-trees"

cd "$W"
echo b > b.txt; g add b.txt; g commit -qm B
TB=$(git rev-parse 'HEAD^{tree}')

# Stamping from a worktree lands in the COMMON git dir.
start=$(sh "$STAMP" begin)
[ "$start" = "$TB" ] && ok "begin prints HEAD's tree on a clean worktree" || bad "begin printed '$start', wanted $TB"
expect "record stamps from a worktree" 0 sh "$STAMP" record "$start" 1 -
cut -f1 "$LIST" 2>/dev/null | grep -qx "$TB" && ok "the tree is in the common dir's list" || bad "tree missing from $LIST"

# A dirty tree never stamps: untracked file at start, and an edit before the end.
echo x > untracked-harness.js
[ -z "$(sh "$STAMP" begin)" ] && ok "begin prints nothing with an untracked file" || bad "begin stamped a dirty tree"
expect "record refuses while an untracked file is present" 1 sh "$STAMP" record "$TB"
rm untracked-harness.js
expect "record refuses an empty start tree (dirty at start)" 1 sh "$STAMP" record ""
echo c > c.txt; g add c.txt; g commit -qm C
expect "record refuses when HEAD's tree changed mid-run" 1 sh "$STAMP" record "$TB"
g reset -q --hard HEAD~1

# A --no-ff merge of an up-to-date branch has the branch's tree, and the hook lets it through.
cd "$R"
g merge -q --no-ff -m M feat
M=$(git rev-parse HEAD)
[ "$(git rev-parse 'HEAD^{tree}')" = "$TB" ] && ok "no-ff merge of an up-to-date branch has the branch's tree" || bad "merge tree differs from branch tree"
expect "pre-push accepts master whose tree is in the list" 0 push_master "$M"

# A commit whose tree is not in the list is refused; other refs and deletions are not guarded.
echo d > d.txt; g add d.txt; g commit -qm D
D=$(git rev-parse HEAD)
expect "pre-push refuses master whose tree is not in the list" 1 push_master "$D"
expect "pre-push ignores a feature branch" 0 sh -c "printf 'refs/heads/feat %s refs/heads/feat %s\n' $D 0000000000000000000000000000000000000000 | sh '$HOOK'"
expect "pre-push ignores a deletion of master" 0 push_master 0000000000000000000000000000000000000000

# A branch that does NOT hold all of master merges to a new tree, which needs its own run.
cd "$W"; echo e > e.txt; g add e.txt; g commit -qm E
sh "$STAMP" record "$(sh "$STAMP" begin)" >/dev/null
cd "$R"; g merge -q --no-ff -m M2 feat
expect "pre-push refuses a merge of a branch behind master" 1 push_master "$(git rev-parse HEAD)"

# The list keeps the last 50 trees, one line per tree.
cd "$W"
i=0; while [ $i -lt 55 ]; do echo $i > n.txt; g add n.txt; g commit -qm "n$i"; sh "$STAMP" record "$(sh "$STAMP" begin)" >/dev/null; i=$((i + 1)); done
sh "$STAMP" record "$(sh "$STAMP" begin)" >/dev/null
n=$(wc -l < "$LIST")
[ "$n" -eq 50 ] && ok "the list is bounded at 50 trees" || bad "the list holds $n lines, wanted 50"
[ -z "$(cut -f1 "$LIST" | sort | uniq -d)" ] && ok "a re-run of a tree is not listed twice" || bad "a tree is listed twice"
cut -f1 "$LIST" | grep -qx "$(git rev-parse 'HEAD^{tree}')" && ok "the newest tree is kept" || bad "newest tree missing"
cut -f1 "$LIST" | grep -qx "$TB" && bad "the oldest tree was not dropped" || ok "the oldest tree is dropped"

echo ""
if [ $fails -gt 0 ]; then echo "push gate test: $fails FAILED"; exit 1; fi
echo "push gate test: all pass"
