<?php
function getAllStudents(){
    if (isset($_SESSION["students"])) {
        return $_SESSION["students"];
    }
    else{
        return [];
    }
}
function statusBadge($score){
    if($score >= 50){
        return '<span class="badge badge-success">Pass</span>';
    }
    else{
        return '<span class="badge badge-danger">Fail</span>';
    }
    
}
function calcStats(){
    $students = getAllStudents();
    $total = count($students);
    $sum = 0;
    $passCount=0;
    if ($total === 0){
        return ["total" => 0,"average" => 0, "pass" => 0, "fail" => 0];
    }
    foreach ($students as $student){
        $sum += $student["score"];
        if($student["score"]>= 50){
            $passCount++;
        }
    }
    $average = round($sum/$total, 2);
    $failCount = $total - $passCount;
    return [
        "total" => $total,
        "average" => $average,
        "pass" => $passCount,
        "fail" => $failCount
    ];
}
?>