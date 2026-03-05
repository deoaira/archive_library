<?php
namespace Database\Factories;

class StudentFactories
{
    
    protected static function randomSection(): string
    {
        $number = rand(22001, 22028);
        return 'BSIT-' . $number;
    }

    public static function make(): array
    {
        $firstname = self::randomFirstName();
        $lastname  = self::randomLastName();

        return [
            'firstname' => $firstname,
            'lastname'  => $lastname,
            'email'     => strtolower($firstname . '.' . $lastname . rand(1, 999) . '@email.com'),
            'section' => self::randomSection(),
            'status'    => rand(0, 1) ? 'active' : 'inactive'
        ];
    }
    public static function randomFirstName(): string
    {
        $firstNames = ['Kent', 'Ronald', 'Runilo', 'Ace', 'Charlie', 'Sarah', 'Jarvis', 'James'];
        return $firstNames[array_rand($firstNames)];
    }
    public static function randomLastName(): string
    {
        $lastNames = ['Smith', 'Johnson', 'Brown', 'Taylor', 'Anderson', 'Thomas', 'Jackson', 'White'];
        return $lastNames[array_rand($lastNames)];
    }
    public static function makeMany(int $count): array
    {
        return array_map(fn() => self::make(), range(1, $count));
    }
}

?>