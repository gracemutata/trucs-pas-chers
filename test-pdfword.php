<?php

require '/vendor/autoload.php';

require_once 'path/to/PHPWord/src/PhpWord/Autoloader.php';

$section = $phpWork->addSection();



$section->addText("Bienvenue sur trucs-pas-chers");

$writer = IOFactory::createWriter($oPhpWord, 'PDF');
$writer->save(__DIR__ . '/sample.pdf');

header("Location: saves/trucs-pas-chers");