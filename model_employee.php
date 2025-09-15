<?php

$conn = mysqli_connect("localhost", "root", "", "afl1_webdev");
class model_employee {
    public $id;
    public $full_name;
    public $email;
    public $office_id;
    public $conn;


    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function createEmployee($conn, $name, $email, $office_id) 
    {
        $sql = "INSERT INTO employee (full_name, email) values('$name', '$email')";
        return mysqli_query($this->conn, $sql);
    }
}

//     if ($conn->connect_error) {
//     die("Koneksi gagal: " . $conn->connect_error);
// } else {
//     echo "Koneksi berhasil!";
// }
//$select_mahasiswa = "SELECT * FROM users";

// $update_mahasiswa = "UPDATE * ;
//$delete_mahasiswa = "DELETE * FROM employee where full_name = Amadeus Ian";

function getAllEmployee($conn)
{
    $result = mysqli_query($conn, "SELECT * FROM employee");
    $employees = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $employees[] = $row;
    }
    return $employees;
}

function deleteEmployee($conn, $id)
{
    mysqli_query($conn, "DELETE FROM employee WHERE employee_id = $id");
}

function editEmployee($conn, $id, $full_name, $email)
{
    mysqli_query($conn, "UPDATE employee SET full_name ='$full_name', email =' $email' WHERE employee_id = '$id'");
}

function getEmployeeId($conn, $id){
    $result = mysqli_query($conn, "SELECT * FROM employee WHERE employee_id = $id" );
    return mysqli_fetch_assoc($result);
}
function getEmployeeOffice($conn){
    $query = "SELECT e.employee_id, e.full_name, e.email, o.name AS office_name, o.kota AS location
        FROM employee e
        LEFT JOIN office o ON e.office_id = o.office_id";
    $result = mysqli_query($conn, $query);
    return $result;
}

function removeOffice($conn, $employee_id){
    mysqli_query($conn, "UPDATE employee SET office_id = NULL WHERE employee_id = $employee_id");
}

function editEmployeeOffice($conn, $employee_id, $office_id){
    mysqli_query($conn, "UPDATE employee SET office_id = '$office_id' WHERE employee_id ='$employee_id'");
}

