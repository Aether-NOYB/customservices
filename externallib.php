<?php
require_once("$CFG->libdir/externallib.php");

class local_customservices_external extends external_api {

    public static function get_wallet_balance_parameters() {
        return new external_function_parameters([
            'userid' => new external_value(PARAM_INT, 'The user id')
        ]);
    }

    public static function get_wallet_balance($userid) {
        global $DB;

        self::validate_parameters(self::get_wallet_balance_parameters(), ['userid' => $userid]);

        $balance = $DB->get_field('enrol_wallet_balance', 'nonrefundable', ['userid' => $userid]);

        if ($balance === false) {
            // Return a default structure if no balance is found.
            return ['balance' => 0];
        }

        return ['balance' => (float)$balance];
    }

    public static function get_wallet_balance_returns() {
        return new external_single_structure([
            'balance' => new external_value(PARAM_FLOAT, 'The non-refundable wallet balance')
        ]);
    }
}
