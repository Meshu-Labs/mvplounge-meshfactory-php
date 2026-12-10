<?php

require_once __DIR__.'/../../../Labs/MeshFactory/Element/Form/MultiList.php';

$field = (new \MvpLounge\MeshFactory\Element\Field\MultiList())
    ->addName('types[]')->addLabel('Asset Types')->addOptions(array(1 => '<Laptop>', 2 => array('label' => 'Desk', 'group' => 'Non-IT')))
    ->addSelectedValues(array(2))->addSelectionRequired(true);
$html = $field->string();
foreach (array('name="types[]"', '&lt;Laptop&gt;', 'value="2" checked', 'data-required="true"', 'aria-label="Asset Types"') as $expected)
    if (strpos($html, $expected) === false) throw new RuntimeException('Missing multilist markup: '.$expected);
if (preg_match('/<label[^>]*>\s*<div class="field-inner-wrapper">/i', $html)) throw new RuntimeException('Multilist cannot be nested inside a label.');
echo "PASS: fluent multilist selection, labeling and escaping\n";