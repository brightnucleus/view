<?php

declare(strict_types=1);

namespace BrightNucleus\View\Tests;

use BrightNucleus\View\Engine\PHPEngine;
use BrightNucleus\View\Exception\FailedToLoadView;
use BrightNucleus\View\Location\FilesystemLocation;
use BrightNucleus\View\Support\Extensions;
use BrightNucleus\View\Support\URIHelper;
use BrightNucleus\View\View;
use BrightNucleus\View\View\BaseView;
use BrightNucleus\View\ViewBuilder;
use BrightNucleus\Views;

/**
 * @covers \BrightNucleus\View\View\AbstractView::render
 * @covers \BrightNucleus\View\View\AbstractView::section
 * @covers \BrightNucleus\View\View\AbstractView::assimilateContext
 * @covers \BrightNucleus\View\Engine\PHPEngine::getRenderCallback
 *
 * @uses \BrightNucleus\View\Engine\BaseEngineFinder
 * @uses \BrightNucleus\View\Engine\PHPEngine
 * @uses \BrightNucleus\View\Location\FilesystemLocation
 * @uses \BrightNucleus\View\Location\Locations
 * @uses \BrightNucleus\View\Support\AbstractFinder
 * @uses \BrightNucleus\View\Support\URIHelper
 * @uses \BrightNucleus\View\ViewBuilder
 * @uses \BrightNucleus\View\View\AbstractView
 * @uses \BrightNucleus\View\View\BaseView
 * @uses \BrightNucleus\View\View\BaseViewFinder
 * @uses \BrightNucleus\Views
 */
final class RenderingTest extends TestCase
{
    private const CONTEXT = ['site' => 'example', 'title' => 'outer', 'options' => ['a' => 1]];
    private const OUTPUT = 'outer[inner(example:inner:b)]outer';

    /**
     * @covers \BrightNucleus\View\Support\URIHelper::hasExtension
     * @covers \BrightNucleus\View\Support\Extensions::hasExtension
     */
    public function testExtensionChecksMatchTheExactSuffix(): void
    {
        self::assertTrue(URIHelper::hasExtension('café.php', 'php'));
        self::assertTrue(URIHelper::hasExtension('東京.é', '..é'));
        self::assertFalse(URIHelper::hasExtension('café.phpx', '.php'));
        self::assertFalse(URIHelper::hasExtension('templatephp', 'php'));
        self::assertFalse(URIHelper::hasExtension('template.PHP', '.php'));
        self::assertTrue(Extensions::hasExtension('café.php', '.php'));
        self::assertTrue(Extensions::hasExtension('templatephp', 'php'));
        self::assertTrue(Extensions::hasExtension('template', ''));
        self::assertFalse(Extensions::hasExtension('café.phpx', '.php'));
        self::assertFalse(Extensions::hasExtension('a', 'longer'));
    }

    public function testRenderWithMultibyteFilename(): void
    {
        $builder = new ViewBuilder();
        $builder->addLocation(new FilesystemLocation(__DIR__ . '/fixtures/sections', ['.php']));
        self::assertSame('Tokyo', $builder->create('東京')->render());
    }

    /** @uses \BrightNucleus\View\Support\Message */
    public function testTemplateExceptionRestoresOutputBuffers(): void
    {
        $uri = __DIR__ . '/fixtures/throw.php';
        $level = ob_get_level();
        $this->expectOutputString('');
        try {
            (new PHPEngine())->getRenderCallback($uri)();
            self::fail('Expected the template to throw.');
        } catch (FailedToLoadView $exception) {
            self::assertSame($level, ob_get_level());
            self::assertSame(42, $exception->getCode());
            self::assertInstanceOf(\RuntimeException::class, $exception->getPrevious());
            self::assertSame('template failed', $exception->getPrevious()->getMessage());
        }
    }

    public function testNestedSectionsOverrideOnlyTheirOwnContext(): void
    {
        $builder = new ViewBuilder();
        $builder->addLocation(new FilesystemLocation(__DIR__ . '/fixtures/sections', ['.php']));
        $view = $builder->create('parent');

        $this->expectOutputString('');
        self::assertInstanceOf(View::class, $view);
        self::assertSame(self::OUTPUT, $view->render(self::CONTEXT));
        self::assertSame(self::CONTEXT, $view->getContext());
        self::assertSame(
            ['site' => 'example', 'title' => 'inner', 'options' => ['b' => 2]],
            $builder->create('leaf')->getContext()
        );
    }

    public function testConcreteViewCanAlsoEchoTheReturnedStringOnce(): void
    {
        $builder = new ViewBuilder();
        $builder->addLocation(new FilesystemLocation(__DIR__ . '/fixtures/sections', ['.php']));
        $view = $builder->create('parent');
        self::assertInstanceOf(BaseView::class, $view);
        $this->expectOutputString(self::OUTPUT);
        self::assertSame(self::OUTPUT, $view->render(self::CONTEXT, true));
    }

    /**
     * @covers \BrightNucleus\Views::render
     * @runInSeparateProcess
     * @preserveGlobalState disabled
     */
    public function testFacadeReturnsTheRenderedStringWithoutEchoing(): void
    {
        Views::addLocation(new FilesystemLocation(__DIR__ . '/fixtures/sections', ['.php']));
        $this->expectOutputString('');
        self::assertSame(self::OUTPUT, Views::render('parent', self::CONTEXT));
    }
}
