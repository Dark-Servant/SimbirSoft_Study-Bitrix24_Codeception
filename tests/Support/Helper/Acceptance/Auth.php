<?php

declare(strict_types=1);

namespace Tests\Support\Helper\Acceptance;

use Tests\Support\AcceptanceTester;
use Tests\Support\Helper\AcceptanceInstance;

final class Auth extends AcceptanceInstance
{
    protected const USER_AUTH = [
        'LOGIN' => 'RobbieMargot',
        'PASSWORD' => '12345678',
    ];

    public function login(): self
    {
        $this->AcceptanceTester->amOnPage('/');
        $this->AcceptanceTester->fillField('USER_LOGIN', self::USER_AUTH['LOGIN']);
        $this->AcceptanceTester->fillField('USER_PASSWORD', self::USER_AUTH['PASSWORD']);
        $this->AcceptanceTester->click('[data-role="auth-form-button"]');

        $this->AcceptanceTester->amOnPage('/tratata');

        $this->AcceptanceTester->seeElement('.build-project');
        $this->AcceptanceTester->seeInTitle('Создание проекта здания');
        return $this;
    }
}