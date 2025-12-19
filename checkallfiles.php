<?php
error_reporting(0);
$folderPath = '/home/trafficsites/'; // Change this to the actual folder path
$lastWeek = strtotime('-3 day');
$fileList = [];


function listPhpFiles($dir, $lastWeek, &$fileList) {
    $files = scandir($dir);

    foreach ($files as $file) {
        $filePath = $dir . '/' . $file;

        if ($file !== '.' && $file !== '..') {
            if (is_dir($filePath)) {
                listPhpFiles($filePath, $lastWeek, $fileList);
            } elseif (pathinfo($file, PATHINFO_EXTENSION) === 'php' && filemtime($filePath) > $lastWeek) {
                $fileList[] = $filePath;
            }
        }
    }
}

listPhpFiles($folderPath, $lastWeek, $fileList);

// Display the list of .php files modified in the last week
echo "<br><strong>PHP files modified in the 3 day:</strong><br>";
foreach ($fileList as $file) {

    //if (strpos($file, '/reconnectvasectomyreversal') == false) {
        echo $file . "<br>";
   // }
}