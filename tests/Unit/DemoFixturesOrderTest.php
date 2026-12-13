<?php

declare(strict_types=1);

namespace Tests\Tmonier\SyliusQuickOrderPlugin\Unit;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Yaml\Yaml;

/**
 * The demo catalog holds a variant without price on purpose (QO-TEE-XL-RED). Sylius's "order"
 * fixture picks random variants of the channel and throws on a variant without price, so the
 * demo orders must be created before that catalog exists (main run 49128314733).
 */
final class DemoFixturesOrderTest extends TestCase
{
    public function testTheDemoOrdersAreCreatedBeforeTheCatalogWithAnUnpricedVariant(): void
    {
        $fixtures = $this->defaultSuiteFixtures();

        self::assertGreaterThan(
            $this->priority($fixtures, 'tmonier_quick_order_demo_catalog'),
            $this->priority($fixtures, 'tmonier_quick_order_demo_orders'),
            'Higher priority runs first: the demo orders must run before the demo catalog.',
        );
    }

    /**
     * @return array<mixed>
     */
    private function defaultSuiteFixtures(): array
    {
        $config = Yaml::parseFile(sprintf('%s/../TestApplication/config/config.yaml', __DIR__));
        self::assertIsArray($config);
        self::assertIsArray($config['sylius_fixtures'] ?? null);
        self::assertIsArray($config['sylius_fixtures']['suites'] ?? null);
        self::assertIsArray($config['sylius_fixtures']['suites']['default'] ?? null);
        self::assertIsArray($config['sylius_fixtures']['suites']['default']['fixtures'] ?? null);

        return $config['sylius_fixtures']['suites']['default']['fixtures'];
    }

    /**
     * @param array<mixed> $fixtures
     */
    private function priority(array $fixtures, string $name): int
    {
        $fixture = $fixtures[$name] ?? null;
        self::assertIsArray($fixture);
        self::assertIsInt($fixture['priority'] ?? null);

        return $fixture['priority'];
    }
}
