<?php
namespace App\RestFullApi\Facads;

use Illuminate\Support\Facades\Facade;

class ApiResponse extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'apiResponse';
    }
}