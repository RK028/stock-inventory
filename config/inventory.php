<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Low Stock Threshold
    |--------------------------------------------------------------------------
    |
    | A product whose stock_on_hand is at or below this number counts as
    | "low stock" (out-of-stock products included). Used by the
    | /api/products/low-stock endpoint and the product stock_status field.
    |
    */

    'low_stock_threshold' => (int) env('LOW_STOCK_THRESHOLD', 5),

];
