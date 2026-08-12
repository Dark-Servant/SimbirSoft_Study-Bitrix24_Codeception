<?php

declare(strict_types=1);

namespace Tests\Support\Helper;

use Tests\Support\AcceptanceTester;

class AcceptanceInstance
{
    private static $instances = [];
    protected AcceptanceTester $AcceptanceTester;

    private function __construct()
    {}

    final public static function isThisOldAcceptanceTester(AcceptanceTester $AcceptanceTester): bool
    {
        return self::wasInited() && (self::$instances[static::class]->AcceptanceTester === $AcceptanceTester);
    }

    final public static function wasInited(): bool
    {
        return isset(self::$instances[static::class]);
    }

    public static function getInstanceForAcceptanceTester(AcceptanceTester $AcceptanceTester): self
    {
        if (empty(self::$instances[static::class])) {
            self::$instances[static::class] = new static();
        }
        self::$instances[static::class]->AcceptanceTester = $AcceptanceTester;
        return self::$instances[static::class];
    }
}