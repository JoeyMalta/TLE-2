<?php

namespace Tests\Unit;

use App\Models\LoginCode;
use Tests\TestCase;

// Voorbeeld van een unit test: we testen één stukje logica, zonder database.
class LoginCodeTest extends TestCase
{
    public function test_nieuwe_code_is_geldig(): void
    {
        $code = new LoginCode(['code' => '123456', 'expires_at' => now()->addMinutes(15)]);

        $this->assertTrue($code->isValid());
    }

    public function test_verlopen_code_is_niet_geldig(): void
    {
        $code = new LoginCode(['code' => '123456', 'expires_at' => now()->subMinute()]);

        $this->assertFalse($code->isValid());
    }

    public function test_gebruikte_code_werkt_niet_nog_een_keer(): void
    {
        $code = new LoginCode([
            'code' => '123456',
            'expires_at' => now()->addMinutes(15),
            'used_at' => now(),
        ]);

        $this->assertFalse($code->isValid());
    }
}
