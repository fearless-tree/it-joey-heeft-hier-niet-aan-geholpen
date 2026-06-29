<?php
/**
 * De database verbindingsgegevens
 */
define('DB_HOST', 'db');
define('DB_NAME', 'Aurora');
define('DB_USER', 'root');
define('DB_PASS', 'root');

/**
 * URL
 */
define('URLROOT', 'http://localhost:8080');

/**
 * Pad naar app
 */
define('APPROOT', dirname(dirname(__FILE__)));

/**
 * Test / demo modes
 */
define('TEST_VOORSTELLINGEN_EMPTY', false);
define('TEST_TOEVOEGEN_FOUT', false);
define('TEST_WIJZIGEN_FOUT', false);
define('TEST_VERWIJDEREN_BLOKKEER', false);
define('TEST_TICKETS_VOL', false);