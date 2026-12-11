
<?php

$introduceThisPage = 'This is day1 excersizes <hr>';
echo $introduceThisPage;

//1-  Print 'Web Development II — Lecture 1'.
echo 'Web Development II — Lecture 1'.'<br>' . '<hr>';

//2-  Create variables for student name, age, semester and department.
//3- Use string concatenation.

$student_name = 'Nooraqa';
$age = 20;
$semester= 5;
$department ='Software Engineering';


$identicaiton = 'My name is '.$student_name . ' and i am '. $age
. ' years Old' . ' i am in semester '. $semester . ' in ' . $department .' department'.'<br>';

echo $identicaiton  . '<hr>';


//4- Change values and observe dynamic output.
$student_name = 'sohail';
$age = '23';
$semester = 3;
$department = 'Information Technology';

$identicaiton = 'My name is '.$student_name . ' and i am '. $age
. ' years Old' . ' i am in semester '. $semester . ' in ' . $department .' department'.'<br>';

echo $identicaiton . '<hr>';

//5- Create two numeric variables.
$number1 =3;
$number2 =2;
$result = $number1+$number2; 
echo $result . '<hr>';

//6- Calculate sum, difference, multiplication and division
echo 'operands = 3 and 2 <br>';
$sum = $number1+$number2;
$difference = $number1-$number2;
$multiplication = $number1*$number2;
$division = $number1/$number2;

echo 'sum = '.$sum . '<br> difference = '.$difference. '<br> multiplication = '.$multiplication . '<br> division = '.$division.'<hr>';

//7- Calculate remainder using %.

$remainder = $number1% $number2;
echo 'remainder = '.$remainder.'<hr>';

// 8- Create a $marks variable.
// Use if/elseif/else.
// Display Excellent, Good, Passed or Failed.
// Test boundary values such as 49, 50, 59, 60, 79 and 80.

$marks = 80;

if($marks >= 85){
    echo 'Excelent';
}elseif($marks >= 75){
    echo 'Good';
}elseif($marks >= 55){
    echo 'Passed';
}else{
    echo 'Failed';
};

echo '! Your mark is '.$marks.'<hr>';

// 9- Role Checker
// Create a $role variable.
// Use switch.
// Support admin, teacher, student and guest.
// Display a different dashboard message for each role.
// Test an unknown role.

$role ='teacher';
$role = 'staff';
switch($role){
    case 'admin':
        echo 'Administrator access';
    break;
    case 'teacher':
        echo 'Teacher access';
    break;
    case 'student':
        echo 'Student access';
    break;
    case 'Guest':
        echo 'Guest access';
    break;
    default:
    echo 'Unknow Role';
};

echo '<br>'.$role .'<hr>';


// 10- Simple Salary Descision
// Create salary and bonus variables.
// If salary meets a chosen threshold, apply a bonus.
// Calculate final salary.
// Display original salary, bonus and final salary.
// Test at least three values.

$salary = 15000;
$salary = 10000;
$salary = 28000;
$bonus = 0;
$final_summary ;
if($salary >= 18000){
    $bonus = 1000;
    $final_summary ='Your final summary is '. $salary + $bonus . ' and you have '.$bonus .' bonus';
    }elseif($salary >= 25000){
        $bonus = 1500;
        $final_summary ='Your final summary is '. $salary + $bonus . ' and you have '.$bonus .' bonus';
        }else{
            $final_summary ='Your final summary is '. $salary + $bonus . ' and you have '.$bonus .' bonus';
}
echo $final_summary
?>


</body>
</html>
