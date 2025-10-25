
# Guia de Instalação - Tema WordPress Viana Designer Construction

Este guia fornece instruções detalhadas para instalar e configurar o tema WordPress da Viana Designer Construction.

## 📋 Pré-requisitos

### Requisitos do Servidor
- **WordPress**: 5.0 ou superior
- **PHP**: 7.4 ou superior (recomendado 8.0+)
- **MySQL**: 5.6 ou superior (ou MariaDB 10.1+)
- **Apache/Nginx**: Qualquer versão recente
- **Memória PHP**: Mínimo 256MB (recomendado 512MB+)

### Permissões de Arquivo
- Diretório WordPress: 755
- Arquivos WordPress: 644
- wp-config.php: 600

## 🚀 Processo de Instalação

### Passo 1: Preparação do Tema

1. **Download e Compactação**:
   ```bash
   # Se você tem acesso ao servidor, compacte o tema:
   cd /caminho/para/viana_wordpress_theme
   zip -r viana-theme.zip .
   ```

2. **Verificação dos Arquivos**:
   Certifique-se de que o tema contenha todos os arquivos essenciais:
   - style.css (com header do tema)
   - index.php
   - functions.php
   - header.php
   - footer.php
   - screenshot.png

### Passo 2: Upload do Tema

**Opção A: Via Admin WordPress (Recomendado)**
1. Acesse o painel administrativo: `seusite.com/wp-admin`
2. Vá em `Aparência → Temas`
3. Clique em `Adicionar Novo`
4. Clique em `Enviar Tema`
5. Selecione o arquivo `viana-theme.zip`
6. Clique em `Instalar Agora`
7. Após a instalação, clique em `Ativar`

**Opção B: Via FTP/Servidor**
1. Descompacte o arquivo do tema
2. Faça upload da pasta para `/wp-content/themes/`
3. No admin do WordPress, vá em `Aparência → Temas`
4. Ative o tema "Viana Designer Construction"

### Passo 3: Configuração Inicial

#### 3.1 Configurações de Leitura
1. Vá em `Configurações → Leitura`
2. Selecione "Uma página estática" 
3. Crie uma nova página chamada "Home" ou "Início"
4. Defina esta página como "Página inicial"

#### 3.2 Configurações de Permalink
1. Vá em `Configurações → Links permanentes`
2. Selecione "Nome do post" ou "Estrutura personalizada": `/%postname%/`
3. Salve as alterações

#### 3.3 Configuração de Menus
1. Vá em `Aparência → Menus`
2. Crie um novo menu chamado "Menu Principal"
3. Adicione páginas/links desejados
4. Atribua o menu à localização "Menu Principal"

## ⚙️ Configuração de Conteúdo

### Passo 4: Configurações do Tema

1. **Informações de Contato**:
   - Vá em `Aparência → Configurações Viana`
   - Configure telefones, email, endereço
   - Adicione links das redes sociais
   - Configure o mapa (código iframe do Google Maps)

2. **Logo da Empresa**:
   - Vá em `Aparência → Personalizar → Logo da Empresa`
   - Faça upload do logo (formato PNG/SVG recomendado)
   - Dimensões recomendadas: 200px de largura máxima

### Passo 5: Configuração da Página Inicial

1. **Editar Página Inicial**:
   - Vá em `Páginas → Todas as Páginas`
   - Edite a página definida como inicial
   - Configure os campos personalizados:

2. **Seção Hero (Banner Principal)**:
   - **Título Principal**: "Your Vision, Our Expertise."
   - **Subtítulo**: Descrição da empresa
   - **URL da Imagem de Fundo**: Link para imagem do hero

3. **Seção Sobre Nós**:
   - **Título da Seção**: "About Viana Designer Construction"
   - **Primeiro Parágrafo**: Descrição da empresa
   - **Segundo Parágrafo**: Mais detalhes
   - **URL da Imagem**: Foto da equipe/empresa
   - **Texto da Licença**: "CSLB Licensed Contractor #1055805"

### Passo 6: Adição de Conteúdo

#### 6.1 Adicionar Serviços
1. Vá em `Serviços → Adicionar Novo`
2. Para cada serviço, adicione:
   - Título do serviço
   - Descrição completa
   - Imagem destacada (300x200px recomendado)
3. Publique o serviço

#### 6.2 Adicionar Depoimentos
1. Vá em `Depoimentos → Adicionar Novo`
2. Para cada depoimento:
   - Título: Breve descrição do depoimento
   - Conteúdo: Texto completo do depoimento
   - **Autor do Depoimento**: Nome e localização
   - **Avaliação**: Número de estrelas (1-5)
