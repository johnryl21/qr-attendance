<?php
// view_attendance.php
$file = 'attendance.csv';

// Handle deletion
if(isset($_GET['delete'])){
    $index = intval($_GET['delete']);
    if(file_exists($file)){
        $rows = file($file);
        if(isset($rows[$index])){ // delete correct line (no +1 needed if header included in $rows)
            unset($rows[$index]);
            file_put_contents($file, implode("", $rows));
        }
    }
    header("Location: view_attendance.php");
    exit;
}

// Load CSV data
$rows = [];
if(file_exists($file)){
    $rows = array_map('str_getcsv', file($file));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Attendance</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

<h1 class="text-3xl font-bold text-blue-700 mb-6">📋 Attendance Records</h1>

<table class="table-auto border-collapse border border-gray-400 w-full bg-white shadow-lg">
    <thead>
        <tr class="bg-blue-100">
            <th class="border px-4 py-2">#</th>
            <th class="border px-4 py-2">Student ID</th>
            <th class="border px-4 py-2">Name</th>
            <th class="border px-4 py-2">Section</th>
            <th class="border px-4 py-2">Mode</th>
            <th class="border px-4 py-2">Time</th>
            <th class="border px-4 py-2">Status</th>
            <th class="border px-4 py-2">Action</th>
        </tr>
    </thead>
    <tbody>
    <?php
    if(count($rows) > 1){ // has data
        foreach($rows as $i => $row){
            if($i == 0) continue; // skip header
            echo "<tr>";
            echo "<td class='border px-4 py-2'>".$i."</td>";
            foreach($row as $cell){
                echo "<td class='border px-4 py-2'>".$cell."</td>";
            }
            echo "<td class='border px-4 py-2 text-center'>
                    <a href='?delete=$i' class='bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700' 
                       onclick='return confirm(\"Are you sure you want to delete this record?\")'>
                       Delete
                    </a>
                  </td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td class='border px-4 py-2 text-center' colspan='8'>No records found</td></tr>";
    }
    ?>
    </tbody>
</table>

<br>
<div class="flex space-x-2">
    <a href="attendance.csv" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700" download>
        Download CSV
    </a>
    <a href="index.php" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
        Back to Index
    </a>
</div>

</body>
</html>
