# 🚀 Portfólio — Fabio

> Portfólio pessoal moderno, futurista e totalmente customizável, desenvolvido com PHP, SQLite e Tailwind CSS. Design dark mode com paleta **Chrome Electric** (neon cyan + purple gradient), animações premium e painel administrativo integrado.

---

## ✨ Features

| Feature | Descrição |
|--------|-----------|
| 🎨 **Chrome Electric Design** | Paleta neon cyan/purple com glassmorphism, gradients dinâmicos e micro-animações |
| 📱 **Responsive Sidebar** | Sidebar flutuante em formato pill — aparece no mobile substituindo o menu hamburger; expande ao toque |
| ⌨️ **Contact Dock 3D** | Teclas mecânicas interativas estilo teclado, cada uma abrindo um link de contato |
| 🗂️ **Painel Administrativo** | Gerenciamento completo de projetos e perfil via interface web (`paineladm.php`) |
| 💾 **Backend PHP + SQLite** | Sem necessidade de MySQL; banco de dados SQLite leve e portátil |
| ✉️ **Formulário de Contato** | Envio de mensagens via `fetch` para `processa_contato.php` com feedback visual |
| 🔍 **ScrollSpy** | Sidebar atualiza automaticamente o item ativo conforme o usuário navega |
| 🌐 **Partículas Animadas** | Rede de partículas interconectadas no fundo (desktop only) |
| ⚡ **Lightning Effect** | Efeito de relâmpago elétrico animado via Canvas |
| 🎯 **Filtro de Projetos** | Filtragem de projetos por status |
| 🔢 **Contadores Animados** | Números estatísticos animados ao entrar na viewport |
| ✍️ **Typing Effect** | Efeito de digitação no hero |
| 🚀 **Deploy Estático** | `exportar_html.php` gera versão estática para GitHub Pages / Vercel / Netlify |

---

## 📁 Estrutura do Projeto

```
v1portifolio-main/
├── index.php              # Portfólio principal (modo PHP/servidor)
├── index.html             # Versão estática exportada (GitHub Pages)
├── paineladm.php          # Painel administrativo
├── projeto_detalhes.php   # Página de detalhes de projeto (PHP)
├── projeto_detalhes.html  # Versão estática da página de detalhes
├── projetos.php           # Listagem de projetos
├── processa_contato.php   # Backend do formulário de contato
├── exportar_html.php      # Exportador de versão estática
├── conexao.php            # Conexão com o banco SQLite
├── init_db.php            # Inicialização do banco de dados
├── database.db            # Banco SQLite
├── data.json              # Dados exportados em JSON
│
├── assets/
│   ├── css/
│   │   ├── input.css      # Fonte Tailwind + estilos Chrome Electric
│   │   └── output.css     # CSS compilado
│   ├── js/
│   │   ├── main.js        # Lógica principal
│   │   └── lightning.js   # Efeito relâmpago
│   └── img/
│
├── includes/
│   └── header.php
│
├── uploads/
├── tailwind.config.js
└── package.json
```

---

## 🛠️ Tecnologias

- **PHP 8+** — Backend e processamento
- **SQLite 3** — Banco de dados leve
- **Tailwind CSS v3** — Compilado localmente
- **Vanilla CSS** — Glassmorphism, gradients, animações
- **Vanilla JavaScript** — Modular e performático
- **Font Awesome 6** — Ícones
- **Google Fonts** — Outfit + JetBrains Mono
- **Canvas API** — Partículas e relâmpago

---

## 🚀 Como Rodar Localmente

### Pré-requisitos
- PHP 8+ no PATH
- Node.js + npm

### 1. Instalar dependências
```bash
npm install
```

### 2. Compilar o Tailwind CSS
```bash
npm run build      # Compilar uma vez
npm run dev        # Watch mode
```

### 3. Iniciar o servidor PHP
```bash
php -S localhost:8000
```

Abra: [http://localhost:8000](http://localhost:8000)

---

## ⚙️ Painel Administrativo

Acesse `/paineladm.php` para:
- Gerenciar projetos (adicionar, editar, excluir)
- Editar perfil, bio, foto e links sociais
- Configurar habilidades e experiências
- Exportar versão HTML estática

---

## 🌐 Deploy Estático

1. Acesse o painel administrativo
2. Clique em **Exportar HTML**
3. Faça commit de `index.html` e `projeto_detalhes.html`
4. Ative GitHub Pages na branch main

> Em hospedagem estática, o formulário redireciona para email/WhatsApp automaticamente.

---

## 🎨 Sistema de Design — Chrome Electric

| Token | Uso |
|-------|-----|
| `--chrome-electric-text` | Títulos, links, ícones (gradiente cyan→slate→purple) |
| `--chrome-electric-border` | Bordas e separadores |
| `--chrome-electric-glow` | Glows em hover |
| `--chrome-electric-dark` | Fundos de cards |

**Cores Tailwind:**
- `primary`: `#38bdf8` (Cyan elétrico)
- `secondary`: `#8b5cf6` (Violeta)
- `accent`: `#15d9ff` (Ciano neon)

---

## 📱 Responsive Sidebar (Mobile)

No mobile (< 1024px):
- **Recolhida**: Pill estreita à esquerda com ícones
- **Expandida**: Toque para expandir e ver nomes dos links com gradiente Chrome Electric
- **Auto-fecha**: Após 5s de inatividade ou ao navegar
- **ScrollSpy**: Item ativo atualiza ao rolar

No desktop (≥ 1024px): sidebar escondida, usa nav superior.

---

## ⌨️ Contact Dock 3D

Teclado mecânico 3D interativo na seção Contato:
- Cada tecla exibe **letra na frente** e **ícone atrás**
- Hover/toque: tecla **gira 180°** revelando ícone com glow
- Efeito magnético nas teclas vizinhas

| Tecla | Plataforma |
|-------|-----------|
| C | GitHub |
| O | LinkedIn |
| N | WhatsApp |
| T | Instagram |
| A | E-mail |
| C | Projetos |
| T | Topo |

---

## 📜 Scripts npm

```bash
npm run build   # Compila Tailwind
npm run dev     # Watch mode
```

---

<div align="center">
  <sub>Feito com ⚡ por <strong>Fabio</strong> — PHP + SQLite + Tailwind CSS</sub>
</div>
