# Teste Técnico - Gerenciamento de Produtos 

## Descrição
Aplicação web: CRUD de produtos, com API RESTful protegida, upload de imagens, filtros, arquitetura SOLID, testes automatizados e documentação Swagger.
Backend em Laravel, frontend Vue + TypeScript e Bootstrap.

### Como rodar o frontend
```bash
cd frontend
npm install
npm run dev
```
O app estará disponível em `http://localhost:5174` (ou porta informada pelo Vite).

### Integração frontend-backend
- O backend deve estar rodando em `http://localhost` (padrão do Sail).
- O frontend faz requisições para `http://localhost/api`.
- Certifique-se de que o CORS está habilitado no backend para acesso do frontend.
- O token de autenticação é salvo no `localStorage` e enviado automaticamente nas requisições protegidas.

### Stack utilizada

#### Frontend
- Vue 3 + TypeScript + Vite
- Bootstrap 5
- Axios
- Pinia (state management)
- Vue Router

#### Backend
- Laravel 10+ (Sail)
- PHP 8.1+
- MySQL 8+
- Docker/Docker Compose
- Sanctum (autenticação API)
- L5-Swagger (documentação)
- PHPUnit (testes)
- SOLID (Service, Repository, Policy)
  
## Como executar
```bash
git clone <seu-repo>
cd test-produtcs
./vendor/bin/sail up -d
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail artisan storage:link
```

## Como executar os testes
```bash
./vendor/bin/sail test
```

## Endpoints principais
- `GET /api/products` (listagem, filtros: price_min, price_max, stock_min, stock_max)
- `POST /api/products` (criação, upload de imagem)
- `GET /api/products/{id}` (detalhes)
- `PUT /api/products/{id}` (atualização, upload de imagem)
- `DELETE /api/products/{id}` (exclusão)
- `POST /api/issueToken` (autenticação e emissão de token)

## Autenticação
- Gere token via endpoint `/api/issueToken`:
```http
POST /api/issueToken
Content-Type: application/json

{
	"email": "seu@email.com",
	"password": "sua_senha"
}
```
- A resposta será:
```json
{
	"message": "Token emitido com sucesso",
	"data": {
		"token": "...",
		"token_auth": "Bearer ..."
	},
	"errors": null
}
```
- Envie `Authorization: Bearer <token>` nas requisições protegidas.
## Padrão de resposta da API
Todas as respostas seguem o padrão:
```json
{
	"message": "Mensagem clara sobre o resultado",
	"data": { ... }, // omitido em erros
	"errors": [ ... ] // null ou array de erros
}
```

Exemplo de sucesso (criação de produto):
```json
{
	"message": "Produto criado com sucesso",
	"data": {
		"id": 1,
		"name": "Tênis Fila",
		"description": "Cor branca e número 44",
		"price": 500.00,
		"stock_quantity": 10,
		"image_url": "http://localhost/storage/products/abc.jpg",
		"created_at": "...",
		"updated_at": "..."
	},
	"errors": null
}
```

Exemplo de erro (produto não encontrado):
```json
{
	"message": "Produto não encontrado",
	"errors": ["Produto não encontrado"]
}
```
## Observações
- Todas as mensagens da API estão em português.
- O campo `data` é omitido em respostas de erro.

## Upload de Imagem
- Envie campo `image` (file) no POST/PUT
- Imagem acessível via campo `image_url` na resposta
- Exemplo usando curl:
```bash
curl -X POST \
	'http://localhost/api/products' \
	-H 'Authorization: Bearer <token>' \
	-F 'name=Produto Teste' \
	-F 'description=Descrição' \
	-F 'price=100' \
	-F 'stock_quantity=10' \
	-F 'image=@/caminho/para/imagem.jpg;type=image/jpeg'
```

## Filtros
- Exemplo: `/api/products?price_min=100&price_max=500&stock_min=10&stock_max=50`

## Documentação da API
- Acesse `/api/documentation` para Swagger

## Arquitetura
- SOLID: Service, Repository, Policy
- Testes: Feature para CRUD, validação, permissões

## Extras
- Permissões avançadas via Policy
- Busca por nome, ordenação, paginação customizada
- Upload de imagem removível/editável
