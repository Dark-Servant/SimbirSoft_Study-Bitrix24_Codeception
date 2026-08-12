<?php

declare(strict_types=1);

namespace Tests\Support\Helper\Acceptance\TratataComponent;

use Tests\Support\AcceptanceTester;
use Tests\Support\Helper\Acceptance\Screen as AcceptanceScreen;

/**
 * В данном классе метод find работает либо только с xpath, либо с
 * поиском по строгому соответствию значения значению конкретного
 * атрибута
 * 
 * Есть класс Symfony\Component\CssSelector\CssSelectorConverter, но
 * он только может конвертировать в xpath значения из css-селекторов
 */
use Codeception\Util\Locator;
use Facebook\WebDriver\WebDriverKeys;

final class PeriodChanging
{
    /**
     * После запуска браузера с WebDriver он будет вероятней всего запущен с английской локализацией
     */
    protected const DEFAULT_LANG = 'en-US';
    protected const DATE_FORMAT = [
        'en-US' => [
            'FILL' => 'mdY', // ключ FILL используется для заполнения полей с датами из-за маски
            'CHECK' => 'Y-m-d' // ключ CHECK используется для проверки значения поля
        ]
    ];

    protected AcceptanceScreen $AcceptanceScreen;
    protected $currentTime = [];
    protected $startTime = [];
    protected $finishTime = [];

    protected $periodStartLocator;
    protected $periodFinishLocator;

    public function __construct(protected readonly AcceptanceTester $AcceptanceTester)
    {
        $this->AcceptanceScreen = AcceptanceScreen::getInstanceForAcceptanceTester($AcceptanceTester);
        $this->currentTime['VALUE'] = time();
        $this->currentTime['CHECK_RESULT'] = date(self::DATE_FORMAT[self::DEFAULT_LANG]['CHECK'], $this->currentTime['VALUE']);
        $this->startTime = $this->finishTime = $this->currentTime;
        
        $this->periodStartLocator = Locator::find('input', ['name' => 'period-start']);
        $this->periodFinishLocator = Locator::find('input', ['name' => 'period-finish']);
    }

    public function testStartValueChanging(): self
    {
        return $this->fillStartValue()
                    ->changeFirstValueViaIncrementing()
                    ->changeFinishValueMoreStartValue()
                    ->changeFinishValueLessStartValue()
                    ->chageStartValueLessCurrentValue()
                    ->clearStartValue()
                    ->clearFinishValue()
            ;
    }

    protected function fillStartValue(): self
    {
        $this->AcceptanceTester->comment('Изменяем значение поля "дата начала"');
        /**
         * При вводе года на каждую цифру срабатывает событие на измнение, при вводе дня или месяца нет события.
         * 
         * Поэтому это событие не используем, так как при его обработке надо делать обоботку, если ввода нет
         * уже некоторое время
         */
        $this->AcceptanceTester->pressKey($this->periodStartLocator, date(self::DATE_FORMAT[self::DEFAULT_LANG]['FILL'], $this->startTime['VALUE']));
        
        $this->AcceptanceTester->comment('После изменения значения в поле "дата начала" кликаем по полю "дата окончания", чтоб сработало событие FOCUSOUT');
        $this->AcceptanceTester->click($this->periodFinishLocator);

        $this->AcceptanceTester->comment('Значение в поле "дата окончания" должно стать таким же как и в поле "дата начала", так как поле "дата окончания" не было заполнено');
        $this->AcceptanceScreen->saveAsName('period_start_first_value_is_current_date');

        $this->AcceptanceTester->seeInField($this->periodStartLocator, $this->startTime['CHECK_RESULT']);
        $this->AcceptanceTester->seeInField($this->periodFinishLocator, $this->startTime['CHECK_RESULT']);

        return $this;
    }

