<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

\Bitrix\Main\Loader::includeModule('main');
\Bitrix\Main\Loader::includeModule('crm');

class CBPStripBBCodeActivity extends CBPActivity
{
    public function __construct($name)
    {
        parent::__construct($name);
        $this->arProperties = array(
            "Title" => "",
            "DealId" => "",
            "FieldName" => "UF_CRM_1766486911620",
            "Result" => "",
        );
    }

    public function Execute()
    {
        $this->Result = "";

        try {
            // Получаем ID сделки
            $dealId = $this->DealId;
            $fieldName = $this->FieldName;

            if (empty($dealId)) {
                $this->WriteToTrackingService("Ошибка: ID сделки не указан");
                return CBPActivityExecutionStatus::Closed;
            }

            if (empty($fieldName)) {
                $this->WriteToTrackingService("Ошибка: Имя поля не указано");
                return CBPActivityExecutionStatus::Closed;
            }

            // Получаем данные сделки
            $deal = \CCrmDeal::GetByID($dealId, false);

            if (!$deal) {
                $this->WriteToTrackingService("Ошибка: Сделка с ID={$dealId} не найдена");
                return CBPActivityExecutionStatus::Closed;
            }

            // Получаем текст с BBCODE
            $dirtyText = $deal["COMMENTS"] ?? '';

            if (empty($dirtyText)) {
                $this->WriteToTrackingService("Предупреждение: Поле {$fieldName} пустое");
                return CBPActivityExecutionStatus::Closed;
            }

            $this->WriteToTrackingService("Исходный текст: " . $dirtyText);

            // Очищаем BBCODE
            $cleanText = $this->StripBBCode($dirtyText);

            $this->WriteToTrackingService("Очищенный текст: " . $cleanText);

            // Обновляем поле сделки
            $result = $this->UpdateDealField($dealId, $fieldName, $cleanText);

            if ($result === true) {
                $this->Result = $cleanText;
                $this->WriteToTrackingService("Поле успешно обновлено");
            } else {
                $this->WriteToTrackingService("Ошибка при обновлении поля: " . $result);
            }

        } catch (Exception $e) {
            $this->WriteToTrackingService("Исключение: " . $e->getMessage());
        }

        return CBPActivityExecutionStatus::Closed;
    }

    /**
     * Очистка BBCODE из текста
     */
    private function StripBBCode($text)
    {
        if (empty($text)) {
            return $text;
        }

        // Удаляем все BBCODE теги
        $text = preg_replace('/\[\/?[^\]]+\]/', '', $text);

        // Убираем лишние пробелы
        $text = preg_replace('/\s+/', ' ', $text);

        return trim($text);
    }

    /**
     * Обновление поля сделки
     */
    private function UpdateDealField($dealId, $fieldName, $fieldValue)
    {
        try {
            $deal = new \CCrmDeal(false);
            
            $fields = array(
                $fieldName => $fieldValue
            );

            $result = $deal->Update($dealId, $fields);

            if ($result) {
                return true;
            } else {
                global $APPLICATION;
                $exception = $APPLICATION->GetException();
                return $exception ? $exception->GetString() : 'Unknown error';
            }
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    public static function ValidateProperties($arTestProperties = array(), CBPWorkflowTemplateUser $user = null)
    {
        $errors = array();

        if (!isset($arTestProperties["DealId"]) || $arTestProperties["DealId"] === "") {
            $errors[] = array(
                "code" => "Empty", 
                "parameter" => "DealId", 
                "message" => "Deal ID is required"
            );
        }

        if (!isset($arTestProperties["FieldName"]) || $arTestProperties["FieldName"] === "") {
            $errors[] = array(
                "code" => "Empty", 
                "parameter" => "FieldName", 
                "message" => "Field Name is required"
            );
        }

        return array_merge($errors, parent::ValidateProperties($arTestProperties, $user));
    }

    public static function GetPropertiesDialog($documentType, $activityName, $arWorkflowTemplate, $arWorkflowParameters, $arWorkflowVariables, $arCurrentValues, $formName = "")
    {
        $runtime = CBPRuntime::GetRuntime();

        $arMap = [
            'DealId' => 'dealid',
            'FieldName' => 'fieldname',
        ];

        if (!is_array($arCurrentValues)) {
            $arCurrentValues = [];
            $arCurrentActivity = &CBPWorkflowTemplateLoader::FindActivityByName($arWorkflowTemplate, $activityName);
            if (is_array($arCurrentActivity["Properties"])) {
                foreach ($arMap as $propertyKey => $fieldName) {
                    $arCurrentValues[$fieldName] = $arCurrentActivity["Properties"][$propertyKey] ?? "";
                }
            }
        }

        return $runtime->ExecuteResourceFile(__FILE__, "properties_dialog.php", ["arCurrentValues" => $arCurrentValues]);
    }

    public static function GetPropertiesDialogValues($documentType, $activityName, &$arWorkflowTemplate, &$arWorkflowParameters, &$arWorkflowVariables, $arCurrentValues, &$arErrors)
    {
        $arErrors = [];

        $arMap = [
            'DealId' => 'dealid',
            'FieldName' => 'fieldname',
        ];

        $arProperties = [];
        foreach ($arMap as $key => $value) {
            $arProperties[$key] = $arCurrentValues[$value] ?? "";
        }

        $arErrors = self::ValidateProperties($arProperties);
        if (!empty($arErrors)) {
            return false;
        }

        $arCurrentActivity = &CBPWorkflowTemplateLoader::FindActivityByName($arWorkflowTemplate, $activityName);
        $arCurrentActivity["Properties"] = $arProperties;

        return true;
    }
}
