<?php
// Food Zone ratings settings. Copy this file to
//   domains/nellaihelpline.com/nellai-config.php
// (one folder ABOVE public_html, so Git deploys never touch it), then fill in the values.
return [
    // From DirectAdmin > MySQL Management. Usually the database and user names start with your DirectAdmin username.
    'db_dsn' => 'mysql:host=localhost;dbname=USERNAME_food;charset=utf8mb4',
    'db_user' => 'USERNAME_food',
    'db_pass' => 'DATABASE-PASSWORD',
    // Any long random text. Used to sign forms and scramble IP addresses.
    'secret' => 'CHANGE-ME-to-a-long-random-string',
    // Password for https://nellaihelpline.com/food/admin/ (user name: admin).
    'admin_password' => 'CHANGE-ME',
];
