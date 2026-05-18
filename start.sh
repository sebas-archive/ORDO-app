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

echo ""
echo -e "${CYAN}  ╔══════════════════════════╗${NC}"
echo -e "${CYAN}  ║        O R D O           ║${NC}"
echo -e "${CYAN}  ║  Sistema productividad   ║${NC}"
echo -e "${CYAN}  ╚══════════════════════════╝${NC}"
echo ""

# ── 1. Requisitos ─────────────────────────────────
[[ -x "$(command -v php)" ]] || fail "PHP no instalado.\n  sudo apt install php php-mysql php-mbstring php-gd"

# Extensiones PHP necesarias
for ext in pdo_mysql mbstring gd; do
    php -m | grep -qi "$ext" || warn "Falta extensión PHP: $ext"
done

# ── 2. MySQL / MariaDB ────────────────────────────
MYSQL=$(command -v mariadb 2>/dev/null || command -v mysql 2>/dev/null || echo "")

ensure_mysql_running() {
    # ¿MySQL responde?
    if echo "SELECT 1" | php -r "
        \$ok = false;
        try {
            new PDO('mysql:host=127.0.0.1;port=3306', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            \$ok = true;
        } catch (Exception \$e) {}
        echo \$ok ? 'OK' : 'DOWN';
    " 2>/dev/null; then
        return 0
    fi

    # Puerto abierto pero no responde → podría ser socket
    if php -r "
        try {
            new PDO('mysql:unix_socket=/run/mysqld/mysqld.sock', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            echo 'OK';
        } catch (Exception \$e) { echo 'DOWN'; }
    " 2>/dev/null | grep -q OK; then
        return 0
    fi

    warn "MariaDB/MySQL no está corriendo. Intentando iniciarlo…"

    # Intentar con sudo (Linux)
    if command -v systemctl &>/dev/null; then
        sudo systemctl start mariadb 2>/dev/null && { sleep 1; return 0; }
        sudo systemctl start mysql 2>/dev/null   && { sleep 1; return 0; }
    fi

    # Intentar con service
    sudo service mariadb start 2>/dev/null  && { sleep 1; return 0; }
    sudo service mysql start 2>/dev/null    && { sleep 1; return 0; }

    # macOS
    if command -v brew &>/dev/null; then
        brew services start mariadb 2>/dev/null && { sleep 2; return 0; }
    fi

    fail "No se pudo iniciar MariaDB/MySQL.\n\n  Linux:   sudo systemctl start mariadb\n  macOS:   brew services start mariadb\n  Windows: net start MariaDB\n\nDespués ejecuta este script de nuevo."
}

ensure_mysql_running
ok "MariaDB/MySQL está corriendo"

# ── 3. Variables (puedes sobreescribirlas con env vars) ─
DB_HOST="${DB_HOST:-127.0.0.1}"
DB_NAME="${DB_NAME:-todo_app}"
DB_USER="${DB_USER:-todoapp}"
DB_PASS="${DB_PASS:-todoapp123}"
export DB_HOST DB_NAME DB_USER DB_PASS

# ── 4. Crear base de datos y usuario ───────────────
setup_db() {
    info "Preparando base de datos «$DB_NAME»…"

    if [[ -n "$MYSQL" ]]; then
        if echo "SELECT 1" | $MYSQL -u root 2>/dev/null 1>&2; then
            $MYSQL -u root <<SQL
CREATE DATABASE IF NOT EXISTS \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASS';
GRANT ALL PRIVILEGES ON \`$DB_NAME\`.* TO '$DB_USER'@'localhost';
FLUSH PRIVILEGES;
SQL
            ok "Base de datos y usuario listos"
        else
            # Probar con contraseña vacía o socket
            if echo "SELECT 1" | $MYSQL -u root -proot 2>/dev/null 1>&2; then
                $MYSQL -u root -proot <<SQL
CREATE DATABASE IF NOT EXISTS \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASS';
GRANT ALL PRIVILEGES ON \`$DB_NAME\`.* TO '$DB_USER'@'localhost';
FLUSH PRIVILEGES;
SQL
                ok "Base de datos y usuario listos"
            else
                warn "No se pudo acceder a MySQL como root."
                warn "Crea la DB manualmente y presiona Enter:"
                echo "  CREATE DATABASE $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
                echo "  CREATE USER '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASS';"
                echo "  GRANT ALL ON $DB_NAME.* TO '$DB_USER'@'localhost';"
                read -p ""
            fi
        fi
    else
        warn "No se encontró CLI de MariaDB/MySQL."
        warn "Asegúrate de que la DB '$DB_NAME' exista."
        read -p "Presiona Enter para continuar…"
    fi
}

if [[ "$1" == "--quick" ]]; then
    info "Modo rápido — saltando setup de DB"
else
    setup_db
fi

# ── 5. Migraciones ─────────────────────────────────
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
        " 2>/dev/null && ok "    $(basename $f)" || warn "    $(basename $f) — ya aplicada"
    done
    ok "Migraciones completadas"
}

run_migrations

# ── 6. Demo (opcional) ─────────────────────────────
if [[ "$1" != "--quick" ]]; then
    echo ""
    read -p "¿Cargar usuario demo (demo@ordo.app / demo1234)? (s/N) " -n 1 yn
    echo ""
    if [[ "$yn" =~ ^[Ss]$ ]]; then
        info "Cargando demo…"
        php sql/seed_demo.php
        ok "Demo cargado"
    fi
fi

# ── 7. Iniciar servidor ────────────────────────────
echo ""
echo -e "${GREEN}  ──────────────────────────────────────${NC}"
echo -e "${GREEN}  🚀  ORDO listo en http://localhost:${PORT:-8000}${NC}"
echo -e "${GREEN}  ──────────────────────────────────────${NC}"
echo ""
echo -e "  ${CYAN}  http://localhost:${PORT:-8000}${NC}"
echo ""
echo -e "  Demo:  ${YELLOW}demo@ordo.app${NC}  /  ${YELLOW}demo1234${NC}"
echo ""
echo -e "  Para salir:  ${YELLOW}Ctrl+C${NC}"
echo ""

php -S "localhost:${PORT:-8000}" -t public/ public/router.php
