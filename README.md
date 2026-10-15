# Portfólio — Fabio

Portfólio pessoal de desenvolvimento web, mobile e games, com PHP, SQLite e uma versão estática exportável. O visual prioriza preto e superfícies quase pretas, com azul-claro nos destaques e pequenos raios brancos. Outfit mantém os textos longos legíveis; Handjet, com elementos arredondados e uma grade mais fina, aparece nos títulos selecionados, subtítulos e detalhes de identidade.

## Recursos

- Página inicial responsiva: apresentação, projetos, sobre e tecnologias, trajetória e contato.
- Três projetos recentes em destaque, seguidos pelos demais em uma lista compacta; todos continuam acessíveis e filtráveis.
- Sobre com introdução, textos curtos e tecnologias em uma linha própria, sem coluna decorativa vazia.
- Filtro de projetos por status, com indicação acessível do filtro selecionado.
- Páginas de detalhes com descrição, links, galeria ampliável e projetos relacionados.
- Menu para celular com navegação por teclado e fechamento por Escape.
- Entradas ao rolar, respostas ao ponteiro e pequenos raios brancos distribuídos entre elementos visíveis. Sem faixa móvel, símbolos giratórios ou cartões flutuando continuamente. Preferência de movimento reduzido respeitada; efeitos pausados com a aba oculta.
- Contatos com ícones SVG locais de email, LinkedIn, GitHub, WhatsApp e Instagram, mantendo rótulos visíveis.
- Fontes locais Outfit para os textos e Handjet para os destaques digitais, acompanhadas de suas licenças OFL.
- Hover e foco com um traço de luz percorrendo o contorno, brilho localizado e movimento curto dos ícones. Efeitos decorativos não interceptam cliques e respeitam movimento reduzido.
- DARKLIGHT: REQUIEM cadastrado como em desenvolvimento, com informações do repositório, artes do projeto e links para o site e as prévias para Windows.
- Painel administrativo existente para editar perfil, habilidades, experiências e projetos.
- Formulário PHP que registra mensagens no SQLite, preservando o texto se houver falha.
- Contato direto por email e WhatsApp na versão estática, sem formulário que dependa de PHP.
- Mesmos modelos de página para a versão PHP e os arquivos HTML exportados.

## Executar localmente

Requer PHP 8+ com PDO SQLite e mbstring. Na pasta do projeto:

```sh
php -S localhost:8000
```

