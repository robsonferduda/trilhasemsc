#!/usr/bin/env python3
"""Envia o master do GitHub para a produção, sem descartar uploads locais."""

import pathlib
import sys

import paramiko

ROOT = pathlib.Path(__file__).resolve().parent
APP = "/home/u445579888/domains/trilhasemsc.com.br/public_html"
REPO = "https://github.com/robsonferduda/trilhasemsc.git"
ASKPASS = "/tmp/trilhas-git-askpass"


def load_env(path):
    env = {}
    for line in path.read_text().splitlines():
        line = line.strip()
        if not line or line.startswith("#") or "=" not in line:
            continue
        key, value = line.split("=", 1)
        env[key.strip()] = value.strip().strip("'").strip('"')
    return env


def parse_ssh(connection):
    parts = connection.split()
    port = 22
    user = host = None
    for index, part in enumerate(parts):
        if part == "-p" and index + 1 < len(parts):
            port = int(parts[index + 1])
        if "@" in part and not part.startswith("-"):
            user, host = part.split("@", 1)
    if not user or not host:
        raise SystemExit("SSH_CONNECTION não tem usuário e host.")
    return user, host, port


def main():
    env = load_env(ROOT / ".env")
    missing = [name for name in ("GIT_PASSWORD", "SSH_CONNECTION", "SSH_PRIVATE_KEY") if not env.get(name)]
    if missing:
        raise SystemExit("Faltam variáveis no .env: " + ", ".join(missing))

    user, host, port = parse_ssh(env["SSH_CONNECTION"])
    token = env["GIT_PASSWORD"]
    askpass = "#!/bin/sh\ncase \"$1\" in\n  *sername*) printf '%s\\n' 'x-access-token' ;;\n  *) printf '%s\\n' '" + token.replace("'", "'\\''") + "' ;;\nesac\n"

    client = paramiko.SSHClient()
    client.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    client.connect(host, port=port, username=user, password=env["SSH_PRIVATE_KEY"], timeout=25, allow_agent=False, look_for_keys=False)
    try:
        sftp = client.open_sftp()
        with sftp.file(ASKPASS, "w") as handle:
            handle.write(askpass)
        sftp.chmod(ASKPASS, 0o700)
        sftp.close()

        remote = f"""
set -e
cd {APP}
export GIT_ASKPASS={ASKPASS}
export GIT_TERMINAL_PROMPT=0
git fetch {REPO} master:refs/remotes/origin/master
echo "ORIGIN=$(git rev-parse --short origin/master)"
echo "BEFORE=$(git rev-parse --short HEAD)"
git merge --no-edit origin/master
echo "AFTER=$(git rev-parse --short HEAD)"
git status -sb
php artisan view:clear
rm -f {ASKPASS}
"""
        stdin, stdout, stderr = client.exec_command(remote, timeout=90)
        out = stdout.read().decode("utf-8", "replace")
        err = stderr.read().decode("utf-8", "replace")
        code = stdout.channel.recv_exit_status()
    finally:
        client.exec_command(f"rm -f {ASKPASS}")
        client.close()

    secret = token
    out = out.replace(secret, "***")
    err = err.replace(secret, "***")
    if out.strip():
        print(out.strip())
    if err.strip():
        print(err.strip(), file=sys.stderr)
    if code != 0:
        raise SystemExit(code)


if __name__ == "__main__":
    main()
