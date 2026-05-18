#!/usr/bin/env bash
set -e

# ─────────────────────────────────────────────────────
#  ORDO — Setup & Start
#  Un solo comando:  bash start.sh
# ─────────────────────────────────────────────────────

RED='\033[0;31m'; GREEN='\033[0;32m'; YELLOW='\033[1;33m'; CYAN='\033[0;36m'; NC='\033[0m'
info()  { echo -e "${CYAN}→${NC} $1"; }
ok()    { echo -e "${GREEN}✓${NC} $1"; }
warn()  { echo -e "${YELLOW}⚠${NC} $1"; }
fail()  { echo -e "${RED}✗${NC} $1"; exit 1; }

# ── Requisitos ──────────────────────────────────────
[[ -x "$(command -v php)"     ]] || fail "PHP no está instalado.  sudo apt install php php-mysql"
[[ -x "$(command -v mariadb)"  || -x "$(command -v mysql)" ]] || warn "MySQL/MariaDB CLI no encontrada. La usaremos para setup."

MYSQL=$(command -v mariadb 2>/dev/null || command -v mysql 2>/dev/null || echo "")

# ── Variables (puedes sobreescribirlas con env vars) ─
DB_HOST="${DB_HOST:-localhost}"
DB_NAME="${DB_NAME:-todo_app}"
DB_USER="${DB_USER:-todoapp}"
DB_PASS="${DB_PASS:-todoapp123}"
PORT="${PORT:-8000}"

# ── Setup de la base de datos ───────────────────────
setup_db() {
    info "Preparando base de datos «$DB_NAME»…"

    # Intentar crear DB y usuario (pide sudo si hace falta)
    if [[ -n "$MYSQL" ]]; then
        # Probar acceso directo (root sin pass)
        if echo "SELECT 1" | $MYSQL -u root 2>/dev/null 1>&2; then
            $MYSQL -u root <<SQL
CREATE DATABASE IF NOT EXISTS \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '$DB_USER'@'$DB_HOST' IDENTIFIED BY '$DB_PASS';
GRANT ALL PRIVILEGES ON \`$DB_NAME\`.* TO '$DB_USER'@'$DB_HOST';
FLUSH PRIVILEGES;
SQL
            ok "Base de datos y usuario listos"
        else
            warn "No se puede acceder a MySQL como root."
            warn "Crea la DB manualmente:"
            echo "  CREATE DATABASE $DB_NAME CHARACTER SET utf8mb4;"
            echo "  CREATE USER '$DB_USER'@'$DB_HOST' IDENTIFIED BY '$DB_PASS';"
            echo "  GRANT ALL ON $DB_NAME.* TO '$DB_USER'@'$DB_HOST';"
            read -p "Presiona Enter cuando esté listo…"
        fi
    else
        warn "No se encontró MariaDB/MySQL CLI."
        warn "Asegúrate de que la DB '$DB_NAME' exista."
        read -p "Presiona Enter para continuar…"
    fi

    # Exportar credenciales para los scripts PHP
    export DB_HOST DB_NAME DB_USER DB_PASS
}

# ── Migraciones ─────────────────────────────────────
run_migrations() {
    info "Corriendo schema + migraciones…"
    for f in sql/schema.sql sql/migration_v*.sql; do
        echo "  → $(basename $f)"
        php -r "
            \$p = new PDO(
                'mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4',
                '$DB_USER', '$DB_PASS',
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
            \$sql = file_get_contents('$f');
            \$p->exec(\$sql);
        " 2>/dev/null || {
            # Fallback: intentar con mysql CLI
            $MYSQL -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" < "$f" 2>/dev/null ||
            warn "Falló $f (puede que ya esté aplicada)"
        }
    done
    ok "Migraciones aplicadas"
}

# ── Demo ────────────────────────────────────────────
seed_demo() {
    info "Cargando usuario demo (demo@ordo.app / demo1234)…"
    DB_USER="$DB_USER" DB_PASS="$DB_PASS" php sql/seed_demo.php
    ok "Demo cargado"
}

# ── Iniciar servidor ────────────────────────────────
start_server() {
    echo ""
    info "Iniciando servidor en http://localhost:$PORT"
    echo ""
    echo -e "  ${CYAN}http://localhost:$PORT${NC}"
    echo ""
    echo -e "  Demo:  ${YELLOW}demo@ordo.app${NC}  /  ${YELLOW}demo1234${NC}"
    echo ""
    php -S "localhost:$PORT" -t public/ public/router.php
}

# ─────────────────────────────────────────────────────
#  Main
# ─────────────────────────────────────────────────────

echo ""
echo -e "${CYAN}  ╔══════════════════════════╗${NC}"
echo -e "${CYAN}  ║        O R D O           ║${NC}"
echo -e "${CYAN}  ║  Sistema productividad   ║${NC}"
echo -e "${CYAN}  ╚══════════════════════════╝${NC}"
echo ""

# 1. DB
if [[ "$1" == "--quick" ]]; then
    info "Modo rápido — saltando setup de DB"
else
    setup_db
fi

export DB_HOST DB_NAME DB_USER DB_PASS

# 2. Migraciones
run_migrations

# 3. Demo (preguntar)
if [[ "$1" != "--quick" ]]; then
    read -p "¿Cargar usuario demo? (s/N) " -n 1 yn
    echo ""
    [[ "$yn" =~ ^[Ss]$ ]] && seed_demo
fi

# 4. Servidor
start_server
