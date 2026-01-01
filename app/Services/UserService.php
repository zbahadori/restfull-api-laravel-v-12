<?php
namespace App\Services;

use App\Base\ServiceResult;
use App\Base\ServiceWraper;
use App\Models\User;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Support\Facades\Hash;

class UserService
{

    public function getAllUsers(array $inputes):ServiceResult
    {
        return app(ServiceWraper::class)(function() use($inputes){
            return User::paginate();
        });
    }
    public function getUserInfo(User $user):ServiceResult
    {
        // return app(ServiceWraper::class)(function() use($user){
        //     return $user;
        // });

        return app(ServiceWraper::class)(fn() => $user);
    }
    public function registerUser(array $inputes) :ServiceResult
    {
        return app(ServiceWraper::class)(function() use($inputes){
            return User::create([
                ...$inputes,
                'password' => Hash::make($inputes['password'])
            ]);
        });
    }

    public function updateUser(array $inputes, User $user) :ServiceResult
    {
        return app(ServiceWraper::class)(function() use($inputes, $user){
            isset($inputes['password']) ? $inputes['password'] =  Hash::make($inputes['password']) : '';

            $user->update([
                ...$inputes
            ]);
            return $user;
        });
    }

    public function deletetUser(User $user):ServiceResult
    {
        return app(ServiceWraper::class)(fn() => $user->delete());
    }
    
}