<?php

namespace App\Enums;

enum PersonColor: string
{
    case Tea = 'tea';
    case Mint = 'mint';
    case Sun = 'sun';
    case Plum = 'plum';
    case Sky = 'sky';
    case Earth = 'earth';

    public function cardBg(): string
    {
        return match ($this) {
            self::Tea => 'linear-gradient(135deg, #fde7d2 0%, #f9c7a7 100%)',
            self::Mint => 'linear-gradient(135deg, #e1efe5 0%, #b3d9c3 100%)',
            self::Sun => 'linear-gradient(135deg, #fbebcf 0%, #f2cd84 100%)',
            self::Plum => 'linear-gradient(135deg, #ead5e6 0%, #c49bc0 100%)',
            self::Sky => 'linear-gradient(135deg, #d9e6f0 0%, #a7c4de 100%)',
            self::Earth => 'linear-gradient(135deg, #f3dfc9 0%, #d9b48b 100%)',
        };
    }

    public function avatarBg(): string
    {
        return match ($this) {
            self::Tea => '#d15a3a',
            self::Mint => '#3e8a68',
            self::Sun => '#b47316',
            self::Plum => '#5e2a55',
            self::Sky => '#3e6a8a',
            self::Earth => '#8a5a2b',
        };
    }

    public static function random(): self
    {
        $cases = self::cases();

        return $cases[array_rand($cases)];
    }
}
