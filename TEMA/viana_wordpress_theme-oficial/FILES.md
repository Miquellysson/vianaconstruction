
# Lista Completa de Arquivos - Tema Viana Designer Construction

Este documento lista todos os arquivos incluídos no tema WordPress da Viana Designer Construction.

## 📁 Estrutura do Tema

```
viana_wordpress_theme/
├── 📄 style.css                     # CSS principal + header do tema
├── 📄 functions.php                 # Funcionalidades do tema
├── 📄 index.php                     # Template principal/página inicial
├── 📄 header.php                    # Cabeçalho do site
├── 📄 footer.php                    # Rodapé do site
├── 📄 page.php                      # Template para páginas estáticas
├── 📄 404.php                       # Página de erro 404
├── 📄 search.php                    # Página de resultados de busca
├── 📄 archive.php                   # Template para listagens
├── 📄 comments.php                  # Sistema de comentários
├── 📄 sidebar.php                   # Barra lateral com widgets
├── 📄 single-viana_service.php      # Página individual de serviço
├── 📄 single-viana_testimonial.php  # Página individual de depoimento
├── 📄 single-viana_gallery.php      # Página individual de projeto
├── 📄 screenshot.png                # Preview do tema (1200x900px)
├── 📁 js/
│   └── 📄 main.js                   # JavaScript principal do tema
├── 📄 install.php                   # Instalador automático
├── 📄 uninstall.php                 # Script de desinstalação
├── 📄 sample-data.sql               # Dados de exemplo
├── 📄 README.md                     # Documentação principal
├── 📄 INSTALLATION.md               # Guia de instalação detalhado
├── 📄 CHANGELOG.md                  # Histórico de versões
└── 📄 FILES.md                      # Este arquivo (lista de arquivos)
```

## 📄 Descrição dos Arquivos

### Arquivos Principais do WordPress

| Arquivo | Descrição | Obrigatório |
|---------|-----------|-------------|
| `style.css` | Estilos CSS + header do tema | ✅ Sim |
| `index.php` | Template principal | ✅ Sim |
| `functions.php` | Funcionalidades e hooks | ✅ Sim |
| `header.php` | Cabeçalho HTML | 🔄 Recomendado |
| `footer.php` | Rodapé HTML | 🔄 Recomendado |
| `screenshot.png` | Preview do tema | 🔄 Recomendado |

### Templates Personalizados

| Arquivo | Propósito |
|---------|-----------|
| `page.php` | Páginas estáticas gerais |
| `404.php` | Página de erro personalizada |
| `search.php` | Resultados de busca |
| `archive.php` | Listagem de posts/categorias |
| `comments.php` | Sistema de comentários |
| `sidebar.php` | Barra lateral com widgets |

### Templates de Custom Post Types

| Arquivo | Custom Post Type |
|---------|------------------|
| `single-viana_service.php` | Serviços individuais |
| `single-viana_testimonial.php` | Depoimentos individuais |
| `single-viana_gallery.php` | Projetos da galeria |

### Assets e Scripts

| Arquivo | Tipo | Descrição |
|---------|------|-----------|
| `js/main.js` | JavaScript | Scripts do tema (Swiper, menu mobile, etc.) |
| `screenshot.png` | Imagem | Preview do tema no admin WordPress |

### Instalação e Configuração

| Arquivo | Propósito |
|---------|-----------|
| `install.php` | Instalador automático do tema |
| `uninstall.php` | Script de limpeza (desinstalação) |
| `sample-data.sql` | Dados de exemplo para popular o site |

### Documentação

| Arquivo | Conteúdo |
|---------|-----------|
| `README.md` | Documentação principal e guia básico |
| `INSTALLATION.md` | Guia detalhado de instalação |
| `CHANGELOG.md` | Histórico de versões e alterações |
| `FILES.md` | Este arquivo (lista de arquivos) |

## 🔧 Custom Post Types Incluídos

O tema registra os seguintes custom post types:

1. **`viana_service`** - Serviços da empresa
2. **`viana_testimonial`** - Depoimentos de clientes
3. **`viana_gallery`** - Projetos/galeria de trabalhos
4. **`viana_contact`** - Mensagens do formulário de contato

## ⚙️ Campos Personalizados (Meta Fields)

### Página Inicial
- `_viana_hero_title` - Título principal do hero
- `_viana_hero_subtitle` - Subtítulo do hero
- `_viana_hero_bg_image` - Imagem de fundo do hero
- `_viana_about_title` - Título da seção About
- `_viana_about_text1` - Primeiro parágrafo do About
- `_viana_about_text2` - Segundo parágrafo do About
- `_viana_about_image` - Imagem da seção About
- `_viana_license_text` - Texto da licença

### Depoimentos
- `_viana_testimonial_author` - Autor do depoimento
- `_viana_testimonial_rating` - Avaliação (1-5 estrelas)

### Mensagens de Contato
- `_viana_contact_name` - Nome do remetente
- `_viana_contact_email` - Email do remetente
- `_viana_contact_service` - Serviço de interesse
- `_viana_contact_ip` - IP do remetente
- `_viana_contact_user_agent` - User agent do browser

## 🎨 Configurações do Tema

### Opções Globais (wp_options)
- `viana_phone1` - Telefone principal
- `viana_phone2` - Telefone secundário
- `viana_email` - Email de contato
- `viana_address` - Endereço da empresa
- `viana_facebook` - URL do Facebook
- `viana_instagram` - URL do Instagram
- `viana_location_title` - Título da seção de localização
- `viana_location_text` - Texto da seção de localização
- `viana_map_embed` - Código iframe do mapa

### Customizer
- `viana_logo` - Logo da empresa (via WordPress Customizer)

## 📦 Dependências Externas

O tema carrega as seguintes bibliotecas via CDN:

1. **Swiper.js** v11.0 - Para carousels
2. **Font Awesome** v6.5.1 - Para ícones

## 🔒 Recursos de Segurança

- Sanitização de inputs com `sanitize_text_field()`, `sanitize_email()`, etc.
- Verificação de nonces em formulários
- Escape de outputs com `esc_html()`, `esc_url()`, etc.
- Validação de capacidades de usuário
- Prevenção de acesso direto aos arquivos PHP

## 📱 Características de Responsividade

- **Mobile-first design**
- **Breakpoints**: 480px, 768px, 992px
- **Menu mobile** slide-in
- **Grid layouts** que se adaptam
- **Imagens responsivas**
- **Typography scaling**

## 🚀 Performance

- **CSS otimizado** com variáveis
- **JavaScript vanilla** (sem jQuery)
- **Lazy loading** de imagens
- **Debouncing** de eventos de scroll
- **Queries otimizadas** do banco de dados

## 📊 Estatísticas do Tema

- **Total de arquivos**: 22
- **Linhas de código PHP**: ~1,500
- **Linhas de CSS**: ~600
- **Linhas de JavaScript**: ~400
- **Templates**: 13
- **Custom Post Types**: 4
- **Meta Fields**: 15+

## 🔄 Compatibilidade

- **WordPress**: 5.0+
- **PHP**: 7.4+
- **MySQL**: 5.6+
- **Browsers**: Chrome 90+, Firefox 88+, Safari 14+, Edge 90+

---

**🎯 Resumo**: Este tema WordPress converte completamente o site HTML estático da Viana Designer Construction em um sistema dinâmico e editável, mantendo exatamente o mesmo design visual e adicionando funcionalidades avançadas de gerenciamento de conteúdo.

**📅 Criado**: Janeiro 2025  
**👨‍💻 Para**: Viana Designer Construction  
**🏷️ Versão**: 1.0.0

