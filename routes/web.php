<?php

use Illuminate\Support\Facades\Route;

Route::get('/fake-partner', function () {

    $mode = request()->query('mode', 'ok');

    if ($mode === 'empty') {
        // Return 204 No Content
        return response()->noContent();
    }

    if ($mode === 'dup') {
        // Return duplicate status
        return response()->json([
            'result' => [
                'status' => 'duplicate'
            ]
        ]);
    }

    // Default: mode=ok - return accepted with token
    return response()->json([
        'result' => [
            'status' => 'accepted',
            'token' => 'abc-123-XYZ'
        ]
    ]);
});
