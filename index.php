<?php 

abstract class User 
{
    public static function login(): void
    {
        echo "You are Loggin" . '</br>';
    }

    abstract public function register();
}


class Member extends User
{
    public function register()
    {
        return 'Welcome to Member register';
    }
}


class Owner extends User
{
    public function register()
    {
        return 'Welcome to Owner register';
    }
}

Owner::login();

function letRegister(User $user)
{
    echo $user->register() . '</br>';
}

letRegister(new Member());
letRegister(new Owner());


