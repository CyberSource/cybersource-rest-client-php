<?php

namespace CyberSource\Test\Client;

use PHPUnit\Framework\TestCase;
use CyberSource\Configuration;

/**
 * Tests for Configuration — focused on the curl timeout defaults and
 * validation introduced to fix resilience findings RF-052 / RF-003
 * (https://github.trusted.visa.com/vgitapps/resilience/issues/4229,
 * https://github.trusted.visa.com/vgitapps/resilience/issues/4195): a
 * merchant configuring nothing used to get curlTimeout = 0 /
 * curlConnectTimeout = 0, which cURL treats as "no timeout", letting a
 * CyberSource hang pin a merchant thread indefinitely.
 */
class ConfigurationTest extends TestCase
{
    private Configuration $config;

    protected function setUp(): void
    {
        $this->config = new Configuration();
    }

    // -----------------------------------------------------------------------
    // Defaults: must be finite, never the old 0 ("no timeout") sentinel
    // -----------------------------------------------------------------------

    public function testDefaultCurlTimeoutIsFiniteAndNonZero(): void
    {
        $this->assertSame(12, $this->config->getCurlTimeout());
    }

    public function testDefaultCurlConnectTimeoutIsFiniteAndNonZero(): void
    {
        $this->assertSame(2, $this->config->getCurlConnectTimeout());
    }

    // -----------------------------------------------------------------------
    // setCurlTimeout() / setCurlConnectTimeout(): 0 and negative values must
    // be rejected rather than silently meaning "infinite".
    // -----------------------------------------------------------------------

    public function testSetCurlTimeoutRejectsZero(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->config->setCurlTimeout(0);
    }

    public function testSetCurlTimeoutRejectsNegativeValue(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->config->setCurlTimeout(-5);
    }

    public function testSetCurlTimeoutRejectsNonNumericValue(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->config->setCurlTimeout('not-a-number');
    }

    public function testSetCurlConnectTimeoutRejectsZero(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->config->setCurlConnectTimeout(0);
    }

    public function testSetCurlConnectTimeoutRejectsNegativeValue(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->config->setCurlConnectTimeout(-1);
    }

    public function testSetCurlConnectTimeoutRejectsNonNumericValue(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->config->setCurlConnectTimeout('not-a-number');
    }

    // -----------------------------------------------------------------------
    // A merchant must still be able to pick its own positive, finite bound.
    // -----------------------------------------------------------------------

    public function testSetCurlTimeoutAcceptsPositiveValueAndIsReadableBack(): void
    {
        $this->config->setCurlTimeout(30);
        $this->assertSame(30, $this->config->getCurlTimeout());
    }

    public function testSetCurlConnectTimeoutAcceptsPositiveValueAndIsReadableBack(): void
    {
        $this->config->setCurlConnectTimeout(5);
        $this->assertSame(5, $this->config->getCurlConnectTimeout());
    }

    public function testSetCurlTimeoutReturnsFluentInterface(): void
    {
        $result = $this->config->setCurlTimeout(30);
        $this->assertSame($this->config, $result);
    }

    public function testSetCurlConnectTimeoutReturnsFluentInterface(): void
    {
        $result = $this->config->setCurlConnectTimeout(5);
        $this->assertSame($this->config, $result);
    }
}
