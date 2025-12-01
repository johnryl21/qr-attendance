<?php
$file = 'attendance.csv';

$action = $_GET['action'] ?? '';

if($action === 'read'){
    $rows = [];
    if(file_exists($file)){
        $rows = array_map('str_getcsv', file($file));
        // remove header
        if(count($rows) > 0) array_shift($rows);
    }
    echo json_encode($rows);
    exit;
}

if($action === 'delete'){
    $index = intval($_GET['index']);
    if(file_exists($file)){
        $rows = file($file);
        if(isset($rows[$index+1])){ // +1 because header is line 0
            unset($rows[$index+1]);
            file_put_contents($file, implode("", $rows));
        }
    }
    exit;
}
?>
