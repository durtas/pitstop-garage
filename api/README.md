# PitStop Garage: API e backoffice (Yii2)

Projeto Yii2 (template advanced) com duas partes:

- **Backoffice** (`backend/`): gestão das peças, categorias, carros, encomendas, avaliações e clientes. Só entra quem for administrador.
- **API REST** (`backend/modules/api/`): usada pela app Android. Responde sempre em JSON.

O `frontend/` vem com o template e não é usado.

## Instalar (primeira vez)

Precisas de PHP 8.2 ou mais recente, do Composer e de um MySQL. No Mac, a forma mais simples é o [Herd](https://herd.laravel.com), que traz o PHP e o Composer, mais o [DBngin](https://dbngin.com) para o MySQL. Ambos são gratuitos.

```bash
cd api
composer install
php init --env=Development --overwrite=All
```

Cria uma base de dados vazia com o nome `pitstop` (utf8mb4). O `php init` já põe `root` sem password em `127.0.0.1`. Se o teu MySQL for diferente, muda em `common/config/main-local.php`.

```bash
php yii migrate --interactive=0
```

As migrations criam as tabelas e os dados de teste: 7 categorias, 10 carros, 21 peças, avaliações e uma encomenda.

## Arrancar

```bash
php yii serve 0.0.0.0:8080 --docroot=@backend/web
```

- **Backoffice:** http://localhost:8080 (utilizador `admin`, password `admin12345`)
- **API:** http://localhost:8080/api/ping
- **No emulador Android**, o computador é o `10.0.2.2`, por isso o endereço do servidor é `http://10.0.2.2:8080`.

Clientes de teste para a app: `joao.silva@exemplo.pt` e `ana.costa@exemplo.pt`, os dois com a password `12345678`.

Para voltar aos dados de teste iniciais: `php yii migrate/fresh --interactive=0`.

## API

Os pedidos com 🔒 precisam do token que o login devolve. O token pode ir:

- no cabeçalho `Authorization: Bearer <token>`;
- ou no endereço, com `?access-token=<token>`.

O corpo dos pedidos pode ir em JSON ou como formulário (`x-www-form-urlencoded`).

| Pedido | Para quê | Corpo / parâmetros |
|---|---|---|
| `GET /api/ping` | Testar o endereço do servidor (ecrã Configurações) | |
| `POST /api/login` | Login, devolve `token` e `utilizador` | `email`, `password` |
| `POST /api/registo` | Criar conta, devolve `token` e `utilizador` | `nome`, `email`, `password` (mín. 8), `telefone` e `nif` (9 dígitos, opcionais) |
| `POST /api/logout` 🔒 | Invalida o token | |
| `GET /api/categorias` | Lista das categorias | |
| `GET /api/carros` | Lista dos carros (marca, modelo, anos) | |
| `GET /api/carros/{id}` | Um carro, para mostrar o carro guardado nas SharedPreferences | |
| `GET /api/pecas` | Catálogo | filtros opcionais: `carro_id`, `categoria_id`, `pesquisa` (nome, referência ou marca) |
| `GET /api/pecas/{id}?expand=carros,avaliacoes` | Detalhe da peça com os carros compatíveis e as avaliações | |
| `GET /api/avaliacoes?peca_id={id}` | Avaliações de uma peça | |
| `POST /api/avaliacoes` 🔒 | Avaliar uma peça (uma por cliente) | `peca_id`, `estrelas` (1 a 5), `comentario` |
| `PUT /api/avaliacoes/{id}` 🔒 | Alterar a sua avaliação | `estrelas`, `comentario` |
| `DELETE /api/avaliacoes/{id}` 🔒 | Apagar a sua avaliação | |
| `GET /api/carrinho` 🔒 | Linhas do carrinho, `num_artigos` e `total` | |
| `POST /api/carrinho` 🔒 | Adicionar peça (se já lá estiver, soma a quantidade) | `peca_id`, `quantidade` |
| `PUT /api/carrinho/{id}` 🔒 | Mudar a quantidade de uma linha | `quantidade` (até ao stock) |
| `DELETE /api/carrinho/{id}` 🔒 | Tirar uma linha | |
| `DELETE /api/carrinho` 🔒 | Esvaziar o carrinho | |
| `GET /api/encomendas` 🔒 | Encomendas do cliente, mais recentes primeiro | |
| `GET /api/encomendas/{id}` 🔒 | Detalhe da encomenda com as `linhas` (master/detail) | |
| `POST /api/encomendas` 🔒 | Cria a encomenda com o carrinho e esvazia-o | `morada`, `codigo_postal` (`2400-000`), `localidade`, `pagamento` (`mbway`, `multibanco` ou `cobranca`) |
| `POST /api/encomendas/{id}/cancelar` 🔒 | Cancelar (só se estiver `pendente`; o stock é reposto) | |

Para testar todos os pedidos sem a app, abre o `testes-api.http` no VS Code com a extensão **REST Client** e carrega em **Send Request** por cima de cada pedido.

### Respostas de erro

| Código | Quando | Corpo |
|---|---|---|
| `401` | Falta o token ou o login falhou | `{"message": "..."}` |
| `403` | O registo pertence a outro cliente | `{"message": "..."}` |
| `404` | O registo não existe | `{"message": "..."}` |
| `422` | Erros de validação | `[{"field": "email", "message": "Este email já está registado."}]` |
| `422` | Erro de regra (por exemplo, carrinho vazio ou encomenda que já não pode ser cancelada) | `{"message": "..."}` |

As mensagens já vêm em português e podem ser mostradas ao utilizador tal como chegam.

## Notas

- Na app, o endereço tem de ser `http://` sem SSL. Para o Android deixar fazer estes pedidos, é preciso `android:usesCleartextTraffic="true"` no `<application>` do `AndroidManifest.xml`.
- As fotos carregadas no backoffice ficam em `backend/web/uploads/`. Essa pasta não vai para o GitHub. A API devolve o endereço completo em `foto_url`, ou `null` se não houver foto.
- As peças e os carros dos dados de teste já têm imagem (créditos em `CREDITOS-IMAGENS.md`). A API devolve-a em `foto_url`, tanto nas peças como nos carros.
- Um "carro" é uma geração de um modelo (por exemplo, Renault Clio IV de 2012 a 2019). Uma peça serve em vários carros e um carro tem várias peças: é a tabela `peca_carro`.
- **No servidor da UC:** a pasta pública é `backend/web`. Usa `php init --env=Production`, configura a base de dados em `common/config/main-local.php` e corre `php yii migrate`.
