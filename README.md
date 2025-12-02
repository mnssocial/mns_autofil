# MNS AutoFill - Preenchimento Automático CNPJ/CEP

Módulo para PerfexCRM que preenche automaticamente dados de clientes e leads ao digitar CNPJ ou CEP.

## Funcionalidades

- **Consulta de CNPJ** via [ReceitaWS](https://receitaws.com.br) (gratuita)
  - Razão Social
  - Endereço completo
  - Telefone
  - E-mail

- **Consulta de CEP** via [ViaCEP](https://viacep.com.br) (gratuita)
  - Logradouro
  - Bairro
  - Cidade
  - Estado

## Instalação

1. Copie a pasta `mns_autofill` para `modules/`
2. Acesse **Configurações → Módulos**
3. Ative o módulo **MNS AutoFill**

## Configurações

Após ativar, acesse as configurações do módulo para:

- Habilitar/desabilitar consulta de CNPJ
- Habilitar/desabilitar consulta de CEP
- Ativar preenchimento automático ao sair do campo
- Mostrar indicador de carregamento
- Habilitar no portal do cliente

## Uso

### Clientes
- Digite o CNPJ no campo **VAT** e clique no botão de busca ou saia do campo
- Digite o CEP no campo **ZIP** e clique no botão de busca ou saia do campo

### Leads
- Crie um campo customizado chamado "CNPJ" para consulta de empresas
- O campo **ZIP** do lead funciona automaticamente para consulta de CEP

## Campos Preenchidos

### Por CNPJ
| Campo | Descrição |
|-------|-----------|
| Company | Razão Social |
| Address | Logradouro + Número |
| City | Município |
| State | UF |
| ZIP | CEP |
| Phone | Telefone |

### Por CEP
| Campo | Descrição |
|-------|-----------|
| Address | Logradouro |
| City | Cidade |
| State | UF |

## Requisitos

- PerfexCRM 3.0+
- PHP 8.0+
- cURL habilitado

## APIs Utilizadas

| API | Endpoint | Limite |
|-----|----------|--------|
| ReceitaWS | `receitaws.com.br/v1/cnpj/{cnpj}` | 3 req/min (free) |
| ViaCEP | `viacep.com.br/ws/{cep}/json/` | Ilimitado |

## Autor

**MNS Agência** - Lucas Vasconcelos

## Licença

Proprietário - MNS Agência