    protected function changeFirstValueViaIncrementing(): self
    {
        $this->AcceptanceTester->comment('Устанавливаем значение в поле "дата начала" на сутки больше');

        $this->startTime['VALUE'] = $this->currentTime['VALUE'] + 86400;
        $this->startTime['CHECK_RESULT'] = date(self::DATE_FORMAT[self::DEFAULT_LANG]['CHECK'], $this->startTime['VALUE']);
        $this->AcceptanceTester->pressKey($this->periodStartLocator, date(self::DATE_FORMAT[self::DEFAULT_LANG]['FILL'], $this->startTime['VALUE']));
        
        $this->AcceptanceTester->comment('После изменения значения в поле "дата начала" кликаем по полю "дата окончания", чтоб сработало событие FOCUSOUT');
        $this->AcceptanceTester->click($this->periodFinishLocator);

        $this->AcceptanceTester->comment('Значение в поле "дата окончания" снова должно стать таким же как и в поле "дата начала", так как поле "дата окончания" имело значение меньше');
        $this->AcceptanceScreen->saveAsName('period_start_change_to_value_more_current_date');

        $this->AcceptanceTester->seeInField($this->periodStartLocator, $this->startTime['CHECK_RESULT']);
        $this->AcceptanceTester->seeInField($this->periodFinishLocator, $this->startTime['CHECK_RESULT']);

        return $this;
    }

    protected function changeFinishValueMoreStartValue(): self
    {
        $this->AcceptanceTester->comment('Устанавливаем значение в поле "дата окончания" больше, чем в поле "дата начала"');
        $this->finishTime['VALUE'] = $this->startTime['VALUE'] + 86400;
        $this->finishTime['CHECK_RESULT'] = date(self::DATE_FORMAT[self::DEFAULT_LANG]['CHECK'], $this->finishTime['VALUE']);
        $this->AcceptanceTester->pressKey($this->periodFinishLocator, date(self::DATE_FORMAT[self::DEFAULT_LANG]['FILL'], $this->finishTime['VALUE']));

        $this->AcceptanceTester->comment('После изменения значения в поле "дата окончания" кликаем по полю "дата начала", чтоб сработало событие FOCUSOUT');
        $this->AcceptanceTester->click($this->periodStartLocator);

        $this->AcceptanceTester->comment('Значение в поле "дата начала" не должна измениться');
        $this->AcceptanceScreen->saveAsName('period_finish_more_period_start');

        $this->AcceptanceTester->seeInField($this->periodStartLocator, $this->startTime['CHECK_RESULT']);
        $this->AcceptanceTester->seeInField($this->periodFinishLocator, $this->finishTime['CHECK_RESULT']);

        return $this;
    }

    protected function changeFinishValueLessStartValue(): self
    {
        if ($this->startTime['VALUE'] <= $this->currentTime['VALUE']) {
            return $this;
        }

        $this->AcceptanceTester->comment('Устанавливаем значение "дата окончания" меньше, чем в поле "дата начала"');
        $this->finishTime['VALUE'] = $this->startTime['VALUE'] - 86400;
        $this->finishTime['CHECK_RESULT'] = date(self::DATE_FORMAT[self::DEFAULT_LANG]['CHECK'], $this->finishTime['VALUE']);
        $this->AcceptanceTester->pressKey($this->periodFinishLocator, date(self::DATE_FORMAT[self::DEFAULT_LANG]['FILL'], $this->finishTime['VALUE']));
        
        $this->AcceptanceTester->comment('После изменения значения в поле "дата окончания" кликаем по полю "дата начала", чтоб сработало событие FOCUSOUT');
        $this->AcceptanceTester->click($this->periodStartLocator);

        $this->AcceptanceTester->comment('Значение в поле "дата начала" должно стать как в поле "дата окончания"');
        $this->AcceptanceScreen->saveAsName('period_finish_less_period_start');

        $this->AcceptanceTester->seeInField($this->periodStartLocator, $this->finishTime['CHECK_RESULT']);
        $this->AcceptanceTester->seeInField($this->periodFinishLocator, $this->finishTime['CHECK_RESULT']);
        
        $this->startTime = $this->finishTime;
        return $this;
    }

    protected function chageStartValueLessCurrentValue(): self
    {
        $this->AcceptanceTester->comment('Устанавливаем значение поля "дата начала" меньше, чем текущее число');
        $this->startTime['VALUE'] = $this->currentTime['VALUE'] - 86400;
        $this->startTime['CHECK_RESULT'] = date(self::DATE_FORMAT[self::DEFAULT_LANG]['CHECK'], $this->startTime['VALUE']);

        $this->AcceptanceTester->pressKey($this->periodStartLocator, date(self::DATE_FORMAT[self::DEFAULT_LANG]['FILL'], $this->startTime['VALUE']));
        $this->AcceptanceScreen->saveAsName('period_start_less_current_date-got_value');
        $this->AcceptanceTester->click($this->periodFinishLocator);

        $this->AcceptanceTester->comment('Значение в поле "дата начала" не может стать меньше, чем текущее число');
        $this->AcceptanceScreen->saveAsName('period_start_less_current_date-not_less_result');
        $this->AcceptanceTester->seeInField($this->periodStartLocator, $this->currentTime['CHECK_RESULT']);
        $this->AcceptanceTester->seeInField($this->periodFinishLocator, $this->finishTime['CHECK_RESULT']);

        $this->startTime = $this->currentTime;
        return $this;
    }

