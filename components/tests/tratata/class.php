<?
use \Bitrix\Main\{
    Loader,
    Type\DateTime,
    Errorable,
    Error,
    ErrorCollection
};
use \Bitrix\Main\Engine\{
    Contract\Controllerable,
    ActionFilter
};

class Tratata extends \CBitrixComponent implements Controllerable, Errorable
{
    protected $errorCollection;

    public function configureActions()
    {
        return [
            'addProjectAction' => [
                'prefilters' => [
                    new ActionFilter\Authentication(),
                    new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_POST]),
                    new ActionFilter\Csrf(),
                ],
                'postfilters' => [],
                'parameters' => [
                    'name' => [
                        'type' => 'string',
                        'required' => true,
                    ],
                    'description' => [
                        'type' => 'string',
                        'required' => true,
                    ],
                    'periodStart' => [
                        // 'type' => 'date',
                        'type' => 'string',
                        'require' => true
                    ],
                    'periodFinish' => [
                        // 'type' => 'date',
                        'type' => 'string',
                        'require' => true
                    ],

                    'entranceName' => [
                        'type' => 'array',
                        'require' => true
                    ],
                    'entranceParking' => [
                        'type' => 'array',
                        'require' => true
                    ],
                    'entranceElevator' => [
                        'type' => 'array',
                        'require' => true
                    ],
                ],
            ],
        ];
    }

    public function onPrepareComponentParams($arParams)
    {
        $this->errorCollection = new ErrorCollection();
    }

    public function getErrors(): array
    {
        return $this->errorCollection->toArray();
    }

    public function getErrorByCode($code)
    {
        return $this->errorCollection->getErrorByCode($code);
    }

    public function addProjectAction(
        string $name,
        string $description,
        string $periodStart,
        string $periodFinish,
        array $entranceName,
        array $entranceParking,
        array $entranceElevator
    )
    {
        try {
            // return array_splice(debug_backtrace(), 0, 5); // Потом! Пока фрон смотрим

            return [
                'name' => $name,
                'description' => $description,
                'periodStart' => $periodStart,
                'periodFinish' => $periodFinish,

                'entranceName' => $entranceName,
                'entranceParking' => $entranceParking,
                'entranceElevator' => $entranceElevator,
            ];
        
        } catch (\Exception $error) {
            $this->errorCollection[] = new Error($error->getMessage());
        }
    }

    public function executeComponent()
    {
        try {
            $this->includeComponentTemplate();

        } catch (\Exception $error) {
            ShowError($error->getMessage());
        }
    }
}