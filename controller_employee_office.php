<?php
include_once "model_employee.php";
include_once "model_office.php";

// Ambil data employee beserta office
$employee_office = getEmployeeOffice($conn);

$employee_offices = [];
while ($row = mysqli_fetch_assoc($employee_office)) {
    $employee_offices[] = $row;
}

if ($_SERVER['REQUEST_METHOD']=== 'POST' && $_POST['action'] === 'remove_office'){
    $employee_id = intval($_POST['employee_id']);
    removeOffice($conn, $employee_id);
    header("Location: view_employee_office.php");
    exit();
}

if (isset($_POST['action']) && $_POST['action'] === 'update'){
    
    $id = intval($_POST['id']);
    $name = $_POST['inputName'];
    $alamat = $_POST['inputAlamat'];
    $kota = $_POST['inputKota'];
    $telp = $_POST['inputTelp'];

    editEmployeeOffice($conn, $id, $name, $alamat, $kota, $telp);
        header("Location: view_office.php");
        exit();
    }


if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'update_office'){
    $employee_id = intval($_POST['employee_id']);
    $office_id = intval($_POST['office_id']);
    editEmployeeOffice($conn, $employee_id, $office_id);
    header("Location: view_employee_office.php");
    exit();
}


?>