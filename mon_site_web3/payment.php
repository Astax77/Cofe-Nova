<?php
session_start();

// Example cart if you don't have it yet
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [
        "Arabica" => ["price" => 190.99, "quantity" => 2],
        "Robusta" => ["price" => 180.99, "quantity" => 1]
    ];
}

// Calculate total
$totalPrice = 0;
foreach ($_SESSION['cart'] as $product => $info) {
    $totalPrice += $info['price'] * $info['quantity'];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Page de Paiement</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f3ef;
            padding: 50px;
        }
        .cart-container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        h2 { text-align: center; color: #6b3e26; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }
        .total {
            font-size: 1.2em;
            font-weight: bold;
            text-align: right;
            margin-top: 20px;
        }
        .pay-btn {
            display: block;
            width: 100%;
            padding: 15px;
            background-color: #6b3e26;
            color: white;
            font-size: 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 20px;
        }
        .pay-btn:hover {
            background-color: #a0522d;
        }
        .pay-btn {
    display: block;
    width: 100%;
    padding: 15px;
    background-color: #6b3e26;
    color: white;
    font-size: 18px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    margin-top: 20px;
    text-align: center;
    text-decoration: none;
}
.pay-btn:hover {
    background-color: #a0522d;
}

    </style>
</head>
<body>

<div class="cart-container">
    <h2>Votre Panier</h2>
    <table>
        <thead>
            <tr>
                <th>Produit</th>
                <th>Prix Unitaire (MAD)</th>
                <th>Quantité</th>
                <th>Sous-total (MAD)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($_SESSION['cart'] as $product => $info): ?>
            <tr>
                <td><?php echo htmlspecialchars($product); ?></td>
                <td><?php echo number_format($info['price'], 2); ?></td>
                <td><?php echo intval($info['quantity']); ?></td>
                <td><?php echo number_format($info['price'] * $info['quantity'], 2); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="total">Total: <?php echo number_format($totalPrice, 2); ?> MAD</div>

    <form method="post" action="process_payment.php">
        <input type="hidden" name="total" value="<?php echo $totalPrice; ?>">
<a href="payment.html?total=<?php echo urlencode($totalPrice); ?>" class="pay-btn">Payer Maintenant</a>

    </form>
</div>

</body>
</html>
