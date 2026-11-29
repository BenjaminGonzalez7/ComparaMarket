#!/usr/bin/env bash
set -euo pipefail

mongod=${1:?Pass the path to mongod}

# This runner uses a fixed port only inside a private network namespace.
if [[ $(ip -o link show | cut -d: -f2 | xargs) != lo ]]; then
    echo 'The test suite requires a private network namespace with only loopback.' >&2
    exit 1
fi

nonce=$(php -r 'echo bin2hex(random_bytes(16));')
run=$(mktemp -d)
server_pid=''
cleanup() {
    if [[ -n $server_pid ]]; then
        kill "$server_pid" 2>/dev/null || true
        wait "$server_pid" 2>/dev/null || true
    fi
    rm -rf -- "$run"
}
trap cleanup EXIT

export COMPARAMARKET_TEST_RUN="$run/comparamarket-test-$nonce"
export COMPARAMARKET_TEST_PORT=27017
export MONGODB_URI="mongodb://127.0.0.1:$COMPARAMARKET_TEST_PORT/?directConnection=true&serverSelectionTimeoutMS=500"
export MONGODB_DATABASE="cmp_test_$nonce"

data="$COMPARAMARKET_TEST_RUN/data"
log="$run/mongod.log"
mkdir -p "$data"
"$mongod" --bind_ip 127.0.0.1 --port "$COMPARAMARKET_TEST_PORT" \
    --replSet "cm-test-$nonce" --setParameter enableTestCommands=1 \
    --dbpath "$data" --logpath "$log" &
server_pid=$!

for ((attempt = 0; attempt < 80; attempt++)); do
    if ! kill -0 "$server_pid" 2>/dev/null; then
        break
    fi
    if grep -Fq '"msg":"Waiting for connections"' "$log" 2>/dev/null; then
        php vendor/bin/pest --compact --do-not-cache-result
        exit 0
    fi
    sleep 0.25
done

echo 'The temporary MongoDB instance failed to start.' >&2
if [[ -f $log ]]; then
    tail -n 30 "$log" >&2
fi
exit 1
