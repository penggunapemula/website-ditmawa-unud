<?php

return [
    'email' => env('OPERATOR_EMAIL', 'operator_direktorat@unud.ac.id'),
    'password' => env('OPERATOR_PASSWORD'),
    'name' => env('OPERATOR_NAME', 'Operator Direktorat'),
    'idle_minutes' => (int) env('OPERATOR_IDLE_MINUTES', 60),
];
