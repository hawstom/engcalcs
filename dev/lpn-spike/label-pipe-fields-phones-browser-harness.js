// The pipe-label fields comparison (label-pipe-fields-lib.js) for novato-phone and net3-phone. The ceiling is this part's share of
// the whole run's 100 pipe labels hidden against the pinned before (measured 38, 38 and 10 on 2026-12-06).
//
// Copyright 2009 Thomas Gail Haws
// Licensed under GNU GPL v3.0 or later
'use strict';
process.env.PIPE_FIELDS_ONLY = 'novato-phone,net3-phone';
process.env.PIPE_FIELDS_HVM_CEILING = process.env.PIPE_FIELDS_HVM_CEILING || '14';
process.env.PIPE_FIELDS_NAME = 'label-pipe-fields-phones-browser-harness';
require('./label-pipe-fields-lib.js');
