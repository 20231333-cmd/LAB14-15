<?php
function app_log($msg) {
  file_put_contents(
    __DIR__ . '/../../storage/logs/app.log',
    date('Y-m-d H:i:s') . ' - ' . $msg . PHP_EOL,
    FILE_APPEND
  );
}