Abra [a versão PHP](http://localhost:8000/index.php). O painel continua em `paineladm.php`. A nova apresentação usa CSS e JavaScript locais e não requer instalação de dependências ou compilação para funcionar.

## Exportar para hospedagem estática

Após editar o conteúdo pelo painel, use a exportação do próprio painel ou execute:

```sh
php exportar_html.php
```

O exportador atualiza `index.html`, `projeto_detalhes.html` e `data.json`. Publique os dois arquivos HTML e a pasta `assets/`, além das imagens em `uploads/`. A página de detalhes mantém URLs no formato `projeto_detalhes.html?id=6`; sua seleção de projeto depende de JavaScript.

Arquivos PHP, banco SQLite, backups e a pasta `scratch/` não são necessários para a versão estática. Para disponibilizar o painel e o formulário, use uma hospedagem com PHP e SQLite.

## Arquivos da apresentação

| Arquivo | Responsabilidade |
| --- | --- |
| `index.php` | Conteúdo e composição da página inicial |
| `projeto_detalhes.php` | Página de projeto e resposta 404 para IDs inválidos |
| `includes/portfolio-data.php` | Leitura dos projetos e preparação da apresentação |
| `includes/portfolio-header.php` | Metadados, fontes, cabeçalho e navegação |
| `includes/portfolio-footer.php` | Rodapé compartilhado |
| `includes/portfolio-project-content.php` | Modelo compartilhado dos detalhes de projeto |
| `includes/portfolio-icons.php` | Ícones SVG dos canais de contato |
| `assets/css/portfolio.css` | Estilos responsivos da apresentação |
| `assets/css/portfolio-motion.css` | Paleta azul/preto, tipografia, composição criativa, animações e raios |
| `assets/js/portfolio.js` | Menu, filtros, contato e ampliação de imagens |
| `assets/js/portfolio-motion.js` | Entradas, profundidade, progresso da página e descargas elétricas |
| `assets/js/project-static.js` | Seleção do projeto no HTML exportado |
| `assets/fonts/` | Outfit, Handjet em WOFF2 e suas licenças OFL |
| `exportar_html.php` | Geração das páginas estáticas a partir dos mesmos modelos |

O perfil, os projetos, as tecnologias cadastradas e a trajetória continuam vindo do banco. Quando um projeto não possui tecnologias cadastradas, sua apresentação identifica somente tecnologias mencionadas na descrição. A primeira imagem extra é usada como prévia de aplicativos mobile, quando disponível.

## Paleta

- Preto: `#000000` — fundo principal, cabeçalho e áreas de respiro
- Superfície quase preta: `#05070a` — cartões e painéis
- Azul-marinho: `#071529` — pequenos detalhes de interface
- Azul-claro: `#a3d8ff` — destaques, ícones e bordas
- Branco e cinza neutro — texto; branco nos raios

Os tokens da paleta atual estão nas variáveis de `assets/css/portfolio-motion.css`, aplicadas sobre a estrutura de `portfolio.css`. Outfit e Handjet são servidas pelo próprio projeto; a apresentação não depende de Google Fonts. Handjet foi obtida do Google Fonts com grade dupla (ELGR 2), elementos de quadrado arredondado (ELSH 6.9), pesos 400–600 e subconjuntos Latin/Latin Extended. Ela aparece nos destaques da abertura, nos títulos das seções, nos subtítulos e nos detalhes; navegação, descrições, formulários e textos longos usam Outfit.

A navbar identifica o portfólio pelo nome, sem logotipo. A navegação possui indicador de seção ativa, botão de contato e menu móvel abaixo de 900 px.

A abertura mantém o título “Além do código. Dentro da experiência.” e o destaque do DARKLIGHT. A mescla com a versão original recupera uma grade discreta com pontos e conexões em azul-claro, ícones das tecnologias agrupados por área e links de contato com aparência de teclas. Os quatro projetos adicionais têm capas maiores e resumos em duas linhas. Os raios respondem a hover/foco; apenas o destaque de abertura e a capa de detalhes recebem uma descarga automática esporádica. Os efeitos respeitam a preferência por movimento reduzido e pausam com a página oculta.

As artes do DARKLIGHT: REQUIEM vieram do repositório oficial `fwbiodev7/darklight-requiem-game`, com versões WebP locais. São materiais de apresentação, não capturas de gameplay. O projeto continua em desenvolvimento; as notas da Beta e as Releases no GitHub são a referência para as prévias disponíveis.

## Organização da página

Fluxo: apresentação → projetos em destaque e lista de outros projetos → sobre e tecnologias → formação/prática → contato. Os títulos e a navegação acompanham essa sequência.

Referências de estrutura: [Dennis Snellenberg](https://dennissnellenberg.com/) para a distinção entre trabalhos recentes e outros trabalhos, [Matt Farley](https://mattfarley.ca/) para competências em um bloco próprio e [Brittany Chiang](https://brittanychiang.com/) para apresentar trajetória e tecnologias com informações concretas. O conteúdo, as imagens e a identidade são deste portfólio.

## Arquivos anteriores

Os estilos Tailwind e os scripts anteriores continuam disponíveis para as páginas legadas. Seus comandos permanecem:

```sh
npm install
npm run build
npm run watch
```

Esses comandos não são necessários para a página inicial e os detalhes repaginados. Não edite os HTMLs exportados manualmente: altere os modelos ou o conteúdo pelo painel e exporte novamente.
