<?php

$db = new PDO('mysql:host=127.0.0.1;port=3306;dbname=bagistoshop', 'root', '');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

echo "=== Creating Sample Data for Bagisto ===\n\n";

// Create sample orders as guest orders
echo "Creating sample orders...\n";
$cols = ['increment_id', 'status', 'channel_id', 'is_guest', 'customer_email', 'customer_first_name', 'customer_last_name', 'base_currency_code', 'order_currency_code', 'grand_total', 'base_grand_total', 'sub_total', 'base_sub_total', 'tax_amount', 'base_tax_amount', 'shipping_amount', 'base_shipping_amount', 'shipping_method', 'total_item_count', 'total_qty_ordered', 'created_at', 'updated_at'];
for ($i = 1; $i <= 5; $i++) {
    $sql = "INSERT INTO orders (" . implode(", ", $cols) . ") VALUES (" . str_repeat("?, ", count($cols)-1) . "?)";
    $vals = [
        1000 + $i,
        'pending',
        1,
        1,  // is_guest = true
        'guest@example.com',
        'Guest',
        'User',
        'USD',
        'USD',
        100*$i,
        100*$i,
        90*$i,
        90*$i,
        10*$i,
        10*$i,
        0,
        0,
        'flatrate_flat_shipping',
        1,
        1,
        date('Y-m-d H:i:s'),
        date('Y-m-d H:i:s')
    ];
    $stmt = $db->prepare($sql);
    $stmt->execute($vals);
}
echo "Done: " . $db->query("SELECT COUNT(*) FROM orders")->fetchColumn() . " orders\n";

echo "\n=== Summary ===\n";
echo "Customers: " . $db->query("SELECT COUNT(*) FROM customers")->fetchColumn() . "\n";
echo "Orders: " . $db->query("SELECT COUNT(*) FROM orders")->fetchColumn() . "\n";
echo "Products: " . $db->query("SELECT COUNT(*) FROM products")->fetchColumn() . "\n";
echo "Categories: " . $db->query("SELECT COUNT(*) FROM categories")->fetchColumn() . "\n";
echo "\n=== Done! ===\n";