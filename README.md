# Hapvida Banco Anti-Doorway

Plugin WordPress para controle de qualidade de artigos sobre planos de saúde Hapvida em diferentes cidades brasileiras.

## Descrição

O **Hapvida Banco Anti-Doorway** é um sistema completo para armazenar, validar e consultar dados estruturados sobre artigos de planos de saúde Hapvida por cidade. O principal objetivo é **prevenir a criação de doorway pages** (páginas duplicadas com conteúdo genérico) através de validação automática e análise de similaridade.

### Problema que Resolve

Antes deste plugin, artigos eram criados sem visibilidade do que já havia sido publicado em outras cidades, resultando em:
- Conteúdo duplicado (apenas trocando o nome da cidade)
- Diferenciais repetidos entre cidades
- FAQ genérico sem especificidade local
- Baixa qualidade de conteúdo (doorway pages)

### Solução

Com este plugin:
- **IA (Claude) consulta a REST API** antes de criar novos artigos
- **Validação automática** detecta conteúdo duplicado
- **Score de unicidade** garante qualidade mínima
- **Interface intuitiva** para gerenciar dados estruturados
- **Export/Import JSON** para backup e migração

## Características Principais

✅ **Custom Post Type** completo para armazenar dados de cada cidade
✅ **REST API** com 8 endpoints para consulta por IA
✅ **Sistema de Validação Anti-Doorway** com 9 critérios
✅ **Interface com Abas** para organizar mais de 100 campos
✅ **Repeater Fields** para diferenciais, unidades, FAQ, etc.
✅ **Detecção de Similaridade** usando algoritmo Levenshtein
✅ **Export/Import JSON** individual ou em massa
✅ **Dashboard Widget** com estatísticas
✅ **Colunas Customizadas** na listagem
✅ **Página de Configurações** completa

## Requisitos

- WordPress 6.0 ou superior
- PHP 8.0 ou superior
- MySQL 5.7 ou superior

## Instalação

### Opção 1: Upload Manual

1. Faça upload da pasta `hapvida-banco-antidoorway` para `/wp-content/plugins/`
2. Acesse **Plugins** no painel do WordPress
3. Ative o plugin **Hapvida Banco Anti-Doorway**
4. Acesse **Banco de Cidades** no menu lateral

### Opção 2: Via Git

```bash
cd wp-content/plugins/
git clone https://github.com/hopemissoes/plugin-antidoorways.git hapvida-banco-antidoorway
```

Depois ative o plugin no painel do WordPress.

## Uso Básico

### 1. Criar Nova Cidade

1. Acesse **Banco de Cidades > Adicionar Novo**
2. Preencha as **10 abas** com dados da cidade:
   - **Básicas**: Nome, estado, URLs, status
   - **Classificação**: Tipo de cidade, tipo de rede, ano de entrada
   - **Demografia**: População, IDH, PIB, leitos, etc.
   - **Diferenciais**: Até 10+ diferenciais únicos da cidade
   - **Unidades**: Hospitais, clínicas, laboratórios
   - **FAQ**: Perguntas específicas da cidade
   - **Links**: Internos (outras cidades) e externos (fontes)
   - **Concorrentes**: Operadoras locais
   - **Preços**: Tabelas de mensalidade
   - **Parágrafo**: Texto de abertura do artigo
3. Clique em **Publicar**
4. O sistema executará **validação automática**

### 2. Validar Cidade

A validação é executada automaticamente ao salvar, mas você pode forçar:

1. Abra a cidade para edição
2. Na sidebar direita, veja o **Score de Unicidade**
3. Clique em **Executar Validação Completa**
4. Verifique o **Checklist Anti-Doorway** (9 critérios)
5. Se score < 80, adicione mais dados únicos

### 3. Exportar JSON

#### Exportar Uma Cidade

1. Abra a cidade para edição
2. Na sidebar direita, clique em **Exportar Esta Cidade**
3. Arquivo JSON será baixado automaticamente

#### Exportar Todas as Cidades

1. Abra qualquer cidade para edição
2. Na sidebar direita, clique em **Exportar Todas as Cidades**
3. Arquivo JSON com todas as cidades será baixado

### 4. Importar JSON

1. Abra qualquer cidade para edição (ou crie nova)
2. Na sidebar direita, cole o JSON no campo **Importar JSON**
3. Clique em **Importar JSON**
4. Cidade será criada/atualizada automaticamente

## API REST

### Endpoint Base

```
https://seusite.com/wp-json/hapvida/v1/
```

