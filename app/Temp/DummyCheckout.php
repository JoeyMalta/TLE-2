<?php

// TEMP: dummy data for the demo. Delete this file once the real database is ready.

namespace App\Temp;

class DummyCheckout
{
    public static function order(): array
    {
        $order = [
            'number' => 12345,
            'user' => 'Username',
            'items' => [
                ['name' => 'Jellyfish', 'price' => 10, 'seller' => 'Gary Fish', 'qty' => 1, 'image' => 'images/jellyfish.png'],
            ],
        ];
        $order['total'] = collect($order['items'])->sum(fn ($i) => $i['price'] * $i['qty']);

        return $order;
    }

    public static function methods(): array
    {
        return ['ideal', 'paypal', 'applepay', 'mastercard'];
    }
}
