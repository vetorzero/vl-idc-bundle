# Changelog

As mudanças de cada versão, para saber o que atualizar ao subir de versão. O formato segue o
[Keep a Changelog](https://keepachangelog.com/pt-BR/1.1.0/), e as versões, o
[Versionamento Semântico](https://semver.org/lang/pt-BR/).

## 2.1.1 - 2026-12-01

### Corrigido

- `VlIdcClient::redirect()` declara o retorno `RedirectResponse`, e o `DebugClassLoader` do Symfony
  para de acusar a deprecation.

## 2.1.0 - 2026-12-01

### Adicionado

- `VlIdcProvider::getEndSessionUrl()`, o endereço para sair também da central.

## 2.0.0 - 2026-12-01

### Quebra de compatibilidade

- `IdTokenVerifier::verify()` exige o `nonce` do pedido de login, como pede o guia de integração
  da central, e recusa o id_token sem ele ou com outro. Para atualizar:
  1. troque o `client_class` do `knpu_oauth2_client` para `VetorZero\VlIdcBundle\OAuth\VlIdcClient`;
  2. passe o `nonce` ao conferir o id_token: `verify($idToken, $client->consumeNonce())`.

### Adicionado

- `VlIdcClient`, o client do login: o `OAuth2PKCEClient` do KnpU que também manda um `nonce` no
  pedido de login e o devolve com `consumeNonce()`. Use-o como `client_class` do
  `knpu_oauth2_client`.

### Alterado

- Licença MIT.

## 1.0.0 - 2026-11-18

Primeira versão.

### Adicionado

- Login via OpenID Connect: `VlIdcProvider` para o `league/oauth2-client` e
  `IdTokenVerifier` para o id_token.
- Tokens máquina-a-máquina: `ServiceTokenProvider` para pedir (`client_credentials`) e
  `ServiceTokenValidator` para validar os recebidos.
- `ApiClient`, cliente da API da central.
- Receptor dos webhooks da central, que despacha `SecurityEventReceived`.
- Receptor do back-channel logout, que despacha `BackchannelLogoutReceived`.
