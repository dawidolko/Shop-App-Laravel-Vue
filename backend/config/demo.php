<?php

/*
 * The public demo (deploy/README.md). With DEMO_MODE on, App\Http\Middleware\DemoMode lets through only the writes
 * listed in "writes", so nobody can leave a name, an address, a card or a password; app:reset-demo starts the database
 * over every night. "orders" are the products a guest has already bought: id => number of pieces. DEMO_INDEX lets
 * search engines in.
 */
return [
    'enabled' => (bool) env('DEMO_MODE', false),
    'index' => (bool) env('DEMO_INDEX', false),
    'orders' => [6 => 1, 24 => 2, 26 => 1],
    'writes' => ['demo.login', 'logout', 'cart.add', 'cart.update', 'cart.remove', 'cart.buy'],
];
