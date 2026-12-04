<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Enregistrer les fonctions mathématiques manquantes dans SQLite
        // pour supporter la formule de Haversine utilisée par le scope nearby().
        if (DB::connection()->getDriverName() === 'sqlite') {
            $pdo = DB::connection()->getPdo();
            $pdo->sqliteCreateFunction('radians', fn ($deg) => deg2rad((float) $deg), 1);
            $pdo->sqliteCreateFunction('cos', fn ($val) => cos((float) $val), 1);
            $pdo->sqliteCreateFunction('sin', fn ($val) => sin((float) $val), 1);
            $pdo->sqliteCreateFunction('acos', fn ($val) => acos(max(-1, min(1, (float) $val))), 1);
        }
    }
}
