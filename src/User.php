<?php
class User 
{
    private string $username;
    private string $role;

    // Usuário mockado para validação rápida
    private array $defaultUser = [
        'username' => 'admin',
        'password' => '123456',
        'role'     => 'Administrador'
    ];

    public function authenticate(string $username, string $password): bool 
    {
        if ($username === $this->defaultUser['username'] && $password === $this->defaultUser['password']) {
            $this->username = $this->defaultUser['username'];
            $this->role = $this->defaultUser['role'];
            return true;
        }
        return false;
    }

    public function getUsername(): string 
    {
        return $this->username ?? '';
    }

    public function getRole(): string 
    {
        return $this->role ?? '';
    }
}