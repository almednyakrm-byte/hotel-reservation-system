**list_rooms.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rooms</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios@0.21.1/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.4.10/dist/sweetalert2.all.min.js"></script>
</head>
<body>
    <div class="container mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <a href="index.php" class="text-lg font-bold">Back to Index</a>
            <div class="flex items-center">
                <span class="text-lg font-bold"><?= $_SESSION['username'] ?></span>
                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded ml-4" onclick="location.href='logout.php'">Logout</button>
            </div>
        </div>
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold">Rooms</h2>
            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="openModal()">Add New Item</button>
        </div>
        <div class="flex justify-between items-center mb-4">
            <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 bg-gray-100 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" placeholder="Search...">
            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">Search</button>
        </div>
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr>
                    <th class="border border-gray-300 px-4 py-2">ID</th>
                    <th class="border border-gray-300 px-4 py-2">Name</th>
                    <th class="border border-gray-300 px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody id="records">
                <?php
                // Fetch records from backend
                $response = axios.get('../backend/rooms.php');
                $records = $response.data;
                foreach ($records as $record) {
                    ?>
                    <tr>
                        <td class="border border-gray-300 px-4 py-2"><?= $record['id'] ?></td>
                        <td class="border border-gray-300 px-4 py-2"><?= $record['name'] ?></td>
                        <td class="border border-gray-300 px-4 py-2">
                            <button class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded" onclick="editRecord(<?= $record['id'] ?>)">Edit</button>
                            <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded ml-2" onclick="deleteRecord(<?= $record['id'] ?>)">Delete</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Modal -->
    <div id="modal" class="hidden fixed top-0 left-0 w-full h-full flex justify-center items-center">
        <div class="bg-white p-4 rounded-lg shadow-md">
            <h2 class="text-lg font-bold mb-4">Add New Item</h2>
            <form id="form">
                <div class="mb-4">
                    <label for="name" class="block text-sm font-bold mb-2">Name:</label>
                    <input type="text" id="name" class="w-full p-2 pl-10 text-sm text-gray-700 bg-gray-100 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" placeholder="Name" pattern="[A-Za-z\u0600-\u06FF0-9\s]+">
                </div>
                <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="addRecord()">Add</button>
            </form>
        </div>
    </div>

    <script>
        // Open modal
        function openModal() {
            document.getElementById('modal').classList.remove('hidden');
        }

        // Close modal
        function closeModal() {
            document.getElementById('modal').classList.add('hidden');
        }

        // Add record
        function addRecord() {
            const name = document.getElementById('name').value;
            if (name === '') {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Please enter a name',
                });
                return;
            }
            axios.post('../backend/rooms.php', {
                name: name,
            })
            .then(response => {
                const records = document.getElementById('records');
                const newRecord = document.createElement('tr');
                newRecord.innerHTML = `
                    <td class="border border-gray-300 px-4 py-2">${response.data.id}</td>
                    <td class="border border-gray-300 px-4 py-2">${response.data.name}</td>
                    <td class="border border-gray-300 px-4 py-2">
                        <button class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded" onclick="editRecord(${response.data.id})">Edit</button>
                        <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded ml-2" onclick="deleteRecord(${response.data.id})">Delete</button>
                    </td>
                `;
                records.appendChild(newRecord);
                closeModal();
            })
            .catch(error => {
                console.error(error);
            });
        }

        // Edit record
        function editRecord(id) {
            axios.get(`../backend/rooms.php?id=${id}`)
            .then(response => {
                const name = response.data.name;
                document.getElementById('name').value = name;
                document.getElementById('modal').classList.remove('hidden');
                document.getElementById('form').addEventListener('submit', event => {
                    event.preventDefault();
                    const newName = document.getElementById('name').value;
                    axios.put(`../backend/rooms.php?id=${id}`, {
                        name: newName,
                    })
                    .then(response => {
                        const records = document.getElementById('records');
                        const record = records.querySelector(`tr:nth-child(${id + 1})`);
                        record.querySelector('td:nth-child(2)').innerHTML = response.data.name;
                        closeModal();
                    })
                    .catch(error => {
                        console.error(error);
                    });
                });
            })
            .catch(error => {
                console.error(error);
            });
        }

        // Delete record
        function deleteRecord(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: 'You will not be able to recover this record!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
            })
            .then((result) => {
                if (result.isConfirmed) {
                    axios.delete(`../backend/rooms.php?id=${id}`)
                    .then(response => {
                        const records = document.getElementById('records');
                        records.removeChild(records.querySelector(`tr:nth-child(${id + 1})`));
                    })
                    .catch(error => {
                        console.error(error);
                    });
                }
            });
        }

        // Search records
        function searchRecords() {
            const search = document.getElementById('search').value;
            axios.get(`../backend/rooms.php?search=${search}`)
            .then(response => {
                const records = document.getElementById('records');
                records.innerHTML = '';
                response.data.forEach(record => {
                    const newRecord = document.createElement('tr');
                    newRecord.innerHTML = `
                        <td class="border border-gray-300 px-4 py-2">${record.id}</td>
                        <td class="border border-gray-300 px-4 py-