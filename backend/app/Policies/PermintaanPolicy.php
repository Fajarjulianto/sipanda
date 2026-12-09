<?php

namespace App\Policies;

use App\Enums\PeranUser;
use App\Enums\StatusPermintaan;
use App\Models\Permintaan;
use App\Models\User;

class PermintaanPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Permintaan $permintaan): bool
    {
        return match ($user->peran) {
            PeranUser::Admin => true,
            PeranUser::Developer => $permintaan->developer_id === $user->id,
            PeranUser::Operator => $permintaan->perangkat_daerah_id === $user->perangkat_daerah_id,
        };
    }

    public function create(User $user): bool
    {
        return $user->peran === PeranUser::Operator && $user->perangkat_daerah_id !== null;
    }

    public function update(User $user, Permintaan $permintaan): bool
    {
        return $user->peran === PeranUser::Operator
            && $permintaan->perangkat_daerah_id === $user->perangkat_daerah_id
            && $permintaan->status === StatusPermintaan::Diajukan;
    }

    public function delete(User $user, Permintaan $permintaan): bool
    {
        return $this->update($user, $permintaan);
    }

    public function verify(User $user, Permintaan $permintaan): bool
    {
        return $user->peran === PeranUser::Admin
            && $permintaan->status === StatusPermintaan::Diajukan;
    }

    public function tolak(User $user, Permintaan $permintaan): bool
    {
        return $this->verify($user, $permintaan);
    }

    public function setujui(User $user, Permintaan $permintaan): bool
    {
        return $user->peran === PeranUser::Admin
            && $permintaan->status === StatusPermintaan::Diverifikasi;
    }

    public function kerjakan(User $user, Permintaan $permintaan): bool
    {
        return $user->peran === PeranUser::Developer
            && $permintaan->developer_id === $user->id
            && $permintaan->status === StatusPermintaan::Disetujui;
    }

    public function selesaikan(User $user, Permintaan $permintaan): bool
    {
        return $user->peran === PeranUser::Developer
            && $permintaan->developer_id === $user->id
            && $permintaan->status === StatusPermintaan::Dikerjakan;
    }

    public function catatProgres(User $user, Permintaan $permintaan): bool
    {
        return $user->peran === PeranUser::Developer
            && $permintaan->developer_id === $user->id;
    }
}
