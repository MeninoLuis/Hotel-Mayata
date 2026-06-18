# 🏨 Hotel Mataya

> Site institucional de um hotel fictício desenvolvido como projeto acadêmico de primeiro ano. Redesenhado com foco em boas práticas de front-end para compor portfólio.

![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-316192?style=for-the-badge&logo=postgresql&logoColor=white)

---

## 📋 Sobre o projeto

O **Hotel Mataya** é um site multi-página para reservas de hotel, criado em grupo durante o primeiro ano de faculdade. O projeto evoluiu de um exercício básico de HTML/CSS para uma aplicação com back-end em PHP, banco de dados PostgreSQL e design responsivo moderno.

### Páginas

| Página | Descrição |
| --- | --- |
| **Início** | Hero com chamada para ação, cards de valores e carrossel de depoimentos |
| **Quartos** | Grid responsivo com 12 tipos de acomodação e animações de hover |
| **Contato** | Mapa integrado e formulário funcional via Formspree |
| **Login / Cadastro** | Autenticação com hash de senha (bcrypt) e integração ao banco |

---

## ✨ Funcionalidades

- Layout **100% responsivo** com menu mobile hamburger
- **Navbar fixa** com animação de underline nos links
- **Hero section** com gradiente animado e botão CTA
- Cards com **efeito hover** de elevação e zoom na imagem
- Carrossel de depoimentos com **dots de navegação** e autoplay
- Formulário de contato com **feedback de envio** ao usuário
- **Footer profissional** com links, contato e redes sociais
- Autenticação com `password_hash()` e `password_verify()` (PHP)
- Queries com **prepared statements** para prevenção de SQL Injection
- Credenciais via **variáveis de ambiente** (sem dados sensíveis no código)

---

## 🛠️ Tecnologias

- **Front-end:** HTML5, CSS3 (Grid, Flexbox, animações), JavaScript ES6
- **Back-end:** PHP 8+
- **Banco de dados:** PostgreSQL
- **Hospedagem:** GitHub Pages (front-end estático)
- **Formulário:** [Formspree](https://formspree.io)

---

## 🚀 Como rodar localmente

### Front-end (sem back-end)

Basta abrir `docs/index.html` no navegador — todas as páginas funcionam como site estático.

### Com back-end (PHP + PostgreSQL)

#### 1. Clone o repositório

```bash
git clone https://github.com/rviictor08/rviictor08.github.io.git
cd rviictor08.github.io
```

#### 2. Configure as variáveis de ambiente

```bash
cp .env.example .env
# edite o .env com suas credenciais do PostgreSQL
```

#### 3. Crie a tabela no banco

```sql
CREATE TABLE usuarios (
  id    SERIAL PRIMARY KEY,
  nome  VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  senha TEXT NOT NULL
);
```

#### 4. Suba um servidor PHP

```bash
php -S localhost:8000
```

---

## 📁 Estrutura

```text
hotel-mataya/
├── docs/                 # Página inicial (GitHub Pages)
├── agendamento/          # Página de quartos
├── localizacao/          # Página de contato
├── login/                # Página de login
├── cadastro/             # Página de cadastro
├── css/                  # Estilos globais (navbar + footer)
├── js/                   # Scripts (menu mobile, carrossel)
├── img/                  # Logo e ícones
├── index.php             # Conexão com banco de dados
├── processa_login.php    # Autenticação de usuário
├── processa_cadastro.php # Registro de usuário
└── .env.example          # Modelo de variáveis de ambiente
```

---

## 👥 Equipe

Desenvolvido por **Equipe Ciência CHC** — 1º ano de faculdade

| Integrante |
| --- |
| Raul Victor |
| Daniel Catozzi |
| Otávio Cabral |
| Rafael Silva |
| Luis Felipe |
| Vinicius Silva |

---

## 📄 Licença

Projeto acadêmico de uso livre para fins educacionais.
