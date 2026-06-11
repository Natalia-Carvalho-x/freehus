# FreeHus 🔧

> Plataforma web de conexão entre clientes e prestadores de serviços domésticos.

![FreeHus](https://img.shields.io/badge/FreeHus-v1.0-F5A800?style=for-the-badge)
![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?style=for-the-badge&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql)

---

## 📋 Sobre o Projeto

O **FreeHus** é uma aplicação web desenvolvida como projeto final da disciplina de **Laboratório de Engenharia de Software**. A plataforma conecta clientes que precisam de serviços domésticos (elétrica, encanamento, pedreiro, etc.) a prestadores cadastrados na região.

### Problema resolvido
Dificuldade em encontrar prestadores de serviço confiáveis de forma rápida e prática, sem depender de indicações informais.

### Solução
Uma plataforma centralizada onde prestadores se cadastram com seus serviços e clientes os encontram, contratam e acompanham o histórico — tudo em um único lugar.

---

## ✨ Funcionalidades

- ✅ Cadastro e login de clientes
- ✅ Cadastro e login de prestadores de serviço
- ✅ Home com mapa interativo (Leaflet.js + OpenStreetMap)
- ✅ Contratação de serviços com endereço geolocalizado
- ✅ Histórico de contratações com filtros
- ✅ Busca de prestadores por categoria e nome
- ✅ Perfil do usuário com edição de dados e senha
- ✅ Painel do prestador com solicitações recebidas
- ✅ Menu lateral (Pagamento, Configurações, Legal)

---

## 🛠️ Tecnologias Utilizadas

| Camada | Tecnologia |
|---|---|
| Front-end | HTML5, CSS3, JavaScript |
| Back-end | PHP 8+ |
| Banco de Dados | MySQL 8 |
| Mapa | Leaflet.js + OpenStreetMap |
| Ícones | Phosphor Icons |
| Servidor local | Laragon |
| Versionamento | Git + GitHub |

---

## 🗂️ Estrutura do Projeto

```
freehus/
│
├── index.php                  # Tela de login
├── home.php                   # Home com mapa
├── cadastro.php               # Cadastro de cliente
├── cadastro_prestador.php     # Cadastro de prestador
├── login_prestador.php        # Login de prestador
├── painel_prestador.php       # Painel do prestador
├── buscar.php                 # Busca de prestadores
├── historico.php              # Histórico de contratações
├── contratar.php              # Processamento de contratação
├── perfil.php                 # Perfil do usuário
├── menu.php                   # Menu lateral
├── pagamento.php              # Métodos de pagamento
├── configuracoes.php          # Configurações
├── legal.php                  # Termos e política
├── sair.php                   # Logout cliente
├── sair_prestador.php         # Logout prestador
│
├── auth/                      # Processamento de formulários
│   ├── login_process.php
│   ├── cadastro_process.php
│   ├── cadastro_prestador_process.php
│   ├── login_prestador_process.php
│   └── perfil_process.php
│
├── config/
│   └── conexao.php            # Conexão com o banco de dados
│
├── includes/
│   ├── header.php             # Cabeçalho HTML + navbar
│   └── footer.php            # Rodapé HTML
│
├── css/
│   └── style.css              # Estilo global
│
└── js/
    └── script.js              # Scripts gerais
```

---

## ⚙️ Como Instalar e Executar

### Pré-requisitos
- [Laragon](https://laragon.org/download/) instalado e rodando
- Navegador moderno (Chrome, Firefox, Edge)

### Passo 1 — Clonar o repositório

```bash
cd C:\laragon\www
git clone https://github.com/SEU_USUARIO/freehus.git
```

### Passo 2 — Criar o banco de dados

1. Abra o **HeidiSQL** (já vem com o Laragon)
2. Conecte ao servidor `localhost`
3. Crie um banco chamado `freehus`
4. Execute o arquivo SQL abaixo:

```sql
CREATE DATABASE IF NOT EXISTS freehus;
USE freehus;

CREATE TABLE IF NOT EXISTS usuarios (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    nome      VARCHAR(100) NOT NULL,
    email     VARCHAR(150) DEFAULT NULL,
    telefone  VARCHAR(20)  DEFAULT NULL,
    senha     VARCHAR(255) NOT NULL DEFAULT '',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS prestadores (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    nome      VARCHAR(100) NOT NULL,
    email     VARCHAR(150) NOT NULL UNIQUE,
    telefone  VARCHAR(20),
    servico   VARCHAR(100) NOT NULL,
    descricao TEXT,
    endereco  VARCHAR(255),
    senha     VARCHAR(255) NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS contratacoes (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    usuario  VARCHAR(100),
    servico  VARCHAR(100),
    endereco VARCHAR(255),
    data     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Passo 3 — Configurar a conexão

Abra `config/conexao.php` e verifique as configurações:

```php
$host    = "localhost";
$usuario = "root";
$senha   = "";          // padrão do Laragon
$banco   = "freehus";
```

### Passo 4 — Acessar o sistema

Com o Laragon rodando, acesse no navegador:

```
http://localhost/freehus
```

---

## 👥 Equipe

| Nome | Função |
|---|---|
| [Nome 1] | Desenvolvimento Front-end / Back-end |
| [Nome 2] | Desenvolvimento Front-end / Back-end |

---

## 📚 Disciplina

**Laboratório de Engenharia de Software**
Curso de Sistemas de Informação — 2026

---

## 📄 Licença

Este projeto foi desenvolvido para fins acadêmicos.
