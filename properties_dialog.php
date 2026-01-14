<tr>
  <td align="right" width="40%"><b>ID сделки</b>:</td>
  <td width="60%">
    <?= CBPDocument::ShowParameterField("int", 'dealid', $arCurrentValues['dealid'], ['size' => '50']) ?>
  </td>
</tr>
<tr>
  <td align="right" width="40%"><b>Имя поля</b>:</td>
  <td width="60%">
    <?= CBPDocument::ShowParameterField("string", 'fieldname', $arCurrentValues['fieldname'], ['size' => '50']) ?>
  </td>
</tr>