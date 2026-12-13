#!/bin/bash
# Show Greetings uninstall script. Runs as root; safe to run more than once.
. "${FPPDIR:-/opt/fpp}/scripts/common"
PLUGIN="fpp-plugin-greetings"
PLUGIN_DIR="$(cd "$(dirname "$0")/.." && pwd)"

bash "${PLUGIN_DIR}/scripts/greetings-ctl.sh" stop 2>/dev/null || true

# Pre-1.0 releases ran as a systemd service.
systemctl disable --now fpp-greetings.service 2>/dev/null || true
rm -f /etc/systemd/system/fpp-greetings.service
systemctl daemon-reload 2>/dev/null || true

# Keep settings and bookings only for a Reinstall (FPP 10.4+ sets FPP_PLUGIN_REINSTALL=1).
if [ "${FPP_PLUGIN_REINSTALL:-0}" != "1" ]; then
    rm -rf "${MEDIADIR}/plugindata/${PLUGIN}"
    rm -f "${MEDIADIR}/plugindata/${PLUGIN}.db"
    rm -f "${MEDIADIR}/config/plugin.${PLUGIN}" "${MEDIADIR}/config/plugin.${PLUGIN}.json"
fi
exit 0
