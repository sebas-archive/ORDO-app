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

# Extensiones PHP necesarias (solo advierte, no bloquea)
for ext in pdo_mysql mbstring; do
    php -m | grep -qi "$ext" || warn "Falta extensión PHP: $ext"
done
php -m | grep -qi "gd" || warn "Falta extensión PHP: gd (solo para avatar, puedes ignorarlo)"

# ── 2. MySQL / MariaDB ────────────────────────────
MYSQL=$(command -v mariadb 2>/dev/null || command -v mysql 2>/dev/null || echo "")

ensure_mysql_running() {
    # ¿MySQL ya responde por TCP?
    php -r "
        try {
            new PDO('mysql:host=127.0.0.1;port=3306', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            echo 'OK';
        } catch (Exception \$e) { echo 'DOWN'; }
    " 2>/dev/null | grep -q OK && return 0

    # ¿Por socket?
    php -r "
        try {
            new PDO('mysql:unix_socket=/run/mysqld/mysqld.sock', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            echo 'OK';
        } catch (Exception \$e) { echo 'DOWN'; }
    " 2>/dev/null | grep -q OK && return 0

    # No corre → preguntar e intentar iniciar
    echo ""
    warn "MariaDB/MySQL no está corriendo."
    echo ""
    read -p "  ¿Iniciarlo con sudo? [s/N] " -n 1 yn
    echo ""
    [[ ! "$yn" =~ ^[Ss]$ ]] && fail "Inicia MySQL manualmente y ejecuta:\n    bash start.sh --quick"

    # sudo pide la clave naturalmente (sin stderr redirect)
    info "Ejecutando: sudo systemctl start mariadb"
    echo ""

    if sudo systemctl start mariadb; then
        ok "Servicio iniciado"
    elif sudo systemctl start mysql; then
        ok "Servicio iniciado"
    else
        # Fallback: intentar con mysqld (Arch a veces no usa systemd)
        sudo mariadbd --skip-grant-tables &
        sleep 2
    fi

    # Esperar a que levante
    for i in {1..10}; do
        php -r "
            try {
                new PDO('mysql:host=127.0.0.1;port=3306', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
                echo 'OK';
            } catch (Exception \$e) {}
        " 2>/dev/null | grep -q OK && { ok "MariaDB/MySQL aceptando conexiones"; return 0; }
        sleep 1
    done
    fail "MySQL no levantó. Házlo manual:\n    sudo systemctl start mariadb\n  Luego: bash start.sh --quick"

    # Esperar a que levante
    for i in {1..10}; do
        php -r "
            try {
                new PDO('mysql:host=127.0.0.1;port=3306', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
                echo 'OK';
            } catch (Exception \$e) {}
        " 2>/dev/null | grep -q OK && { ok "MariaDB iniciado"; return 0; }
        sleep 1
    done
    fail "MySQL no levantó. Intenta manualmente:\n    sudo systemctl start mariadb\n  Y luego:\n    bash start.sh --quick"
}

ensure_mysql_running

# ── 3. Variables (puedes sobreescribirlas con env vars) ─
DB_HOST="${DB_HOST:-127.0.0.1}"
DB_NAME="${DB_NAME:-todo_app}"
DB_USER="${DB_USER:-todoapp}"
DB_PASS="${DB_PASS:-todoapp123}"
export DB_HOST DB_NAME DB_USER DB_PASS

# ── 4. Crear base de datos y usuario ───────────────
setup_db() {
    info "Preparando base de datos «$DB_NAME»…"

    # Función para ejecutar SQL como root
    mysql_root() {
        if [[ -n "$MYSQL" ]]; then
            # Intentar sin contraseña
            echo "$@" | $MYSQL -u root 2>/dev/null && return 0
            # Con contraseña vacía via sudo (para unix_socket auth)
            echo "$@" | sudo -u root $MYSQL -u root 2>/dev/null && return 0
            # Directo con sudo
            echo "$@" | sudo $MYSQL -u root 2>/dev/null && return 0
        fi
        return 1
    }

    SQL="CREATE DATABASE IF NOT EXISTS \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASS';
GRANT ALL PRIVILEGES ON \`$DB_NAME\`.* TO '$DB_USER'@'localhost';
FLUSH PRIVILEGES;"

    if mysql_root "$SQL"; then
        ok "Base de datos y usuario listos"
    else
        warn "No se pudo crear la base de datos automáticamente."
        echo ""
        echo "Ejecuta esto en MySQL como root:"
        echo ""
        echo "  CREATE DATABASE $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
        echo "  CREATE USER '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASS';"
        echo "  GRANT ALL ON $DB_NAME.* TO '$DB_USER'@'localhost';"
        echo ""
        read -p "Presiona Enter cuando esté listo…"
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
