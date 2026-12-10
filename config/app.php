<?php
return [

   'auth' => \Src\Auth\Auth::class,

   'identity' => \Model\User::class,

   'routeMiddleware' => [
       'auth' => \Middlewares\AuthMiddleware::class,
       'admin' => \Middlewares\AdminMiddleware::class,
       'super_admin' => \Middlewares\SuperAdminMiddleware::class,
       'csrf' => \Middlewares\CSRFMiddleware::class,
   ]
];