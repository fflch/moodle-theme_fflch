# Tema FFLCH para Moodle

Tema filho do Boost com a identidade visual da FFLCH-USP, no visual da skin `fflch` do
[laravel-usp-theme](https://github.com/uspdev/laravel-usp-theme) e do portal de docentes:
base branca, logos da FFLCH e da USP pintados com a cor da paleta, cabeçalho de página em bloco creme,
destaque amarelo, rodapé claro com "Faculdade de Filosofia, Letras e Ciências Humanas / Universidade de São Paulo".

Requer Moodle 5.3 (pasta `public/`).

## Instalação com Composer

No `composer.json` do projeto Moodle:

    composer require fflch/moodle-theme_fflch

O `moodle/composer-installer` coloca o tema em `moodle/public/theme/fflch`.
Depois: `php admin/cli/upgrade.php` e escolha o tema em Administração > Aparência > Temas.

## Desenvolvimento

Não deixe o repositório dentro de `moodle/public/theme/`: o `composer install` recria a pasta `moodle/` e o apaga.
Clone ao lado do projeto Moodle e monte com Docker (já está no `docker-compose.yml` do projeto):

    volumes:
      - ./:/var/www/html
      - ../moodle-theme_fflch:/var/www/html/moodle/public/theme/fflch

Depois de mudar SCSS ou templates: `php admin/cli/purge_caches.php` (ou ligue o "modo designer de temas").

## Configurações

Administração > Aparência > Temas > FFLCH:

- **Paleta**: as mesmas 24 do portal de docentes (`classes/paleta.php`). Os logos acompanham a cor.
- **Nome no cabeçalho** e **Slogan**: vazios, usam o nome completo do site e "Faculdade de Filosofia, Letras e Ciências Humanas".
- **Cabeçalho institucional** (slogan, nome do site e logo da USP; o da FFLCH fica na barra superior): só na página inicial, painel e meus cursos (padrão), em todas as páginas ou em nenhuma.
- **SCSS inicial / SCSS extra**: ajustes sem mexer no código.

Texto do painel esquerdo do login: o das "Instruções" de autenticação do site (`auth_instructions`), se houver.

## O que o tema muda

| Arquivo | O quê |
| --- | --- |
| `scss/pre.scss` | Cor primária, fundo branco, barra de 64px, tokens do design system do Moodle |
| `scss/post.scss` | Barra superior, cabeçalho institucional, bloco de abertura, cartões, rodapé, login |
| `templates/cabecalho.mustache` | Cabeçalho institucional (inserido pelo `core_renderer::full_header()`) |
| `templates/theme_boost/navbar.mustache` | Cópia do Boost; troca só a marca |
| `templates/theme_boost/footer.mustache` | Cópia do Boost; acrescenta a faixa do rodapé |
| `templates/core/login_panel.mustache` | Painel esquerdo do login com logos e nome |
| `pix/vao.jpg` | Foto do vão do prédio da FFLCH, fundo do painel esquerdo do login |

Os dois templates copiados do Boost precisam ser comparados com os originais
(`theme/boost/templates/`) ao atualizar o Moodle.
