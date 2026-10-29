<?php
/**
 * Front controller: every request to RPMS enters here.
 * Routing, authentication and controllers are added from Chapter 4 onwards.
 */
$config = require __DIR__ . '/../config/config.php';
date_default_timezone_set($config['app']['timezone']);

echo 'RPMS is running. Routing will be added in the next stage.';
