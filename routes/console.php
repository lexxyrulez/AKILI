<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;

Artisan::command('app:admin {login : Username or phone number of an account that is already registered}', function (string $login) {
    $user = User::where('username', mb_strtolower(trim($login)))->orWhere('phone', User::normalisePhone($login))->first();

    if ($user === null) {
        $this->error('No account has that username or phone number. Register on the website first.');

        return 1;
    }

    $user->forceFill(['is_admin' => true])->save();
    $this->info("{$user->name} is now the super admin.");

    return 0;
})->purpose('Make a registered person the super admin');
