<?php

namespace App\Providers;

use App\Models\Customer;
use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\Pet;
use App\Models\Reservation;
use App\Models\Schedule;
use App\Models\Service;
use App\Models\User;
use App\Observers\ActivityLogObserver;
use App\Policies\MedicalRecordPolicy;
use App\Policies\ReservationPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Register policies
        Gate::define('viewAny-reservation', ReservationPolicy::class . '@viewAny');
        Gate::define('view-reservation', ReservationPolicy::class . '@view');
        Gate::define('create-reservation', ReservationPolicy::class . '@create');
        Gate::define('update-reservation', ReservationPolicy::class . '@update');
        Gate::define('delete-reservation', ReservationPolicy::class . '@delete');
        Gate::define('confirm-reservation', ReservationPolicy::class . '@confirm');

        Gate::define('viewAny-medical-record', MedicalRecordPolicy::class . '@viewAny');
        Gate::define('view-medical-record', MedicalRecordPolicy::class . '@view');
        Gate::define('create-medical-record', MedicalRecordPolicy::class . '@create');
        Gate::define('update-medical-record', MedicalRecordPolicy::class . '@update');
        Gate::define('delete-medical-record', MedicalRecordPolicy::class . '@delete');

        // Register observers
        Customer::observe(ActivityLogObserver::class);
        Pet::observe(ActivityLogObserver::class);
        Doctor::observe(ActivityLogObserver::class);
        Service::observe(ActivityLogObserver::class);
        Reservation::observe(ActivityLogObserver::class);
        MedicalRecord::observe(ActivityLogObserver::class);
        Schedule::observe(ActivityLogObserver::class);
        User::observe(ActivityLogObserver::class);
    }
}
