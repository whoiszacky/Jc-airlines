<?php

header('Content-Type: text/html; charset=UTF-8');

// Database connection configuration
$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "jc-airlines";
$port = 3307;

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, $port);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// Fetch unique countries and cities
function getOptions($conn, $column) {
    $sql = "SELECT DISTINCT $column FROM lennot";
    $result = $conn->query($sql);
    $options = [];
    while ($row = $result->fetch_assoc()) {
        $options[] = $row[$column];
    }
    return $options;
}

// Fetch flight search results
function searchFlights($conn, $country = '', $city = '') {
    $sql = "SELECT * FROM lennot WHERE 1=1";
    $params = [];
    if ($country) {
        $sql .= " AND Kohdemaa = ?";
        $params[] = $country;
    }
    if ($city) {
        $sql .= " AND Kaupunki = ?";
        $params[] = $city;
    }

    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $types = str_repeat('s', count($params));
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    return $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JC Airlines - Book Your Flight</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        /* Adding smooth tab underline animation */
a {
    position: relative;
    text-decoration: none;
}

a::before {
    content: '';
    position: absolute;
    width: 0;
    height: 2px;
    bottom: -2px;
    left: 0;
    background-color: #2563EB; /* Change the color as needed */
    transition: width 0.3s ease;
}

a:hover::before {
    width: 100%;
}

    </style>
</head>
<body class="bg-white text-gray-800"></body>
    <!-- Header Section -->
    <header class="text-black py-6">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <img src="/public/assets/jc-airline logo.svg" alt="JC Airlines Logo" class="h-16">
            <nav>
    <ul class="flex space-x-6">
        <li><a href="#" class="relative group hover:text-blue-600">Home</a></li>
        <li><a href="#" class="relative group hover:text-blue-600">Destinations</a></li>
        <li><a href="#" class="relative group hover:text-blue-600">Contact</a></li>
    </ul>
</nav>

        </div>
    </header>

    <!-- Hero Section -->
    <div class="flex  justify-center">
    <section 
        class="bg-cover bg-center" 
        style="background-image: url('/public/assets/cto.jpg'); height: 682px; width: 1112px; background-size: contain; background-repeat: no-repeat;">
    </section>
</div>


    <!-- Booking Form Section -->
    <section id="booking" class="pb-16">
        <div class="container mx-auto px-4">
        
            <div class="bg-white shadow-lg rounded-lg p-8">
                <form action="" method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Country Selection -->
                    <div>
                        <label for="country" class="block text-gray-700 mb-2">Country</label>
                        <select name="country" id="country" class="w-full p-2 border rounded">
                            <option value="">All Countries</option>
                            <?php foreach (getOptions($conn, 'Kohdemaa') as $country): ?>
                                <option value="<?php echo htmlspecialchars($country); ?>">
                                    <?php echo htmlspecialchars($country); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- City Selection -->
                    <div>
                        <label for="city" class="block text-gray-700 mb-2">City</label>
                        <select name="city" id="city" class="w-full p-2 border rounded">
                            <option value="">All Cities</option>
                            <?php foreach (getOptions($conn, 'Kaupunki') as $city): ?>
                                <option value="<?php echo htmlspecialchars($city); ?>">
                                    <?php echo htmlspecialchars($city); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="self-end">
                        <button type="submit" class="bg-blue-600 text-white py-2 px-6 rounded-lg hover:bg-blue-700 w-full">
                            Search Flights
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Flight Results -->
    <?php if ($_SERVER['REQUEST_METHOD'] === 'GET' && (!empty($_GET['country']) || !empty($_GET['city']))): ?>
        <section class="py-16">
            <div class="container mx-auto px-4">
                <h3 class="text-2xl font-bold mb-4">Available Flights</h3>
                <div class="bg-white shadow-lg rounded-lg p-8">
                    <?php
                    $flights = searchFlights($conn, $_GET['country'] ?? '', $_GET['city'] ?? '');
                    if ($flights->num_rows > 0): ?>
                        <table class="table-auto w-full">
                            <thead>
                                <tr class="bg-gray-50 text-left">
                                    <th class="px-4 py-2">Flight ID</th>
                                    <th class="px-4 py-2">Country</th>
                                    <th class="px-4 py-2">City</th>
                                    <th class="px-4 py-2">Time</th>
                                    <th class="px-4 py-2">Aircraft</th>
                                    <th class="px-4 py-2 text-right">Price (€)</th>
                                    <th class="px-4 py-2 text-right">Seats</th>
                                    <th class="px-4 py-2 text-right">Action</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($flight = $flights->fetch_assoc()): ?>
                                    <tr class="border-t hover:bg-gray-50">
                                        <td class="px-4 py-2"><?php echo htmlspecialchars($flight['LentoID']); ?></td>
                                        <td class="px-4 py-2"><?php echo htmlspecialchars($flight['Kohdemaa']); ?></td>
                                        <td class="px-4 py-2"><?php echo htmlspecialchars($flight['Kaupunki']); ?></td>
                                        <td class="px-4 py-2"><?php echo htmlspecialchars($flight['Aika']); ?></td>
                                        <td class="px-4 py-2"><?php echo htmlspecialchars($flight['Kone']); ?></td>
                                        <td class="px-4 py-2 text-right"><?php echo number_format($flight['LipunHinta'], 2); ?></td>
                                        <td class="px-4 py-2 text-right"><?php echo $flight['VapaatPaikat']; ?></td>
                                        <td class="px-4 py-2 text-right">
                                        <?php if ($flight['VapaatPaikat'] > 0): ?>
                                          <form action="booking.php" method="POST">
                                              <input type="hidden" name="flight_id" value="<?php echo $flight['LentoID']; ?>">
                                              <button type="submit" 
                                                    class="bg-blue-500 text-white px-4 py-1 rounded hover:bg-green-600">
                                                Book Now
                                               </button>
                                           </form>
                                    <?php else: ?>
                                        <span class="text-red-500 font-medium">Sold Out</span>
                                    <?php endif; ?>
                                </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="text-gray-600">No flights found matching your criteria.</p>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="bg-blue-600 text-white py-6">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; 2024 JC Airlines. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>
