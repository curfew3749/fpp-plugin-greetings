#!/bin/bash
set -e
# Show Greetings install script. Runs as root; safe to run more than once.
# It does not start the service or open any port: the service starts with fppd
# (scripts/postStart.sh) or from the plugin page, and the booking page only
# listens once you turn it on in the plugin's settings.
. "${FPPDIR:-/opt/fpp}/scripts/common"
PLUGIN="fpp-plugin-greetings"
PLUGIN_DIR="$(cd "$(dirname "$0")/.." && pwd)"
PLUGIN_LOG="${LOGDIR}/plugin-${PLUGIN}.log"

chmod +x "${PLUGIN_DIR}/greetingsd.py" "${PLUGIN_DIR}"/scripts/*.sh

# Releases before 1.0 ran as a systemd service; remove it (settings and
# bookings are moved to the new locations the first time the service starts).
WAS_LEGACY=0
if [ -f /etc/systemd/system/fpp-greetings.service ]; then
    WAS_LEGACY=1
    systemctl disable --now fpp-greetings.service 2>/dev/null || true
    rm -f /etc/systemd/system/fpp-greetings.service
    systemctl daemon-reload 2>/dev/null || true
    echo "$(date '+%Y-%m-%d %H:%M:%S') removed the pre-1.0 fpp-greetings service" >> "$PLUGIN_LOG"
fi

# An update keeps an already-running service running, on the new code. (An
# upgrade from a pre-1.0 release keeps it running too; nothing new is exposed.)
if bash "${PLUGIN_DIR}/scripts/greetings-ctl.sh" status >/dev/null 2>&1 || [ "$WAS_LEGACY" = "1" ]; then
    bash "${PLUGIN_DIR}/scripts/greetings-ctl.sh" stop || true
    bash "${PLUGIN_DIR}/scripts/greetings-ctl.sh" start
fi
echo "Show Greetings installed. Open Content Setup > Show Greetings to set it up."
