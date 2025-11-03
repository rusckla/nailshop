<?php
// cron_jobs.php - Точка входа для cron-заданий
require_once 'cron.php';

// Логирование
file_put_contents('cron_log.txt', date('Y-m-d H:i:s') . " - Cron executed\n", FILE_APPEND);
?>