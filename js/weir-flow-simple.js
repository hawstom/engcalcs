// Cw is unit-system-specific: ideal broad-crested 3.09 (US customary) = 1.70 (SI); a real crest runs a little under (default 3 US, 1.66 SI = 3 / sqrt(3.2808)).
// All inputs are left unconverted; the external reference link covers Cw selection.
EngCalcs.pageCalculator = function(objForm) {
	'use strict';
	var hasUnits, precision;
	this.var = {};
	this.readFormInput(objForm, 'l', hasUnits = false);
	this.readFormInput(objForm, 'h', hasUnits = false);
	this.readFormInput(objForm, 'cw', hasUnits = false);
	this.var.q = this.var.cw * this.var.l * Math.pow(this.var.h, 1.5);
	this.writeFormResult(objForm, 'q', precision = 2, hasUnits = false);
};

EngCalcs.pageCalculatorInitialize = function () {
};
