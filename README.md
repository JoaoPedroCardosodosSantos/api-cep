# 📱📦 API de CEP em PHP + App Android

Este projeto consiste em **uma API REST de CEP desenvolvida em PHP** integrada a **um aplicativo Android**, permitindo o consumo dos dados de forma amigável via interface gráfica ou diretamente pelos endpoints (GET simples no navegador ou ferramentas como Postman).

O objetivo do projeto é demonstrar, na prática, conceitos de **APIs REST**, **CRUD**, **integração mobile**, **arquitetura MVC**, e **comunicação cliente-servidor**.

---

## 🧩 Visão Geral da Arquitetura

```
Android App  --->  API REST (PHP)  --->  Banco de Dados
                   (MVC + JSON)
```

* **App Android**: Interface amigável para consulta, cadastro, edição e exclusão de CEPs.
* **API REST**: Responsável por receber as requisições HTTP, processar regras de negócio e retornar respostas em JSON.
* **Banco de Dados**: Armazena os registros de CEP.

---

## ⚙️ Tecnologias Utilizadas

### Backend (API)

* PHP 8+
* PDO (acesso ao banco de dados)
* Arquitetura MVC
* API RESTful
* JSON

### Frontend Mobile

* Android (Java)
* Consumo de API via HTTP
* Interface gráfica para operações CRUD

### Ferramentas

* Postman (testes da API)
* Git e GitHub
* Servidor Apache/Nginx

---

## 🔗 Endpoints da API

### 🔍 GET – Listar ou buscar CEP

* **Listar todos os registros**

```
GET /api/cep
```

* **Buscar um CEP específico**

```
GET /api/cep?codigo=1
```

📌 *Pode ser acessado diretamente pelo navegador, Postman ou pelo app Android.*

---

### ➕ POST – Criar novo CEP

```
POST /api/cep
```

**Body (JSON):**

```json
{
  "logradouro": "Rua Exemplo",
  "bairro": "Centro",
  "cidade": "São Paulo",
  "estado": "SP",
  "cep": "01000-000"
}
```

📌 Utilizado tanto pelo **Postman** quanto pelo **App Android**.

---

### ✏️ PUT – Atualizar CEP

```
PUT /api/cep?codigo=1
```

**Body (JSON):**

```json
{
  "logradouro": "Rua Atualizada",
  "bairro": "Novo Bairro",
  "cidade": "São Paulo",
  "estado": "SP",
  "cep": "01000-111"
}
```

---

### 🗑️ DELETE – Remover CEP

```
DELETE /api/cep?codigo=1
```

---

## 🧠 Implementação das Funcionalidades

### 📂 Controller (`CepController.php`)

Responsável por:

* Interpretar o método HTTP (`GET`, `POST`, `PUT`, `DELETE`)
* Validar parâmetros
* Chamar os métodos do Model
* Retornar respostas padronizadas em JSON

Exemplo:

* `GET` → `buscar()` ou `listar()`
* `POST` → `criar()`
* `PUT` → `atualizar()`
* `DELETE` → `deletar()`

---

### 📦 Model (`Cep.php`)

Responsável pela comunicação direta com o banco de dados:

* Inserção
* Consulta
* Atualização
* Exclusão

Utiliza **PDO** para maior segurança contra SQL Injection.

---

### 📤 Response (`Response.php`)

Centraliza as respostas da API:

* Retorno em JSON
* Controle de status HTTP
* Padronização de mensagens

---

## 📱 App Android

O aplicativo Android consome a API e oferece:

* Consulta de CEPs
* Cadastro de novos registros
* Atualização de dados
* Exclusão de registros


📸 **Exemplos de telas do app**:

<p>
    <h2> Tela Home </h2>
  <img src="docs/images/app-home.png" alt="Tela principal do app" width="300" />
</p>


<p>
  <h2> Tela Cadastro de usuários </h2>
  <img src="docs/images/app-consultation.png" alt="Tela de consulta de CEP" width="300" />
</p>


## 📄 Exemplo de Resposta JSON

```json
{
  "id": 1,
  "logradouro": "Rua Exemplo",
  "bairro": "Centro",
  "cidade": "São Paulo",
  "estado": "SP",
  "cep": "01000-000"
}
```

📸 **Exemplo do JSON no Postman**:

