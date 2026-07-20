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
?>