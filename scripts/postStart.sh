#!/bin/bash
# Start the Show Greetings service in the background whenever fppd starts.
bash "$(dirname "$0")/greetings-ctl.sh" start
