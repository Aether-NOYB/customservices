<?php
defined('MOODLE_INTERNAL') || die();

$functions = [
    'local_customservices_get_wallet_balance' => [
        'classname'   => 'local_customservices_external',
        'methodname'  => 'get_wallet_balance',
        'description' => 'Get the wallet balance for a specific user.',
        'type'        => 'read',
        'ajax'        => true,
    ],
];

// We are explicitly defining a service here to ensure Moodle's discovery
// process picks up the function and its capabilities.
$services = [
    'Pesuru Custom Local Services' => [
        'functions' => ['local_customservices_get_wallet_balance'],
        'restrictedusers' => 0,
        'enabled'=> 1,
    ]
];
