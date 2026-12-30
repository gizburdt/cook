<?php

// Everything listed here stays out of CLAUDE.md and the skill list, which every
// Claude Code session loads. Run `php artisan boost:update` after a change.

return [

    'guidelines' => [
        'exclude' => [
            'deployments',
            'php',
            'tests',
        ],
    ],

    'skills' => [
        'exclude' => [
            'configure-nightwatch',
            'debug-using-debugbar',
            'debugging-output-and-previewing-html-using-ray',
            'deploying-to-cloud',
            'infer-conventions',
        ],
    ],

];
