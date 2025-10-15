# Projeto — Products SRP Demo

Sistema simples de cadastro e listagem de produtos desenvolvido em PHP puro, aplicando os princípios de SRP (Single Responsibility Principle), PSR-4 e organização em camadas para a matéria de Design Patterns e Clean Code.


## Objetivo do Projeto

Aplicar boas práticas de design orientado a responsabilidades únicas (SRP) e utilizando o  autoloader via Composer, criando um pequeno sistema funcional sem uso de banco de dados.

O sistema realiza:
- Cadastro de produtos (com validação)
- Listagem de produtos (somente leitura)
- Armazenamento em arquivo texto (`storage/products.txt`), com um produto por linha em formato JSON.

## Tecnologias utilizados

- **PHP**
- **Composer**
- **Padrão SRP (Single Responsibility Principle)**
- **Organização em camadas**
  - Application
  - Domain
  - Infra
  - Contracts
  - Public

## Como Executar o Projeto

### 1 - Download dos arquivos
Baixe os arquivos do projeto e insira-os na pasta ```C:\xampp\htdocs```

### 2 - Instale as dependências
Abra o projeto e execute no terminal (na raiz do projeto):

```
composer dump-autoload
```

### 3 - Inicie o servidor via apache
Acesse o Xampp, ative o apache e acesse o site https://localhost/products-srp-project/public/index.php


## Funcionamento Geral

### Cadastro de Produto
1. O usuário preenche o formulário em `index.php`.
2. `create.php` recebe os dados via `POST`.
3. A classe `ProductService` é instanciada com:
   - `FileProductRepository` → responsável por salvar os dados no arquivo.
   - `SimpleProductValidator` → responsável por validar nome e preço.
4. O serviço valida os dados e grava o produto no arquivo `storage/products.txt`.

### Listagem de Produtos
1. `products.php` cria uma instância de `ProductService`.
2. O método `list()` chama `repo->findAll()`, que lê o arquivo linha a linha e decodifica os produtos JSON.
3. A página exibe uma tabela HTML simples com os produtos cadastrados.

## Casos de Teste 

| Caso | Entrada | Resultado Esperado |
|------|----------|--------------------|
| **1 – Cadastro válido** | name="Teclado", price=120.50 | HTTP 201 e mensagem “Produto cadastrado com sucesso” |
| **2 – Nome curto** | name="T", price=50 | HTTP 422 e mensagem “O nome deve ter entre 2 e 100 caracteres.” |
| **3 – Preço negativo** | name="Mouse", price=-10 | HTTP 422 e mensagem “O preço deve ser um número não negativo.” |
| **4 – Lista vazia** | Arquivo `products.txt` vazio | Página exibe “Nenhum produto cadastrado.” |
| **5 – Múltiplos cadastros** | Cadastrar 3 produtos | IDs incrementais e todos listados na tabela |

## Limitações conhecidas

- O sistema não usa banco de dados.
- O armazenamento é apenas em arquivo texto (`storage/products.txt`).
- Sem ordenação, paginação ou exclusão de registros.

## Critérios de Aceite

- Projeto roda em `http://localhost/products-srp-project/public/`.
- `ProductService` **não contém echo ou I/O**, apenas orquestra lógica.
- `FileProductRepository` é o **único responsável** por ler e escrever arquivos.
- `SimpleProductValidator` apenas **valida dados**.
- Código segue **PSR-12** e **organização em camadas**.