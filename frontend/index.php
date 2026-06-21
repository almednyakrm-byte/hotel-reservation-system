<?php
// Check if user is authenticated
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
    <title>Hotel Reservation System</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #1a1d23;
        }
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="flex justify-between items-center p-4 bg-indigo-900">
        <h1 class="text-3xl text-white font-bold">Hotel Reservation System</h1>
        <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">Logout</button>
    </div>
    <div class="flex justify-center items-center p-4 bg-indigo-900">
        <div class="glassmorphism-card w-1/2 p-4">
            <h2 class="text-2xl text-white font-bold mb-4">Welcome, <?php echo $_SESSION['username']; ?></h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-indigo-800 p-4 rounded">
                    <h3 class="text-lg text-white font-bold mb-2">Total Rooms</h3>
                    <p id="total-rooms" class="text-2xl text-white font-bold"></p>
                </div>
                <div class="bg-indigo-800 p-4 rounded">
                    <h3 class="text-lg text-white font-bold mb-2">Total Reservations</h3>
                    <p id="total-reservations" class="text-2xl text-white font-bold"></p>
                </div>
                <div class="bg-indigo-800 p-4 rounded">
                    <h3 class="text-lg text-white font-bold mb-2">Total Customers</h3>
                    <p id="total-customers" class="text-2xl text-white font-bold"></p>
                </div>
            </div>
            <div class="mt-4">
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='rooms.php'">Manage Rooms</button>
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded ml-4" onclick="location.href='reservations.php'">Manage Reservations</button>
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded ml-4" onclick="location.href='customers.php'">Manage Customers</button>
            </div>
        </div>
    </div>

    <script>
        // Fetch stats dynamically via API calls
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('total-rooms').innerText = data.total_rooms;
                document.getElementById('total-reservations').innerText = data.total_reservations;
                document.getElementById('total-customers').innerText = data.total_customers;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code assumes you have a PHP file named `api/stats.php` that returns a JSON object with the stats. You'll need to create this file and implement the API call to fetch the stats.


<?php
// api/stats.php

// Connect to database
$conn = mysqli_connect('localhost', 'username', 'password', 'database');

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Query to fetch stats
$query = "SELECT COUNT(*) as total_rooms, COUNT(*) as total_reservations, COUNT(*) as total_customers FROM rooms, reservations, customers";

// Execute query
$result = mysqli_query($conn, $query);

// Fetch data
$data = array();
while ($row = mysqli_fetch_assoc($result)) {
    $data['total_rooms'] = $row['total_rooms'];
    $data['total_reservations'] = $row['total_reservations'];
    $data['total_customers'] = $row['total_customers'];
}

// Close connection
mysqli_close($conn);

// Return JSON object
echo json_encode($data);
?>


This code assumes you have a database named `database` with tables `rooms`, `reservations`, and `customers`. You'll need to modify the query to match your database schema.

Remember to replace the placeholders (`username`, `password`, `database`) with your actual database credentials.