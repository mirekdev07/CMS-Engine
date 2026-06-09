<?php
// Skopiuj ten plik jako admin/config.php po sklonowaniu repo.
// Pole admin_pass_hash zostaw puste — kreator setup.php wygeneruje hash z hasła
// podczas pierwszego uruchomienia panelu (/admin/setup.php).
return array (
  'admin_login' => 'admin',
  'admin_pass_hash' => '',
  'session_timeout' => 14400,
  'site_url' => 'http://localhost',
  'max_upload_mb' => 5,
  'allowed_image_ext' =>
  array (
    0 => 'jpg',
    1 => 'jpeg',
    2 => 'png',
    3 => 'webp',
    4 => 'gif',
    5 => 'svg',
  ),
);
