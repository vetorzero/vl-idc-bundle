# Changelog

As mudanças de cada versão, para saber o que atualizar ao subir de versão. O formato segue o
[Keep a Changelog](https://keepachangelog.com/pt-BR/1.1.0/), e as versões, o
[Versionamento Semântico](https://semver.org/lang/pt-BR/).

## Não lançado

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
