
<?php

namespace App\Models;

class Admin extends User
{
    public function manageUsers(): string
    {
        return "Admin can manage users.";
    }
public function getRole(): string
{
    return "Administrator";
}
}
