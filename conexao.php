# Sistema de Gestão de Alunos
**UC: Testes de Back-end | Curso Técnico em Informática para Internet**

---

## Estrutura do Projeto

```
gestao-alunos/
├── frontend/
│   ├── index.html        ← Tela de login
│   ├── cadastro.html     ← Formulário de cadastro de aluno
│   └── listagem.php      ← Listagem de alunos (requer PHP)
│
├── backend/
│   ├── conexao.php           ← Configuração do banco de dados
│   ├── processa_login.php    ← Processa autenticação
│   ├── processa_cadastro.php ← Processa cadastro de aluno
│   └── logout.php            ← Encerra sessão
│
├── database/
│   └── banco.sql         ← Script SQL para criar o banco
│
└── README.md             ← Este arquivo
```

---

## Como rodar o projeto no XAMPP

### 1. Instale o XAMPP
Baixe em: https://www.apachefriends.org/  
Instale e abra o **XAMPP Control Panel**.

### 2. Inicie os serviços
No XAMPP Control Panel, clique em **Start** para:
- **Apache**
- **MySQL**

### 3. Copie o projeto
Copie a pasta `gestao-alunos` para dentro de:
```
C:\xampp\htdocs\gestao-alunos
```

### 4. Crie o banco de dados
1. Abra o navegador e acesse: http://localhost/phpmyadmin
2. Clique em **Importar** (aba no topo)
3. Clique em **Escolher arquivo** e selecione o arquivo `database/banco.sql`
4. Clique em **Executar**

### 5. Acesse o sistema
Abra o navegador e acesse:
```
http://localhost/gestao-alunos/frontend/index.html
```

---

## Dados de Teste

### Login válido
| Campo | Valor |
|-------|-------|
| E-mail | admin@teste.com |
| Senha | 123456 |

### Login inválido (para teste)
| Campo | Valor |
|-------|-------|
| E-mail | admin@teste.com |
| Senha | senhaerrada |

### Cadastro válido
| Campo | Valor |
|-------|-------|
| Nome | Ana Souza |
| E-mail | ana2@email.com |
| Curso | Informática para Internet |
| Turma | TI-01 |

### Cadastro inválido (para teste de falha)
| Campo | Valor |
|-------|-------|
| E-mail | anaemail.com *(sem @)* |

---

## Testando com Thunder Client (VS Code)

Instale a extensão **Thunder Client** no VS Code.

### Teste 1 – Login correto
- **Método:** POST  
- **URL:** `http://localhost/gestao-alunos/backend/processa_login.php`  
- **Body > Form:** `email=admin@teste.com` / `senha=123456`

### Teste 2 – Login com senha errada
- **Método:** POST  
- **URL:** `http://localhost/gestao-alunos/backend/processa_login.php`  
- **Body > Form:** `email=admin@teste.com` / `senha=senhaerrada`

### Teste 3 – Cadastro correto
- **Método:** POST  
- **URL:** `http://localhost/gestao-alunos/backend/processa_cadastro.php`  
- **Body > Form:** `nome=Teste Silva` / `email=teste@email.com` / `curso=Informática para Internet` / `turma=TI-01`

---

## Arquivos PHP que são testados na atividade

| Arquivo | Função |
|---------|--------|
| `processa_login.php` | Valida credenciais e inicia sessão |
| `processa_cadastro.php` | Valida e registra novo aluno no banco |
| `listagem.php` | Exibe alunos cadastrados (requer sessão ativa) |
| `logout.php` | Encerra sessão e redireciona ao login |

---

## Por que o PHP não funciona no GitHub Pages?

O GitHub Pages é um serviço de **hospedagem estática**: ele entrega arquivos HTML, CSS e JS diretamente ao navegador, **sem processar código no servidor**.

Arquivos `.php` publicados no GitHub Pages serão exibidos como **texto puro** (o código-fonte aparece no navegador), pois não há interpretador PHP disponível.

Para executar PHP, é necessário um servidor com suporte, como:
- **XAMPP** (local)
- **Laragon** (local)
- **Hostinger, InfinityFree** (hospedagem com PHP)

---

## Aluno
Nome: ___________________________________  
Turma: __________________________________  
UC: Testes de Back-end
