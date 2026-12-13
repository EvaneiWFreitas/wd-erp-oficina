# 🔧 W&D ERP Oficina Mecânica

---

## 📋 Sobre o Projeto

O **W&D ERP Oficina Mecânica** é um sistema de gestão desenvolvido para facilitar e profissionalizar a administração de oficinas mecânicas especializadas em automóveis e motocicletas.

A plataforma reúne, em um único ambiente, ferramentas para gerenciamento de clientes, veículos, motocicletas, ordens de serviço, orçamentos, agendamentos, estoque, fornecedores, funcionários e controle financeiro.

O objetivo é proporcionar maior organização, produtividade, segurança e eficiência operacional, permitindo que o proprietário acompanhe todas as atividades da oficina através de um painel administrativo moderno e intuitivo.

## 🎯 Objetivos do Sistema

- Automatizar os processos administrativos da oficina.
- Controlar entradas e saídas de veículos.
- Gerenciar ordens de serviço e orçamentos.
- Organizar o estoque de peças e componentes.
- Controlar receitas, despesas e fluxo de caixa.
- Gerenciar funcionários e mecânicos.
- Facilitar o relacionamento com os clientes.
- Acompanhar indicadores e resultados financeiros.
- Controlar licenças e acesso ao sistema.

## 🚀 Principais Funcionalidades

### 📊 Dashboard Administrativo
- Painel de controle moderno.
- Indicadores de desempenho.
- Total de clientes cadastrados.
- Total de veículos e motocicletas.
- Ordens de serviço abertas e concluídas.
- Agendamentos do dia.
- Faturamento diário e mensal.
- Controle de despesas.
- Gráficos gerenciais.

### 👥 Gestão de Clientes
- Cadastro completo de clientes.
- CPF e CNPJ.
- Telefones e WhatsApp.
- Endereços e e-mails.
- Histórico de atendimentos.
- Histórico de serviços realizados.

### 🚘 Gestão de Veículos e Motocicletas
- Cadastro de automóveis.
- Cadastro de motocicletas.
- Marca e modelo.
- Placa e chassi.
- Ano de fabricação e modelo.
- Quilometragem.
- Cilindrada.
- Combustível.
- Histórico de manutenção.

### 🛠️ Ordens de Serviço
- Abertura de ordens de serviço.
- Diagnóstico técnico.
- Registro de defeitos.
- Cadastro de serviços executados.
- Inclusão de peças utilizadas.
- Controle de mão de obra.
- Registro de mecânico responsável.
- Controle de status.
- Previsão de entrega.
- Impressão de OS em PDF.

### 💰 Orçamentos
- Criação de orçamentos.
- Inclusão de peças e serviços.
- Cálculo automático dos valores.
- Aplicação de descontos.
- Aprovação ou rejeição.
- Conversão de orçamento em OS.
- Impressão e envio ao cliente.

### 📅 Agendamento Online
- Solicitação de agendamentos.
- Calendário de atendimentos.
- Controle de horários disponíveis.
- Aprovação administrativa.
- Confirmação de atendimento.
- Gerenciamento de cancelamentos.

### 📦 Controle de Estoque
- Cadastro de peças.
- Cadastro de produtos.
- Controle de quantidades.
- Entrada e saída de mercadorias.
- Estoque mínimo.
- Alertas de reposição.
- Histórico de movimentações.
- Integração com ordens de serviço.

### 🏭 Fornecedores e Compras
- Cadastro de fornecedores.
- Controle de compras.
- Pedidos de compra.
- Entrada de mercadorias.
- Histórico de fornecimento.
- Controle de pagamentos.

### 💳 Controle Financeiro
- Contas a pagar.
- Contas a receber.
- Fluxo de caixa.
- Receitas e despesas.
- Controle de caixa.
- Abertura e fechamento de caixa.
- Controle de pagamentos.
- Relatórios financeiros.
- Faturamento e lucratividade.

### 👨‍🔧 Funcionários e Mecânicos
- Cadastro de funcionários.
- Cadastro de mecânicos.
- Controle de especialidades.
- Atribuição de serviços.
- Produtividade.
- Controle de comissões.
- Histórico de atividades.

### 📑 Relatórios Gerenciais
- Relatório de clientes.
- Relatório de veículos.
- Relatório de ordens de serviço.
- Relatório de serviços executados.
- Relatório financeiro.
- Relatório de estoque.
- Relatório de compras.
- Relatório de produtividade.
- Exportação e impressão de documentos.

### 🔐 Sistema de Licenciamento e Bloqueio
- Controle de licenças.
- Ativação do sistema.
- Identificação da instalação.
- Licença de avaliação.
- Licenças temporárias.
- Licença anual.
- Licença vitalícia.
- Controle de vencimento.
- Avisos de expiração.
- Bloqueio automático após vencimento.
- Renovação e desbloqueio.
- Painel administrativo de licenciamento.

