<?php
// Load Config
require_once 'config/config.php';

// Load Helpers
require_once 'helpers/SessionHelper.php';

// Start secure session
session_start_secure();

// Load Libraries
require_once 'libraries/Core.php';
require_once 'libraries/Controller.php';
require_once 'libraries/Database.php';

// Init Core Library
$init = new Core;
