#!/bin/bash
# Start, stop or check the Show Greetings background service.
# Usage: greetings-ctl.sh start|stop|status
: "${FPPDIR:=/opt/fpp}"
if [ -f "${FPPDIR}/scripts/common" ]; then
    . "${FPPDIR}/scripts/common"
fi
: "${MEDIADIR:=/home/fpp/media}"
: "${LOGDIR:=${MEDIADIR}/logs}"
export MEDIADIR LOGDIR

PLUGIN="fpp-plugin-greetings"
PLUGIN_DIR="$(cd "$(dirname "$0")/.." && pwd)"
DATA_DIR="${MEDIADIR}/plugindata/${PLUGIN}"
PIDFILE="${DATA_DIR}/greetingsd.pid"
PLUGIN_LOG="${LOGDIR}/plugin-${PLUGIN}.log"

running() {
    [ -f "$PIDFILE" ] || return 1
    local pid
    pid="$(cat "$PIDFILE" 2>/dev/null)"
    [ -n "$pid" ] && kill -0 "$pid" 2>/dev/null && grep -q greetingsd.py "/proc/$pid/cmdline" 2>/dev/null
}

case "$1" in
    start)
        if running; then
            exit 0
        fi
        mkdir -p "$DATA_DIR"
        # Run as the fpp user when started as root (FPP's start hooks), so the
        # data files stay owned by the same user as the plugin page.
        if [ "$(id -u)" = "0" ] && id fpp >/dev/null 2>&1; then
            chown fpp:fpp "$DATA_DIR"
            chmod 700 "$DATA_DIR"
            runuser -u fpp -- env MEDIADIR="$MEDIADIR" LOGDIR="$LOGDIR" \
                nohup python3 "${PLUGIN_DIR}/greetingsd.py" >> "$PLUGIN_LOG" 2>&1 &
        else
            chmod 700 "$DATA_DIR" 2>/dev/null
            nohup python3 "${PLUGIN_DIR}/greetingsd.py" >> "$PLUGIN_LOG" 2>&1 &
        fi
        echo $! > "$PIDFILE"
        ;;
    stop)
        if running; then
            kill "$(cat "$PIDFILE")" 2>/dev/null
            for _ in 1 2 3 4 5; do
                running || break
                sleep 0.2
            done
        fi
        pkill -f "${PLUGIN_DIR}/greetingsd.py" 2>/dev/null
        rm -f "$PIDFILE"
        ;;
    status)
        if running; then echo running; else echo stopped; exit 1; fi
        ;;
    *)
        echo "Usage: $0 start|stop|status"
        exit 2
        ;;
esac
exit 0
