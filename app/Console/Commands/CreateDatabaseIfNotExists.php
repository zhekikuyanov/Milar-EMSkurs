<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PDO;
use PDOException;

class CreateDatabaseIfNotExists extends Command
{
    protected $signature = 'db:create
                            {--database= : Имя БД из .env (по умолчанию DB_DATABASE)}';

    protected $description = 'Создаёт базу данных MySQL, если её ещё нет';

    public function handle(): int
    {
        $connection = config('database.default');
        if ($connection !== 'mysql') {
            $this->warn('Команда предназначена для MySQL. Текущее подключение: ' . $connection);
            return self::FAILURE;
        }

        $name = $this->option('database') ?? config('database.connections.mysql.database');
        $host = config('database.connections.mysql.host');
        $port = config('database.connections.mysql.port');
        $user = config('database.connections.mysql.username');
        $pass = config('database.connections.mysql.password');

        $dsn = "mysql:host={$host};port={$port};charset=utf8mb4";

        try {
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
        } catch (PDOException $e) {
            $this->error('Не удалось подключиться к MySQL: ' . $e->getMessage());
            return self::FAILURE;
        }

        $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $this->info("База данных «{$name}» готова.");
        return self::SUCCESS;
    }
}
