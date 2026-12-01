<?php

declare(strict_types=1);

namespace VetorZero\VlIdcBundle\Tests\OAuth;

use PHPUnit\Framework\TestCase;
use VetorZero\VlIdcBundle\OAuth\VlIdcProvider;

class VlIdcProviderTest extends TestCase
{
    public function testBuildsTheEndSessionUrl(): void
    {
        $provider = new VlIdcProvider([
            'clientId' => 'ferias-test',
            'baseUrl' => 'https://central.test/',
        ]);

        $this->assertSame(
            'https://central.test/end-session?client_id=ferias-test&post_logout_redirect_uri=https%3A%2F%2Fferias.test%2F%3Fx%3D1',
            $provider->getEndSessionUrl('https://ferias.test/?x=1'),
        );
    }
}
