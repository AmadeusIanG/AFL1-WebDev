<?php


include_once "model_office.php";

$offices = getAllOffice($conn);

if (isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = intval($_POST['id']);
    mysqli_query($conn, "DELETE FROM office WHERE office_id =$id");
    header("Location: view_office.php");
    exit();
}

if (isset($_POST['action']) && $_POST['action'] === 'update'){
    
    $id = intval($_POST['id']);
    $name = $_POST['inputName'];
    $alamat = $_POST['inputAlamat'];
    $kota = $_POST['inputKota'];
    $telp = $_POST['inputTelp'];

    editOffice($conn, $id, $name, $alamat, $kota, $telp);
        header("Location: view_office.php");
        exit();
    }

    if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $office = getOfficeId($conn, $id);
    include "edit_office.php";
    if (!$office) {
        echo "Office tidak ditemukan.";
        exit();
    }
    exit();
}

?>