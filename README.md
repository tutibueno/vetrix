<p align="center">
  <img src="public/logotipo_conceitual.png" alt="Vetrix" width="320">
</p>

# 🐾 Vetrix: sistema gratuito para clínicas veterinárias

Sistema web de código aberto, em português, para organizar a rotina da clínica: agenda, prontuário, receitas, vacinas, exames, cirurgias e banho e tosa. Feito em PHP com CodeIgniter 4, roda no XAMPP ou em uma hospedagem comum com PHP e MySQL.

> **English:** Vetrix is a free, open-source veterinary clinic management system (appointments, medical records, prescriptions, vaccines, lab requests, surgeries and grooming), built with PHP, CodeIgniter 4 and MySQL. The interface is in Brazilian Portuguese.

## 🔗 Demonstração

**https://rnbtecnologia.com.br/vetrix** (usuário `admin`, senha `123456`)

⚠️ O acesso é público. Não cadastre dados reais.

## 🖼️ Telas

| Painel | Agenda de consultas |
|---|---|
| ![Painel com indicadores e gráfico](docs/painel.png) | ![Calendário de consultas](docs/consultas.png) |

| Ficha do pet | Receita para impressão |
|---|---|
| ![Ficha do pet](docs/ficha-pet.png) | ![Receita pronta para imprimir](docs/receita.png) |

*Os dados das imagens são fictícios.*

## 🚀 Funcionalidades

- **Clientes e pets:** cadastro de tutores e pacientes, com ficha completa e histórico de peso
- **Consultas:** agenda em calendário, com página para o tutor confirmar ou cancelar
- **Prontuário:** histórico de atendimentos, vacinas e cirurgias
- **Receitas:** simples e de controle especial, prontas para imprimir
- **Exames:** solicitação com impressão
- **Banho e tosa:** serviços e agendamentos
- **Veterinários:** desativação e reativação sem perder o histórico
- **Usuários:** perfis de administrador, veterinário e recepcionista

### Próximos passos

- Controle financeiro da clínica
- Prescrição digital com QR Code
- Envio de mensagens e marketing para os clientes

## 🛠️ Tecnologias

PHP 8.1+, CodeIgniter 4, MySQL ou MariaDB, Bootstrap, jQuery e AdminLTE.

## 📦 Instalação

Você precisa de PHP 8.1 ou superior (com as extensões `intl`, `mbstring` e `mysqli`), Composer, MySQL ou MariaDB e Apache com `mod_rewrite`. O XAMPP já traz PHP, MariaDB e Apache.

**1. Baixe o projeto** na pasta do servidor (no XAMPP, `htdocs`):

```bash
git clone https://github.com/tutibueno/vetrix.git
cd vetrix
composer install
```

**2. Crie um banco de dados** com a collation `utf8mb4_general_ci`.

**3. Configure o ambiente:** copie o arquivo `env` para `.env` e ajuste os valores:

```ini
app.baseURL = 'http://localhost/vetrix/'

database.default.hostname = localhost
database.default.database = sua_base
database.default.username = seu_usuario
database.default.password = sua_senha
database.default.DBDriver = MySQLi
database.default.port = 3306
```

**4. Crie as tabelas e os usuários de teste:**

```bash
php spark migrate
php spark db:seed UserSeeder
```

Se quiser uma lista de medicamentos de exemplo, rode também `php spark db:seed MedicamentosSeeder`.

**5. Acesse** http://localhost/vetrix e entre com um destes usuários:

| Perfil | Usuário | Senha |
|---|---|---|
| Administrador | `admin` | `123456` |
| Veterinário | `vet` | `123456` |
| Recepcionista | `recepcao` | `123456` |

### 🔒 Antes de usar na internet

- Troque as senhas dos usuários de teste.
- No `.env`, use `CI_ENVIRONMENT = production` e ajuste `app.baseURL` para o seu domínio.
- Confirme que `https://seudominio.com.br/vetrix/.env` **não** abre no navegador. O `.htaccess` do projeto bloqueia esse acesso no Apache. Em outros servidores, como o Nginx, configure o bloqueio manualmente.
- Faça backup do banco com frequência.

## 🗑️ Limpeza de sessões

As sessões ficam na tabela `ci_sessions` e não expiram sozinhas. Para remover as que têm mais de 30 dias:

```bash
php spark session:cleanup
```

Para usar outro prazo, informe o número de dias, como em `php spark session:cleanup 7`. No Linux, dá para agendar no cron, por exemplo todo domingo às 3h:

```cron
0 3 * * 0 /usr/bin/php /var/www/vetrix/spark session:cleanup 30
```

## 👥 Como contribuir

Encontrou um erro ou tem uma ideia? Abra uma [issue](https://github.com/tutibueno/vetrix/issues) ou envie um pull request. Relatos de quem trabalha em clínica veterinária também ajudam muito.

⭐ Se o Vetrix for útil para você, deixe uma estrela no repositório. Isso ajuda outras clínicas a encontrar o projeto.

## 📄 Licença

Distribuído sob a licença MIT. Veja o arquivo [LICENSE](LICENSE).

## 📣 Contato

Desenvolvido por **Reginaldo Bueno**

- E-mail: tuti.bueno@gmail.com
- Instagram: [@tuti.bueno](https://instagram.com/tuti.bueno)
