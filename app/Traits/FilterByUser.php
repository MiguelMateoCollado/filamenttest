<?php

namespace App\Traits;

trait FilterByUser
{
    protected function filterByUser($user, $model)
    {
        // dd($user);
        if (!$user) {
            return response()->json(["message" => "User id is required"], 400);
        }
  
        $query = $model::query()->where('user_id', $user)
            ->orderBy('default', 'desc');

        return $query;
    }
}
