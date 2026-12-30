<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DatabaseConnectionTest extends TestCase
{
    public function test_database_connection_uses_dedicated_testing_database(): void
    {
        $result = DB::selectOne('SELECT DATABASE() AS db');

        $this->assertSame('blog_laureats_test', $result->db);
    }
}
