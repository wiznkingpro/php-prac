<?php

namespace Src\Auth;

use Src\Session;

class Auth
{

   private static IdentityInterface $user;

   public static function init(IdentityInterface $user): void
   {
       self::$user = $user;
       if (self::user()) {
           self::login(self::user());
       }
   }

   public static function login(IdentityInterface $user): void
   {
       self::$user = $user;
       Session::set('id', self::$user->getId());
   }

   public static function attempt(array $credentials): bool
   {
       if ($user = self::$user->attemptIdentity($credentials)) {
           self::login($user);
           return true;
       }
       return false;
   }

   public static function user()
   {
       $id = Session::get('id');
       if (!$id) {
           return null;
       }
       return self::$user->findIdentity((int)$id);
   }

   public static function check(): bool
   {
       if (self::user()) {
           return true;
       }
       return false;
   }

   public static function logout(): bool
   {
       Session::clear('id');
       return true;
   }

}