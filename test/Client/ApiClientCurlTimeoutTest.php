<?php

namespace CyberSource\Test\Client;

use PHPUnit\Framework\TestCase;
use CyberSource\ApiClient;
use CyberSource\ApiException;
use CyberSource\Configuration;
use CyberSource\Authentication\Core\MerchantConfiguration;
use CyberSource\Authentication\Util\GlobalParameter;

/**
 * Tests for ApiClient::callApi() — focused on the curl timeout wiring fixed
 * for resilience findings RF-052 / RF-003
 * (https://github.trusted.visa.com/vgitapps/resilience/issues/4229,
 * https://github.trusted.visa.com/vgitapps/resilience/issues/4195). The old
 * code only called curl_setopt(CURLOPT_TIMEOUT/CURLOPT_CONNECTTIMEOUT, ...)
 * when the configured value was non-zero, so a merchant's thread calling
 * the SDK could hang forever against a CyberSource vendor brown-out/hang.
 *
 * These tests point the client at a local TCP listener that accepts the
 * connection (so the TCP/TLS connect phase succeeds immediately) but never
 * writes a response, reproducing that hang locally and deterministically.
 */
class ApiClientCurlTimeoutTest extends TestCase
{
    /** @var resource|null */
    private $hangingServer;

    protected function tearDown(): void
    {
        if (is_resource($this->hangingServer)) {
            fclose($this->hangingServer);
        }
    }

    public function testCallApiAbortsWithinConfiguredTimeoutInsteadOfHangingForever(): void
    {
        $port = $this->startHangingServer();

        $config = new Configuration();
        $config->setCurlTimeout(1);
        $config->setCurlConnectTimeout(1);

        $apiClient = new ApiClient($config, $this->buildMerchantConfig($port));

        $start = microtime(true);
        try {
            $apiClient->callApi('/test', 'GET', [], null, ['Accept' => 'application/json']);
            $this->fail('Expected an ApiException because the server never responds.');
        } catch (ApiException $e) {
            // Expected: the call must abort, not hang.
        }
        $elapsed = microtime(true) - $start;

        $this->assertLessThan(
            5.0,
            $elapsed,
            'callApi() took ' . $elapsed . 's — it hung well past the configured 1s timeout instead of aborting.'
        );
    }

    /**
     * This is the exact scenario the finding describes: a merchant who
     * configures nothing. Before the fix, Configuration shipped
     * curlTimeout = 0 / curlConnectTimeout = 0 and ApiClient only applied
     * them when non-zero, so this call would never return. It must now
     * abort within the shipped default (12s) instead of hanging forever.
     */
    public function testCallApiAbortsUsingShippedDefaultsInsteadOfHangingForever(): void
    {
        $port = $this->startHangingServer();

        // Deliberately unmodified: exercises the shipped defaults.
        $config = new Configuration();

        $apiClient = new ApiClient($config, $this->buildMerchantConfig($port));

        $start = microtime(true);
        try {
            $apiClient->callApi('/test', 'GET', [], null, ['Accept' => 'application/json']);
            $this->fail('Expected an ApiException because the server never responds.');
        } catch (ApiException $e) {
            // Expected: the call must abort, not hang.
        }
        $elapsed = microtime(true) - $start;

        $this->assertLessThan(
            20.0,
            $elapsed,
            'callApi() took ' . $elapsed . 's using the shipped defaults — it hung instead of aborting.'
        );
    }

    /**
     * Starts a TCP listener bound to an OS-assigned loopback port and
     * returns that port. The listen backlog completes the TCP handshake at
     * the OS level as soon as a client connects, so curl's connect phase
     * succeeds immediately even though this process never calls accept() —
     * the request then hangs waiting for an HTTP response that never
     * arrives, exactly like a CyberSource vendor hang would.
     */
    private function startHangingServer(): int
    {
        $this->hangingServer = stream_socket_server('tcp://127.0.0.1:0', $errno, $errstr);
        $this->assertNotFalse($this->hangingServer, "failed to start stub TCP server: $errstr");

        $name = stream_socket_get_name($this->hangingServer, false);
        return (int) substr($name, strrpos($name, ':') + 1);
    }

    private function buildMerchantConfig(int $port): MerchantConfiguration
    {
        $merchantConfig = new MerchantConfiguration();
        $merchantConfig->setAuthenticationType(GlobalParameter::HTTP_SIGNATURE);
        $merchantConfig->setMerchantID('test_merchant');
        $merchantConfig->setApiKeyID('test_key_id');
        $merchantConfig->setSecretKey(base64_encode('test_secret'));
        $merchantConfig->setHost('127.0.0.1');
        // Plain http:// so curl talks to the local stub server directly,
        // bypassing the TLS handshake the normal https host would require.
        $merchantConfig->setIntermediateHost("http://127.0.0.1:{$port}");

        return $merchantConfig;
    }
}
