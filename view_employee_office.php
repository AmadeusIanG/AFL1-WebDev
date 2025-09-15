<?php include_once "controller_employee_office.php"; ?>
<!DOCTYPE html>
<html lang="en">
<script src="https://cdn.tailwindcss.com"></script>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee - Office</title>
</head>
<body class="bg-gray-100">
    <nav class = "flex flex-row p-3 gap-4 justify-center text-xl bg-blue-500 text-white shadow-lg sticky z-40">
        
        <a href='view_employee.php'>Employee</a>
        <a href='view_office.php'>Office</a>
        <a href='view_employee_office.php'>Employee-Office</a>
    </nav>
    <h2 class="text-2xl font-bold mb-4 justify-center flex p-4 ">Employee - Office List</h2>
    <div class="flex flex-col justify-between bg-gray-200 p-3">
        <table border="1" cellspacing="0" cellpadding="8" class="bg-white shadow-lg rounded-lg">
            <tr class="bg-gray-200">
                <th>No</th>
                <th>Employee Name</th>
                <th>Email</th>
                <th>Office</th>
                <th>Location</th>
                <th>Delete</th>
            </tr>
            <?php
            $no = 1;
            foreach ($employee_offices as $row) {
                echo "<tr>";
                echo "<td >$no</td>";
                echo "<td>{$row['full_name']}</td>";
                echo "<td>{$row['email']}</td>";
                echo "<td>" . ($row['office_name'] ?? '-') . "</td>";
                echo "<td>" . ($row['location'] ?? '-') . "</td>";
                echo "<td>
                    <form method='POST' action='controller_employee_office.php' onsubmit='return confirm(\"Remove office from this employee?\")'>        
                    <input type='hidden' name='action' value='remove_office'>
                        <input type='hidden' name='employee_id' value='{$row['employee_id']}'>
                        <button type='submit'  class='bg-red-500 text-white px-2 py-1 rounded'>Remove </button>
                        </form>
                    </td>";
                echo "</tr>";
                $no++;


                
            }
            ?>

            
        </table>
    </div>
    <div class="mt-8 bg-white p-4 rounded shadow max-w-md mx-auto">
    <form method="POST" action="controller_employee_office.php" class="flex flex-col gap-4">
        <input type="hidden" name="action" value="update_office">
        <label>
            Employee:
            <select name="employee_id" class="border rounded p-2 w-full" required>
                <?php foreach(getAllEmployee($conn) as $emp): ?>
                    <option value="<?= $emp['employee_id'] ?>"><?= ($emp['full_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            Office:
            <select name="office_id" class="border rounded p-2 w-full" required>
                <?php foreach(getAllOffice($conn) as $off): ?>
                    <option value="<?= $off['office_id'] ?>"><?= ($off['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">SAVE</button>
    </form>
    </div>
</body>
</html>