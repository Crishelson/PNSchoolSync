<?php

return [
    [
        'name' => 'Início',
        'route' => 'dashboard',
        'icon' => 'home',
        'roles' => ['admin', 'teacher', 'student'],
    ],
    [
        'name' => 'Comunicados',
        'route' => 'modules.communicados',
        'icon' => 'communicados',
        'roles' => 'student',
    ],
];