### Endpoints Disponíveis

#### 1. Listar Todas as Cidades

```http
GET /wp-json/hapvida/v1/cidades
```

**Resposta:**

```json
{
  "total": 10,
  "cidades": [
    {
      "id": 123,
      "cidade": "Fortaleza",
      "estado": "CE",
      "tipo_rede": "propria",
      "status_artigo": "publicado",
      "url_artigo": "https://site.com/hapvida-fortaleza",
      "score_unicidade": 92,
      "data_publicacao": "2024-11-15",
      "diferenciais_count": 5,
      "unidades_count": 15,
      "faq_count": 18
    }
  ]
}
```

#### 2. Detalhes de Uma Cidade (por ID)

```http
GET /wp-json/hapvida/v1/cidade/123
```

Retorna objeto completo com todos os dados (ver documentação completa no código).

#### 3. Buscar por Slug

```http
GET /wp-json/hapvida/v1/cidade/slug/fortaleza-ce
```

#### 4. Comparar Similaridade

```http
GET /wp-json/hapvida/v1/validacao/similaridade/123
```

Compara uma cidade com todas as outras e retorna % de similaridade.

#### 5. Diferenciais Duplicados

```http
GET /wp-json/hapvida/v1/diferenciais/duplicados
```

Lista diferenciais que aparecem em múltiplas cidades.

#### 6. FAQ Genéricos

```http
GET /wp-json/hapvida/v1/faq/genericos
```

Lista perguntas que aparecem em 3+ cidades.

#### 7. Estatísticas Gerais

```http
GET /wp-json/hapvida/v1/estatisticas
```

Dashboard de estatísticas (total de cidades, scores médios, etc.).

#### 8. Exportar JSON

```http
GET /wp-json/hapvida/v1/export/cidade/123
```

Exporta JSON completo de uma cidade.

## Workflow Recomendado

### Para IA (Claude)

1. **Antes de criar novo artigo**, consultar API:
   ```
   GET /wp-json/hapvida/v1/cidades
   ```
2. Ver quais cidades já existem
3. Consultar cidade similar (mesmo estado ou tipo de rede):
   ```
   GET /wp-json/hapvida/v1/cidade/123
   ```
4. Analisar:
   - Diferenciais já usados
   - FAQ já criado
   - Dados demográficos disponíveis
5. **Criar conteúdo único** evitando duplicar informações
6. Após publicar artigo, cadastrar cidade no WordPress

### Para Humanos

1. **Pesquisar dados** da cidade (IBGE, ANS, CNES, site Hapvida)
2. **Cadastrar no WordPress** usando as 10 abas
3. **Executar validação** (score mínimo: 80/100)
4. Se score baixo, **adicionar mais dados únicos**
5. **Exportar JSON** para backup
6. **Informar IA** que cidade está disponível na API

## Critérios de Validação Anti-Doorway

O sistema valida 9 critérios (score máximo: 100 pontos):

| Critério | Pontos | Descrição |
|----------|--------|-----------|
| Demografia completa | 20 | População, IDH, PIB com fontes |
| 5+ unidades | 15 | Hospitais/clínicas com endereço completo |
| 3+ diferenciais | 25 | Diferenciais únicos desta cidade |
| Parágrafo com 5+ dados | 15 | Parágrafo de abertura com dados quantitativos |
| 10+ FAQ específicos | 15 | Perguntas específicas da cidade |
| Similaridade < 50% | 10 | Baixa similaridade com outras cidades |

**Score mínimo recomendado:** 80/100

## Estrutura de Dados

### Custom Post Type: `banco_cidade`

#### Campos Principais (98 campos no total)

**Informações Básicas:**
- `hbd_cidade` - Nome da cidade
- `hbd_estado` - UF (sigla)
- `hbd_slug_artigo` - Slug do artigo
- `hbd_url_artigo` - URL completa
- `hbd_status_artigo` - pesquisa|rascunho|revisao|publicado
- `hbd_data_publicacao` - Data de publicação
- `hbd_data_pesquisa` - Data da pesquisa

**Classificação:**
- `hbd_tipo_cidade` - Tipo de cidade
- `hbd_tipo_rede` - própria|credenciada|mista
- `hbd_hapvida_desde` - Ano de entrada

**Demografia (16 campos):**
- População, IDH, PIB, leitos, estabelecimentos, beneficiários, investimentos, etc.

