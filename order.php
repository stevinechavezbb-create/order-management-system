<?php
session_start();
if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$prices = [
    'Coffee' => 50,
    'Sandwich' => 80,
    'Juice' => 40,
];

$result = '';
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item = $_POST['item'] ?? '';
    $qty = intval($_POST['qty'] ?? 0);
    if($item === '' || $qty <= 0) {
        $result = '<p style="color:red;">Please choose an item and quantity &gt; 0.</p>';
    } else {
        $total = $prices[$item] * $qty;
        // store order in session history
        if(!isset($_SESSION['orders'])) $_SESSION['orders'] = [];
        $_SESSION['orders'][] = [
            'user' => $_SESSION['user'],
            'item' => $item,
            'qty' => $qty,
            'total' => $total,
            'time' => date('Y-m-d H:i:s')
        ];
        $result = "<h3>Order Summary</h3>
        Item: ".htmlspecialchars($item)."<br>
        Quantity: ".htmlspecialchars($qty)."<br>
        Total Price: <strong>".htmlspecialchars($total)."</strong><br>
        <p><a href="order.php">Place another order</a></p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Order System</title></head>
<body>
    <h2>Order System</h2>
    <p>Logged in as: <strong><?php echo htmlspecialchars($_SESSION['user']); ?></strong> | <a href="dashboard.php">Dashboard</a> | <a href="logout.php">Logout</a></p>

    <?php echo $result; ?>

    <form method="POST">
        Item:
        <select name="item">
            <?php foreach($prices as $k=>$p): ?>
                <option value="<?php echo htmlspecialchars($k); ?>"><?php echo htmlspecialchars($k . ' - ' . $p); ?></option>
            <?php endforeach; ?>
        </select><br><br>
        Quantity: <input type="number" name="qty" min="1" value="1" required><br><br>
        <input type="submit" value="Order">
    </form>

    <h3>Your Order History (this session)</h3>
    <?php if(!empty($_SESSION['orders'])): ?>
        <table border="1" cellpadding="6" cellspacing="0">
            <tr><th>Time</th><th>User</th><th>Item</th><th>Qty</th><th>Total</th></tr>
            <?php foreach(array_reverse($_SESSION['orders']) as $o): ?>
                <tr>
                    <td><?php echo htmlspecialchars($o['time']); ?></td>
                    <td><?php echo htmlspecialchars($o['user']); ?></td>
                    <td><?php echo htmlspecialchars($o['item']); ?></td>
                    <td><?php echo htmlspecialchars($o['qty']); ?></td>
                    <td><?php echo htmlspecialchars($o['total']); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>No orders yet.</p>
    <?php endif; ?>
</body>
</html>