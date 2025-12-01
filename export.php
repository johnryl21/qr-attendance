<?php
// export.php - download attendance.csv
$csv = __DIR__ . '/attendance.csv';
if(!file_exists($csv)){
  echo 'No attendance data yet.';
  exit;
}
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="attendance.csv"');
readfile($csv);
exit;
