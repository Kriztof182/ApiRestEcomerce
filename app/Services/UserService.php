<?php

namespace  App\Services;

use App\Http\Requests\User\UpdateUserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class UserService
{

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {

            $user = User::create([
                'name' => $data['name'],
                'lastname' => $data['lastname'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => Hash::make($data['password']),
            ]);

            $clientRole = Role::find('CLIENT');
            if (!$clientRole) {
                throw new \Exception('El rol de cliente no existe');
            }
            $user->roles()->attach($clientRole->id);

            $token = JWTAuth::fromUser($user);
            return [
                'token' => 'Bearer ' . $token,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'lastname' => $user->lastname,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'image' => $user->image ? url($user->image) : $user->image,
                    'notification_token' => $user->notification_token,
                    'roles' => $user->roles->map(function ($role) {
                        return [
                            'id' => $role->id,
                            'name' => $role->name,
                            'route' => $role->image,
                        ];
                    }),
                ]
            ];
        });
    }
    public function login(array $data)
    {
        $user = User::where('email', $data['email'])->first();
        if (!$user || !hash::check($data['password'], $user->password)) {
            throw new \Exception('El usuario no existe y/o la contraseña es incorrecta');
        }
        $token = JWTAuth::fromUser($user);
        return [
            'token' => 'Bearer ' . $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'lastname' => $user->lastname,
                'email' => $user->email,
                'phone' => $user->phone,
                'image' => $user->image ? url($user->image) : $user->image,
                'notification_token' => $user->notification_token,
                'roles' => $user->roles->map(function ($role) {
                    return [
                        'id' => $role->id,
                        'name' => $role->name,
                        'route' => $role->image,
                    ];
                }),
            ]
        ];
    }
    public function update(int $id, UpdateUserRequest $request)
    {
        return DB::transaction(function () use ($id, $request) {
            $user = User::with('roles')->findOrFail($id);
            if ($request->filled('name')) {
                $user->name = $request->input('name');
            }
            if ($request->filled('lastname')) {
                $user->lastname = $request->input('lastname');
            }
            if ($request->filled('phone')) {
                $user->phone = $request->input('phone');
            }
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $path = $file->store("users/{$user->id}", 'public');
                $user->image = 'storage/' . $path;
            }
            $user->save();
            $user->image = url($user->image);
            return $user;
        });
    }
    public function findById(int $id): ?User
    {
        return User::with(['roles'])->findOrFail($id);
    }
}
