<?php

declare(strict_types=1);

namespace Tests\Acceptance;

use Tests\Support\AcceptanceTester;
use Tests\Support\Helper\Acceptance\{
    Auth as AcceptanceAuth,
    Screen as AcceptanceScreen,
    TratataComponent\PeriodChanging as TratataComponentPeriodChanging,
    TratataComponent\NumberChanging as TratataComponentNumberChanging
};

final class TratataComponentCest
{
    protected AcceptanceScreen $AcceptanceScreen;
    
    /**
     * Выполняется перед каждым тестом!
     *
     * @param AcceptanceTester $I
     * @return void
     */
    public function _before(AcceptanceTester $I): void
    {
        AcceptanceAuth::getInstanceForAcceptanceTester($I)->login();
        $this->AcceptanceScreen = AcceptanceScreen::getInstanceForAcceptanceTester($I);
    }

    public function startPeriodChanging(AcceptanceTester $I): void
    {
        (new TratataComponentPeriodChanging($I))->testStartValueChanging();
    }

    public function finishPeriodChanging(AcceptanceTester $I): void
    {
        (new TratataComponentPeriodChanging($I))->testFinishValueChanging();
    }

    public function numberInputFieldMinValues(AcceptanceTester $I): void
    {
        (new TratataComponentNumberChanging($I))->testChanging();
    }
}