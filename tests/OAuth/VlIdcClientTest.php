<?php

declare(strict_types=1);

namespace VetorZero\VlIdcBundle\Tests\OAuth;

use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use VetorZero\VlIdcBundle\OAuth\VlIdcClient;
use VetorZero\VlIdcBundle\OAuth\VlIdcProvider;

class VlIdcClientTest extends TestCase
{
    private VlIdcClient $client;


    protected function setUp(): void
    {
        $request = new Request();
        $request->setSession(new Session(new MockArraySessionStorage()));
        $requestStack = new RequestStack();
        $requestStack->push($request);

        $provider = new VlIdcProvider([
            'clientId' => 'ferias-test',
            'redirectUri' => 'https://ferias.test/check',
            'baseUrl' => 'https://central.test',
        ]);

        $this->client = new VlIdcClient($provider, $requestStack);
    }


    public function testSendsTheNonceOfTheSessionInTheLoginRequest(): void
    {
        $query = $this->loginQuery();

        $this->assertMatchesRegularExpression('{^[0-9a-f]{64}$}', $query['nonce']);
        $this->assertSame($query['nonce'], $this->client->consumeNonce());
    }


    public function testKeepsThePkce(): void
    {
        $this->assertSame('S256', $this->loginQuery()['code_challenge_method']);
    }


    public function testUsesANewNonceForEachLogin(): void
    {
        $this->assertNotSame($this->loginQuery()['nonce'], $this->loginQuery()['nonce']);
    }


    public function testTheNonceIsGoodForOneLoginOnly(): void
    {
        $this->loginQuery();
        $this->client->consumeNonce();

        $this->assertSame('', $this->client->consumeNonce());
    }


    public function testHasNoNonceWithoutALoginRequest(): void
    {
        $this->assertSame('', $this->client->consumeNonce());
    }


    /** @return array<string, string> */
    private function loginQuery(): array
    {
        parse_str((string)parse_url($this->client->redirect(['openid'])->getTargetUrl(), PHP_URL_QUERY), $query);

        return $query;
    }
}
