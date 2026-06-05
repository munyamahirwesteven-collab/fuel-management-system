<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    // Admin - User Management
    Route::prefix('admin')->group(function () {
        Route::livewire('users', 'pages::admin.users-index')->name('admin.users.index');
        Route::livewire('users/create', 'pages::admin.users-create')->name('admin.users.create');
        Route::livewire('users/{user}/edit', 'pages::admin.users-edit')->name('admin.users.edit');
    });

    // Fuel Stations
    Route::livewire('fuel-stations', 'pages::fuel-stations.index')->name('fuel-stations.index');
    Route::livewire('fuel-stations/create', 'pages::fuel-stations.create')->name('fuel-stations.create');
    Route::livewire('fuel-stations/{fuelStation}/edit', 'pages::fuel-stations.edit')->name('fuel-stations.edit');

    // Fuel Types
    Route::livewire('fuel-types', 'pages::fuel-types.index')->name('fuel-types.index');
    Route::livewire('fuel-types/create', 'pages::fuel-types.create')->name('fuel-types.create');
    Route::livewire('fuel-types/{fuelType}/edit', 'pages::fuel-types.edit')->name('fuel-types.edit');

    // Vehicles
    Route::livewire('vehicles', 'pages::vehicles.index')->name('vehicles.index');
    Route::livewire('vehicles/create', 'pages::vehicles.create')->name('vehicles.create');
    Route::livewire('vehicles/{vehicle}/edit', 'pages::vehicles.edit')->name('vehicles.edit');

    // Drivers
    Route::livewire('drivers', 'pages::drivers.index')->name('drivers.index');
    Route::livewire('drivers/create', 'pages::drivers.create')->name('drivers.create');
    Route::livewire('drivers/{driver}/edit', 'pages::drivers.edit')->name('drivers.edit');

    // Fuel Purchases
    Route::livewire('fuel-purchases', 'pages::fuel-purchases.index')->name('fuel-purchases.index');
    Route::livewire('fuel-purchases/create', 'pages::fuel-purchases.create')->name('fuel-purchases.create');
    Route::livewire('fuel-purchases/{fuelPurchase}/edit', 'pages::fuel-purchases.edit')->name('fuel-purchases.edit');

    // Fuel Stock Monitoring
    Route::livewire('fuel-stocks', 'pages::fuel-stocks.index')->name('fuel-stocks.index');

    // Fuel Distribution (Issues)
    Route::livewire('fuel-issues', 'pages::fuel-issues.index')->name('fuel-issues.index');
    Route::livewire('fuel-issues/create', 'pages::fuel-issues.create')->name('fuel-issues.create');
    Route::livewire('fuel-issues/{fuelIssue}/edit', 'pages::fuel-issues.edit')->name('fuel-issues.edit');

    // Fuel Consumption Tracking
    Route::livewire('fuel-consumption', 'pages::fuel-consumption.index')->name('fuel-consumption.index');
    Route::livewire('fuel-consumption/create', 'pages::fuel-consumption.create')->name('fuel-consumption.create');

    // Fuel Refill Requests
    Route::livewire('fuel-requests', 'pages::fuel-requests.index')->name('fuel-requests.index');
    Route::livewire('fuel-requests/create', 'pages::fuel-requests.create')->name('fuel-requests.create');
    Route::livewire('fuel-requests/{fuelRequest}/edit', 'pages::fuel-requests.edit')->name('fuel-requests.edit');

    // Vehicle Maintenance
    Route::livewire('maintenance', 'pages::maintenance.index')->name('maintenance.index');
    Route::livewire('maintenance/create', 'pages::maintenance.create')->name('maintenance.create');
    Route::livewire('maintenance/{maintenanceRecord}/edit', 'pages::maintenance.edit')->name('maintenance.edit');

    // Reports
    Route::livewire('reports', 'pages::reports.index')->name('reports.index');
    Route::livewire('reports/daily-consumption', 'pages::reports.daily-consumption')->name('reports.daily-consumption');
    Route::livewire('reports/monthly', 'pages::reports.monthly')->name('reports.monthly');
    Route::livewire('reports/vehicle-performance', 'pages::reports.vehicle-performance')->name('reports.vehicle-performance');
    Route::livewire('reports/cost-analysis', 'pages::reports.cost-analysis')->name('reports.cost-analysis');
    Route::livewire('reports/stock', 'pages::reports.stock')->name('reports.stock');

    // Settings
    Route::livewire('settings/app', 'pages::settings.index')->name('settings.index');
});

require __DIR__.'/settings.php';
