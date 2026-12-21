<?php

return [
    // Online payment sirf tab enable karein jab aap ne asli payment gateway (JazzCash, Easypaisa, Stripe, etc.)
    // integrate kar liya ho. Jab tak false hai, checkout par online payment disabled rahegi.
    'online_payment_enabled' => env('ONLINE_PAYMENT_ENABLED', false),

    'tax_percent' => env('RESTAURANT_TAX_PERCENT', 16),

    'reservation_slots' => ['12:00','13:00','14:00','15:00','16:00','17:00','18:00','19:00','20:00','21:00','22:00'],
];
