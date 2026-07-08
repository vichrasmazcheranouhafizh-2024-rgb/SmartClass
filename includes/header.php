<?php
/**
 * Header global
 * Deteksi base path otomatis agar asset & link tetap konsisten
 * baik dari file di root (index.php) maupun di subdir (admin/, auth/).
 */
if (!function_exists('asset_base')) {
    function asset_base(): string {
        // Deteksi apakah file ini dijalankan dari subdir (admin/ atau auth/)
        $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $is_subdir = (bool)preg_match('#/(admin|auth)/#', $script);
        return $is_subdir ? '../' : '';
    }
}
$base = asset_base();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SmartClass Scheduler</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head>
<body>
