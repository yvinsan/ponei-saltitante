# O Pônei Saltitante

Site de lanchonete temática inspirada no universo de J.R.R. Tolkien, desenvolvido como trabalho prático da disciplina de Desenvolvimento Web — Engenharia de Software, UVA.

## Integrantes

- Michael de Castro do Nascimento
- Yvin Oliveira
- Roger Prado

## Tecnologias Utilizadas

- HTML5
- CSS3 (com variáveis CSS e animações 3D)
- Bootstrap 5.3
- jQuery 3.7
- PHP
- MySQL (MariaDB via InfinityFree)
- Google Fonts (Cinzel + Open Sans)

## Site Hospedado

[https://ponei-saltitante.free.nf/ponei-saltitante/?i=1](https://ponei-saltitante.free.nf/ponei-saltitante/?i=1)

## Banco de Dados

O projeto usa um banco MySQL hospedado no InfinityFree, com uma tabela `tb_contato` que armazena as mensagens enviadas pelo formulário da página "Envie um Corvo" (contato.html).

As credenciais de conexão ficam em um arquivo de configuração separado (não versionado, veja `.env.example` ou `config.php.example`).

### Estrutura da tabela

\`\`\`sql
CREATE TABLE tb_contato (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    nome     VARCHAR(100),
    email    VARCHAR(100),
    assunto  VARCHAR(200),
    mensagem TEXT
);
\`\`\`