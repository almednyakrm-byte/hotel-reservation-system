**list_reservations.php**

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
    <title>Reservations</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/axios@0.27.2/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.4.10/dist/sweetalert2.all.min.js"></script>
</head>
<body class="bg-gray-100">
    <header class="bg-white shadow-md p-4">
        <nav class="flex justify-between">
            <a href="index.php" class="text-lg font-bold">Home</a>
            <div class="flex items-center">
                <p class="mr-4">Welcome, <?= $_SESSION['username'] ?></p>
                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="logout()">Logout</button>
            </div>
        </nav>
    </header>
    <main class="max-w-7xl mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Reservations</h1>
        <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="showModal()">Add New Item</button>
        <div class="mt-4">
            <input type="search" id="search" class="w-full p-2 mb-4" placeholder="Search...">
            <table class="w-full">
                <thead>
                    <tr>
                        <th class="px-4 py-2">ID</th>
                        <th class="px-4 py-2">Name</th>
                        <th class="px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody id="records">
                    <!-- Records will be populated here -->
                </tbody>
            </table>
        </div>
    </main>

    <!-- Modal -->
    <div id="modal" class="hidden fixed top-0 left-0 w-full h-full flex justify-center items-center">
        <div class="bg-white p-4 rounded shadow-md">
            <h2 class="text-lg font-bold mb-4">Add New Item</h2>
            <form id="form">
                <div class="mb-4">
                    <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Name:</label>
                    <input type="text" id="name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Name" pattern="[A-Za-z\u0600-\u06FF0-9\s]+">
                </div>
                <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" type="submit">Save</button>
            </form>
        </div>
    </div>

    <script>
        // Get modal element
        const modal = document.getElementById('modal');
        const form = document.getElementById('form');
        const searchInput = document.getElementById('search');
        const records = document.getElementById('records');

        // Show modal
        function showModal() {
            modal.classList.remove('hidden');
        }

        // Hide modal
        function hideModal() {
            modal.classList.add('hidden');
        }

        // Logout
        function logout() {
            axios.post('../backend/logout.php')
                .then(response => {
                    window.location.href = 'login.php';
                })
                .catch(error => {
                    console.error(error);
                });
        }

        // Get records from backend
        function getRecords() {
            axios.get('../backend/reservations.php')
                .then(response => {
                    const recordsHtml = response.data.records.map(record => `
                        <tr>
                            <td class="px-4 py-2">${record.id}</td>
                            <td class="px-4 py-2">${record.name}</td>
                            <td class="px-4 py-2">
                                <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="editRecord(${record.id})">Edit</button>
                                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(${record.id})">Delete</button>
                            </td>
                        </tr>
                    `).join('');
                    records.innerHTML = recordsHtml;
                })
                .catch(error => {
                    console.error(error);
                });
        }

        // Edit record
        function editRecord(id) {
            axios.get(`../backend/reservations.php?id=${id}`)
                .then(response => {
                    const record = response.data.record;
                    const nameInput = document.getElementById('name');
                    nameInput.value = record.name;
                    form.addEventListener('submit', event => {
                        event.preventDefault();
                        axios.put(`../backend/reservations.php?id=${id}`, { name: nameInput.value })
                            .then(response => {
                                getRecords();
                                hideModal();
                            })
                            .catch(error => {
                                console.error(error);
                            });
                    });
                    showModal();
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
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'No, cancel!'
            }).then(result => {
                if (result.isConfirmed) {
                    axios.delete(`../backend/reservations.php?id=${id}`)
                        .then(response => {
                            getRecords();
                        })
                        .catch(error => {
                            console.error(error);
                        });
                }
            });
        }

        // Add new record
        form.addEventListener('submit', event => {
            event.preventDefault();
            const nameInput = document.getElementById('name');
            axios.post('../backend/reservations.php', { name: nameInput.value })
                .then(response => {
                    getRecords();
                    hideModal();
                })
                .catch(error => {
                    console.error(error);
                });
        });

        // Search records
        searchInput.addEventListener('input', () => {
            const searchValue = searchInput.value.toLowerCase();
            const recordsHtml = Array.from(records.children).filter(record => {
                const recordValue = record.textContent.toLowerCase();
                return recordValue.includes(searchValue);
            }).map(record => record.outerHTML);
            records.innerHTML = recordsHtml.join('');
        });

        // Get records on page load
        getRecords();
    </script>
</body>
</html>


**reservations.php (backend)**

<?php
// Database connection
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get records
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM reservations WHERE id = '$id'";
    $result = $conn->query($query);
    $record = $result->fetch_assoc();
    echo json_encode(['record' => $record]);
} elseif (isset($_GET['search'])) {
    $search = $_GET['search'];
    $query = "SELECT * FROM reservations WHERE name LIKE '%$search%'";
    $result = $conn->query($query);
    $records = [];
    while ($row = $result->fetch_assoc()) {
        $records[] = $row;
    }
    echo json_encode(['records' => $records]);
} else {
    $query = "SELECT * FROM reservations";
    $result = $conn->query($query);
    $records = [];
    while ($row = $result->fetch_assoc()) {
        $records[] = $row;
    }
    echo json_encode(['records' => $records]);
}

// Add new record
if (isset($_POST['name'])) {
    $name = $_POST['name'];
    $query = "INSERT INTO reservations (name) VALUES ('$name')";
    $conn->query($query);
}

// Edit record
if (isset($_PUT['id']) && isset($_PUT['name'])) {
    $id = $_PUT['id'];
    $name = $_PUT['name'];
    $query = "UPDATE reservations SET name = '$name' WHERE id = '$id'";
    $conn->query($query);
}

// Delete record
if (isset($_DELETE['id'])) {
    $id = $_DELETE['id'];
    $query = "DELETE FROM reservations WHERE id = '$id'";
    $conn->query($query);
}

// Close connection
$conn->close();
?>

Note: This is a basic implementation and you should consider security and validation when working with user input and database queries.