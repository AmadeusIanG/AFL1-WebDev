<?php

$conn = mysqli_connect("localhost", "root", "", "afl1_webdev");
class model_office
{
    public $id;
    public $name;
    public $alamat;
    public $kota;
    public $no_telp;
    public $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }
}
function getAllOffice($conn)
{
    $result = mysqli_query($conn, "SELECT * FROM office");
    $offices = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $offices[] = $row;
    }
    return $offices;
}

function deleteOffice($conn, $id)
{
    mysqli_query($conn, "DELETE FROM office WHERE office_id = $id");
}

function getOfficeId($conn, $id){
    $result = mysqli_query($conn, "SELECT * FROM office WHERE office_id = $id" );
    return mysqli_fetch_assoc($result);
}

function editOffice($conn, $id, $name, $alamat, $kota, $telp)
{
    mysqli_query($conn, "UPDATE office SET name ='$name', alamat =' $alamat', kota =' $kota', no_telp =' $telp' WHERE office_id = '$id'");
}

?>