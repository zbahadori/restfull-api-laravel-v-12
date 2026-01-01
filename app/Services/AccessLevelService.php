<?php

namespace App\Services;

use App\Base\ServiceResult;
use App\Base\ServiceWraper;
use App\Models\User;

class AccessLevelService
{
        public function assignRolesToUser(User $user, array $rolrIds):ServiceResult
    {
        return app(ServiceWraper::class)(function() use($user, $rolrIds){
            return $user->roles()->sync($rolrIds);
        });
    }
}