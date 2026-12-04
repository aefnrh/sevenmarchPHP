<?php

namespace App\Policies;

use App\Models\User;
use App\Models\MedicalRecord;

class MedicalRecordPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isDokter();
    }

    public function view(User $user, MedicalRecord $medicalRecord): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // Dokter hanya dapat melihat rekam medis yang ditangani dirinya
        return $user->isDokter() && $medicalRecord->doctor->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        // Hanya dokter yang dapat membuat rekam medis
        return $user->isDokter();
    }

    public function update(User $user, MedicalRecord $medicalRecord): bool
    {
        // Dokter hanya dapat mengupdate rekam medis miliknya
        // Admin tidak dapat mengubah diagnosis/hasil pemeriksaan
        return $user->isDokter() && $medicalRecord->doctor->user_id === $user->id;
    }

    public function delete(User $user, MedicalRecord $medicalRecord): bool
    {
        return false; // Rekam medis tidak boleh dihapus
    }
}