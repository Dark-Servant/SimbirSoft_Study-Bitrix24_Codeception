;(function() {
    const NUMBER_INPUT_BAD_KEYS = ['.', 'E', 'e'];
    const MIN_DATE = new Date();

    let classList = {
        entranceElevatorListIsOpened: '--is-opened',
        errorEmpty: '--error-is-empty'
    };
    let modalSelectorID = {};
    let selector = {
        reportArea: '#report',
        partValue: '.build-project-part-value',
        partAllMainValue: '.build-project-part-value input:not([type="checkbox"]), .build-project-part-value textarea',
        partCheckBoxValue: '.build-project-part-value [type="checkbox"]',
        partNumberValue: '.build-project-part-value [type="number"]',
        periodValue: '.build-project-period-value',
        periodUnitValue: '.build-project-period-value [type="date"]',
        periodStartValue: '.build-project-period-value [name="period-start"]',
        periodFinishValue: '.build-project-period-value [name="period-finish"]',
        entranceCountValue: '.build-project-entrance-count-value [name="entrance-count"]',
        entranceParkingExistsValue: '.build-project-entrance-parking-exists-value [name="entrance-parking-exists"]',
        entranceElevatorExistsValue: '.build-project-entrance-elevator-exists-value [name="entrance-elevator-exists"]',
        entranceElevatorList: '.build-project-entrance-elevator-list',
        entranceElevatorListBody: '.build-project-entrance-elevator-list-body',
        entranceUnit: '.build-project-entrance-unit',
        entranceUnitDelete: '.build-project-entrance-unit-delete',
        entranceUnitInput: '.build-project-entrance-unit-parameter-value input:not([type="checkbox"])',
        entranceUnitCheckBox: '.build-project-entrance-unit-parameter-value [type="checkbox"]',
        entranceUnitParkingExists: '.build-project-entrance-unit-parking-exists-value [type="checkbox"]',
        entranceUnitElevatorExists: '.build-project-entrance-unit-elevator-exists-value [type="checkbox"]',
        entranceElevatorListHeadButton: '.build-project-entrance-elevator-list-head-button',
        entranceElevatorListAdd: '.build-project-entrance-elevator-list-add',
        addButton: '.build-project-add-button'
    };
    Object.entries(classList).forEach(([code, value]) => selector[code] = '.' + value);
    Object.entries(modalSelectorID).forEach(([code, value]) => selector[code] = '#' + value);

    let numberInputMinValues = {};
    let numberInputMinValueTimestamp = {};
    let methodByInputChanging = {
        'entrance-count': input => changeEntranceCount(input)
    };

    let templates = null;
    
    let getCompiledTemplate = function(html, parameters) {
        return html.replace(/\{\{(\w+)\}\}(=(?:""|''))?/g, (...data) => {
                    let value = parameters[data[1]]
                             || parameters[data[1].toUpperCase()]
                             || parameters[data[1].toLowerCase()]
                             || ''
                        ;
                    if (!value) {
                        return value;

                    } else {
                        return data[2] ? (value + '="' + value + '"') : value;
                    }
                });
    }

    let initTemplateData = function() {
        templates = Object.fromEntries(
                        Array.from(document.querySelectorAll('tratata-template'))
                                .map(unit => [
                                        unit.getAttribute('data-code').replace(/-(\w)/g, (...data) => data[1].toUpperCase()),
                                        unit.innerHTML
                                    ])
                        );
    }

    let initPeriodUnitValueHandles = function() {
        document.querySelectorAll(selector.periodUnitValue).forEach(input => {
            BX.bind(input, 'focusout', BX.delegate(changePeriodUnitValue));
        });
    }

    let changePeriodUnitValue = function(input) {
        correctPeriodByStartValue(this.name == 'period-start');
    }

    let correctPeriodByStartValue = function(isStart) {
        let {input: startInput, value: startValue} = getPeriodBoundaryBySelector(selector.periodStartValue);
        let {input: finisInput, value: finishValue} = getPeriodBoundaryBySelector(selector.periodFinishValue);
        let mainInput, mainValue, secondInput, secondValue;
        if (isStart) {
            [mainInput, mainValue, secondInput, secondValue] = [startInput, startValue, finisInput, finishValue];

        } else {
            [mainInput, mainValue, secondInput, secondValue] = [finisInput, finishValue, startInput, startValue];
        }

        if (!mainValue) {
            mainInput.value = secondInput.value;

        } else if (!secondValue || (finishValue < startValue)) {
            secondInput.value = mainInput.value;
        }
    }

    let getPeriodBoundaryBySelector = function(boundarySelector) {
        let boundaryInput = document.querySelector(boundarySelector);
        let boundaryValue = boundaryInput.value;
        if (boundaryValue) {
            boundaryValue = new Date(boundaryValue);
            /**
             * Нет! Установленное минимальное значение в теге input[type="date"] не
             * ограничит ввод минимальным значением, только во всплывающем календаре
             * будут заблокированы даты
             */
            if (boundaryValue < MIN_DATE) {
                boundaryValue = MIN_DATE;
                boundaryInput.value = MIN_DATE.toISOString().replace(/T.+$/, '');
            }
        }
        return {input: boundaryInput, value: boundaryValue};
    }

    let initNumberValueHandles = function() {
        document.querySelectorAll(selector.partNumberValue).forEach(input => {
            prepareMinValueForNumberInput(input);
            BX.bind(input, 'keydown', BX.delegate(checkNumberInputEventSymbol));
            BX.bind(input, 'keyup', BX.delegate(correctNumberInput));
            BX.bind(input, 'change', BX.delegate(correctNumberInput));
        });
    }

    let prepareMinValueForNumberInput = function(input) {
        let name = input.name.trim();
        if (!name) {
            return;
        }

        let currentValue = input.value.trim();
        let minValue = input.getAttribute('min')?.trim();
        if (minValue) {
            if (!currentValue || (currentValue < minValue)) {
                input.value = currentValue = minValue;
            }

        } else if (!currentValue) {
            return;
        }

        numberInputMinValues[name] = parseInt(currentValue);
    }

    let checkNumberInputEventSymbol = function(event) {
        if (NUMBER_INPUT_BAD_KEYS.includes(event.key)) {
            event.preventDefault();
        }
    }

    let correctNumberInput = function(event) {
        let name = event.target.name;
        if (name && numberInputMinValues[name]) {
            let timeStamp = +(new Date());
            numberInputMinValueTimestamp[name] = timeStamp;

            setTimeout(() => correctMinValueAtNumberInputWithNameAndTimestamp(event.target, name, timeStamp), 500);
        }
    }

    let correctMinValueAtNumberInputWithNameAndTimestamp = function(input, name, timestamp) {
        if (numberInputMinValueTimestamp[name] != timestamp) {
            return;
        }

        let value = input.value.toString();
        NUMBER_INPUT_BAD_KEYS.forEach(symbol => value = value.replace(symbol, ''));
        if (numberInputMinValues[name] > parseInt(value)) {
            value = numberInputMinValues[name];
        }
        input.value = value;

        if (typeof(methodByInputChanging[name]) == 'function') {
            methodByInputChanging[name](input);
        }
    }

    let initEntranceElevatorListHandles = function() {
        initEntranceElevatorListHeadHandles();
        initEntranceElevatorListBody();
    }

    let initEntranceElevatorListHeadHandles = function() {
        document.querySelectorAll(selector.entranceElevatorListHeadButton).forEach(button => {
            BX.bind(button, 'click', BX.delegate(changeEntranceElevatorListVisibility));
        });
    }

    let changeEntranceElevatorListVisibility = function() {
        document.querySelector(selector.entranceElevatorList).classList.toggle(classList.entranceElevatorListIsOpened);
    }

    let initEntranceElevatorListBody = function() {
        initEntranceElevatorListUnits();
        initEntranceElevatorListEvents();
    }

    let initEntranceElevatorListUnits = function() {
        let value = document.querySelector(selector.entranceCountValue).value.trim();
        for (let i = 0; i < value; ++i) {
            addEntranceUnitElevator();
        }
    }

    let initEntranceElevatorListEvents = function() {
        BX.bind(document.querySelector(selector.entranceParkingExistsValue), 'change', BX.delegate(changeAllParkingExists));
        BX.bind(document.querySelector(selector.entranceElevatorExistsValue), 'change', BX.delegate(changeAllElevatorExists));
        BX.bind(document.querySelector(selector.entranceElevatorListBody), 'click', event => {
            if (event.target.matches(selector.entranceUnitDelete)) {
                deleteEntranceElevatorByObject(event.target);

            } else if (event.target.matches(selector.entranceUnitParkingExists)) {
                changeParkingExistsAtUnit(event.target);

            } else if (event.target.matches(selector.entranceUnitElevatorExists)) {
                changeElevatorExistsAtUnit(event.target);

            } else {
                event.preventDefault();
            }
        });

        BX.bind(document.querySelector(selector.entranceElevatorListAdd), 'click', BX.delegate(entranceUnitElevatorAddition));
    }

    let changeEntranceCount = function(input) {
        let value = parseInt(input.value.trim());
        let elevatorListBody = document.querySelector(selector.entranceElevatorListBody);
        let entranceUnits = elevatorListBody.querySelectorAll(selector.entranceUnit);
        let entranceUnitSize = entranceUnits.length;
        if (entranceUnitSize < value) {
            for (let i = entranceUnitSize; i < value; ++i) {
                addEntranceUnitElevator();
            }

        } else {
            for (let i = entranceUnitSize; i > value; --i) {
                let entranceUnit = entranceUnits[i - 1];
                entranceUnit.parentNode.removeChild(entranceUnit);
            }
        }
    }

    let changeAllParkingExists = function() {
        let elevatorListBody = document.querySelector(selector.entranceElevatorListBody);
        let isParkingExists = document.querySelector(selector.entranceParkingExistsValue).checked;

        elevatorListBody.querySelectorAll(selector.entranceUnitParkingExists).forEach(input => input.checked = isParkingExists);
    }

    let changeAllElevatorExists = function() {
        let elevatorListBody = document.querySelector(selector.entranceElevatorListBody);
        let isElevatorExists = document.querySelector(selector.entranceElevatorExistsValue).checked;

        elevatorListBody.querySelectorAll(selector.entranceUnitElevatorExists).forEach(input => input.checked = isElevatorExists);
    }

    let deleteEntranceElevatorByObject = function(unit) {
        let elevatorListBody = document.querySelector(selector.entranceElevatorListBody);
        if (
            (typeof(numberInputMinValues['entrance-count']) == 'undefined')
            || (numberInputMinValues['entrance-count']  >= elevatorListBody.querySelectorAll(selector.entranceUnit).length)
        ) {
            return;
        }
        let entranceUnit = unit.closest(selector.entranceUnit);
        entranceUnit.parentNode.removeChild(entranceUnit);

        document.querySelector(selector.entranceCountValue).value = elevatorListBody.querySelectorAll(selector.entranceUnit).length;
    }

    let changeParkingExistsAtUnit = function(unit) {
        let elevatorListBody = document.querySelector(selector.entranceElevatorListBody);
        let unitParkingExists = elevatorListBody.querySelectorAll(selector.entranceUnitParkingExists);
        let checkedCount = 0;
        unitParkingExists.forEach(input => {
            if (input.checked) {
                ++checkedCount;
            }
        });
        document.querySelector(selector.entranceParkingExistsValue).checked = unitParkingExists.length == checkedCount;
    }

    let changeElevatorExistsAtUnit = function(unit) {
        let elevatorListBody = document.querySelector(selector.entranceElevatorListBody);
        let unitElevatorExists = elevatorListBody.querySelectorAll(selector.entranceUnitElevatorExists);
        let checkedCount = 0;
        unitElevatorExists.forEach(input => {
            if (input.checked) {
                ++checkedCount;
            }
        });
        document.querySelector(selector.entranceElevatorExistsValue).checked = unitElevatorExists.length == checkedCount;
    }

    let entranceUnitElevatorAddition = function() {
        addEntranceUnitElevator();

        let elevatorListBody = document.querySelector(selector.entranceElevatorListBody);
        document.querySelector(selector.entranceCountValue).value = elevatorListBody.querySelectorAll(selector.entranceUnit).length;
    }

    let addEntranceUnitElevator = function() {
        let isParkingExists = document.querySelector(selector.entranceParkingExistsValue);
        let isParkingExistsChecked = isParkingExists.checked;

        let isElevatorExists = document.querySelector(selector.entranceElevatorExistsValue);
        let isElevatorExistsChecked = isElevatorExists.checked;

        let elevatorListBody = document.querySelector(selector.entranceElevatorListBody);

        elevatorListBody.insertAdjacentHTML(
            'beforeend',
            getCompiledTemplate(
                templates.entrance,
                {
                    NAME: 'Проезд ' + (elevatorListBody.querySelectorAll(selector.entranceUnit).length + 1),
                    PARKING_CHECKED: isParkingExistsChecked ? 'checked' : '',
                    ELEVATOR_CHECKED: isElevatorExistsChecked ? 'checked' : '',
                }
            )
        );
    }

    let initMainButtonHandles = function() {
        BX.bind(document.querySelector(selector.addButton), 'click', BX.delegate(addProject));
    }

    let addProject = function() {
        let data = {};
        setDataByAreaSelectorAndCallBackValue(data, selector.partAllMainValue, input => input.value.trim());
        setDataByAreaSelectorAndCallBackValue(data, selector.partCheckBoxValue, input => input.checked);
        setDataByAreaSelectorAndCallBackValue(data, selector.entranceElevatorListBody + ' ' + selector.entranceUnitInput, input => input.value.trim());
        setDataByAreaSelectorAndCallBackValue(data, selector.entranceElevatorListBody + ' ' + selector.entranceUnitCheckBox, input => input.checked);

        BX.ajax.runComponentAction('tests:tratata', 'addProject', {
            mode: 'class',
            data: data
        }).then(response => {
            if (response.status == 'success') {
            }

        }).catch(response=> {
        });
    }

    let setDataByAreaSelectorAndCallBackValue = function(data, areaSelector, callBack) {
        document.querySelectorAll(areaSelector).forEach(input => {
            let name = input.name.trim().toLowerCase().replace(/\W+(\w)/g, (...data) => data[1].toUpperCase());

            if (!name) {
                return;
            }
            if (!/\[\]$/.test(name)) {
                data[name] = callBack(input);

            } else {
                if (!data[name]) {
                    data[name] = [];
                }
                
                if (data[name] instanceof Array) {
                    data[name].push(callBack(input));
                }
            }
        });
    }

    let showReport = (function() {
        let data = [];

        let startReportOut = function() {
            document.querySelector(selector.reportArea).innerHTML = data.join('<br>');
            data = [];
        }

        return function(...report) {
            if (!data.length) {
                setTimeout(startReportOut, 1);
            }
            report.forEach(r => {
                data.push(r.toString());
            });
        }
    })();

    let initHandles = function() {
        initPeriodUnitValueHandles();
        initNumberValueHandles();
        initEntranceElevatorListHandles();
        initMainButtonHandles();
    }

    BX.ready(function() {
        initTemplateData();
        initHandles();
    });
})();