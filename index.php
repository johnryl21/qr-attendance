<?php
// index.php - QR Attendance System with Modal & Design
date_default_timezone_set('Asia/Manila');

// STUDENT LIST (ID is QR content)
$students = [
  ['id'=>'S001','name'=>'ACEBES, POUVANEX G.','section'=>'STEM A'],
  ['id'=>'S002','name'=>'ACHARON, LEO FRANCO R.','section'=>'STEM A'],
  ['id'=>'S003','name'=>'ALCARIA, AARON ACE R.','section'=>'STEM A'],
  ['id'=>'S004','name'=>'ANG, ANDREW LABAY','section'=>'STEM A'],
  ['id'=>'S005','name'=>'ANTIC, ETHAN ADRIAN ROYERAS','section'=>'STEM A'],
  ['id'=>'S006','name'=>'BARRIENTOS, SAMUEL EUGENE DAVE LAUDE','section'=>'STEM A'],
  ['id'=>'S007','name'=>'BORROMEO, LANCE ALBERT J.','section'=>'STEM A'],
  ['id'=>'S008','name'=>'COMETA, ANDREW JAMES L.','section'=>'STEM A'],
  ['id'=>'S009','name'=>'GORNEZ, VINCE DOMINIC DIVA','section'=>'STEM A'],
  ['id'=>'S010','name'=>'LAMBOSO, DARREN STANLEY N','section'=>'STEM A'],
  ['id'=>'S011','name'=>'PRINCILLO, KRESSH AERON DELOS REYES','section'=>'STEM A'],
  ['id'=>'S012','name'=>'QUEQUE, BRYAN JAKE E.','section'=>'STEM A'],
  ['id'=>'S013','name'=>'RAMOS, MERNANDO C.','section'=>'STEM A'],
  ['id'=>'S014','name'=>'RILLERA, PAOLO ENRICO C.','section'=>'STEM A'],
  ['id'=>'S015','name'=>'TAPEL, KRYST RUVIC C.','section'=>'STEM A'],
  ['id'=>'S016','name'=>'AMARILE, CHARYZ ANNE B.','section'=>'STEM A'],
  ['id'=>'S017','name'=>'ABDULLAH, SABRINA T.','section'=>'STEM A'],
  ['id'=>'S018','name'=>'BENDOY, RHIANA MARICH A.','section'=>'STEM A'],
  ['id'=>'S019','name'=>'BIANCA, VENICE CACHUELA','section'=>'STEM A'],
  ['id'=>'S020','name'=>'BORCELO, BLESS BYSHEE O','section'=>'STEM A'],
  ['id'=>'S021','name'=>'DOMINGO, VEYONCE LOUISE','section'=>'STEM A'],
  ['id'=>'S022','name'=>'DURAN, LEYANNA AAYESSA C.','section'=>'STEM A'],
  ['id'=>'S023','name'=>'GARCIA, ANDREA BEATRIZ ANDANG','section'=>'STEM A'],
  ['id'=>'S024','name'=>'GUIAMAI, QUENSYBEL D.','section'=>'STEM A'],
  ['id'=>'S025','name'=>'HERRERA, BERNADETTE EUNICE B.','section'=>'STEM A'],
  ['id'=>'S026','name'=>'JUANINO, PRINCESS MARIEL BULAT-OG','section'=>'STEM A'],
  ['id'=>'S027','name'=>'LUMASAG, JAMELA KYLE MASOCO','section'=>'STEM A'],
  ['id'=>'S028','name'=>'MANATAD, FREYJA MAY ANDRADE','section'=>'STEM A'],
  ['id'=>'S029','name'=>'MATILDE, RAIN ANDREA Q.','section'=>'STEM A'],
  ['id'=>'S030','name'=>'MORALES, HYACINTH LEE CANDELON','section'=>'STEM A'],
  ['id'=>'S031','name'=>'PELAGIO, CLAWIE RICCI B.','section'=>'STEM A'],
  ['id'=>'S032','name'=>'RABAGO, NATALIE KYLE MAGBANUA','section'=>'STEM A'],
  ['id'=>'S033','name'=>'SAGARINO, KRIZELLE KATE N.','section'=>'STEM A'],
  ['id'=>'S034','name'=>'SOTO, ANGEL MAE T.','section'=>'STEM A'],
  ['id'=>'S035','name'=>'TABLIZO, EMARY JAN U.','section'=>'STEM A'],
  ['id'=>'S036','name'=>'TUBAO, JULIENNE CLAIRE P.','section'=>'STEM A'],
  ['id'=>'S037','name'=>'YATAN, PHOEMELA A.','section'=>'STEM A'],
];

