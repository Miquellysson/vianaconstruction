
# Tema WordPress: Viana Designer Construction
#aqui
Um tema WordPress profissional e totalmente personalizável para a empresa Viana Designer Construction. Este tema converte o site HTML estático em um sistema dinâmico e editável através do painel administrativo do WordPress.

## 🚀 Características Principais

- **Design Responsivo**: Funciona perfeitamente em todos os dispositivos
- **Totalmente Editável**: Todo o conteúdo pode ser editado pelo admin WordPress
- **Custom Post Types**: Serviços, Depoimentos e Galeria como tipos de posts personalizados
- **Campos Personalizados**: Meta boxes para facilitar a edição de conteúdo
- **SEO Otimizado**: Estrutura clean e otimizada para motores de busca
- **Performance**: Código limpo e otimizado para velocidade
- **Carousels Funcionais**: Swiper.js para galerias e depoimentos
- **Formulário de Contato**: Sistema integrado de contato com banco de dados

## 📦 Instalação

### Pré-requisitos
- WordPress 5.0 ou superior
- PHP 7.4 ou superior
- MySQL 5.6 ou superior

### Passos de Instalação

1. **Upload do Tema**:
   - Compacte a pasta `viana_wordpress_theme` em um arquivo ZIP
   - No WordPress admin, vá em `Aparência > Temas`
   - Clique em "Adicionar Novo" > "Enviar Tema"
   - Faça upload do arquivo ZIP e ative o tema

2. **Configuração Inicial**:
   - Vá em `Aparência > Personalizar > Logo da Empresa` para alterar o logo
   - Acesse `Aparência > Configurações Viana` para definir informações de contato

3. **Configuração da Página Inicial**:
   - Crie uma nova página chamada "Home" ou "Início"
   - Vá em `Configurações > Leitura` e defina esta página como página inicial
   - Edite a página e configure os campos personalizados da seção Hero e About

## ⚙️ Configuração de Conteúdo

### 1. Seção Hero (Principal)
- Vá em `Páginas > Editar Página Inicial`
- Configure os campos:
  - **Título Principal**: Texto do banner principal
  - **Subtítulo**: Descrição abaixo do título
  - **URL da Imagem de Fundo**: Link para a imagem de fundo do hero

### 2. Seção Sobre Nós
Na mesma página inicial, configure:
- **Título da Seção**: "About Viana Designer Construction"
- **Primeiro Parágrafo**: Descrição da empresa
- **Segundo Parágrafo**: Mais detalhes sobre a empresa
- **URL da Imagem**: Foto da equipe ou empresa
- **Texto da Licença**: Informação sobre a licença da empresa

### 3. Adicionando Serviços
- Vá em `Serviços > Adicionar Novo`
- Adicione título, descrição e imagem destacada
- Publique o serviço

### 4. Adicionando Depoimentos
- Vá em `Depoimentos > Adicionar Novo`
- Adicione o texto do depoimento
- Configure os campos personalizados:
  - **Autor do Depoimento**: Nome e localização do cliente
  - **Avaliação**: Número de estrelas (1-5)

### 5. Adicionando Projetos à Galeria
- Vá em `Galeria > Adicionar Novo`
- Adicione título e imagem destacada
- Opcionalmente, adicione descrição do projeto

### 6. Configurações de Contato
- Vá em `Aparência > Configurações Viana`
- Configure:
  - Telefones da empresa
  - Email de contato
  - Endereço completo
  - Links das redes sociais
  - Informações da seção de localização
  - Código do mapa (iframe do Google Maps)

## 📱 Funcionalidades

### Custom Post Types Disponíveis:
- **Serviços** (`viana_service`): Para gerenciar todos os serviços oferecidos
- **Depoimentos** (`viana_testimonial`): Para gerenciar feedback de clientes
- **Galeria** (`viana_gallery`): Para gerenciar projetos e trabalhos realizados

### Campos Personalizados:
- Configurações da página inicial (Hero e About)
- Detalhes de depoimentos (autor e rating)
- Informações de contato globais
- Configurações de localização e mapa

### Menus Disponíveis:
- **Menu Principal**: Navegação do header
- **Menu do Footer**: Links rápidos no rodapé

## 🎨 Personalização

### Cores do Tema:
O tema utiliza variáveis CSS que podem ser modificadas no arquivo `style.css`:

```css
:root {
    --primary-color: #0d2c4f;    /* Azul escuro */
    --secondary-color: #d4a017;  /* Dourado */
    --dark-gray: #333333;
    --light-gray: #f4f4f4;
    --white: #ffffff;
    --star-color: #f39c12;
}
```

### Logo da Empresa:
- Acesse `Aparência > Personalizar > Logo da Empresa`
- Faça upload do novo logo
- O logo será exibido automaticamente no header

## 📞 Formulário de Contato

O tema inclui um sistema integrado de formulário de contato que:
- Salva todas as mensagens no banco de dados WordPress
- Envia notificação por email (se configurado)
- Inclui validação de campos obrigatórios
- É totalmente responsivo e acessível

### Visualizar Mensagens Recebidas:
As mensagens do formulário são salvas como posts do tipo `viana_contact` e podem ser visualizadas no admin WordPress.

## 🔧 Manutenção

### Backup Regular:
- Sempre faça backup do tema antes de fazer alterações
- Recomenda-se backup semanal do banco de dados
- Mantenha backups dos arquivos de mídia

### Atualizações:
- Teste qualquer atualização em ambiente de desenvolvimento primeiro
- Mantenha o WordPress sempre atualizado para segurança
- Verifique compatibilidade de plugins regularmente

## 📞 Suporte

Para suporte técnico ou dúvidas sobre o tema:
- Consulte a documentação oficial do WordPress
- Verifique os logs de erro do servidor em caso de problemas
- Entre em contato com o desenvolvedor do tema

## 📄 Licença

Este tema foi desenvolvido especificamente para Viana Designer Construction. Todos os direitos reservados.

---

**Desenvolvido com ❤️ para Viana Designer Construction**

Versão: 1.0  
Data: 2025

