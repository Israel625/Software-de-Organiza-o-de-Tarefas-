# Sistema de Controle de Tarefas

Sistema web em PHP para gerenciamento de tarefas com autenticação de usuários.

## Funcionalidades

### Obrigatórias ✅
- ✅ Cadastro de usuário com validação
- ✅ Login com autenticação por sessão
- ✅ Painel de tarefas do usuário logado
- ✅ CRUD completo de tarefas (criar, editar, excluir, marcar como concluída)
- ✅ Logout com destruição de sessão

### Bônus ✅
- ✅ Filtros: todas, pendentes, concluídas
- ✅ Campo de data limite
- ✅ Indicador visual de prazo (atrasada/vence em breve)
- ✅ Campo de descrição detalhada

## Instalação

1. **Banco de Dados:**
   ```bash
   mysql -u root -p < database.sql
   ```

2. **Configuração:**
   - Edite `includes/db.php` com suas credenciais do MySQL

3. **Servidor:**
   ```bash
   php -S localhost:8000
   ```

4. **Acesse:** http://localhost:8000

## Estrutura

```
/projeto_tarefas
├── index.php          # Página inicial
├── login.php           # Login
├── register.php        # Cadastro
├── logout.php          # Logout
├── database.sql        # Script do banco
├── tarefas/
│   ├── listar.php      # Lista tarefas
│   ├── criar.php       # Nova tarefa
│   ├── editar.php      # Editar tarefa
│   └── excluir.php     # Excluir tarefa
├── includes/
│   ├── db.php          # Conexão banco
│   ├── header.php      # Header comum
│   └── footer.php      # Footer comum
└── assets/
    └── style.css       # Estilos customizados
```

## Segurança

- Senhas criptografadas com `password_hash()`
- Prepared statements (PDO)
- Validação de sessão
- Sanitização de dados
- Proteção XSS com `htmlspecialchars()`