// RECEIVE QR POST FROM JS → VERIFY STUDENT (backend inside same file)
// RECEIVE QR POST FROM JS → VERIFY STUDENT (backend inside same file)
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])){
  $id = trim($_POST['id']);
  $mode = $_POST['mode'];

  // FIND STUDENT
  $found = null;
  foreach($students as $s){
    if($s['id'] === $id){
      $found = $s;
      break;
    }
  }

  if(!$found){
    echo json_encode(['success'=>false,'message'=>'Student not found']); 
    exit;
  }

  $now = new DateTime('now', new DateTimeZone('Asia/Manila'));
  $timeStr = $now->format('Y-m-d h:i:s A');
  $today = $now->format('Y-m-d');

  // DETERMINE STATUS
  $status = 'Unknown';
  if($mode === 'arrival'){
    $start = DateTime::createFromFormat('H:i','07:25', new DateTimeZone('Asia/Manila'));
    $end   = DateTime::createFromFormat('H:i','07:30', new DateTimeZone('Asia/Manila'));
    if($now >= $start && $now <= $end) $status = 'Present';
    elseif($now < $start) $status = 'Early';
    else $status = 'Late/Absent';
  } elseif($mode === 'dismissal'){
    $start = DateTime::createFromFormat('H:i','14:30', new DateTimeZone('Asia/Manila'));
    $end   = DateTime::createFromFormat('H:i','16:30', new DateTimeZone('Asia/Manila'));
    if($now >= $start && $now <= $end) $status = 'Timed Out';
    elseif($now < $start) $status = 'Early Dismissed';
    else $status = 'Late Out';
  }

  // SAVE LOG TO CSV ONLY IF NOT EXIST FOR TODAY & MODE
  $file = 'attendance.csv';
  $exists = false;
  if(file_exists($file)){
    $rows = array_map('str_getcsv', file($file));
    foreach($rows as $row){
      if(count($row) >= 6){
        if($row[0] === $id && $row[3] === $mode && strpos($row[4], $today) === 0){
          $exists = true;
          break;
        }
      }
    }
  } else {
    // create header if file doesn't exist
    $fp = fopen($file, 'a');
    fputcsv($fp, ['Student ID','Name','Section','Mode','Time','Status']);
    fclose($fp);
  }

  if(!$exists){
    $fp = fopen($file, 'a');
    fputcsv($fp, [$found['id'], $found['name'], $found['section'], $mode, $timeStr, $status]);
    fclose($fp);
  }

  echo json_encode([
    'success'=>true,
    'message'=>$exists ? 'Already scanned today ✅' : 'Attendance recorded ✅',
    'name'=>$found['name'],
    'section'=>$found['section'],
    'time'=>$timeStr,
    'status'=>$status
  ]);
  exit;
}

?>
<!doctype html>
<html>
<head>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.js"></script>
  <title>QR Attendance System</title>
</head>
<body class="bg-gray-100 flex flex-col items-center p-6">

  <h1 class="text-3xl font-bold text-blue-700 mb-4">📘 Attendance System (QR Code)</h1>
  <p class="text-gray-600 mb-6 text-center">Scan your QR at arrival and dismissal</p>

  <video id="video" class="rounded-lg shadow-lg border-4 border-blue-500"></video>

  <canvas id="canvas" class="hidden"></canvas>

  <select id="mode" class="mt-4 p-2 border rounded-lg">
    <option value="arrival">Morning Arrival (AM)</option>
    <option value="dismissal">Dismissal (PM)</option>
  </select>

  <button id="export" class="mt-4 bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
    Download Attendance File (CSV)
  </button>
  <a href="view_attendance.php" 
   class="mt-4 bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 inline-block">
   View Attendance Records
</a>


  <!-- MODAL START -->
  <div id="resultModal" class="fixed inset-0 bg-black bg-opacity-40 hidden flex justify-center items-center">
    <div class="bg-white w-96 rounded-2xl p-6 shadow-2xl">

      <h2 class="text-2xl font-bold text-blue-600 mb-4">Student Attendance Info</h2>

      <div id="modalContent" class="text-gray-700 space-y-2"></div>

      <button onclick="closeModal()" class="mt-4 w-full bg-blue-700 text-white py-2 rounded-lg hover:bg-blue-800">
        Close
      </button>

    </div>
  </div>

  <script>
  function closeModal(){
    const modal = document.getElementById('resultModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }

  const video = document.getElementById("video");
  const canvas = document.getElementById("canvas");
  const ctx = canvas.getContext("2d");
  const modalContent = document.getElementById("modalContent");
  const mode = document.getElementById("mode");

  navigator.mediaDevices.getUserMedia({ video: { facingMode: "environment" } })
  .then(stream => {
    video.srcObject = stream;
    video.setAttribute("playsinline", true);
    video.play();
    requestAnimationFrame(scanQR);
  });

  function scanQR(){
    if(video.readyState === video.HAVE_ENOUGH_DATA){
      canvas.height = video.videoHeight;
      canvas.width = video.videoWidth;
      ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
      const imgData = ctx.getImageData(0, 0, canvas.width, canvas.height);
      const qrCode = jsQR(imgData.data, imgData.width, imgData.height);
      if(qrCode){
        fetch("",{
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: "id=" + qrCode.data + "&mode=" + mode.value
        })
        .then(res => res.json())
        .then(data => {
          if(data.success){
            const modal = document.getElementById('resultModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            modalContent.innerHTML =
              `<p><b>Name:</b> ${data.name}</p>
               <p><b>Section:</b> ${data.section}</p>
               <p><b>Time Log:</b> ${data.time}</p>
               <p><b>Status:</b> <span class='text-red-600 font-bold'>${data.status}</span></p>`;
          }
        });
      }
    }
    requestAnimationFrame(scanQR);
  }

  document.getElementById("export").addEventListener("click", () => {
    window.location.href = "export.php";
  });
  </script>
  <!-- MODAL END -->

</body>
</html>
