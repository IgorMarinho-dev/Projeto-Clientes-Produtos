# 🏢 Site Institucional - CRUD Clientes e Produtos

Sistema web completo desenvolvido em PHP com MySQLi para gerenciamento de clientes e produtos, com área pública e painel administrativo.

---

## 📋 Índice

- [Sobre o Projeto](#sobre-o-projeto)
- [Funcionalidades](#funcionalidades)
- [Tecnologias Utilizadas](#tecnologias-utilizadas)
- [Pré-requisitos](#pré-requisitos)
- [Instalação](#instalação)
- [Estrutura de Pastas](#estrutura-de-pastas)
- [Como Usar](#como-usar)
- [Banco de Dados](#banco-de-dados)
- [Contribuindo](#contribuindo)
- [Licença](#licença)

---

## 🎯 Sobre o Projeto

Sistema institucional completo com duas áreas principais:

- **Área Pública:** Exibição de informações institucionais, listagem de clientes e produtos
- **Área Administrativa:** Gerenciamento completo (CRUD) de clientes e produtos

---

## ⚡ Funcionalidades

### Área Pública
- 🏠 Página inicial com carousel
- 📖 Página "Quem Somos"
- 👥 Listagem de clientes cadastrados
- 📦 Listagem de produtos cadastrados
- 📞 Formulário de contato

### Área Administrativa
- ✅ **CRUD Completo de Clientes:**
  - Cadastrar novos clientes
  - Listar todos os clientes
  - Editar informações de clientes
  - Excluir clientes

- ✅ **CRUD Completo de Produtos:**
  - Cadastrar novos produtos
  - Listar todos os produtos
  - Editar informações de produtos
  - Excluir produtos

---

## 🛠️ Tecnologias Utilizadas

- **Backend:** PHP 7.4+
- **Banco de Dados:** MySQL 5.7+
- **Frontend:** HTML5, CSS3, Bootstrap 5.3.3
- **Extensão PHP:** MySQLi

---

## 📦 Pré-requisitos

Antes de começar, você precisa ter instalado:

- [XAMPP](https://www.apachefriends.org/) / [WAMP](https://www.wampserver.com/) / [MAMP](https://www.mamp.info/)
- PHP 7.4 ou superior
- MySQL 5.7 ou superior
- Navegador web moderno

---

## 🚀 Instalação

### 1. Clone ou baixe o projeto

```bash
git clone https://github.com/seu-usuario/site-institucional.git
```

Ou baixe o ZIP e extraia na pasta `htdocs` (XAMPP) ou `www` (WAMP).

### 2. Configure o banco de dados

Acesse o **phpMyAdmin** (geralmente `http://localhost/phpmyadmin`)

#### Crie o banco de dados:

```sql
CREATE DATABASE projeto_1_;
```

#### Crie a tabela de clientes:

```sql
USE projeto_1_;

CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente VARCHAR(100) NOT NULL,
    cidade VARCHAR(100),
    estado VARCHAR(2)
);
```

#### Crie a tabela de produtos:

```sql
CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10,2) NOT NULL,
    estoque INT NOT NULL DEFAULT 0
);
```

### 3. Configure a conexão com o banco

Edite o arquivo `admin/config.inc.php` se necessário:

```php
$conexao = mysqli_connect("localhost","root","");
$db = mysqli_select_db($conexao,"projeto_1_");
```

**Nota:** Altere `root` e a senha se seu MySQL tiver credenciais diferentes.

### 4. Inicie o servidor

- **XAMPP:** Inicie Apache e MySQL no painel de controle
- **WAMP:** Clique em "Start All Services"

### 5. Acesse o sistema

- **Área Pública:** `http://localhost/site-institucional/`
- **Área Admin:** `http://localhost/site-institucional/admin/admin.php`

---

## 📁 Estrutura de Pastas

```
projeto/
│
├── index.php                      # Página principal
├── topo.php                       # Cabeçalho do site
├── menu.php                       # Menu de navegação público
├── rodape.php                     # Rodapé do site
├── style.css                      # Estilos personalizados
├── conteudo.php                   # Página inicial com carousel
├── quemsomos.php                  # Página institucional
├── clientes.php                   # Listagem pública de clientes
├── produtos.php                   # Listagem pública de produtos
├── faleconosco.php                # Formulário de contato
│
└── admin/                         # Área administrativa
    ├── config.inc.php             # Configuração do banco de dados
    ├── admin.php                  # Painel administrativo principal
    ├── principal.php              # Dashboard admin
    ├── login.php                  # Página de login
    ├── paginas.php                # Gestão de páginas
    ├── noticias.php               # Gestão de notícias
    │
    ├── clientes-admin.php         # Lista clientes (admin)
    ├── clientes-form.php          # Formulário cadastro cliente
    ├── clientes-cadastro.php      # Processa cadastro cliente
    ├── clientes-form-alterar.php  # Formulário edição cliente
    ├── clientes-alterar.php       # Processa edição cliente
    ├── clientes-excluir.php       # Exclui cliente
    │
    ├── produtos-admin.php         # Lista produtos (admin)
    ├── produtos-form.php          # Formulário cadastro produto
    ├── produtos-cadastro.php      # Processa cadastro produto
    ├── produtos-form-alterar.php  # Formulário edição produto
    ├── produtos-alterar.php       # Processa edição produto
    └── produtos-excluir.php       # Exclui produto
```

---

## 💻 Como Usar

### Navegação Pública

1. Acesse `http://localhost/site-institucional/`
2. Use o menu para navegar entre as páginas:
   - **Home:** Página inicial com carousel
   - **Quem Somos:** Informações institucionais
   - **Clientes:** Lista todos os clientes cadastrados
   - **Produtos:** Lista todos os produtos cadastrados
   - **Contato:** Formulário de contato

### Painel Administrativo

1. Acesse `http://localhost/site-institucional/admin/admin.php`
2. Use o menu administrativo:
   - **Gestão de Páginas:** Gerenciar páginas do site
   - **Notícias:** Gerenciar notícias
   - **Clientes:** CRUD completo de clientes
   - **Produtos:** CRUD completo de produtos
   - **Dados de Contato:** Gerenciar informações de contato

### Gerenciar Clientes

1. Clique em **"Clientes"** no menu admin
2. **Cadastrar:** Clique em "Cadastrar cliente" e preencha o formulário
3. **Editar:** Clique em "Editar" ao lado do cliente desejado
4. **Excluir:** Clique em "Excluir" ao lado do cliente desejado

### Gerenciar Produtos

1. Clique em **"Produtos"** no menu admin
2. **Cadastrar:** Clique em "Cadastrar produto" e preencha o formulário
3. **Editar:** Clique em "Editar" ao lado do produto desejado
4. **Excluir:** Clique em "Excluir" ao lado do produto desejado

---

## 🗄️ Banco de Dados

### Tabela: clientes

| Campo   | Tipo         | Descrição              |
|---------|--------------|------------------------|
| id      | INT          | Chave primária (auto)  |
| cliente | VARCHAR(100) | Nome do cliente        |
| cidade  | VARCHAR(100) | Cidade do cliente      |
| estado  | VARCHAR(2)   | Estado (sigla)         |

### Tabela: produtos

| Campo     | Tipo          | Descrição               |
|-----------|---------------|-------------------------|
| id        | INT           | Chave primária (auto)   |
| nome      | VARCHAR(100)  | Nome do produto         |
| descricao | TEXT          | Descrição do produto    |
| preco     | DECIMAL(10,2) | Preço do produto        |
| estoque   | INT           | Quantidade em estoque   |

---

## 🎨 Personalização

### Alterar cores do site

Edite o arquivo `style.css` e modifique as cores do gradiente:

```css
.navbar-dark {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
}
```

### Alterar nome do site

Edite o arquivo `topo.php`:

```php
$nome_site = "Seu Nome Aqui";
```

---

## ⚠️ Observações Importantes

### Segurança

⚠️ **Este projeto é para fins educacionais.** Para uso em produção, implemente:

- Validação e sanitização de dados
- Prepared Statements (proteção contra SQL Injection)
- Sistema de autenticação robusto
- Proteção CSRF
- Hash de senhas
- HTTPS

### Exemplo de código seguro:

```php
// ❌ Código atual (vulnerável)
$sql = "INSERT INTO clientes VALUES ('$nome', '$cidade')";

// ✅ Código seguro (recomendado)
$stmt = $conexao->prepare("INSERT INTO clientes (cliente, cidade) VALUES (?, ?)");
$stmt->bind_param("ss", $nome, $cidade);
$stmt->execute();
```

---

## 🤝 Contribuindo

Contribuições são bem-vindas! Siga os passos:

1. Faça um Fork do projeto
2. Crie uma branch para sua feature (`git checkout -b feature/MinhaFeature`)
3. Commit suas mudanças (`git commit -m 'Adiciona nova feature'`)
4. Push para a branch (`git push origin feature/MinhaFeature`)
5. Abra um Pull Request

---

## 📝 Melhorias Futuras

- [ ] Sistema de login com sessões
- [ ] Upload de imagens de produtos
- [ ] Paginação nas listagens
- [ ] Busca e filtros
- [ ] Dashboard com estatísticas
- [ ] Exportação de dados (PDF/Excel)
- [ ] Sistema de categorias para produtos
- [ ] API REST
- [ ] Área de clientes (frontend login)

---

## 📄 Licença

Este projeto está sob a licença MIT. Veja o arquivo `LICENSE` para mais detalhes.

---

## 👨‍💻 Autor

Desenvolvido por **Igor Marinho**

- GitHub: https://github.com/IgorMarinho-dev
- Email: contato.igormarinho083@gmail.com

---

## 📞 Suporte

Se encontrar algum problema ou tiver dúvidas:

1. Verifique a seção de [Instalação](#instalação)
2. Confira se o banco de dados está configurado corretamente
3. Verifique se Apache e MySQL estão rodando
4. Abra uma [Issue](https://github.com/seu-usuario/site-institucional/issues)

---

## 🙏 Agradecimentos

- Bootstrap pela framework CSS
- Comunidade PHP
- W3Schools pelos exemplos de carousel

---

**⭐ Se este projeto foi útil, deixe uma estrela no repositório!**

---

*Última atualização: Novembro 2025*