<?php

namespace App\Http\Controllers\Concerns;

use App\Models\User;

trait ResolvesCurrentUser
{
    protected function currentUser(): User
    {
        return User::query()->firstOrCreate(
            ['email' => 'participante@percepcoes.test'],
            [
                'name' => 'Participante da Jornada',
                'password' => 'password',
            ],
        );
    }
}
