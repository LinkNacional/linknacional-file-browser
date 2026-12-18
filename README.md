# WordPress Plugin Navegador de Arquivos

O [plugin](https://www.linknacional.com.br/wordpress/plugins/) grátis para [WordPress](https://www.linknacional.com.br/wordpress/) Navegador de Arquivos é moderno e utilizado para organizaçãode de arquivos com interface intuitiva e funcionalidades avançadas. Muito útil para listar documentos de PDFs, Planilhas, arquivos para download direto no seu site WordPress.

## 🚀 Características

- **Interface Admin Moderna**: Painel administrativo com drag & drop
- **Gerenciamento de Pastas**: Criação, edição e exclusão de pastas
- **Upload de Arquivos**: Suporte a múltiplos formatos
- **Bloco Gutenberg**: o bloco "Biblioteca de Documentos" insere a biblioteca em qualquer página, com prévia interativa no editor
- **Shortcode Frontend**: Exibição de arquivos no frontend
- **Navegador de Pastas**: Árvore de diretórios para navegação rápida
- **Busca Avançada**: Pesquisa em tempo real com contexto de localização
- **PSR-4 Autoloader**: Estrutura moderna de código
- **Responsivo**: Funciona em todos os dispositivos

## 📸 Capturas de Tela

### Painel Administrativo

- Página inicial de configuração  
  ![Página inicial de configuração](includes/assets/screenshots/pagina-inicial-de-configuracao.png)

- Como usar  
  ![Como usar](includes/assets/screenshots/como-usar.png)

- Selecionando arquivos  
  ![Selecionando arquivos](includes/assets/screenshots/selecionando-arquivos.png)

### Frontend

- Componente frontend  
  ![Componente frontend](includes/assets/screenshots/componenete-frontend.png)

- Selecionando arquivos (grid)  
  ![Selecionando arquivos frontend](includes/assets/screenshots/selecionando-arquivos-frontend.png)
  
- Selecionando arquivos (lista)  
  ![Selecionando arquivos modo lista frontend](includes/assets/screenshots/selecionando-arquivos-modo-lista-frontend.png)

### Mobile
- Modo mobile  
  ![Modo mobile](includes/assets/screenshots/modo-mobile.png)

## 🛠️ Instalação

1. Adicione o plugin pelo admin do WP ou faça upload do plugin para `/wp-content/plugins/`
2. Ative o plugin no painel administrativo
3. Configure as permissões necessárias
4. Use o bloco "Biblioteca de Documentos" no editor ou o shortcode `[linkn_filebrowser]` para exibir no frontend

## 📋 Requisitos

- WordPress 6.0+
- PHP 8.2+
- MySQL 5.6+

## 🔧 Tecnologias

- **PSR-4 Autoloading**: Carregamento automático de classes
- **Composer**: Gerenciamento de dependências
- **jQuery**: Interações JavaScript
- **Font Awesome**: Ícones
- **WordPress Coding Standards**: Padrões de código

## 📝 Uso

### Painel Administrativo
Acesse "Document Library" no menu administrativo para:
- Criar e gerenciar pastas
- Fazer upload de arquivos
- Organizar conteúdo
- Visualizar as instruções do bloco e do shortcode na aba Ajuda
- Copiar shortcodes com um clique

### Como Usar o Bloco

No editor de páginas, adicione o bloco **Biblioteca de Documentos** (categoria Mídia). Configure pasta inicial, layout e visibilidade na barra lateral do bloco — a prévia no editor mostra a biblioteca real.

### Como Usar o Shortcode

O plugin inclui um painel de instruções no admin que mostra como usar o shortcode com exemplos práticos e botões para copiar.

#### Uso Básico:
```
[linkn_filebrowser]
```
Exibe todos os arquivos e pastas da raiz.

#### Pasta Específica:
```
[linkn_filebrowser folder_id="1"]
```
Exibe arquivos de uma pasta específica. Substitua "1" pelo ID da pasta desejada.

#### Layout Diferente:
```
[linkn_filebrowser layout="list"]
```
Layouts disponíveis: "grid" (padrão) ou "list".

### Frontend
Use qualquer um dos shortcodes acima em páginas ou posts para exibir o navegador de arquivos.

## 🤝 Contribuição

Mais um plugin desenvolvido pela [Link Nacional](https://www.linknacional.com.br/)

## 📄 Licença

GPL v2 ou posterior - veja [LICENSE.txt](LICENSE.txt) para detalhes.

## 🔗 Links

- [Download do plugin](https://github.com/LinkNacional/linknacional-file-browser/releases/)
- [Documentação](https://www.linknacional.com.br/wordpress/plugins/)
- [Suporte](https://www.linknacional.com.br/wordpress/suporte/)

---

Made with ❤️ by Link Nacional
