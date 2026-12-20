<?php
/**
 * Администратор (пользователь панели управления).
 *
 * $password — либо открытый пароль (при проверке входа),
 *             либо его хеш (после Eshop::createHash()).
 */
declare(strict_types=1);

class User
{
    public int $id = 0;
    public string $login = '';
    public string $password = '';
    public string $email = '';
    public string $created = '';

    public function __construct(string $login = '', string $password = '', string $email = '')
    {
        $this->login    = $login;
        $this->password = $password;
        $this->email    = $email;
    }

    /**
     * Создать пользователя из строки результата spGetAdmin.
     */
    public static function fromArray(array $row): self
    {
        $user = new self();
        $user->id       = (int)($row['id'] ?? 0);
        $user->login    = (string)($row['login'] ?? '');
        $user->password = (string)($row['password'] ?? '');
        $user->email    = (string)($row['email'] ?? '');
        $user->created  = (string)($row['created'] ?? '');

        return $user;
    }
}
