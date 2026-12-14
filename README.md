# Show Greetings for FPP

Let the people who come to see your light show **put their name in lights**.

A visitor scans a QR code on your yard sign, types a first name, picks a message and a
gift idea, and chooses a time just before or after one of your shows. When that time
comes, their message scrolls across a pixel overlay model (a matrix, a sign, the top of
a chimney):

> IMPORTANT ANNOUNCEMENT FROM THE NORTH POLE! HI JOHNNY! I KNOW YOU'VE BEEN REALLY WANTING
> A TOY TRUCK FOR CHRISTMAS! KEEP BEING GOOD AND SANTA MIGHT JUST BRING IT! MERRY CHRISTMAS
> FROM OUR FAMILY!

- **Phone-friendly booking page** with a live preview drawn as lights, in your display's font
- **Message styles for every age**: Traditional, Little ones, Funny, Edgy, Naughty (all editable)
- **You approve every request** (on by default), from the plugin page or from an alert on your phone
- **Word filter** on names and gift ideas, plus a per-visitor rate limit
- **Times around your show schedule**: one just before and one right after each show,
  anytime between shows, or during shows
- **Yard-sign QR code** generated for you
- **Privacy built in**: names stay on your FPP and are deleted automatically after 30 days

Requires FPP 10 or later and a pixel overlay model to draw on.

