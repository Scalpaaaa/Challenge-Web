<?php
return [
    '/' => ['HomeController', 'index'],
    '/login' => ['AuthController', 'login'],
    '/register' => ['AuthController', 'register'],
    '/logout' => ['AuthController', 'logout'],
    '/account' => ['AccountController', 'index'],
    '/club' => ['ClubController', 'show'],
    '/search' => ['SearchController', 'results'],
    '/about' => ['AboutController', 'index'],
    '/partner' => ['PartnerController', 'index'],
    '/reservation' => ['ReservationController', 'create'],
];


