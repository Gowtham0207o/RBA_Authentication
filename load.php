<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/src/Database.php';
require_once __DIR__ . '/src/Session.php';
require_once __DIR__ . '/src/RoleService.php';
require_once __DIR__ . '/src/AuthService.php';
require_once __DIR__ . '/src/Logger.php';
Logger::init();
Session::init();
