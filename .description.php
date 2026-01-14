<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$arActivityDescription = array(
    "NAME" => GetMessage("STRIP_BBCODE_NAME"),
    "DESCRIPTION" => GetMessage("STRIP_BBCODE_DESC"),
    "TYPE" => "activity",
    "CLASS" => "StripBBCodeActivity",
    "JSCLASS" => "BizProcActivity",
    "CATEGORY" => array("ID" => "other"),
    "PROPERTIES" => array(
        "DealId" => array(
            "Name" => GetMessage("STRIP_BBCODE_DEAL_ID"),
            "Type" => "int",
            "Required" => true,
            "Default" => ""
        ),
        "FieldName" => array(
            "Name" => GetMessage("STRIP_BBCODE_FIELD_NAME"),
            "Type" => "string",
            "Required" => true,
            "Default" => "UF_CRM_1766486911620"
        ),
    ),
    "RETURN" => array(
        "Result" => array(
            "NAME" => "Очищенный текст",
            "TYPE" => "string",
        ),
    )
);
?>