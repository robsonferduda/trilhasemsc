#!/usr/bin/env bash
# Sobe o trilhasemsc: push para o GitHub e pull no servidor.
# Credenciais vêm do .env (GIT_USER, GIT_SENHA, SSH, SSH_PASSWORD).
# DEPLOY_PATH no .env é opcional; sem ele, o script procura o artisan no servidor.
# Uso: scripts/deploy.sh [--migrate]

set -euo pipefail

raiz="$(cd "$(dirname "$0")/.." && pwd)"
env_file="$raiz/.env"
migrar=0

for arg in "$@"; do
    case "$arg" in
        --migrate) migrar=1 ;;
        -h|--help)
            echo "Uso: scripts/deploy.sh [--migrate]"
            echo "Envia o branch atual para o GitHub e atualiza o servidor via SSH."
            exit 0
            ;;
        *)
            echo "Opção desconhecida: $arg"
            exit 1
            ;;
    esac
done

if [[ ! -f "$env_file" ]]; then
    echo "Arquivo .env não encontrado em $raiz"
    exit 1
fi

ler_env() {
    local chave="$1"
    local linha valor
    linha="$(grep -E "^${chave}=" "$env_file" | tail -n 1 || true)"
    valor="${linha#*=}"
    if [[ "$valor" == \'*\' ]]; then
        valor="${valor:1:${#valor}-2}"
    elif [[ "$valor" == \"*\" ]]; then
        valor="${valor:1:${#valor}-2}"
    fi
    printf '%s' "$valor"
}

git_user="$(ler_env GIT_USER)"
git_senha="$(ler_env GIT_SENHA)"
if [[ -z "$git_senha" ]]; then
    git_senha="$(ler_env GIT_PASSWORD)"
fi
ssh_cmd="$(ler_env SSH)"
if [[ -z "$ssh_cmd" ]]; then
    ssh_cmd="$(ler_env SSH_CONNECTION)"
fi
ssh_password="$(ler_env SSH_PASSWORD)"
if [[ -z "$ssh_password" ]]; then
    ssh_password="$(ler_env SSH_PRIVATE_KEY)"
fi
deploy_path="$(ler_env DEPLOY_PATH)"

if [[ -z "$git_senha" || -z "$ssh_cmd" || -z "$ssh_password" ]]; then
    echo "O .env precisa de GIT_SENHA/GIT_PASSWORD, SSH/SSH_CONNECTION e SSH_PASSWORD/SSH_PRIVATE_KEY."
    exit 1
fi

if [[ "$ssh_cmd" != ssh\ * ]]; then
    echo "SSH no .env precisa ser o comando completo, no formato: ssh -p PORTA usuario@host"
    exit 1
fi

cd "$raiz"

branch="$(git rev-parse --abbrev-ref HEAD)"
if [[ "$branch" == "HEAD" ]]; then
    echo "Repositório sem branch. Saia do estado detached antes do deploy."
    exit 1
fi

if [[ -n "$(git status --porcelain)" ]]; then
    echo "Há alterações sem commit. O deploy envia só o que já está no Git."
    git status --short
    exit 1
fi

git_login="$git_user"
if [[ -z "$git_login" || "$git_login" == *@* ]]; then
    git_login="x-access-token"
fi

askpass="$(mktemp)"
ssh_askpass="$(mktemp)"
chmod 700 "$askpass" "$ssh_askpass"
cleanup() {
    rm -f "$askpass" "$ssh_askpass"
}
trap cleanup EXIT

cat > "$askpass" << 'EOF'
#!/bin/sh
case "$1" in
    *sername*) printf '%s\n' "$GIT_LOGIN" ;;
    *) printf '%s\n' "$GIT_SENHA" ;;
esac
EOF
cat > "$ssh_askpass" << 'EOF'
#!/bin/sh
printf '%s\n' "$SSH_PASSWORD"
EOF

echo "Enviando $branch para o GitHub."
GIT_LOGIN="$git_login" GIT_SENHA="$git_senha" \
    GIT_ASKPASS="$askpass" GIT_TERMINAL_PROMPT=0 \
    git -c credential.helper= push origin "HEAD:${branch}"

echo "Atualizando o servidor."
SSH_PASSWORD="$ssh_password" SSH_ASKPASS="$ssh_askpass" SSH_ASKPASS_REQUIRE=force \
    ${ssh_cmd} \
    -o StrictHostKeyChecking=accept-new \
    -o ConnectTimeout=20 \
    "GIT_SENHA=$(printf '%q' "$git_senha") DEPLOY_PATH=$(printf '%q' "$deploy_path") BRANCH=$(printf '%q' "$branch") MIGRAR=$(printf '%q' "$migrar") bash -s" << 'REMOTE'
set -euo pipefail

if [[ -z "${DEPLOY_PATH}" ]]; then
    lista="$(mktemp)"
    find "$HOME" -maxdepth 6 -name artisan -not -path '*/vendor/*' > "$lista" 2>/dev/null || true
    encontrados=()
    while IFS= read -r artisan; do
        [[ -z "$artisan" ]] && continue
        dir="$(dirname "$artisan")"
        if [[ -d "$dir/.git" ]]; then
            encontrados+=("$dir")
        fi
    done < "$lista"
    rm -f "$lista"
    if [[ ${#encontrados[@]} -eq 1 ]]; then
        DEPLOY_PATH="${encontrados[0]}"
    elif [[ ${#encontrados[@]} -gt 1 ]]; then
        echo "Há mais de um projeto no servidor. Defina DEPLOY_PATH no .env:"
        printf ' - %s\n' "${encontrados[@]}"
        exit 1
    else
        echo "Não encontrei o projeto no servidor. Defina DEPLOY_PATH no .env."
        exit 1
    fi
fi

cd "$DEPLOY_PATH"
echo "Diretório: $DEPLOY_PATH"
git_ask="$(mktemp)"
cat > "$git_ask" << 'EOF'
#!/bin/sh
case "$1" in
    *sername*) printf '%s\n' "x-access-token" ;;
    *) printf '%s\n' "$GIT_SENHA" ;;
esac
EOF
chmod 700 "$git_ask"
GIT_ASKPASS="$git_ask" GIT_TERMINAL_PROMPT=0 \
    git -c credential.helper= pull --ff-only "https://github.com/robsonferduda/trilhasemsc.git" "$BRANCH"
rm -f "$git_ask"

if command -v composer >/dev/null 2>&1; then
    composer install --no-dev --optimize-autoloader --no-interaction
elif [[ -f composer.phar ]]; then
    php composer.phar install --no-dev --optimize-autoloader --no-interaction
fi

php artisan view:clear
php artisan cache:clear
php artisan config:clear

if [[ "$MIGRAR" == "1" ]]; then
    php artisan migrate --force
fi

echo "Deploy concluído."
REMOTE
