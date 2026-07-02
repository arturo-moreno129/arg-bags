<?php
// Front controller
define('URLROOT', str_replace('index.php', '', $_SERVER['SCRIPT_NAME']));

require_once __DIR__ . '/app/core/App.php';
require_once __DIR__ . '/app/core/Controller.php';
require_once __DIR__ . '/app/core/Model.php';

$app = new App();
