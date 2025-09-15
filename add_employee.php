<!DOCTYPE html>
<html lang="en">

<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Employees</title>
</head>

<body class="bg-gray-100 font-sans">
    
    <div class="flex justify-center pt-12 mb-6">
        <h1 class="text-4xl font-bold text-gray-800 bg-white border-b-4 border-blue-500 px-6 py-3 rounded-lg shadow-md">
            Tambah Karyawan Baru
        </h1>
    </div>

    <div class="flex justify-center p-4">
        <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md border border-gray-200">
            <form method ='POST' action ='controller.php'>
                <div class="mb-5">
                    <label for="nama" class="form-label text-lg font-medium text-gray-700">Nama</label>
                    <input type="text" class="form-control mt-1 p-3 w-full border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" name="inputName" placeholder="Masukkan nama lengkap">
                </div>

                <div class="mb-5">
                    <label for="alamat" class="form-label text-lg font-medium text-gray-700">Email</label>
                    <input type="text" class="form-control mt-1 p-3 w-full border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" name="inputEmail" placeholder="Masukkan alamat">
                </div>
                
                <div class="flex justify-end">
                    <button type="submit" name=action value='regist' class="btn btn-primary bg-blue-600 text-white font-semibold py-3 px-6 rounded-lg hover:bg-blue-700 transition duration-300 ease-in-out">
                        Daftar
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>

</html>