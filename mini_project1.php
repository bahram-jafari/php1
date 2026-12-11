<?php
$studentname="M Haroon Faizi";
$ID="SE2026_40";
$subject="Web II";
$marks=95;
$attendance=100;


if($marks >= 90){
  $grade = "A+";
} elseif($marks >= 80){
  $grade = "B";
} elseif($marks >= 70){
  $grade = "C";
} elseif($marks >= 55){
  $grade = "D";
} else{
  $grade = "F";
}


if($marks >= 55 && $attendance >= 75){
  $result = "Passed";
}else{
  $result = "Failed";
}


if($attendance<75){
  $attendaceMessage = "Warning: Oops Illegible ";
}else{
  $attendaceMessage = "Congratulations: Eligible ";
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Card</title>
</head>
<style>
  body{
    background-color: #f2f2f2;
    font-family: Arial, Helvetica, sans-serif;
    padding: 30px;
  }

  .student{
    background: white;
    padding: 25px;
    margin-bottom: 30px;
    border-radius: 10px;
  }

h1{
  text-align: center;
}

table{
  width: 100%;
  border-collapse: collapse;
}

th, td{
  padding: 12px;
  border: 1px solid #ddd;
  text-align: left;
}

th{
  background-color: #333;
  color: white;
}

</style>

<body>
  <div class ="student">
    <h1>Student Result Card</h1>
    <table>
      <tr>
        <th>Student Name: </th>
        <td><?php echo $studentname; ?></td>
      </tr>
      <tr>
        <th>Student ID</th>
        <td><?php echo $ID; ?></td>
      </tr>
      <tr>
        <th>Subject: </th>
        <td><?php echo $subject; ?></td>
      </tr>
      <tr>
        <th>Marks: </th>
        <td><?php echo $marks; ?></td>
      </tr>
      <tr>
        <th>Grade: </th>
        <td><?php echo $grade; ?></td>
      </tr>
      <tr>
        <th>Attendance: </th>
        <td><?php echo $attendaceMessage . $attendance ?>%</td>
      </tr>
      <tr>
        <th>Result</th>
        <td><?php echo $result; ?></td>
      </tr>
    </table>
  </div>

</body>
</html>
