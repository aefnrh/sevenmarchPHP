<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Reservation;

class ReservationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Reservation $reservation): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // Dokter hanya dapat melihat reservasi yang ditugaskan kepadanya
        return $user->isDokter() && $reservation->doctor_id &&
            $reservation->doctor->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isDokter();
    }

    public function update(User $user, Reservation $reservation): bool
    {
        // Hanya admin yang dapat mengubah status reservasi
        return $user->isAdmin();
    }

    public function delete(User $user, Reservation $reservation): bool
    {
        return $user->isAdmin();
    }

    public function confirm(User $user): bool
    {
        return $user->isAdmin();
    }
}