<?php

require __DIR__ . '/../vendor/autoload.php';

// Les classes du projet sont "final" : on lève la restriction pour pouvoir les simuler en test
DG\BypassFinals::enable();

require __DIR__ . '/../autoload.php';