### ⚙️ Administração e Segurança
- Login administrativo.
- Controle de usuários.
- Níveis de acesso.
- Permissões por módulo.
- Registro de atividades.
- Proteção de dados.
- Backup e restauração.
- Configurações gerais da oficina.

---

## 💻 Tecnologias Utilizadas

| Tecnologia | Finalidade |
|---|---|
| PHP 8.2+ | Desenvolvimento do backend |
| MySQL / MariaDB | Banco de dados |
| HTML5 | Estrutura das páginas |
| CSS3 | Estilização |
| Bootstrap 5 | Interface responsiva |
| JavaScript | Interatividade |
| AJAX | Requisições assíncronas |
| PDO | Acesso seguro ao banco |
| MVC | Organização da aplicação |

## 📁 Estrutura do Projeto

Estrutura sugerida para organização:

```text
wd-erp-oficina/
│
├── app/
│   ├── Controllers/
│   ├── Models/
│   ├── Views/
│   ├── Helpers/
│   ├── Libraries/
│   └── Services/
│
├── config/
│   ├── database.php
│   └── app.php
│
├── database/
│   ├── migrations/
│   └── wd_erp_oficina.sql
│
├── public/
│   ├── assets/
│   │   ├── css/
│   │   ├── js/
│   │   ├── images/
│   │   └── fonts/
│   └── index.php
│
├── storage/
│   ├── backups/
│   ├── logs/
│   └── uploads/
│
├── routes/
│   └── web.php
│
├── .env.example
├── .gitignore
├── README.md
└── LICENSE
```

## ⚙️ Instalação e Configuração

### 1. Requisitos

Antes de instalar, verifique se possui:

- Windows 10 ou Windows 11.
- XAMPP instalado.
- PHP 8.2 ou superior.
- MySQL ou MariaDB.
- Navegador atualizado.
- Editor de código, preferencialmente Visual Studio Code.

### 2. Clonar o projeto

Abra o terminal e execute:

```bash
cd C:\xampp\htdocs

git clone https://github.com/SEU-USUARIO/wd-erp-oficina.git
```

Ou baixe o projeto em formato ZIP e extraia dentro de:

```text
C:\xampp\htdocs\wd-erp-oficina
```

### 3. Criar o banco de dados

1. Inicie o Apache e MySQL no XAMPP.
2. Acesse o phpMyAdmin.
3. Crie um banco de dados chamado:

```sql
CREATE DATABASE wd_erp_oficina
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

4. Importe o arquivo SQL disponibilizado na pasta `database`.

### 4. Configurar a conexão

Configure os dados de acesso ao banco de dados:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'wd_erp_oficina');
define('DB_USER', 'root');
define('DB_PASS', '');
```

Adapte a configuração conforme o ambiente de instalação.

### 5. Acessar o sistema

Após concluir a instalação, acesse:

```text
http://localhost/wd-erp-oficina/public/
```

Caso o projeto utilize outra configuração de diretórios ou rotas, ajuste a URL conforme o instalador.

### 6. Primeiro acesso

Utilize o instalador para criar o primeiro usuário administrador.

Por segurança, configure uma senha forte e altere as credenciais iniciais após a instalação.

---

## 🔒 Segurança

O sistema deverá utilizar boas práticas de segurança:

- Senhas criptografadas com `password_hash()`.
- Autenticação com `password_verify()`.
- Consultas preparadas com PDO.
- Proteção contra SQL Injection.
- Proteção contra Cross-Site Scripting (XSS).
- Proteção contra CSRF.
- Validação de dados no servidor.
- Controle de sessões.
- Controle de permissões.
- Logs de auditoria.
- Backup periódico.
- Proteção dos arquivos internos.

## 📱 Responsividade

O sistema foi planejado para oferecer uma experiência de utilização em:

- Computadores.
- Notebooks.
- Tablets.
- Smartphones.

## 🔄 Atualizações Futuras

Possíveis melhorias e expansões:

- Aplicativo mobile.
- Integração com WhatsApp Business API.
- Emissão de documentos fiscais por integração com serviços especializados.
- Integração com equipamentos de diagnóstico automotivo.
- Portal do cliente.
- Acompanhamento online das ordens de serviço.
- Gestão de múltiplas unidades.
- Integração com meios de pagamento.
- Notificações automáticas.

## 🛠️ Desenvolvimento

Projeto desenvolvido com foco em organização, facilidade de utilização, segurança e eficiência na administração de oficinas mecânicas.

**Desenvolvedor:** Evanei Freitas - William Nascimento

**Projeto:** W&D ERP Oficina Mecânica

**Categoria:** Sistema ERP / Gestão Automotiva

**Plataforma:** Web

## 📄 Licença

Este projeto possui licença definida pelo proprietário.

A utilização, distribuição, comercialização e modificação deverão respeitar os termos da licença adotada.

---

<p align="center">
  <strong>W&D ERP Oficina Mecânica</strong><br>
  Gestão inteligente para oficinas de carros e motocicletas.
  <br><br>
  Desenvolvido por <strong>Evanei Freitas - William Nascimento</strong>.
</p>