3. Publique o depoimento

#### 6.3 Adicionar Projetos à Galeria
1. Vá em `Galeria → Adicionar Novo`
2. Para cada projeto:
   - Título do projeto
   - Imagem destacada (400x280px recomendado)
   - Descrição (opcional)
3. Publique o projeto

## 🛠️ Dados de Exemplo (Opcional)

Para popular o site com dados de exemplo:

1. **Via phpMyAdmin/MySQL**:
   - Acesse o banco de dados
   - Importe o arquivo `sample-data.sql`
   - Execute as queries

2. **Via WP-CLI** (se disponível):
   ```bash
   wp db import sample-data.sql
   ```

## 🔧 Configurações Avançadas

### Configuração de Email (Opcional)
Para receber notificações dos formulários de contato:

1. **Plugin SMTP** (Recomendado):
   - Instale "WP Mail SMTP" ou similar
   - Configure com as credenciais do seu provedor de email

2. **Configuração Manual** (functions.php):
   ```php
   // Adicionar no functions.php se necessário
   function viana_wp_mail_smtp($phpmailer) {
       $phpmailer->isSMTP();
       $phpmailer->Host = 'seu-servidor-smtp.com';
       $phpmailer->SMTPAuth = true;
       $phpmailer->Port = 587;
       $phpmailer->Username = 'seu-email@dominio.com';
       $phpmailer->Password = 'sua-senha';
       $phpmailer->SMTPSecure = 'tls';
   }
   add_action('phpmailer_init', 'viana_wp_mail_smtp');
   ```

### Otimização de Performance
1. **Plugin de Cache**: Instale WP Rocket, W3 Total Cache ou similar
2. **Otimização de Imagens**: Use Smush ou ShortPixel
3. **CDN**: Configure Cloudflare ou similar

### Backup e Segurança
1. **Plugin de Backup**: UpdraftPlus ou BackupBuddy
2. **Segurança**: Wordfence ou Sucuri
3. **SSL**: Configure certificado SSL/HTTPS

## 📱 Responsividade e Testes

### Teste em Diferentes Dispositivos
1. **Desktop**: Chrome, Firefox, Safari, Edge
2. **Tablet**: iPad, Android tablets
3. **Mobile**: iPhone, Android phones

### Ferramentas de Teste
- Google PageSpeed Insights
- GTmetrix
- Mobile-Friendly Test (Google)
- Cross-browser testing tools

## 🔍 Solução de Problemas

### Problemas Comuns

1. **Tema não aparece na lista**:
   - Verifique se style.css tem o header correto
   - Confirme permissões de arquivo (755/644)

2. **Campos personalizados não aparecem**:
   - Verifique se a página está definida como "Página"
   - Reative o tema

3. **Formulário de contato não funciona**:
   - Verifique permissões do banco de dados
   - Confirme se o WordPress pode enviar emails

4. **Imagens não carregam**:
   - Verifique URLs das imagens
   - Confirme permissões da pasta uploads

### Logs de Erro
Para debugar problemas:
1. Ative debug no wp-config.php:
   ```php
   define('WP_DEBUG', true);
   define('WP_DEBUG_LOG', true);
   ```
2. Verifique logs em `/wp-content/debug.log`

## 📞 Suporte Pós-Instalação

### Checklist Pós-Instalação
- [ ] Tema ativado e funcionando
- [ ] Página inicial configurada
- [ ] Informações de contato atualizadas
- [ ] Logo da empresa adicionado
- [ ] Serviços adicionados
- [ ] Depoimentos adicionados
- [ ] Projetos na galeria adicionados
- [ ] Formulário de contato testado
- [ ] Site testado em dispositivos móveis
- [ ] Backup configurado
- [ ] SSL/HTTPS ativo

### Manutenção Regular
- **Semanal**: Verificar mensagens de contato
- **Mensal**: Atualizar WordPress, plugins e temas
- **Trimestral**: Revisar backups e performance
- **Semestral**: Atualizar conteúdo e imagens

### Contato para Suporte
Para questões técnicas específicas do tema:
- Consulte a documentação oficial do WordPress
- Verifique os fóruns de suporte do WordPress
- Entre em contato com o desenvolvedor do tema

---

**Parabéns!** Se você seguiu todos os passos, seu site da Viana Designer Construction está pronto para uso. 

Lembre-se de manter backups regulares e sempre testar alterações em um ambiente de desenvolvimento primeiro.

