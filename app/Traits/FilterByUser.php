<?php

namespace App\Traits;

trait FilterByUser
{
    protected function filterByUser($id, $model)
    {
        if ($id == null) {
            return response()->json([
                "message" => "User id is required"
            ], 400);
        }
        $query  = $model::query()->where('user_id', $id);
        return $query;
    }
}
