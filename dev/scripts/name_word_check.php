<?php
/**
 * THE WORD "NAME" MEANS WHAT A THING IS CALLED, AND NOTHING ELSE.
 *
 * Copyright 2009 Thomas Gail Haws
 * Licensed under GNU GPL v3 or later
 *
 * "X names Y" for "X refers to Y", "lists", "states" or "shows" is a verb sense the English
 * strings were swept clear of (dev/language-strings.md, the rule on the word "name"). This check
 * keeps it from coming back. Every English value in lib/lang.ec.en.php holding the whole word
 * name, names, named or naming must be on the list in dev/scripts/name_word_allow.json, keyed on key and the EXACT
 * English text, so an entry lapses when the wording moves. The JS fallback literals are held
 * equal to the English by js_fallback_string_check.php, so they need no second pass.
 *
 * Usage: php dev/scripts/name_word_check.php [--list]   (--list prints every use as JSON)
 * Exit 0 clean, 1 on a use not on the list or a list entry that matches nothing.
 */
$root = dirname(__DIR__, 2);
$ec_lang = array();
require $root . '/lib/lang.ec.en.php';
$allowFile = __DIR__ . '/name_word_allow.json';

$uses = array();
foreach ($ec_lang as $k => $v) {
	if (is_string($v) && preg_match('/\b(name|names|named|naming)\b/i', $v)) { $uses[$k] = $v; }
}
if (in_array('--list', $argv, true)) { echo json_encode($uses, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), "\n"; exit(0); }

$allow = is_file($allowFile) ? json_decode(file_get_contents($allowFile), true) : array();
if (!is_array($allow)) { fwrite(STDERR, "name_word_allow.json is not valid JSON\n"); exit(1); }

$bad = 0;
foreach ($uses as $k => $v) {
	if (!isset($allow[$k]) || $allow[$k] !== $v) {
		$bad++;
		echo "NAME WORD: $k\n    $v\n";
	}
}
foreach ($allow as $k => $v) {
	if (!isset($uses[$k]) || $uses[$k] !== $v) {
		$bad++;
		echo "STALE ALLOW ENTRY (key gone, wording changed, or no longer uses the word): $k\n";
	}
}
if ($bad) {
	echo "\n\"name\" is only for what a thing is called (a scenario name, a place name). Otherwise say\n"
	   . "refers to, lists, states, shows, or has the ID. If a use above is right, add its exact text\n"
	   . "to dev/scripts/name_word_allow.json under its key; remove a stale entry.\n";
	exit(1);
}
echo 'name word: ' . count($uses) . " uses, all on the allow list\n";
exit(0);
