# Banco de dados — KOMBI Coffee

O banco da aplicação chama-se `kombi_coffee` e é compatível com MySQL/MariaDB.

## Scripts

- [`database.sql`](database.sql): script mestre reproduzível, com criação do banco, tabelas e dados de demonstração.
- [`scripts/ddl.sql`](scripts/ddl.sql): somente criação da estrutura (DDL).
- [`scripts/dml.sql`](scripts/dml.sql): dados iniciais de demonstração (DML); executar depois do DDL.
- [`scripts/dql.sql`](scripts/dql.sql): consultas de leitura para conferência (DQL).
- [`migrations/`](migrations/): alterações incrementais para bancos já existentes. Aplicar apenas as que ainda não foram executadas, na ordem da data.

## Estrutura e modelo

O diagrama ER e o resumo do dicionário de dados ficam em [`docs/database-diagram.md`](../docs/database-diagram.md). As instruções da aplicação ficam em [`docs/entrega-final/DOCUMENTACAO_TECNICA.md`](../docs/entrega-final/DOCUMENTACAO_TECNICA.md).

## Importar no phpMyAdmin

1. Inicie MySQL/MariaDB no XAMPP.
2. Abra `http://localhost/phpmyadmin`.
3. Importe `database/database.sql` para montar o banco de demonstração.
4. Para um banco que já contém tabelas, aplique as migrações pendentes em vez de reimportar o script mestre.

O script mestre é um dump lógico com estrutura e dados de demonstração, não uma cópia dos dados atuais do banco local. Não exporte dados pessoais reais ou credenciais locais. As senhas de demonstração do seed não devem ser usadas em um servidor público.
