<?php

require __DIR__ . '/vendor/autoload.php';

use EdSDK\FlmngrServer\FlmngrServer;

// Đường dẫn tuyệt đối chuẩn xác đến thư mục lưu trữ file và cache
$dirFiles = dirname(__DIR__) . '/fileman/Uploads';
$dirCache = $dirFiles . '/.cache';

// Tự động tạo thư mục nếu chưa tồn tại
if (!is_dir($dirFiles)) {
    @mkdir($dirFiles, 0777, true);
}
if (!is_dir($dirCache)) {
    @mkdir($dirCache, 0777, true);
}

// Cố gắng tự cấp quyền ghi nếu webserver có quyền chmod
if (!is_writable($dirFiles)) {
    @chmod($dirFiles, 0777);
}
if (!is_writable($dirCache)) {
    @chmod($dirCache, 0777);
}

FlmngrServer::flmngrRequest(
    array(
        'dirFiles' => $dirFiles,
        'dirCache' => $dirCache
    )
);