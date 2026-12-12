#!/bin/sh
# The stamp that dev/hooks/pre-push reads: which TREES the full check_all suite has passed on.
#
# Copyright 2009 Thomas Gail Haws
# Licensed under GNU GPL v3.0 or later
#
#   sh dev/scripts/check_all_stamp.sh begin
#       Prints HEAD's tree hash if the working tree is clean, and nothing if it is not.
#   sh dev/scripts/check_all_stamp.sh record <tree> [slot] [log]
#       Appends <tree> to the list if the working tree is STILL clean and HEAD's tree is STILL
#       <tree>. Exit 0 stamped, 1 refused (and says why).
#
# BY TREE, NOT COMMIT. The suite reads files, so a green run is a fact about a tree. A `--no-ff`
# merge of a branch that already holds all of master has the branch tip's tree byte for byte, so
# the run made on the branch while Tom tested it already covers the merge commit.
#
# IN THE COMMON GIT DIR, so a run in any worktree counts and the main checkout's hook sees it.
# Never committed and never travels to another clone: a stamp is a fact about THIS machine's runs.
#
# CLEAN AT BOTH ENDS. `git status --porcelain` must be empty when the run starts and when it ends,
# and HEAD's tree must not change between them: an untracked harness or an uncommitted edit is
# something the suite read that the pushed commit may not hold.
set -u
list="$(git rev-parse --path-format=absolute --git-common-dir)/check-all-passed-trees"
keep=50

clean() { [ -z "$(git status --porcelain 2>/dev/null)" ]; }

case "${1:-}" in
begin)
	clean && git rev-parse 'HEAD^{tree}'
	exit 0
	;;
record)
	want="${2:-}"
	if [ -z "$want" ]; then
		echo "Not stamped: the tree was not clean when this run started."
		exit 1
	fi
	if ! clean; then
		echo "Not stamped: the tree is not clean now (git status --porcelain is not empty)."
		exit 1
	fi
	now=$(git rev-parse 'HEAD^{tree}')
	if [ "$now" != "$want" ]; then
		echo "Not stamped: HEAD's tree changed during the run (a commit or checkout mid-run)."
		exit 1
	fi
	line=$(printf '%s\t%s\tcommit=%s\tslot=%s\tlog=%s\tdir=%s' "$now" "$(date '+%Y-%m-%d %H:%M')" \
		"$(git rev-parse --short HEAD)" "${3:--}" "${4:--}" "$(git rev-parse --show-toplevel)")
	# Four slots can finish at once: append and trim under one lock. A re-run moves its tree to
	# the end rather than holding two of the fifty places.
	(
		flock 9
		{ [ -f "$list" ] && grep -v "^$now" "$list"; echo "$line"; } | tail -n "$keep" > "$list.tmp" && mv "$list.tmp" "$list"
	) 9> "$list.lock"
	echo "Stamped tree $(echo "$now" | cut -c1-12) (commit $(git rev-parse --short HEAD)) as verified; dev/hooks/pre-push reads this."
	exit 0
	;;
*)
	echo "usage: sh dev/scripts/check_all_stamp.sh begin | record <tree> [slot] [log]" >&2
	exit 2
	;;
esac
