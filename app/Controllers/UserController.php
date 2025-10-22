<?php

namespace App\Controllers;

use App\Models\User;

class UserController
{
    public function index()
    {

        $user = User::find(2);

        json_response([
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email
            ]
        ]);
    }

    public function store()
    {
        $newUser = User::create([
            'name' => 'Hridoy',
            'email' => 'hridoy@gmail.com',
            'password' => '123456',
        ]);

        $newUser->save();
        json_response(['data' => 'New User Created Successfully']);
    }
}

// We choose LSB because it:
// Gives us polymorphism → correct subclass is returned.
// Improves encapsulation → caller doesn’t need to know DB table.
// Enables object behavior → User is not just data, but has methods.
// Reduces human error → no hardcoding table names everywhere.