**Arrays Complexos:**
- `hbd_diferenciais` - Array de diferenciais (12 campos cada)
- `hbd_unidades` - Array de unidades (24 campos cada)
- `hbd_faq` - Array de FAQ (11 campos cada)
- `hbd_links_internos` - Array de links (9 campos cada)
- `hbd_links_externos` - Array de fontes (10 campos cada)
- `hbd_concorrentes` - Array de operadoras (9 campos cada)
- `hbd_precos` - Array de preços (18 campos cada)

**Validação (15 campos):**
- Score total, checklist (9 itens), similaridade máxima, cidade mais similar, etc.

Ver especificação completa no prompt original.

## Configurações

Acesse **Banco de Cidades > Configurações** para ajustar:

- **Score Mínimo para Aprovação** (padrão: 80)
- **Máxima Similaridade Permitida** (padrão: 50%)

### Ferramentas Administrativas

- **Recalcular Todos os Scores**: Executa validação em todas as cidades
- **Detectar Duplicatas**: Busca diferenciais e FAQ duplicados

## FAQ

### Como a similaridade é calculada?

Usamos o algoritmo `similar_text()` do PHP (baseado em Levenshtein) que compara dois textos e retorna um percentual de similaridade (0-100%). Textos são normalizados antes (lowercase, sem acentos, sem pontuação).

### O que é um "diferencial único"?

É uma característica que torna aquela cidade diferente das demais. Exemplos:
- **Fortaleza**: "Berço da Hapvida (fundada em 1979)"
- **São Paulo**: "Única capital nordeste com rede 100% credenciada"
- **Recife**: "Hospital Advance (primeiro com acreditação ONA nível 3)"

### O plugin funciona com Gutenberg?

Sim! O plugin usa **meta boxes customizados** que funcionam perfeitamente com o editor clássico e Gutenberg.

### Posso usar em produção?

Sim! O plugin foi desenvolvido seguindo as melhores práticas do WordPress:
- Sanitização de dados
- Nonce verification
- Prepared statements (via meta API)
- Cache implementado
- REST API com permissões

### Como fazer backup dos dados?

Duas opções:
1. **Export JSON** (recomendado): Exportar todas as cidades em um único JSON
2. **Backup MySQL**: Fazer backup das tabelas `wp_posts` e `wp_postmeta`

## Desenvolvimento

### Estrutura de Arquivos

```
hapvida-banco-antidoorway/
├── hapvida-banco-antidoorway.php (arquivo principal)
├── includes/
│   ├── class-activator.php (ativação)
│   ├── class-deactivator.php (desativação)
│   ├── class-custom-post-type.php (CPT)
│   ├── class-rest-api.php (8 endpoints)
│   ├── class-meta-boxes.php (interface)
│   ├── class-validacao.php (algoritmos)
│   ├── class-json-export.php (export/import)
│   └── class-admin-interface.php (dashboard/colunas)
├── admin/
│   ├── css/admin-style.css
│   ├── js/admin-script.js
│   └── views/
│       ├── meta-box-principal.php (abas)
│       ├── meta-box-diferenciais.php (repeater)
│       └── meta-box-validacao.php (sidebar)
└── README.md (este arquivo)
```

### Hooks Disponíveis

**Actions:**
```php
do_action('hbd_after_validation', $cidade_id, $score);
do_action('hbd_before_export', $cidade_id);
do_action('hbd_after_import', $cidade_id, $data);
```

**Filters:**
```php
apply_filters('hbd_validation_score', $score, $cidade_id);
apply_filters('hbd_similaridade_threshold', 50);
apply_filters('hbd_export_data', $data, $cidade_id);
```

### Contribuindo

1. Fork este repositório
2. Crie uma branch: `git checkout -b feature/nova-funcionalidade`
3. Commit: `git commit -am 'Adiciona nova funcionalidade'`
4. Push: `git push origin feature/nova-funcionalidade`
5. Abra um Pull Request

## Suporte

Para problemas, sugestões ou dúvidas:

- **Issues:** https://github.com/hopemissoes/plugin-antidoorways/issues
- **Email:** contato@hopemissoes.com

## Changelog

### 1.0.0 (2024-12-26)
- Lançamento inicial
- Custom Post Type completo
- REST API com 8 endpoints
- Sistema de validação anti-doorway
- Interface com 10 abas
- Export/Import JSON
- Dashboard widget
- Página de configurações

## Licença

GPL v2 or later

## Créditos

Desenvolvido por **Hope Missões** para controle de qualidade de conteúdo sobre planos de saúde Hapvida.

---

**⭐ Se este plugin foi útil, considere dar uma estrela no GitHub!**
