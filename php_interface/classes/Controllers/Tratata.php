<?
namespace Heroes\Dvorfs\Controllers;

use \Bitrix\Main\Engine\Controller as BitrixController;
use Bitrix\Main\Engine\ActionFilter;
use \Bitrix\Main\HttpResponse;

class Tratata extends BitrixController
{
    public function configureActions()
    {
        return [
            'index' => [
                'prefilters' => [
                    new ActionFilter\Authentication(),
                    // new ActionFilter\Csrf(),
                ],
            ],

            // 'simple' => [
            //     'prefilters' => [],
            // ],

            // 'test' => [
            //     'prefilters' => [],
            // ],
        ];
    }

    protected function getDefaultPreFilters()
    {
        return [];
    }

    public function indexAction()
    {
        /**
         * Метод renderView находится в
         *      bitrix/modules/main/lib/engine/controller.php
         * 
         * там в комментариях более подробно описано, что да как, а
         * тут просто открытие конкретного файла с использование
         * шаблона сайта
         *      withSiteTemplate: true
         * 
         * с включенным withSiteTemplate не надо подключать
         *      $_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php'
         *      $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php'
         * 
         * но если они подключены в файле вывода, то ошибки не будет,
         * только теряется возвожность обычного вывода без шаблона
         * сайта
         */    
        return $this->renderView('/local/public/tratata/index.php');
    }

    public function simpleAction()
    {
        $response = new HttpResponse();
        $response->appendContent(__METHOD__);

        return $response;
    }

    public function testAction()
    {
        return __CLASS__;
    }
}