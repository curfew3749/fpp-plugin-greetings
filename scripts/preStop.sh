#!/bin/bash
# Stop the Show Greetings service before fppd stops.
bash "$(dirname "$0")/greetings-ctl.sh" stop
