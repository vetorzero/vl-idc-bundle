<?php

declare(strict_types=1);

namespace VetorZero\VlIdcBundle\OAuth;

use KnpU\OAuth2ClientBundle\Client\OAuth2PKCEClient;
use Symfony\Component\HttpFoundation\RedirectResponse;

/**
 * Client do login na central: além do PKCE, manda um `nonce` no pedido de login e o guarda na
 * sessão, para conferir no id_token com o `IdTokenVerifier`.
 */
class VlIdcClient extends OAuth2PKCEClient
{
    public const string NONCE_KEY = 'vl_idc_nonce';


    public function redirect(array $scopes = [], array $options = []): RedirectResponse
    {
        $this->getSession()->set(self::NONCE_KEY, $nonce = bin2hex(random_bytes(32)));

        return parent::redirect($scopes, $options + ['nonce' => $nonce]);
    }


    /**
     * Devolve o `nonce` do pedido de login e o tira da sessão: ele vale para um login só.
     *
     * @return string vazio se não houver pedido de login na sessão (o `IdTokenVerifier` recusa)
     */
    public function consumeNonce(): string
    {
        $session = $this->getSession();
        $nonce = $session->get(self::NONCE_KEY);
        $session->remove(self::NONCE_KEY);

        return \is_string($nonce) ? $nonce : '';
    }
}
