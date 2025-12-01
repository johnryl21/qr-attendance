<?php
// students.php - student data and simple viewer
date_default_timezone_set('Asia/Manila');

$students = [
  // Male (STEM A)
  ['id'=>'S001','name'=>'ACEBES, POUVANEX G.','section'=>'STEM A','gender'=>'MALE'],
  ['id'=>'S002','name'=>'ACHARON, LEO FRANCO R.','section'=>'STEM A','gender'=>'MALE'],
  ['id'=>'S003','name'=>'ALCARIA, AARON ACE R.','section'=>'STEM A','gender'=>'MALE'],
  ['id'=>'S004','name'=>'ANG, ANDREW LABAY','section'=>'STEM A','gender'=>'MALE'],
  ['id'=>'S005','name'=>'ANTIC, ETHAN ADRIAN ROYERAS','section'=>'STEM A','gender'=>'MALE'],
  ['id'=>'S006','name'=>'BARRIENTOS, SAMUEL EUGENE DAVE LAUDE','section'=>'STEM A','gender'=>'MALE'],
  ['id'=>'S007','name'=>'BORROMEO, LANCE ALBERT J.','section'=>'STEM A','gender'=>'MALE'],
  ['id'=>'S008','name'=>'COMETA, ANDREW JAMES L.','section'=>'STEM A','gender'=>'MALE'],
  ['id'=>'S009','name'=>'GORNEZ, VINCE DOMINIC DIVA','section'=>'STEM A','gender'=>'MALE'],
  ['id'=>'S010','name'=>'LAMBOSO, DARREN STANLEY N','section'=>'STEM A','gender'=>'MALE'],
  ['id'=>'S011','name'=>'PRINCILLO, KRESSH AERON DELOS REYES','section'=>'STEM A','gender'=>'MALE'],
  ['id'=>'S012','name'=>'QUEQUE, BRYAN JAKE E.','section'=>'STEM A','gender'=>'MALE'],
  ['id'=>'S013','name'=>'RAMOS, MERNANDO C.','section'=>'STEM A','gender'=>'MALE'],
  ['id'=>'S014','name'=>'RILLERA, PAOLO ENRICO C.','section'=>'STEM A','gender'=>'MALE'],
  ['id'=>'S015','name'=>'TAPEL, KRYST RUVIC C.','section'=>'STEM A','gender'=>'MALE'],
  // Female
  ['id'=>'S016','name'=>'AMARILE, CHARYZ ANNE B.','section'=>'STEM A','gender'=>'FEMALE'],
  ['id'=>'S017','name'=>'ABDULLAH, SABRINA T.','section'=>'STEM A','gender'=>'FEMALE'],
  ['id'=>'S018','name'=>'BENDOY, RHIANA MARICH A.','section'=>'STEM A','gender'=>'FEMALE'],
  ['id'=>'S019','name'=>'BIANCA, VENICE CACHUELA','section'=>'STEM A','gender'=>'FEMALE'],
  ['id'=>'S020','name'=>'BORCELO, BLESS BYSHEE O','section'=>'STEM A','gender'=>'FEMALE'],
  ['id'=>'S021','name'=>'DOMINGO, VEYONCE LOUISE SNOW C.','section'=>'STEM A','gender'=>'FEMALE'],
  ['id'=>'S022','name'=>'DURAN, LEYANNA AAYESSA C.','section'=>'STEM A','gender'=>'FEMALE'],
  ['id'=>'S023','name'=>'GARCIA, ANDREA BEATRIZ ANDANG','section'=>'STEM A','gender'=>'FEMALE'],
  ['id'=>'S024','name'=>'GUIAMAI, QUENSYBEL D.','section'=>'STEM A','gender'=>'FEMALE'],
  ['id'=>'S025','name'=>'HERRERA, BERNADETTE EUNICE B.','section'=>'STEM A','gender'=>'FEMALE'],
  ['id'=>'S026','name'=>'JUANINO, PRINCESS MARIEL BULAT-OG','section'=>'STEM A','gender'=>'FEMALE'],
  ['id'=>'S027','name'=>'LUMASAG, JAMELA KYLE MASOCO','section'=>'STEM A','gender'=>'FEMALE'],
  ['id'=>'S028','name'=>'MANATAD, FREYJA MAY ANDRADE','section'=>'STEM A','gender'=>'FEMALE'],
  ['id'=>'S029','name'=>'MATILDE, RAIN ANDREA Q.','section'=>'STEM A','gender'=>'FEMALE'],
  ['id'=>'S030','name'=>'MORALES, HYACINTH LEE CANDELON','section'=>'STEM A','gender'=>'FEMALE'],
  ['id'=>'S031','name'=>'PELAGIO, CLAWIE RICCI B.','section'=>'STEM A','gender'=>'FEMALE'],
  ['id'=>'S032','name'=>'RABAGO, NATALIE KYLE MAGBANUA','section'=>'STEM A','gender'=>'FEMALE'],
  ['id'=>'S033','name'=>'SAGARINO, KRIZELLE KATE N.','section'=>'STEM A','gender'=>'FEMALE'],
  ['id'=>'S034','name'=>'SOTO, ANGEL MAE T.','section'=>'STEM A','gender'=>'FEMALE'],
  ['id'=>'S035','name'=>'TABLIZO, EMARY JAN U.','section'=>'STEM A','gender'=>'FEMALE'],
  ['id'=>'S036','name'=>'TUBAO, JULIENNE CLAIRE P.','section'=>'STEM A','gender'=>'FEMALE'],
  ['id'=>'S037','name'=>'YATAN, PHOEMELA A.','section'=>'STEM A','gender'=>'FEMALE'],
];

if($_SERVER['REQUEST_METHOD'] === 'GET' && php_sapi_name() !== 'cli'){
  echo "<h2>Students (STEM A)</h2>";
  echo "<table border=1 cellpadding=6 cellspacing=0>";
  echo "<tr><th>ID</th><th>Name</th><th>Section</th><th>Gender</th></tr>";
  foreach($students as $s){
    echo '<tr><td>'.htmlspecialchars($s['id']).'</td><td>'.htmlspecialchars($s['name']).'</td><td>'.htmlspecialchars($s['section']).'</td><td>'.htmlspecialchars($s['gender']).'</td></tr>';
  }
  echo '</table>';
  echo '<p>Use the student ID as the QR content (e.g., S001). To generate a QR image for printing, use any online QR generator and set the data to the ID.</p>';
  exit;
}

return $students;
