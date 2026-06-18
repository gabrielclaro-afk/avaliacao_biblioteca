# avaliacao_biblioteca
Avaliação da etapa 2 sobre Sistema de Consulta de Livros - PHP, MySQL, PDO e POO

# 📚 Sistema de Consulta de Livros

Sistema web desenvolvido em **PHP** com **MySQL**, **PDO** e **Orientação a Objetos** para consulta e listagem do acervo de uma biblioteca.

> 💡 Avaliação da disciplina **Introdução a Algoritmos e Desenvolvimento Web**  
> Professor: Rafael Rodrigues de Souza

---

## 🗂️ Estrutura do Projeto

```
avaliacao_biblioteca/
├── class/
│   └── Livro.php          # Classe principal com atributos e métodos
├── config/
│   └── conexao.php        # Conexão com o banco via PDO
├── helpers.php            # Funções auxiliares
├── index.php              # Redireciona para a listagem
└── listar_livros.php      # Listagem de livros em tabela HTML
```

---

## 🛠️ Tecnologias Utilizadas

- **PHP** — lógica de backend e orientação a objetos
- **MySQL** — banco de dados relacional
- **PDO** — acesso seguro ao banco de dados
- **HTML** — renderização da tabela de resultados

---

## 🗄️ Banco de Dados

### Criação

```sql
CREATE DATABASE biblioteca;
USE biblioteca;
```

### Tabela `livros`

```sql
CREATE TABLE livros (
    codigo              INT PRIMARY KEY AUTO_INCREMENT,
    titulo              VARCHAR(150) NOT NULL,
    autor               VARCHAR(100) NOT NULL,
    ano_publicacao      INT NOT NULL,
    quantidade_disponivel INT NOT NULL
);
```

### Dados de Teste

```sql
INSERT INTO livros (titulo, autor, ano_publicacao, quantidade_disponivel) VALUES
('Dom Casmurro',      'Machado de Assis', 1899, 3),
('O Cortiço',         'Aluísio Azevedo',  1890, 0),
('Iracema',           'José de Alencar',  1865, 5);
```

---

## 🏗️ Classe `Livro`

Localização: `class/Livro.php`

**Atributos privados:**

| Atributo               | Tipo   |
|------------------------|--------|
| `$codigo`              | int    |
| `$titulo`              | string |
| `$autor`               | string |
| `$anoPublicacao`       | int    |
| `$quantidadeDisponivel`| int    |

**Métodos:**

| Método                    | Retorno | Descrição                                             |
|---------------------------|---------|-------------------------------------------------------|
| `getCodigo()`             | int     | Retorna o código do livro                             |
| `getTitulo()`             | string  | Retorna o título                                      |
| `getAutor()`              | string  | Retorna o autor                                       |
| `getAnoPublicacao()`      | int     | Retorna o ano de publicação                           |
| `getQuantidadeDisponivel()`| int    | Retorna a quantidade disponível                       |
| `estaDisponivel()`        | bool    | `true` se quantidade > 0, `false` caso contrário      |
| `getResumo()`             | string  | Retorna `"Título - Autor (Ano)"`                      |

---

## 🔌 Conexão PDO

Localização: `config/conexao.php`

A conexão utiliza `new PDO(...)` com:

- Tratamento de erros via `try/catch`
- `PDO::ATTR_ERRMODE` → `PDO::ERRMODE_EXCEPTION`
- `PDO::ATTR_DEFAULT_FETCH_MODE` → `PDO::FETCH_ASSOC`

---

## 🧩 Funções Auxiliares

Localização: `helpers.php`

| Função                                      | Retorno                                         |
|---------------------------------------------|-------------------------------------------------|
| `statusDisponibilidade(int $quantidade): string` | `"Disponível"` se > 0; `"Indisponível"` se = 0 |

---

## 📋 Resultado Esperado

A tabela exibida em `listar_livros.php` apresenta as seguintes colunas:

| Código | Título       | Autor             | Ano  | Qtd. | Situação   | Resumo                              |
|--------|--------------|-------------------|------|------|------------|-------------------------------------|
| 1      | Dom Casmurro | Machado de Assis  | 1899 | 3    | Disponível | Dom Casmurro - Machado de Assis (1899) |

---

## ▶️ Como Executar

1. **Clone o repositório:**
   ```bash
   git clone https://github.com/seu-usuario/avaliacao-biblioteca.git
   ```

2. **Importe o banco de dados** no DBeaver ou MySQL Workbench usando o arquivo `biblioteca.sql` incluído no projeto.

3. **Configure a conexão** em `config/conexao.php` com suas credenciais locais:
   ```php
   $host = 'localhost';
   $dbname = 'biblioteca';
   $user = 'root';
   $pass = '';
   ```

4. **Suba o projeto** em um servidor local (ex: XAMPP, Laragon) e acesse `index.php` no navegador.

---

## 📊 Critérios de Avaliação

| Critério                                              | Pontos |
|-------------------------------------------------------|--------|
| Banco de dados, tabela e dados de teste               | 2,0    |
| Estrutura correta de pastas e arquivos                | 0,5    |
| Classe `Livro`: atributos, construtor e métodos       | 2,5    |
| Conexão PDO com `try/catch` e atributos configurados  | 1,5    |
| Funções auxiliares com parâmetros e retorno tipado    | 1,0    |
| SELECT, array de objetos e tabela HTML                | 2,0    |
| Organização, legibilidade e comentários               | 0,5    |
| **Total**                                             | **10,0** |

---

## 👤 Autor

**Gabriel** — Estudante de Análise e Desenvolvimento de Sistemas
