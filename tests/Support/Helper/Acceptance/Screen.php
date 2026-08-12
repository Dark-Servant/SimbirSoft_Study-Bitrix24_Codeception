<?php

declare(strict_types=1);

namespace Tests\Support\Helper\Acceptance;

use Tests\Support\AcceptanceTester;
use Tests\Support\Helper\AcceptanceInstance;


final class Screen extends AcceptanceInstance
{
    protected const WINDOW_WIDTH = 1920;
    protected const WINDOW_HEIGHT = 1080;
    protected static $number = 0;

    public static function getInstanceForAcceptanceTester(AcceptanceTester $AcceptanceTester): self
    {
        $isOldAcceptanceTester = self::isThisOldAcceptanceTester($AcceptanceTester);
        $instance = parent::getInstanceForAcceptanceTester($AcceptanceTester);
        if (!$isOldAcceptanceTester) {
            $AcceptanceTester->resizeWindow(self::WINDOW_WIDTH, self::WINDOW_HEIGHT);
        }
        return $instance;
    }

    public function saveAsName(string $name)
    {
        $this->AcceptanceTester->makeScreenshot(sprintf('%04d - %s', self::$number++, $name));
        return $this;
    }
}