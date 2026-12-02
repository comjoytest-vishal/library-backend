<?php

header('X-Debug-Index: reached');

require_once __DIR__ . '/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../routes/api.php';