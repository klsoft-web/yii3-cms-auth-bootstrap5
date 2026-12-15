<?php

declare(strict_types=1);

namespace Klsoft\Yii3CmsAuthBootstrap5\Tests;

use PHPUnit\Framework\TestCase;
use Yiisoft\Di\Container;
use Yiisoft\Di\ContainerConfig;

use function dirname;

final class ConfigTest extends TestCase
{
    public function testBase(): void
    {
        $params = $this->getParams();
        $yii3CmsParam = $params['klsoft/yii3-cms'];
        $this->assertNotNull($yii3CmsParam, "Trying to get  the ['klsoft/yii3-cms'] parameter.");
        $authParam = $yii3CmsParam['auth'];
        $this->assertNotNull($authParam, "Trying to get  the ['klsoft/yii3-cms']['auth'] parameter.");
        $param = $authParam['layout'];
        $this->assertNull($param, "Trying to get  the ['klsoft/yii3-cms']['auth']['layout'] parameter.");
        $param = $authParam['redirectQueryParameterName'];
        $this->assertSame('redirect_uri', $param, "Trying to get  the ['klsoft/yii3-cms']['auth']['redirectQueryParameterName'] parameter.");
        $param = $authParam['minPasswordLength'];
        $this->assertSame(8, $param, "Trying to get  the ['klsoft/yii3-cms']['auth']['minPasswordLength'] parameter.");
        $param = $authParam['minNumberOfUppercaseLettersInPassword'];
        $this->assertSame(1, $param, "Trying to get  the ['klsoft/yii3-cms']['auth']['minNumberOfUppercaseLettersInPassword'] parameter.");
        $param = $authParam['minNumberOfLowercaseLettersInPassword'];
        $this->assertSame(1, $param, "Trying to get  the ['klsoft/yii3-cms']['auth']['minNumberOfLowercaseLettersInPassword'] parameter.");
        $param = $authParam['minNumberOfDigitsInPassword'];
        $this->assertSame(1, $param, "Trying to get  the ['klsoft/yii3-cms']['auth']['minNumberOfDigitsInPassword'] parameter.");
        $param = $authParam['minNumberOfSpecialCharactersInPassword'];
        $this->assertSame(1, $param, "Trying to get  the ['klsoft/yii3-cms']['auth']['minNumberOfSpecialCharactersInPassword'] parameter.");
        $param = $authParam['messagesPath'];
        $this->assertNotNull($param, "Trying to get  the ['klsoft/yii3-cms']['auth']['messagesPath'] parameter.");
    }

    private function createContainer(?array $params = null): Container
    {
        return new Container(
            ContainerConfig::create()->withDefinitions(
                $this->getDiConfig($params)
            ),
        );
    }

    private function getDiConfig(?array $params = null): array
    {
        $params ??= $this->getParams();
        return require dirname(__DIR__) . '/config/di.php';
    }

    private function getParams(): array
    {
        return require dirname(__DIR__) . '/config/params.php';
    }
}
