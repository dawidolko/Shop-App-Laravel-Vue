<?php

/*
 * How an order travels: sample rules of the sample shop, shown on the product page, in the cart and in the checkout.
 * "days" are working days, "free_from" is the value of the products from which the delivery costs nothing.
 */
return [
    'delivery' => [
        'courier' => ['name' => 'Courier to the door', 'days' => [1, 2], 'price' => 9.00, 'free_from' => 100],
        'point' => ['name' => 'Parcel point', 'days' => [2, 3], 'price' => 5.00, 'free_from' => 100],
    ],
];
