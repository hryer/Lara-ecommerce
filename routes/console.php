<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
| demo:init - run by the container entrypoint. Waits for the database, then
| installs the schema and demo data if the database has no tables yet;
| otherwise only applies pending migrations.
*/
Artisan::command('demo:init {--timeout=60}', function () {
    $deadline = time() + (int) $this->option('timeout');
    while (true) {
        try {
            DB::connection()->getPdo();
            break;
        } catch (\Throwable $e) {
            if (time() >= $deadline) {
                $this->error('Database not reachable: '.$e->getMessage());

                return 1;
            }
            $this->line('Waiting for the database...');
            sleep(2);
        }
    }

    // Only look at this app's own database: getTables() without a schema
    // lists every database the user can see.
    if (count(Schema::getTables(DB::connection()->getDatabaseName())) === 0) {
        $this->info('Empty database: installing schema and demo data.');
        $this->call('migrate', ['--force' => true, '--seed' => true]);
    } else {
        $this->call('migrate', ['--force' => true]);
    }

    return 0;
})->purpose('Prepare the demo database (migrate, seed when empty)');
