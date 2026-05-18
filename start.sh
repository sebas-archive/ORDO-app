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

# ── 1. PHP ──────────────────────────────────────────
[[ -x "$(command -v php)" ]] || fail "PHP no instalado."
php -m | grep -qi "pdo_mysql" || warn "Falta extensión PHP: pdo_mysql"
php -m | grep -qi "mbstring"  || warn "Falta extensión PHP: mbstring"

# ── 2. MariaDB/MySQL ────────────────────────────────
info "Verificando MariaDB/MySQL…"

mysql_ok() {
    # 1. ¿El proceso está vivo?
    pgrep -x mariadbd &>/dev/null || pgrep -x mysqld &>/dev/null || return 1

    # 2. ¿Hay algún socket de MySQL?
    local sock=$(find /run /var/run /tmp -name "mysql*.sock" -o -name "mariadb*.sock" 2>/dev/null | head -1)
    [[ -z "$sock" ]] && return 1

    # 3. ¿Responde PDO por ese socket o por TCP?
    php -r "
        \$ok = false;
        foreach (['mysql:host=127.0.0.1;port=3306', 'mysql:unix_socket=$sock'] as \$dsn) {
            try {
                new PDO(\$dsn, 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
                \$ok = true;
            } catch (Exception \$e) {}
        }
        echo \$ok ? 'OK' : 'DOWN';
    " 2>/dev/null | grep -q OK
}

if mysql_ok; then
    ok "MySQL ya está corriendo"
else
    warn "MySQL no está corriendo."
    echo ""
    read -p "  ¿Iniciarlo con sudo? [s/N] " -n 1 yn
    echo ""
    if [[ "$yn" =~ ^[Ss]$ ]]; then
        # Limpia caché de sudo para forzar el prompt
        sudo -k 2>/dev/null || true

        echo "  sudo systemctl start mariadb"
        echo "  (escribe tu clave de sudo cuando aparezca el prompt)"
        echo ""

        if sudo systemctl start mariadb 2>&1; then
            ok "MariaDB iniciado"
        elif sudo systemctl start mysql 2>&1; then
            ok "MySQL iniciado"
        elif sudo systemctl start mysqld 2>&1; then
            ok "MySQL iniciado"
        else
            warn "systemctl no funcionó, intentando mariadbd directo…"
            sudo mariadbd --skip-grant-tables &
            sleep 2
        fi

        # Esperar hasta que MySQL acepte conexiones (hasta 30s)
        echo -n "  Esperando conexión…"
        for i in {1..30}; do
            if mysql_ok; then
                echo "" && ok "MySQL acepta conexiones"
                break
            fi
            echo -n "."
            sleep 1
        done
        mysql_ok || fail "MySQL no levantó en 30s.\n  Revisá el log: sudo journalctl -u mariadb -n 20"
    else
        fail "Inicia MySQL manual, luego ejecuta: bash start.sh --quick"
    fi
fi

# ── 3. Variables de BD ──────────────────────────────
DB_HOST="${DB_HOST:-127.0.0.1}"
DB_NAME="${DB_NAME:-todo_app}"
DB_USER="${DB_USER:-todoapp}"
DB_PASS="${DB_PASS:-todoapp123}"
export DB_HOST DB_NAME DB_USER DB_PASS

# ── 4. Migraciones (PHP) ────────────────────────────
info "Aplicando schema + migraciones…"
for f in sql/schema.sql sql/migration_v*.sql; do
    echo "  → $(basename $f)"
    php -r "
        \$p = new PDO(
            'mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4',
            '$DB_USER', '$DB_PASS',
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        \$p->exec(file_get_contents('$f'));
    " 2>/dev/null && echo "    ✓" || echo "    (ya aplicada)"
done
ok "Migraciones completadas"

# ── 5. Demo opcional ──────────────────────────────
if [[ "$1" != "--quick" ]]; then
    echo ""
    read -p "  ¿Cargar usuario demo (demo\@ordo.app / demo1234)? [s/N] " -n 1 yn
    echo ""
    if [[ "$yn" =~ ^[Ss]$ ]]; then
        info "Cargando demo…"
        php sql/seed_demo.php
        ok "Demo cargado"
    fi
fi

# ── 6. Servidor ─────────────────────────────────────
echo ""
echo -e "${GREEN}  ──────────────────────────────────────${NC}"
echo -e "${GREEN}  🚀  ORDO listo en http://localhost:${PORT:-8000}${NC}"
echo -e "${GREEN}  ──────────────────────────────────────${NC}"
echo ""
echo -e "  ${CYAN}  http://localhost:${PORT:-8000}${NC}"
echo -e "  Demo:  ${YELLOW}demo@ordo.app${NC}  /  ${YELLOW}demo1234${NC}"
echo ""
echo -e "  Para salir:  ${YELLOW}Ctrl+C${NC}"
echo ""

php -S "localhost:${PORT:-8000}" -t public/ public/router.php
