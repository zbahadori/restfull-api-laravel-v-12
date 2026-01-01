<?php

namespace App\Base;

use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Support\Facades\DB;

class ServiceWraper
{
    public function __invoke(\Closure $action, ?\Closure $reject = null)
    {
        DB::beginTransaction();
        try{
            $actionResult = $action();
            DB::commit();
        }catch(\Throwable $th){
            DB::rollBack();
            !is_null($reject) && $reject();
            app()[ExceptionHandler::class]->report($th);
            return new ServiceResult(ok:'false', data:$th->getMessage());
        }
        return new ServiceResult(ok:'false', data:$actionResult);
    }
}