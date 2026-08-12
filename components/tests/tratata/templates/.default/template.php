<?
    $APPLICATION->SetTitle('Создание проекта здания');
    $APPLICATION->SetAdditionalCSS('/bitrix/components/bitrix/main.ui.filter/templates/.default/style.css'); // for checkbox
    $minDate = date('Y-m-d');
?>
<form action="/tratata" method="POST">
<!-- FORM START (NEEDS FOR PhpBrowser, codeception:fillField NOT SEE WITHOUT THIS TAG) ! Обнаружить это помог Gemeni (ChatGPT и Алиса не спавились) -->

<span id="report"></span>

<div class="build-project">
    <div class="build-project-part build-project-name">
        <span class="build-project-part-title build-project-name-title">Название проекта здания</span>
        <span class="build-project-part-value build-project-name-value">
            <input type="text" name="name">
        </span>
    </div>
    <div class="build-project-part build-project-description">
        <span class="build-project-part-title build-project-description-title">Описание цели здания</span>
        <span class="build-project-part-value build-project-description-value">
            <textarea name="description"></textarea>
        </span>
    </div>
    <div class="build-project-part build-project-period">
        <span class="build-project-part-title build-project-period-title">Даты начала и завершения</span>
        <span class="build-project-part-value build-project-period-value">
            <input type="date" name="period-start" min="<?=$minDate?>">
            <input type="date" name="period-finish" min="<?=$minDate?>">
        </span>
    </div>

    <div class="build-project-part build-project-floor-count">
        <span class="build-project-part-title build-project-floor-count-title">Количество этажей</span>
        <span class="build-project-part-value build-project-floor-count-value">
            <input type="number" name="floor-count" min="2">
        </span>
    </div>

    <div class="build-project-part build-project-apartment-count">
        <span class="build-project-part-title build-project-apartment-count-title">Количество квартир/комнат на этаже у одного подъезда</span>
        <span class="build-project-part-value build-project-apartment-count-value">
            <input type="number" name="apartment-count" min="2">
        </span>
    </div>

    <div class="build-project-part build-project-entrance-count">
        <span class="build-project-part-title build-project-entrance-count-title">Количество подьездов</span>
        <span class="build-project-part-value build-project-entrance-count-value">
            <input type="number" name="entrance-count" min="4">
        </span>
    </div>

    <div class="build-project-part build-project-entrance-parking-exists">
        <span class="build-project-part-title build-project-entrance-parking-exists-title">Парковка у каждого подъезда</span>
        <span class="build-project-part-value build-project-entrance-parking-exists-value">
            <!-- BITRIX CHECKBOX STYLE -->
            <input type="checkbox" name="entrance-parking-exists" checked>
        </span>
    </div>

    <div class="build-project-part build-project-entrance-elevator-exists">
        <span class="build-project-part-title build-project-entrance-elevator-exists-title">Лифт в каждом подъезде</span>
        <span class="build-project-part-value build-project-entrance-elevator-exists-value">
            <!-- BITRIX CHECKBOX STYLE -->
            <input type="checkbox" name="entrance-elevator-exists" checked>
        </span>
    </div>

    <div class="build-project-entrance-elevator-list">
        <div class="build-project-entrance-elevator-list-head">
            <span class="build-project-entrance-elevator-list-head-title">Подъезды</span>
            <span class="build-project-entrance-elevator-list-head-button build-project-entrance-elevator-list-head-hide-button">скрыть</span>
            <span class="build-project-entrance-elevator-list-head-button build-project-entrance-elevator-list-head-show-button">открыть</span>
        </div>
        <div class="build-project-entrance-elevator-list-body">

        </div>
        <span class="build-project-entrance-elevator-list-add ui-btn ui-btn-primary --air ui-btn-no-caps">Добавить подъезд</span>
    </div>

    <div class="build-project-buttons">
        <span class="build-project-button build-project-add-button ui-btn ui-btn-primary --air ui-btn-no-caps --style-filled-success">Добавить проект</span>
    </div>
</div>

<!-- FORM END -->
</form>

<tratata-template data-code="entrance">
    <div class="build-project-entrance-unit">
        <span class="build-project-entrance-unit-delete"></span>
        <div class="build-project-entrance-unit-parameter build-project-entrance-unit-name">
            <span class="build-project-entrance-unit-parameter-title build-project-entrance-unit-name-title">Название подъезда</span>
            <span class="build-project-entrance-unit-parameter-value build-project-entrance-unit-name-value">
                <input type="text" name="entrance-name[]" value="{{NAME}}">
            </span>
        </div>
        <div class="build-project-entrance-unit-parameter build-project-entrance-unit-parking-exists">
            <span class="build-project-entrance-unit-parameter-title build-project-entrance-unit-parking-exists-title">Имеется парковка?</span>
            <span class="build-project-entrance-unit-parameter-value build-project-entrance-unit-parking-exists-value">
                <input type="checkbox" name="entrance-parking[]" {{PARKING_CHECKED}}>
            </span>
        </div>
        <div class="build-project-entrance-unit-parameter build-project-entrance-unit-elevator-exists">
            <span class="build-project-entrance-unit-parameter-title build-project-entrance-unit-elevator-exists-title">Имеется лифт?</span>
            <span class="build-project-entrance-unit-parameter-value build-project-entrance-unit-elevator-exists-value">
                <input type="checkbox" name="entrance-elevator[]" {{ELEVATOR_CHECKED}}>
            </span>
        </div>
    </div>
</tratata-template>