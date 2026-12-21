<?php

declare(strict_types=1);

use BrightNucleus\Config\ConfigFactory;
use BrightNucleus\View\Engine\BaseEngineFinder;
use BrightNucleus\View\Engine\PHPEngine;
use BrightNucleus\View\Exception\FailedToInstantiateFindable;
use BrightNucleus\View\Exception\FailedToInstantiateView;
use BrightNucleus\View\Exception\FailedToLoadView;
use BrightNucleus\View\Exception\InvalidContextAddingBehavior;
use BrightNucleus\View\View\BaseView;
use BrightNucleus\View\ViewBuilder;

require dirname(__DIR__, 2) . '/vendor/autoload.php';
chdir(__DIR__);

$engine = new PHPEngine();
$missing = static function () use ($engine): void {
    try {
        $engine->getRenderCallback('missing.php');
    } catch (FailedToLoadView $exception) {
        echo $exception->getMessage(), "\n";
    }
};
$missing();
try {
    $engine->getRenderCallback('throw.php')();
} catch (FailedToLoadView $exception) {
    echo $exception->getMessage(), "\n";
}

$builder = new ViewBuilder();
try {
    $builder->getView('page.php', $engine, 1);
} catch (FailedToInstantiateView $exception) {
    echo $exception->getMessage(), "\n";
}
try {
    $config = ConfigFactory::create(['Engines' => [], 'NullObject' => 1]);
    (new BaseEngineFinder($config))->getNullObject();
} catch (FailedToInstantiateFindable $exception) {
    echo $exception->getMessage(), "\n";
}
try {
    (new BaseView('page.php', $engine, $builder))->addToContext('title', 1, 'unknown');
} catch (InvalidContextAddingBehavior $exception) {
    echo $exception->getMessage(), "\n";
}

require __DIR__ . '/global-translator.php';
$missing();

require __DIR__ . '/engine-translator.php';
$missing();
