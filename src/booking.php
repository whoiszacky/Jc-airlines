<?php
// booking.php
session_start();
require "db.php";
require __DIR__ . '/../vendor/autoload.php'; // Corrected path


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['flight_id'])) {
    $conn = getDbConnection();
    $flightId = (int)$_POST['flight_id'];

    // Fetch flight details
    $stmt = $conn->prepare("SELECT * FROM lennot WHERE LentoID = ?");
    $stmt->bind_param("i", $flightId);
    $stmt->execute();
    $result = $stmt->get_result();
    $flight = $result->fetch_assoc();

    $stmt->close();
    $conn->close();

    if (!$flight) {
        header('Location: index.php');
        exit;
    }

    // Send the ticket email
    if (isset($_POST['email'], $_POST['name'])) {
        $email = $_POST['email'];
        $name = $_POST['name'];

        // Send email using PHPMailer
        $mail = new PHPMailer(true);

        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com'; // Replace with your SMTP server
            $mail->SMTPAuth = true;
            $mail->Username = 'mohammedgacal7@gmail.com'; // Replace with your email
            $mail->Password = 'zfkqtptuwsbzmhdl'; 
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587; // Typically 587 for STARTTLS or 465 for SSL

            // Recipients
            $mail->setFrom('mohammedgacal7@gmail.com', 'JC Airlines'); // Sender email
            $mail->addAddress($email, $name); // Recipient email and name

            // Email content
            $mail->isHTML(true);
            $mail->Subject = 'Your Flight Ticket - JC Airlines';
$mail->Body = "
<html>
<head>
    <title>Your Flight Ticket</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
    </style>
</head>
<body style=\"font-family: 'Inter', Arial, sans-serif; background-color: #F9FAFB; color: #1F2937; margin: 0; padding: 20px; -webkit-font-smoothing: antialiased;\">
    <div style=\"max-width: 600px; margin: 0 auto; padding: 20px; background: white; border-radius: 16px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);\">
        <!-- Header -->
        <div style=\"text-align: center; background: linear-gradient(135deg,rgb(255, 255, 255), #1E40AF); border-radius: 16px 16px 0 0; padding: 30px;\">
            <img src=\"https://www.imghost.net/ib/ADOHl8RIWvewVMr_1732693060.png\" alt=\"JC Airlines\" style=\"width: 150px; margin-bottom: 15px;\">
            <h1 style=\"color: #FFFFFF; font-size: 28px; margin: 0; font-weight: 700;\">Booking Confirmed!</h1>
            <p style=\"color: rgba(255, 255, 255, 0.9); font-size: 16px; margin: 8px 0;\">Your journey to adventure begins now</p>
        </div>

        <!-- Flight Details -->
        <div style=\"padding: 30px;\">
            <h2 style=\"font-size: 20px; color: #0F172A; font-weight: 600; margin-bottom: 15px;\">Flight Details</h2>
            <div style=\"display: grid; grid-template-columns: 1fr 1fr; gap: 20px;\">
                <div>
                    <p style=\"color: #64748B; font-size: 14px; margin: 0 0 4px;\">Flight Number</p>
                    <p style=\"color: #1F2937; font-size: 16px; font-weight: 500; margin: 0;\">" . htmlspecialchars($flight['LentoID']) . "</p>
                </div>
                <div>
                    <p style=\"color: #64748B; font-size: 14px; margin: 0 0 4px;\">Destination</p>
                    <p style=\"color: #1F2937; font-size: 16px; font-weight: 500; margin: 0;\">" . htmlspecialchars($flight['Kaupunki']) . ", " . htmlspecialchars($flight['Kohdemaa']) . "</p>
                </div>
                <div>
                    <p style=\"color: #64748B; font-size: 14px; margin: 0 0 4px;\">Departure Time</p>
                    <p style=\"color: #1F2937; font-size: 16px; font-weight: 500; margin: 0;\">" . htmlspecialchars($flight['Aika']) . "</p>
                </div>
                <div>
                    <p style=\"color: #64748B; font-size: 14px; margin: 0 0 4px;\">Aircraft</p>
                    <p style=\"color: #1F2937; font-size: 16px; font-weight: 500; margin: 0;\">" . htmlspecialchars($flight['Kone']) . "</p>
                </div>
            </div>
        </div>

        <!-- Price Section -->
        <div style=\"text-align: center; background: linear-gradient(135deg, #059669, #047857); border-radius: 12px; padding: 20px; margin: 20px 0;\">
            <p style=\"color: rgba(255, 255, 255, 0.8); font-size: 14px; margin: 0;\">Total Price</p>
            <p style=\"color: white; font-size: 24px; margin: 5px 0 0; font-weight: 700;\">€" . number_format($flight['LipunHinta'], 2) . "</p>
        </div>

        <!-- Passenger Information -->
        <div style=\"padding: 30px 0; border-top: 1px solid #E5E7EB;\">
            <h2 style=\"font-size: 20px; color: #0F172A; font-weight: 600; margin-bottom: 15px;\">Passenger Information</h2>
            <p style=\"color: #1F2937; font-size: 16px; font-weight: 500; margin: 0;\">" . htmlspecialchars($name) . "</p>
        </div>

        <!-- Footer -->
        <div style=\"text-align: center; padding-top: 20px; border-top: 1px solid #E5E7EB;\">
            <p style=\"color: #64748B; font-size: 14px; margin: 0;\">Thank you for choosing <strong style=\"color: #1F2937;\">JC Airlines</strong>.</p>
            <p style=\"color: #64748B; font-size: 14px; margin: 5px 0;\">We’re excited to be part of your journey!</p>
            <div style=\"margin-top: 15px;\">
                <a href=\"#\" style=\"color: #2563EB; text-decoration: none; font-weight: 500;\">Visit our website</a>
                <span style=\"color: #CBD5E1; margin: 0 10px;\">|</span>
                <a href=\"#\" style=\"color: #2563EB; text-decoration: none; font-weight: 500;\">Contact support</a>
            </div>
        </div>
    </div>
</body>
</html>
";

            $mail->send();
            echo "<p>Email sent successfully to $email!</p>";
        } catch (Exception $e) {
            echo "<p>Failed to send email. Mailer Error: {$mail->ErrorInfo}</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Your Booking - JC Airlines</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">

<div class="container mx-auto px-6 py-12">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-xl p-8">
        <h1 class="text-3xl font-semibold text-center text-blue-700 mb-6">Complete Your Booking</h1>
                    <!-- Flight Ticket Style Details -->
      <div class="ticket-style">
                <div class="ticket-header mb-4">
                    <h2 class="font-semibold">Flight Details</h2>
                </div>
                <div class="ticket-body space-y-4">
                    <p><strong>Flight ID:</strong> <?php echo htmlspecialchars($flight['LentoID']); ?></p>
                    <p><strong>Destination:</strong> <?php echo htmlspecialchars($flight['Kaupunki']); ?>, <?php echo htmlspecialchars($flight['Kohdemaa']); ?></p>
                    <p><strong>Time:</strong> <?php echo htmlspecialchars($flight['Aika']); ?></p>
                    <p><strong>Aircraft:</strong> <?php echo htmlspecialchars($flight['Kone']); ?></p>
                    <p><strong>Price:</strong> €<?php echo number_format($flight['LipunHinta'], 2); ?></p>
                    <p><strong>Available Seats:</strong> <?php echo htmlspecialchars($flight['VapaatPaikat']); ?></p>
                </div>
                <div class="ticket-footer text-right">
                    <a href="#" class="text-blue-600 hover:underline">View More Details</a>
                </div>
            </div>
        
        <form action="booking.php" method="POST" class="space-y-6">
            <input type="hidden" name="flight_id" value="<?php echo htmlspecialchars($flightId); ?>">
            
            <!-- Full Name Field -->
            <div>
                <label for="name" class="block text-gray-700 font-medium mb-2">Full Name</label>
                <input type="text" id="name" name="name" required class="w-full p-3 border border-gray-300 rounded-lg">
            </div>
            
            <!-- Email Field -->
            <div>
                <label for="email" class="block text-gray-700 font-medium mb-2">Email</label>
                <input type="email" id="email" name="email" required class="w-full p-3 border border-gray-300 rounded-lg">
            </div>
            
            <!-- Get Ticket Button -->
            <div>
                <button type="submit" class="w-full py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 btn-hover">
                    Get Your Ticket
                </button>
            </div>
        </form>
    </div>
</div>

</body>
</html>