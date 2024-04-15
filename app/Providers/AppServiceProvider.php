<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Paginator::defaultView('pagination::tailwind');

        // Retrieve secrets using your custom helper function
        $secrets = getSecret();
        $dbHost = $secrets['DB_HOST'];
        $dbDatabase = $secrets['Search_DATABASE'];
        $dbUsername = $secrets['Search_DB_USERNAME'];
        $dbPassword = $secrets['Search_DB_PASSWORD'];

        // Set environment variables
        putenv("DB_HOST=$dbHost");
        putenv("DB_DATABASE=$dbDatabase");
        putenv("DB_USERNAME=$dbUsername");
        putenv("DB_PASSWORD=$dbPassword");

        // Optionally, you can also set these values in Laravel's configuration
        config(['database.connections.mysql.host' => $dbHost]);
        config(['database.connections.mysql.database' => $dbDatabase]);
        config(['database.connections.mysql.username' => $dbUsername]);
        config(['database.connections.mysql.password' => $dbPassword]);
    }
}
