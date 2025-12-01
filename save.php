<?php
// save.php - receives POST scan and appends to attendance.csv
header('Content-Type: application/json');
date_default_timezone_set('Asia/Manila');

$id = isset($_POST['id']) ? trim($_POST['id']) : '';
$mode = isset($_POST['mode']) ? $_POST['mode'] : 'arrival';

if($id === ''){
  echo json_encode(['success'=>false,'message'=>'No ID provided']); exit;
}

// load students list
$students = include __DIR__ . '/students.php';
$found = null;
foreach($students as $s){ if($s['id'] === $id){ $found = $s; break; } }
if(!$found){
  echo json_encode(['success'=>false,'message'=>'Student ID not found']); exit;
}

$now = new DateTime('now', new DateTimeZone('Asia/Manila'));
$timeStr = $now->format('Y-m-d H:i:s');
$status = 'Unknown';

// Attendance rules
if($mode === 'arrival'){
  $start = DateTime::createFromFormat('H:i','07:25', new DateTimeZone('Asia/Manila'));
  $end   = DateTime::createFromFormat('H:i','07:30', new DateTimeZone('Asia/Manila'));
  if($now >= $start && $now <= $end) $status = 'Present';
  elseif($now < $start) $status = 'Early';
  else $status = 'Late/Absent';
} else {
  $start = DateTime::createFromFormat('H:i','14:30', new DateTimeZone('Asia/Manila'));
  $end   = DateTime::createFromFormat('H:i','16:30', new DateTimeZone('Asia/Manila'));
  if($now >= $start && $now <= $end) $status = 'Present';
  elseif($now < $start) $status = 'Early';
  else $status = 'Late/Absent';
}

// Append to CSV
$csvFile = __DIR__ . '/attendance.csv';
$exists = file_exists($csvFile);
$fp = fopen($csvFile,'a');
if(!$fp){
  echo json_encode(['success'=>false,'message'=>'Cannot open attendance file']); exit;
}
if(!$exists){
  fputcsv($fp,['id','name','section','gender','mode','time','status']);
}
fputcsv($fp,[$found['id'],$found['name'],$found['section'],$found['gender'],$mode,$timeStr,$status]);
fclose($fp);

echo json_encode(['success'=>true,'message'=>'Scan recorded','id'=>$found['id'],'name'=>$found['name'],'section'=>$found['section'],'time'=>$timeStr,'status'=>$status]);
