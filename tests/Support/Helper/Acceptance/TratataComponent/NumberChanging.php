<?php

declare(strict_types=1);

namespace Tests\Support\Helper\Acceptance\TratataComponent;

use Tests\Support\AcceptanceTester;
use Tests\Support\Helper\Acceptance\Screen as AcceptanceScreen;

use Codeception\Util\Locator;

final class NumberChanging
{
    protected AcceptanceScreen $AcceptanceScreen;

    protected const INPUT_AREA_LIST_SELECTOR = '.build-project-part-value';

    public function __construct(protected readonly AcceptanceTester $AcceptanceTester)
    {
        $this->AcceptanceScreen = AcceptanceScreen::getInstanceForAcceptanceTester($AcceptanceTester);
    }

    public function testChanging(): self
    {
        $numberInputList = self::INPUT_AREA_LIST_SELECTOR . ' [type="number"]';

        $inputNames = $this->AcceptanceTester->grabMultiple($numberInputList, 'name');
        $inputMinValues = $this->AcceptanceTester->grabMultiple($numberInputList, 'min');
        $inputValues = $this->AcceptanceTester->grabMultiple($numberInputList, 'value');

        foreach ($inputNames as $inputNumber => $inputName) {
            $numberUnitInput = self::INPUT_AREA_LIST_SELECTOR . ' [name="' . $inputName . '"]';

            $this->AcceptanceScreen->saveAsName('number_field-' . $inputName . '-before_changing');

            $this->AcceptanceTester->comment('Проверка значения числового поля "' . $inputName . '" с указание точки');
            $this->AcceptanceTester->fillField($numberUnitInput, '1.1');
            $this->AcceptanceTester->seeInField($numberUnitInput, '11');
            $this->AcceptanceScreen->saveAsName('number_field-' . $inputName . '-after_point_using');

            $this->AcceptanceTester->comment('Проверка значения числового поля "' . $inputName . '" с указание маленькой буквы "e"');
            $this->AcceptanceTester->fillField($numberUnitInput, '4e22');
            $this->AcceptanceTester->seeInField($numberUnitInput, '422');
            $this->AcceptanceScreen->saveAsName('number_field-' . $inputName . '-after_liltle_E_word');

            $this->AcceptanceTester->comment('Проверка значения числового поля "' . $inputName . '" с указание большой буквы "e"');
            $this->AcceptanceTester->fillField($numberUnitInput, '4E22');
            $this->AcceptanceTester->seeInField($numberUnitInput, '422');
            $this->AcceptanceScreen->saveAsName('number_field-' . $inputName . '-after_big_E_word');

            $minValue = $inputMinValues[$inputNumber] ?? $inputValues[$inputNumber];
            if (isset($minValue)) {
                $this->AcceptanceTester->comment('Устанавливаем минимальное значение "' . $minValue . '" в поле "' . $inputName . '"');
                $this->AcceptanceTester->fillField($numberUnitInput, intval($minValue) - 1);

                $this->AcceptanceScreen->saveAsName('number_field-' . $inputName . '-before_changing_value_less_min_attr');
                $this->AcceptanceTester->seeInField($numberUnitInput, $minValue);
                $this->AcceptanceScreen->saveAsName('number_field-' . $inputName . '-after_changing_value_less_min_attr');

            } else {
                $this->AcceptanceTester->comment('Минимумального значения у числового поля "' . $inputName . '" нет');
            }
        }

        return $this;
    }
}