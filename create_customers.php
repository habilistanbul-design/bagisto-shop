<?php

require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Creating customers...\n";

// Create 10 customers
for ($i = 1; $i <= 10; $i++) {
    DB::table('customers')->insert([
        'id' => $i,
        'customer_group_id' => 1,
        'channel_id' => 1,
        'first_name' => 'Customer',
        'last_name' => (string)$i,
        'email' => 'customer' . $i . '@example.com',
        'phone' => '+1234567890' . $i,
        'is_verified' => 1,
        'status' => 1,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}

echo "Created " . DB::table('customers')->count() . " customers\n";
echo "Done!\n";