<img src="docs/images/postman-json.png" alt="Resposta JSON no Postman" width="1000" height="500" />


Resumo rápido

| Ação      | Método | URL                 |
| --------- | ------ | ------------------- |
|           |        |                     |
| Listar    | GET    | `/api/cep`          |
| Buscar    | GET    | `/api/cep?codigo=1` |
| Criar     | POST   | `/api/cep`          |
| Atualizar | PUT    | `/api/cep?codigo=1` |
| Excluir   | DELETE | `/api/cep?codigo=1` |

## 🎯 Formas de Uso

### ✔️ Via App Android

* Interface amigável
* Ideal para usuários finais
* Comunicação direta com a API

### ✔️ Via Navegador (GET)

* Testes rápidos
* Visualização simples dos dados

### ✔️ Via Postman

* Testes completos da API
* Envio de JSON via POST/PUT
* Simulação real de consumo

---

## ▶️ Como executar

### 🔧 Backend (API PHP)

1. Clone o repositório:

   ```bash
   git clone https://github.com/seu-usuario/seu-repositorio.git
   ```

2. Coloque o projeto da API em um servidor local (Apache ou Nginx), como:

   * XAMPP
   * WAMP
   * LAMP
  
3. Inicie o banco de dados e o servidor(MYSQL e APACHE).
 
4. Configure o banco de dados:

   * Execute o script de banco disponível em `api-cep/docs/banco.sql`

5. Configure o arquivo **.env** (obrigatório):

   Crie um arquivo chamado `.env` na raiz da API com o seguinte conteúdo:

   ```env
   DB_HOST=localhost
   DB_NAME=Banco
   DB_USER=root
   DB_PASS= <senha do seu banco de dados>
   DB_CHARSET=utf8mb4
   ```

   ⚠️ **Importante:**  Se você não configurou a senha do seu banco de dados ou se usa servidores como apache, xampp ou lampp apenas deixe esse campo vazio. 

6. Acesse a API pelo navegador ou Postman para validar:

   ```
   http://localhost/api/cep
   ```


### 📱 Android (App)

Para que o aplicativo Android consiga se comunicar com a API, é **obrigatório configurar o IP do servidor corretamente**.

1. Abra o arquivo:

   ```
   RetrofitClient.java
   ```

2. Localize a variável que define a **BASE_URL** da API.

3. Altere o endereço conforme o ambiente o exempo abaixo:

<p>
  <img src="docs/images/config-java.png" alt="Arqivo RetrofitClient.java" width="1000" height="500" />
</p>

<h1>Casos de uso: </h1>

* **Emulador Android**:

  ```
  http://10.0.2.2/api/cep/
  ```

* **Dispositivo físico (mesma rede)**:

  ```
  http://SEU_IP_LOCAL/api/cep/
  ```

  Exemplo:
```
  http://192.168.0.10/api/cep/
```
  

4. Compile e execute o aplicativo normalmente pelo Android Studio.

📌 **Observação importante:**

* `localhost` **não funciona no Android**
* Sempre utilize `10.0.2.2` (emulador) ou o IP local da máquina

## 🧠 Conhecimentos Adquiridos

Durante o desenvolvimento deste projeto, foram aplicados e consolidados conhecimentos em:

* Arquitetura REST
* Métodos HTTP e semântica correta
* CRUD completo
* Integração Android ↔ API
* Manipulação de JSON em PHP
* PDO e boas práticas de acesso ao banco
* Organização de código em MVC
* Testes de API com Postman
* Versionamento com Git/GitHub

---

## 🚀 Possíveis Melhorias Futuras

* Implementação de token (JWT)
* Validação de CEP com API externa (ViaCEP)
* Paginação de resultados
* Dockerização do projeto
* Deploy em ambiente cloud

**🔒 Observações finais:**

Este projeto foi desenvolvido exclusivamente para fins de aprendizado, com foco principal na **integração entre diferentes sistemas e plataformas**. Como a aplicação foi pensada apenas para **ambientes de teste**, alguns requisitos de segurança **não foram totalmente implementados**. Por esse motivo, **não é recomendado expor este projeto em um ambiente online de acesso público**, a fim de evitar riscos de segurança. 

---

## 📌 Autor

**João Pedro Cardoso dos Santos**
Projeto acadêmico / estudo prático de APIs REST e integração mobile.
