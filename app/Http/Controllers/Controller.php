<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
 *      title="My Documentation",
 *      version= "1.0.0"
 * )
 * @OA\Tag(
 *   name="Users"
 * )
 * 
 * @OA\Schema(
 *     schema="403ResponseSchema",
 *     @OA\Property(
 *         property="message",
 *         type="string",
 *         example="Access Denied!"
 *     )
 * )
 * @OA\Schema(
 *     schema="isActiveFilterSchema",
 *     enum={true,false},
 *     type="boolean",
 *     default=true,
 * )
 */



abstract class Controller
{
    //
}
