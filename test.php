<!-- RPMS configuration -->
<?php
return [
    'db' => [
        'host'     => '127.0.0.1',
        'port'     => 3306,
        'name'     => 'rpms',
        'user'     => 'rpms_app',
        'password' => 'rpms_app_123',
        'charset'  => 'utf8mb4',
    ],
    'app' => [
        'name'        => 'RPMS - Research Project Management System',
        'timezone'    => 'Asia/Colombo',
        'debug'       => true,                               
        'upload_dir'  => __DIR__ . '/../storage/uploads',    
        'max_upload'  => 10 * 1024 * 1024,                   
    ],
];
