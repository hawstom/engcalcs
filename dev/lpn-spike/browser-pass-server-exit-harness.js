// The browser-pass PHP server must stop when its harness ends, whether or not the harness calls
// stop(), and when the harness is killed by SIGTERM (a run_harnesses timeout). Before this, 22
// orphaned php -S servers were found on 2026-12-12. No browser is launched.
'use strict';
const { spawnSync, spawn } = require('child_process');
const path = require('path');
const ENV = path.join(__dirname, '../browser-pass/lib/env');
let fail = 0, n = 0;
function check(ok, what, info) { n++; if (!ok) { fail++; } console.log(`  ${ok ? 'ok  ' : 'FAIL'} ${what}${info !== undefined ? '   ' + info : ''}`); }
function alive(pid) { try { process.kill(pid, 0); return true; } catch (e) { return false; } }
const wait = (ms) => new Promise(r => setTimeout(r, ms));

const child = (tail) => `const env = require(${JSON.stringify(ENV)});
env.startServer().then(s => { console.log('PID ' + s.proc.pid); ${tail} });`;

(async () => {
	// 1. A harness that ends without calling stop().
	const r = spawnSync(process.execPath, ['-e', child('process.exit(0);')], { encoding: 'utf8', timeout: 60000 });
	const pid1 = Number((/PID (\d+)/.exec(r.stdout) || [])[1]);
	check(pid1 > 0, 'a harness that never calls stop() started a server', pid1);
	await wait(500);
	check(pid1 > 0 && !alive(pid1), '...and the server is gone once the harness exits');

	// 2. A harness killed by SIGTERM while its server runs.
	const c = spawn(process.execPath, ['-e', child('setInterval(() => {}, 1000);')], { stdio: ['ignore', 'pipe', 'inherit'] });
	let out = '';
	c.stdout.on('data', d => { out += d; });
	for (let i = 0; i < 300 && !/PID \d+/.test(out); i++) { await wait(100); }
	const pid2 = Number((/PID (\d+)/.exec(out) || [])[1]);
	check(pid2 > 0 && alive(pid2), 'a long-running harness has its server up', pid2);
	c.kill('SIGTERM');
	await new Promise(res => c.once('exit', res));
	await wait(500);
	check(pid2 > 0 && !alive(pid2), '...and SIGTERM to the harness stops the server too');
	if (pid1 > 0 && alive(pid1)) { process.kill(pid1); }
	if (pid2 > 0 && alive(pid2)) { process.kill(pid2); }

	console.log(fail ? `browser-pass-server-exit-harness: ${fail} of ${n} checks FAILED` : `browser-pass-server-exit-harness: ${n}/${n} checks passed`);
	process.exit(fail ? 1 : 0);
})();
