<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('data:copy-sqlite-to-mysql', function () {
    $src = DB::connection('sqlite_source');
    $dst = DB::connection('mysql');

    $tablesInOrder = [
        'users',
        'aircraft',
        'employees',
        'gates',
        'flights',
        'gate_maintenance_windows',
        'flight_gate_assignments',
        'turnaround_tasks',
        'passenger_manifests',
        'security_incidents',
        'lost_items',
        'custom_alerts',
    ];

    $tableExists = function ($conn, $table) {
        try {
            return $conn->getSchemaBuilder()->hasTable($table);
        } catch (\Throwable $e) {
            return false;
        }
    };

    $this->info('Starting copy from SQLite to MySQL...');
    $dst->statement('SET FOREIGN_KEY_CHECKS=0');

    foreach ($tablesInOrder as $table) {
        if (! $tableExists($src, $table) || ! $tableExists($dst, $table)) {
            $this->warn("Skipping table: {$table} (missing in source or destination)");
            continue;
        }

        $this->info("Processing table: {$table}");
        $dst->table($table)->truncate();

        $batch = [];
        $batchSize = 1000;

        $src->table($table)->orderByRaw('1')
            ->chunk(1000, function ($rows) use (&$batch, $batchSize, $dst, $table, $tablesInOrder, $src) {
                foreach ($rows as $row) {
                    $batch[] = (array) $row;
                    if (count($batch) >= $batchSize) {
                        $dst->table($table)->insert($batch);
                        $batch = [];
                    }
                }
            });

        if (! empty($batch)) {
            $dst->table($table)->insert($batch);
        }

        $this->info("Copied table: {$table}");
    }

    $dst->statement('SET FOREIGN_KEY_CHECKS=1');
    $this->info('✅ Data copy completed.');
})->purpose('Copy existing records from SQLite file into MySQL');