> **Turn your FPP off during the day?** I also made a
> [Home Assistant version](https://github.com/curfew3749/ha-show-greetings) of Show Greetings.
> If you power FPP down between shows but still want to take requests all day, and you have
> something like Home Assistant that stays on 24/7, the booking page and requests live there
> instead. Messages are sent to FPP at the booked time once it's back on. It can also import
> this plugin's settings and bookings.

---

## Contents

1. [Install](#1-install)
2. [Give it something to draw on](#2-give-it-something-to-draw-on)
3. [Set it up](#3-set-it-up)
4. [Put the booking page on the internet](#4-put-the-booking-page-on-the-internet)
5. [Approving requests](#5-approving-requests)
6. [Privacy and visitor data](#6-privacy-and-visitor-data)
7. [Troubleshooting](#7-troubleshooting)
8. [For developers](#8-for-developers)

---

## 1. Install

**From the Plugin Manager (once listed):** in FPP go to **Content Setup → Plugin Manager**,
find **Show Greetings** and click **Install**.

**Before it's listed, or to try a development copy:** in **Content Setup → Plugin Manager**,
paste this into the box for retrieving plugin info by URL, then install:

```
https://raw.githubusercontent.com/curfew3749/fpp-plugin-greetings/main/pluginInfo.json
```

After installing, open **Content Setup → Show Greetings**. If it says the service isn't
running, click **Start it now** (it also starts by itself every time FPP starts).

## 2. Give it something to draw on

Show Greetings draws on a **pixel overlay model**: FPP's name for a group of pixels it can
paint live, over or instead of your sequence. Models you upload from xLights appear in
FPP under **Input/Output Setup → Pixel Overlay Models**.

**A matrix works best.** Ten pixels tall is enough for one line of ALL CAPS text.

**If the matrix is a *submodel* in xLights** (for example the top section of a chimney or a
present), FPP won't know about it, because xLights only uploads whole models. Add it in FPP yourself:

1. In xLights, open the model's **Submodels** and note the node range of the matrix part
   (for example nodes 16–265) and its shape (for example 25 wide × 10 tall).
2. Work out the start channel: the model's start channel + (first node − 1) × 3.
   For a model starting at channel 11962 whose matrix begins at node 16:
   11962 + 15 × 3 = **12007**. Channel count = nodes × 3 (250 × 3 = **750**).
3. In FPP, **Input/Output Setup → Pixel Overlay Models → Add**: type **Channel**, that
   start channel and channel count, and the strings, strands, orientation and start corner
   that match how the matrix is wired (for vertical zig-zag columns of 10 starting bottom
   left: *Vertical*, 1 string, 25 strands, start *Bottom Left*).
4. Test it on the plugin page with **Show it now**. If the text runs backwards or upside
   down, change the start corner.

> An xLights **Upload Models** may replace FPP's model list. If your hand-made model
> disappears after an upload, add it again.

## 3. Set it up

Everything is on **Content Setup → Show Greetings**.

| Area | What to set |
|---|---|
| **Display** | Pick the **overlay model**, then font, size, color and speed. For a 10-pixel-tall sign, **ALL CAPS at size 12–13** fills it with nothing cut off; mixed case needs about size 9. |
| **Show schedule** | When your first and last shows start, how often, and how long each runs. Choose when greetings play. The line at the bottom shows exactly which times visitors will see. |
| **Season and messages** | Season dates, the announcement before each message, the gift line, the closing line (put your family name here), and how long to keep bookings (up to 30 days). |
| **Phrases** | One per line, `Category | text with {name}`. Categories become the buttons visitors pick from. |
| **Booking page** | Leave it **off** until you've tested. Turning it on opens port 8899 on this FPP. |

Then use **Try it on the display** to watch a full message on your sign. The page tells
you how long the longest possible message takes to scroll. Keep **Seconds a greeting
needs** above that, so a message booked "just before the show" finishes before the show starts.

## 4. Put the booking page on the internet

Visitors' phones are on the internet, not your home network, so the booking page has to
be reachable from outside. **Publish only the booking page**: port 8899.

> ⚠️ **Never forward FPP's own web port (80) or put FPP's interface on the internet.**
> FPP's pages have no password by default, so anyone who found them could control your
> show. Port 8899 only serves the booking page and its booking API; approvals and settings
> are not reachable through it.

### Recommended: Cloudflare Tunnel (free)

A tunnel makes an outgoing connection from your network to Cloudflare, so you don't open
any ports on your router. Cloudflare provides HTTPS for you.

You need a Cloudflare account and a domain whose DNS is on Cloudflare.

1. In the **Cloudflare dashboard → Zero Trust → Networks → Tunnels**, create a tunnel and
   pick how to run its connector, `cloudflared`. Run it on any always-on computer on the
   same network as FPP: a spare Raspberry Pi, a NAS, a Docker host, or Home Assistant's
   **Cloudflared** add-on. Don't run it on the FPP itself.
2. Add a **public hostname**, for example `lights.example.com`, with service
   **HTTP** → `FPP-IP:8899` (for example `192.168.1.50:8899`). Cloudflare creates the DNS record.
3. On the plugin page, turn **Booking page** on, put `https://lights.example.com/` in
   **Public booking address**, and save.
4. On your phone, **with Wi-Fi off**, open the address. You should see the booking page.
5. Print the **Yard sign QR code** from the plugin page.

Using the Home Assistant Cloudflared add-on, step 2 is one entry under *additional hosts*:

```yaml
additional_hosts:
  - hostname: lights.example.com
    service: http://192.168.1.50:8899
```

### Other options

- **Tailscale Funnel** or **ngrok** also give you a public HTTPS address without router
  changes. Point them at `FPP-IP:8899` only.
- **Router port forward** (not recommended): forward one external port to `FPP-IP:8899`
  and nothing else. Visitors get a plain `http://` address with your home IP in it.

Whatever you use, the booking page has no password by design. Anyone with the link can
send a request, which is why requests wait for your approval by default and each visitor
is limited to a few requests an hour (adjustable).

## 5. Approving requests

With **I approve each request first** on (the default), new requests are *pending* and
won't show until you approve them. You can approve in three ways.

### On the plugin page

**Content Setup → Show Greetings → Bookings** lists every request with its full message.
Tap **Approve**, **Deny**, **Cancel** or **Delete**. The badge at the top shows how many are waiting.

### From an alert on your phone

Under **Alerts for new requests**, enter where to send an alert for each new request:

- **ntfy (simplest):** install the free **ntfy** app, subscribe to a hard-to-guess topic
  (for example `ourhouse-lights-8f3k2`), choose **ntfy** and enter
  `https://ntfy.sh/ourhouse-lights-8f3k2`. Each request arrives as a notification with
  **Approve** and **Deny** buttons. Anyone who knows the topic name can read it, so make it
  hard to guess, or use your own ntfy server.
- **Home Assistant (or Node-RED, or any webhook):** choose **Home Assistant / webhook** and
  enter a webhook URL, such as `http://HOME-ASSISTANT-IP:8123/api/webhook/show-greetings-1234`.
  The plugin posts JSON:

  ```json
  {"event": "new_booking", "id": 12, "name": "Johnny", "when": "Saturday, December 19 at 6:27 PM",
   "status": "pending", "category": "Funny", "gift": "a toy truck", "message": "…",
   "approve_url": "http://192.168.1.50/api/plugin/fpp-plugin-greetings/q/12/…/approve",
   "deny_url": "http://192.168.1.50/api/plugin/fpp-plugin-greetings/q/12/…/deny",
   "admin_url": "http://192.168.1.50/plugin.php?plugin=fpp-plugin-greetings&page=content.php"}
  ```

  A Home Assistant automation that sends an actionable notification:

  ```yaml
  alias: Show Greetings - new request
  triggers:
    - trigger: webhook
      webhook_id: show-greetings-1234
      allowed_methods: [POST]
      local_only: true
  actions:
    - action: notify.mobile_app_YOUR_PHONE
      data:
        title: "Light show request: {{ trigger.json.name }}"
        message: "{{ trigger.json.when }}\n{{ trigger.json.message }}"
        data:
          url: "{{ trigger.json.admin_url }}"
          actions:
            - action: URI
              title: Approve
              uri: "{{ trigger.json.approve_url }}"
            - action: URI
              title: Deny
              uri: "{{ trigger.json.deny_url }}"
  ```

Set **This FPP's address on your network** (the page fills it in for you) so the links
point at your FPP. Click **Send a test alert** to check.

**The Approve and Deny links open FPP on your home network**, so they work when your phone
is on your home Wi-Fi. Each link carries a one-time code for that one request.

### Approving while you're away

The plugin page is part of FPP's interface, so don't put it on the internet directly.
Two safe ways to reach it when you're away from home:

- **A private network (VPN)** such as Tailscale or WireGuard. Your phone then reaches
  your FPP and the Approve/Deny links as if you were home.
- **Cloudflare Access** in front of a separate tunnel hostname for FPP, limited to your own
  email addresses with a one-time code. Only do this with Access turned on.

Or turn approval off and rely on the word filter, if you're comfortable with that.

## 6. Privacy and visitor data

- **What's kept:** the first name, gift idea, chosen message and time of each booking,
  in `plugindata/fpp-plugin-greetings/` on your FPP (readable only by FPP's user).
- **Not kept:** visitors' IP addresses (used in memory only, for the hourly limit), and
  names, gift ideas and messages never go in the plugin log.
- **Deleted automatically** a set number of days after the booking's time (30 by default,
  never more than 30). **Delete past bookings** and **Delete all** on the plugin page
  remove them right away. Uninstalling removes everything.
- **Sent anywhere?** Only to the alert address you enter, and only if you enter one.
- The booking page uses fonts bundled with the plugin. It loads nothing from other sites.

Tell your visitors what you do with their names. A line on your sign works:
*"Names are shown on our display and deleted after the season."*

## 7. Troubleshooting

| Problem | Fix |
|---|---|
| "The service isn't running" | Click **Start it now**, or restart FPP. Check the log in FPP's **Status → Logs**: `plugin-fpp-plugin-greetings.log`. |
| Nothing shows at the booked time | Is the booking **approved**? Is **Show booked messages on the display** on? Is an **overlay model** chosen? Try **Show it now**. |
| Letters cut off at the top or bottom | Turn on **ALL CAPS**, or lower the font size. |
| Text sideways, backwards or upside down | The overlay model's orientation or start corner doesn't match the wiring. |
| Booking page works at home but not outside | Check your tunnel points at `FPP-IP:8899` and **Booking page** is on. |
| "Could not open port 8899" | Something else uses that port. Pick another **Booking page port** and point your tunnel at it. |

## 8. For developers

- `greetingsd.py`: a standard-library Python service. It starts from `scripts/postStart.sh`
  and stops from `scripts/preStop.sh`. It serves the booking page (only when turned on)
  and a control API on `127.0.0.1` used by the plugin page through `api.php`.
- Settings: `config/plugin.fpp-plugin-greetings`. Data: `plugindata/fpp-plugin-greetings/`.
  Log: `plugin-fpp-plugin-greetings.log` in FPP's log directory.
- It draws through FPP's HTTP API (`/api/overlays/model/<name>/…`) and never edits FPP's files.

License: GPL v2 (see `LICENSE`). Bundled fonts are under the SIL Open Font License and the
QR code library under MIT (see `licenses/`).