    protected function clearStartValue(): self
    {
        $this->AcceptanceTester->comment('Если стереть значение в поле "дата начала", когда есть значение в поле "дата окончания"');
        /**
         * Увы! Из полей input[type="date"] нельзя так просто удалить, присвоив пустое значение
         * Поэтому следующее
         *      $I->clearField($periodStartLocator);
         * или
         *      $I->fillField($periodStartLocator, '');
         * не поможет. Только эмуляция нажатия конкретных клавиш
         */
        $this->AcceptanceTester->pressKey($this->periodStartLocator, WebDriverKeys::DELETE, WebDriverKeys::ARROW_RIGHT,
                                                                     WebDriverKeys::DELETE, WebDriverKeys::ARROW_RIGHT,
                                                                     WebDriverKeys::DELETE);
        $this->AcceptanceScreen->saveAsName('period_start_clear-before_event');
        
        $this->AcceptanceTester->comment('То значение в поле "дата начала" становится равной значению из поля "дата окончания"');
        $this->AcceptanceTester->click($this->periodFinishLocator);
        
        $this->AcceptanceScreen->saveAsName('period_start_clear-equ_finish');
        $this->AcceptanceTester->seeInField($this->periodStartLocator, $this->finishTime['CHECK_RESULT']);
        $this->AcceptanceTester->seeInField($this->periodFinishLocator, $this->finishTime['CHECK_RESULT']);

        $this->startTime = $this->finishTime;
        return $this;
    }

    protected function clearFinishValue(): self
    {
        $this->AcceptanceTester->comment('Если стереть значение в поле "дата окончания", когда есть значение в поле "дата начала"');
        /**
         * Здесь переводим фокус на другое поле, с поля "Дата окончания", так как после прошлого теста фокус
         * был на этом поле, тогда при отправке кодов клавиш на удаление, как в случае с полем "Дата начала",
         * удалится только год
         */
        $this->AcceptanceTester->click($this->periodStartLocator);
        $this->AcceptanceTester->pressKey($this->periodFinishLocator, WebDriverKeys::DELETE, WebDriverKeys::ARROW_RIGHT,
                                                                      WebDriverKeys::DELETE, WebDriverKeys::ARROW_RIGHT,
                                                                      WebDriverKeys::DELETE);
        $this->AcceptanceScreen->saveAsName('period_finish_clear-before_event');

        $this->AcceptanceTester->comment('То значение в поле "дата окончания" становится равной значению из поля "дата начала"');
        $this->AcceptanceTester->click($this->periodStartLocator);
        
        $this->AcceptanceScreen->saveAsName('period_finish_clear-equ_start');
        $this->AcceptanceTester->seeInField($this->periodStartLocator, $this->startTime['CHECK_RESULT']);
        $this->AcceptanceTester->seeInField($this->periodFinishLocator, $this->startTime['CHECK_RESULT']);

        $this->finishTime = $this->startTime;
        return $this;
    }

    public function testFinishValueChanging(): self
    {
        return $this->fillFinishValue();
    }
    
    protected function fillFinishValue(): self
    {
        $this->AcceptanceTester->comment('Изменяем значение поля "дата окончания"');
        $this->AcceptanceScreen->saveAsName('flll_finish-before_any_period_changing');

        $this->AcceptanceTester->pressKey($this->periodFinishLocator, date(self::DATE_FORMAT[self::DEFAULT_LANG]['FILL'], $this->finishTime['VALUE']));
        $this->AcceptanceScreen->saveAsName('flll_finish-after_period_finish_changing');

        $this->AcceptanceTester->comment('После изменения значения в поле "дата окончания" кликаем по полю "дата начала", чтоб сработало событие FOCUSOUT');
        $this->AcceptanceTester->click($this->periodStartLocator);

        $this->AcceptanceScreen->saveAsName('flll_finish-after_period_finish_changing');
        $this->AcceptanceTester->seeInField($this->periodStartLocator, $this->finishTime['CHECK_RESULT']);
        return $this;
    }
}