<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use ElifeSDK\Articles;
use ElifeSDK\Configuration;
use ElifeSDK\ELifeSciencesAPISDK;
use ElifeSDK\GetParams\Subjects as SubjectsParams;
use ElifeSDK\Subjects;

ELifeSciencesAPISDK::configure(new Configuration());

$params = new SubjectsParams();
$params->perPage = 5;
$subjects = Subjects::get($params);
echo $subjects->total, " subjects\n";
foreach ($subjects->items as $subject) {
    echo '- ', $subject->name, "\n";
}

$article = Articles::getById(9560);   // a research article (VOR or POA model)
echo $article->title, "\n";
