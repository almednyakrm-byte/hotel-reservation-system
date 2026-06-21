<?php
// Session validation
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guests Management</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <header class="bg-gray-900 py-4">
        <nav class="container mx-auto flex justify-between">
            <a href="index.php" class="text-lg text-white">Home</a>
            <div class="flex items-center">
                <span class="text-lg text-white mr-4">Welcome, <?php echo $_SESSION['username']; ?></span>
                <a href="logout.php" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Logout</a>
            </div>
        </nav>
    </header>
    <main class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
        <h1 class="text-3xl text-gray-700 mb-4">Guests Management</h1>
        <div class="flex justify-between mb-4">
            <button id="add-new-item" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Add New Item</button>
            <input id="search-bar" type="text" placeholder="Search..." class="py-2 pl-10 text-sm text-gray-700">
        </div>
        <table id="guests-table" class="w-full table-auto">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Email</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody id="guests-tbody">
                <!-- Table data will be populated here -->
            </tbody>
        </table>
    </main>

    <!-- Modal for adding new item -->
    <div id="add-new-item-modal" class="fixed top-0 left-0 w-full h-full bg-black bg-opacity-50 flex items-center justify-center hidden">
        <div class="bg-white rounded-lg shadow-lg p-4 w-1/2">
            <h2 class="text-lg text-gray-700 mb-4">Add New Guest</h2>
            <form id="add-new-item-form">
                <div class="mb-4">
                    <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Name:</label>
                    <input id="name" type="text" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" required class="shadow appearance-none border rounded py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email:</label>
                    <input id="email" type="email" required class="shadow appearance-none border rounded py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Add</button>
                <button id="close-modal" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded ml-4">Cancel</button>
            </form>
        </div>
    </div>

    <script>
        // Fetch API to get guests list
        fetch('../backend/guests.php')
            .then(response => response.json())
            .then(data => {
                const guestsTable = document.getElementById('guests-tbody');
                data.forEach(guest => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${guest.name}</td>
                        <td>${guest.email}</td>
                        <td>
                            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="editGuest(${guest.id})">Edit</button>
                            <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded ml-4" onclick="deleteGuest(${guest.id})">Delete</button>
                        </td>
                    `;
                    guestsTable.appendChild(row);
                });
            });

        // Add new item form submission
        document.getElementById('add-new-item-form').addEventListener('submit', (e) => {
            e.preventDefault();
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            fetch('../backend/guests.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ name, email })
            })
                .then(response => response.json())
                .then(data => {
                    console.log(data);
                    // Update guests table
                    const guestsTable = document.getElementById('guests-tbody');
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${name}</td>
                        <td>${email}</td>
                        <td>
                            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="editGuest(${data.id})">Edit</button>
                            <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded ml-4" onclick="deleteGuest(${data.id})">Delete</button>
                        </td>
                    `;
                    guestsTable.appendChild(row);
                    // Close modal
                    document.getElementById('add-new-item-modal').classList.add('hidden');
                });
        });

        // Edit guest
        function editGuest(id) {
            // Open modal with prefilled data
            fetch(`../backend/guests.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('name').value = data.name;
                    document.getElementById('email').value = data.email;
                    document.getElementById('add-new-item-modal').classList.remove('hidden');
                    // Update form to send PUT request
                    document.getElementById('add-new-item-form').addEventListener('submit', (e) => {
                        e.preventDefault();
                        const name = document.getElementById('name').value;
                        const email = document.getElementById('email').value;
                        fetch(`../backend/guests.php?id=${id}`, {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({ name, email })
                        })
                            .then(response => response.json())
                            .then(data => {
                                console.log(data);
                                // Update guests table
                                const guestsTable = document.getElementById('guests-tbody');
                                const rows = guestsTable.children;
                                for (let i = 0; i < rows.length; i++) {
                                    if (rows[i].children[2].children[0].onclick.toString().includes(`editGuest(${id})`)) {
                                        rows[i].children[0].textContent = name;
                                        rows[i].children[1].textContent = email;
                                    }
                                }
                                // Close modal
                                document.getElementById('add-new-item-modal').classList.add('hidden');
                            });
                    });
                });
        }

        // Delete guest
        function deleteGuest(id) {
            fetch(`../backend/guests.php?id=${id}`, {
                method: 'DELETE'
            })
                .then(response => response.json())
                .then(data => {
                    console.log(data);
                    // Update guests table
                    const guestsTable = document.getElementById('guests-tbody');
                    const rows = guestsTable.children;
                    for (let i = 0; i < rows.length; i++) {
                        if (rows[i].children[2].children[1].onclick.toString().includes(`deleteGuest(${id})`)) {
                            rows[i].remove();
                        }
                    }
                });
        }

        // Search bar
        document.getElementById('search-bar').addEventListener('input', (e) => {
            const searchQuery = e.target.value.toLowerCase();
            const rows = document.getElementById('guests-tbody').children;
            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];
                const name = row.children[0].textContent.toLowerCase();
                const email = row.children[1].textContent.toLowerCase();
                if (name.includes(searchQuery) || email.includes(searchQuery)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });

        // Add new item button
        document.getElementById('add-new-item').addEventListener('click', () => {
            document.getElementById('add-new-item-modal').classList.remove('hidden');
        });

        // Close modal button
        document.getElementById('close-modal').addEventListener('click', () => {
            document.getElementById('add-new-item-modal').classList.add('hidden');
        });
    </script>
</body>
</html>