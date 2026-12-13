
<?php

function currencyRate($country) {
    switch ($country) {
        case "India":
            return 83;
        case "UK":
            return 0.78;
        case "Japan":
            return 150;
        default:
            return 1;
    }
}

function getCurrencySymbol($country) {
    switch ($country) {
        case "India":
            return "₹";
        case "UK":
            return "£";
        case "Japan":
            return "¥";
        default:
            return "$";
    }
}

function taxCalculation($fare) {
    return $fare + ($fare * 0.18);
}

function calculateSeatCharge($seatType) {
    switch ($seatType) {
        case "Premium":
            return 100;
        case "Business":
            return 200;
        default:
            return 0;
    }
}

function calculateServiceCharge($services) {
    $charge = 0;

    foreach ($services as $service) {
        if ($service == "Meal") {
            $charge += 20;
        } elseif ($service == "Extra Baggage") {
            $charge += 35;
        }
    }

    return $charge;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $baseFare = (float) ($_POST["baseFare"] ?? 0);
    $seatType = $_POST["seatType"] ?? "Economy";
    $services = $_POST["services"] ?? [];
    $destination = $_POST["destination"] ?? "";
    $comments = trim($_POST["comments"] ?? "");

    $allowedCountries = ["India", "UK", "Japan"];
    $allowedSeats = ["Economy", "Premium", "Business"];
    $allowedServices = ["Meal", "Extra Baggage"];

    $error = "";

    if ($name == "") {
        $error = "Please enter passenger name.";
    } elseif ($baseFare <= 0) {
        $error = "Please enter a valid base fare.";
    } elseif (!in_array($destination, $allowedCountries)) {
        $error = "Please select a valid destination country.";
    } elseif (!in_array($seatType, $allowedSeats)) {
        $error = "Please select a valid seat type.";
    } elseif (count(array_diff($services, $allowedServices)) > 0) {
        $error = "Invalid additional service selected.";
    } else {

        // Calculate charges in USD
        $seatCharge = calculateSeatCharge($seatType);
        $serviceCharge = calculateServiceCharge($services);

        $fareInUSD = $baseFare + $seatCharge + $serviceCharge;

        // Convert USD into destination currency
        $rate = currencyRate($destination);
        $convertedFare = $fareInUSD * $rate;

        // Add 18% tax
        $tax = $convertedFare * 0.18;
        $finalTotal = taxCalculation($convertedFare);

        $symbol = getCurrencySymbol($destination);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>International Ticket Booking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>International Ticket Booking</h2>

    <form method="POST">

        <label>Passenger Name:</label>
        <input type="text" name="name" required>

        <label>Base Fare (USD):</label>
        <input type="number" name="baseFare" min="1" step="0.01" required>

        <label>Seat Type:</label>
        <select name="seatType" required>
            <option value="Economy">Economy</option>
            <option value="Premium">Premium</option>
            <option value="Business">Business</option>
        </select>

        <label>Additional Services:</label>
        <div class="options">
            <label>
                <input type="checkbox" name="services[]" value="Meal">
                Meal
            </label>

            <label>
                <input type="checkbox" name="services[]" value="Extra Baggage">
                Extra Baggage
            </label>
        </div>

        <label>Destination Country:</label>
        <select name="destination" required>
            <option value="">Select Country</option>
            <option value="India">India</option>
            <option value="UK">UK</option>
            <option value="Japan">Japan</option>
        </select>

        <label>Payment Password:</label>
        <input type="password" name="paymentPassword" required>

        <label>Comments:</label>
        <textarea name="comments" placeholder="Enter your comments"></textarea>

        <button type="submit">Calculate Ticket Fare</button>

    </form>

    <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>

        <?php if ($error != ""): ?>

            <div class="error">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php else: ?>

            <div class="result">

                <h3>International Booking Summary</h3>

                <p><b>Passenger Name:</b>
                    <?= htmlspecialchars($name) ?></p>

                <p><b>Destination:</b>
                    <?= htmlspecialchars($destination) ?></p>

                <p><b>Seat Type:</b>
                    <?= htmlspecialchars($seatType) ?></p>

                <p><b>Additional Services:</b>
                    <?= !empty($services)
                        ? htmlspecialchars(implode(", ", $services))
                        : "Not selected" ?>
                </p>

                <p><b>Comments:</b>
                    <?= htmlspecialchars($comments) ?></p>

                <hr>

                <p>Base Fare: $<?= number_format($baseFare, 2) ?></p>

                <p>Seat Charge: $<?= number_format($seatCharge, 2) ?></p>

                <p>Service Charge: $<?= number_format($serviceCharge, 2) ?></p>

                <p>Total Fare in USD: $<?= number_format($fareInUSD, 2) ?></p>

                <p>Exchange Rate: 1 USD = <?= $rate ?>
                    <?= htmlspecialchars($destination) ?> currency units</p>

                <p>Converted Fare:
                    <?= $symbol . number_format($convertedFare, 2) ?></p>

                <p>Tax (18%):
                    <?= $symbol . number_format($tax, 2) ?></p>

                <h3>Final Total:
                    <?= $symbol . number_format($finalTotal, 2) ?>
                </h3>

            </div>

        <?php endif; ?>

    <?php endif; ?>

</div>

</body>
</html>
