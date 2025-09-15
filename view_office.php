<?php include_once "controller_office.php"; ?>

<!DOCTYPE html>
<html lang="en">
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee List</title>
</head>
<body>
    <nav class = "flex flex-row p-3 gap-4 justify-center text-xl bg-blue-500 text-white shadow-lg sticky z-40 rounded_lg">
        <a href='view_employee.php'>Employee</p>
        <a href='view_office.php'>Office</p>
        <a href='view_employee_office.php'>Employee-Office</p>
    </nav>
    <div class="flex flex-col justify-between bg-gray-200 p-3">
        <table border='1' cellspacing='0' cellpadding='8' class="bg-white shadow-lg rounded-lg">
            <tr class="bg-gray-100">
                <th>No</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Kota</th>
                <th>Telp</th>
                <th>Update</th>
                <th>Delete</th>
                
            </tr>
                <?php

                $no = 1;
                foreach($offices as $office){
                    echo "<tr>";
                    echo "<td> {$no} </td>";
                    echo "<td>{$office['name']}</td>";
                    echo "<td>{$office['alamat']}</td>";
                    echo "<td>{$office['kota']}</td>";
                    echo "<td>{$office['no_telp']}</td>";

                    echo "<td>
                    <a href='controller_office.php?id={$office['office_id']}' class='bg-blue-500 rounded-lg py-1 px-3 text-white'>Edit</a>
                    </td>";

                    echo "<td>
                        <form method='POST' action ='controller.php' onsubmit='return confirm(\"yakin hapus ?\")'>
                        <input type='hidden' name = 'id' value = {$office['office_id']}>
                        <input type='hidden' name ='action' value ='delete'>
                        <button type='submit'class='bg-red-500 rounded-lg py-1 px-3'>Delete</button>
                        </form>
                        </td>";
                            $no++;
                    echo "</tr>";
                }
                ?>
        </table>
            <!-- <tr>
                <td>1</td>
                <td>Amadeus Ian Gunadi</td>
                <td>amadeusiangunadi@gmail.com</td>
                <td><button class="bg-blue-500 rounded-lg py-1 px-3">Edit</button></td>
                <td><button class="bg-red-500 rounded-lg py-1 px-3">Delete</button></td>
            </tr>
            <tr>
                <td>1</td>
                <td>Amadeus Ian Gunadi</td>
                <td>amadeusiangunadi@gmail.com</td>
                <td><button class="bg-blue-500 rounded-lg py-1 px-3">Edit</button></td>
                <td><button class="bg-red-500 rounded-lg py-1 px-3">Delete</button></td>
            </tr> -->
        <!-- <div class="flex flex-row p-3 gap-4 text-xl bg-gray-200 border-black">
            <p>No</p>
            <p>1</p>
            <p>2</p>
            <p>3</p>
        </div>
        <div class="flex flex-col p-3 gap-4 text-xl bg-gray-200 w-[25%]">
            <p>Employee</p>
            <p>Amadeus IG</p>
            <p>Louie NC</p>
            <p>Louis YS</p>
        </div>
        <div class="flex flex-col p-3 gap-4 text-xl bg-gray-200 w-[25%]">
            <p>Employee</p>
            <p>Amadeus IG</p>
            <p>Louie NC</p>
            <p>Louis YS</p>
        </div>
        <div class="flex flex-col p-3 gap-4 text-xl bg-gray-200 w-[25%]">
            <p>Employee</p>
            <p>Amadeus IG</p>
            <p>Louie NC</p>
            <p>Louis YS</p>
        </div> -->
        <!-- <div class="flex flex-col p-3 gap-4 text-xl bg-gray-200">
            <div class="flex flex-row gap-3">
                <button class="bg-blue-500 rounded-lg py-1 px-3">Edit</button>
                <button class="bg-red-500 rounded-lg py-1 px-3">Delete</button>
            </div>
            <div class="flex flex-row gap-3">
                <button class="bg-blue-500 rounded-lg py-1 px-3">Edit</button>
                <button class="bg-red-500 rounded-lg py-1 px-3">Delete</button>
            </div>
            <div class="flex flex-row gap-3">
                <button class="bg-blue-500 rounded-lg py-1 px-3">Edit</button>
                <button class="bg-red-500 rounded-lg py-1 px-3">Delete</button>
            </div>
            <div class="flex flex-row gap-3">
                <button class="bg-blue-500 rounded-lg py-1 px-3">Edit</button>
                <button class="bg-red-500 rounded-lg py-1 px-3">Delete</button>
            </div>
        </div> -->
    </div>
    
</body>
</html>
