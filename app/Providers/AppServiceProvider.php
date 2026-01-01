<?php

namespace App\Providers;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // ❗ جلوگیری از اجرای این بخش در زمان تست یا artisan commands
        if (app()->runningInConsole() || app()->environment('testing')) {
            return;
        }

        // Gate::define('test', function(User $user){
            //     return $user->email === 'Admin@gmail.com';
            // });
            
        // ✅ فقط در حالت اجرای واقعی برنامه اجرا میشه
        Permission::with('roles')->each(function($permission){
            Gate::define($permission->name, function($user) use($permission){
                return !!$permission->roles->intersect($user->roles)->count(); //مشخص میکنه که چه اشتراکاتی بین رول های یوزر و رول های پرمیشن وجود داره
            });
        });

    }

}
