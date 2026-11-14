<?php

namespace Tests\Feature;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\Support\TestSchema;
use Tests\TestCase;

/**
 * Fails when tests/Support/TestSchema.php drifts from the seller app's quote_*
 * migrations (the source of truth). Set SKIP_SCHEMA_DRIFT=1 to skip, or
 * FLORANEPAL_SELLER_PATH to point at the seller repo (default: ../floranepal).
 */
class SchemaDriftTest extends TestCase
{
    public function test_test_schema_matches_seller_quote_migrations(): void
    {
        if (getenv('SKIP_SCHEMA_DRIFT') === '1') {
            $this->markTestSkipped('SKIP_SCHEMA_DRIFT=1');
        }

        $seller = getenv('FLORANEPAL_SELLER_PATH') ?: base_path('../floranepal');
        $dir = $seller.'/database/migrations';

        $this->assertDirectoryExists(
            $dir,
            "Seller repo migrations not found at {$dir}. Set FLORANEPAL_SELLER_PATH, or SKIP_SCHEMA_DRIFT=1 to skip."
        );

        $files = glob($dir.'/*_create_quote_*_table.php');
        sort($files);
        $this->assertCount(count(TestSchema::QUOTE_TABLES), $files, 'Unexpected set of seller quote_* migrations.');

        // Build the seller schema on a throwaway second in-memory connection.
        config(['database.connections.seller_schema' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '', 'foreign_key_constraints' => true]]);
        $original = DB::getDefaultConnection();
        DB::setDefaultConnection('seller_schema');
        try {
            foreach ($files as $file) {
                /** @var Migration $migration */
                $migration = require $file;
                $migration->up();
            }
            $fromSeller = $this->describe('seller_schema');
        } finally {
            DB::setDefaultConnection($original);
        }

        $fromHelper = $this->describe($original);

        $this->assertSame($fromSeller, $fromHelper, 'tests/Support/TestSchema.php has drifted from the seller quote_* migrations.');
    }

    private function describe(string $connection): array
    {
        $schema = Schema::connection($connection);
        $out = [];

        foreach (TestSchema::QUOTE_TABLES as $table) {
            $columns = collect($schema->getColumns($table))
                ->map(fn ($c) => [$c['name'], $c['type_name'], $c['nullable'], $c['default'], $c['auto_increment']])
                ->all();

            $indexes = collect($schema->getIndexes($table))
                ->map(fn ($i) => [implode(',', $i['columns']), $i['unique'], $i['primary']])
                ->sort()->values()->all();

            $fks = collect($schema->getForeignKeys($table))
                ->map(fn ($f) => [implode(',', $f['columns']), $f['foreign_table'], implode(',', $f['foreign_columns']), $f['on_delete']])
                ->sort()->values()->all();

            $out[$table] = compact('columns', 'indexes', 'fks');
        }

        return $out;
    }
}
