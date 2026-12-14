<?php
/**
 * Public front controller: all application requests enter through this file.
 */

declare(strict_types=1);

require dirname(__DIR__) . '/app/Core/App.php';

(new App\Core\App(dirname(__DIR__)))->run();
