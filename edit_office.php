<?php
include_once "model_office.php";
?>


<!DOCTYPE html>
<html lang="en">
<script src="https://cdn.tailwindcss.com"></script>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Office</title>
</head>

<body class="bg-gray-100 p-6">
    <div class="max-w-md mx-auto bg-white shadow-lg rounded-lg p-6">
        <h2 class="text-2xl font-bold mb-4">Edit Office</h2>

        <form method="POST" action="controller_office.php">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?php echo $office['office_id']; ?>">

            <div class="mb-4">
                <label class="block text-gray-700">Nama</label>
                <input type="text" name="inputName"
                    value="<?php echo ($office['name']); ?>"
                    class="w-full border rounded p-2" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Email</label>
                <input type="text" name="inputAlamat"
                    value="<?php echo ($office['alamat']); ?>"
                    class="w-full border rounded p-2" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Kota</label>
                <input type="text" name="inputKota"
                    value="<?php echo ($office['kota']); ?>"
                    class="w-full border rounded p-2" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Telp</label>
                <input type="text" name="inputTelp"
                    value="<?php echo ($office['no_telp']); ?>"
                    class="w-full border rounded p-2" required>
            </div>

            <div class="flex justify-between">
                <a href="view_office.php"
                    class="bg-gray-400 text-white px-4 py-2 rounded">Cancel</a>
                <button type="submit"
                    class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
            </div>
        </form>
    </div>
</body>

</html>