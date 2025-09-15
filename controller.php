<?php
include_once "model_employee.php";


if (isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = intval($_POST['id']);
    deleteEmployee($conn, $id);
    header("Location: view_employee.php");
    exit();
}

$member = new model_employee($conn);
$employees = getAllEmployee($conn);


if (isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = intval($_POST['id']);
    mysqli_query($conn, "DELETE FROM employee WHERE employee_id =$id");
    header("Location: view_employee.php");
    exit();
}

function createMember()
{
    global $conn;
    $member = new model_employee($conn);
    $member->full_name = $_POST['inputName'];
    $member->email = $_POST['inputEmail'];
    $member->createEmployee($member->conn, $member->full_name, $member->email, 0);
    header("Location: view_employee.php");
    exit();
}

if (isset($_POST['action']) && $_POST['action'] === 'regist') {
    createMember();
}

if (isset($_POST['action']) && $_POST['action'] === 'update'){
    
    $id = intval($_POST['id']);
    $name = $_POST['inputName'];
    $email = $_POST['inputEmail'];

    editEmployee($conn, $id, $name, $email);
        header("Location: view_employee.php");
        exit();
    }

    if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $employee = getEmployeeId($conn, $id);
    include "edit_employee.php";
    if (!$employee) {
        echo "Employee tidak ditemukan.";
        exit();
    }
    exit();
}


?>
