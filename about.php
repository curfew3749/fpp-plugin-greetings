<?php
// Show Greetings - help page (Help > Show Greetings - Help).
$sgInfo = json_decode(@file_get_contents(dirname(__FILE__) . '/pluginInfo.json'), true);
$sgDocs = (is_array($sgInfo) && !empty($sgInfo['documentation'])) ? $sgInfo['documentation'] : '';
?>
<div class="container-fluid px-0" style="max-width: 60rem;">
  <p class="lead">Visitors book a time and a personal greeting on their phone. At that time, it scrolls on your display.</p>

  <h2 class="h4 mt-4">Getting started</h2>
  <ol>
    <li><strong>Choose what to draw on.</strong> Open <a href="plugin.php?plugin=fpp-plugin-greetings&amp;page=content.php">Content Setup &rsaquo; Show Greetings</a>, and under <em>Display</em> pick a pixel overlay model (a matrix works best). If your matrix is an xLights <em>submodel</em>, add it under <em>Input/Output Setup &rsaquo; Pixel Overlay Models</em> first: type <em>Channel</em>, with the submodel's start channel and channel count.</li>
    <li><strong>Set your show schedule</strong> and when greetings play. The schedule box lists the times visitors will see.</li>
    <li><strong>Try it.</strong> Use <em>Show it now</em> and adjust the font, size and speed. For a sign about 10 pixels tall, turn on <em>ALL CAPS</em> at size 12&ndash;13.</li>
    <li><strong>Turn on the booking page</strong> when you're happy with how it looks. It listens on port 8899 of this FPP.</li>
    <li><strong>Put the booking page on the internet</strong> (below), enter its address as the <em>Public booking address</em>, and print the yard-sign QR code.</li>
    <li><strong>Turn on alerts</strong> so you can approve requests from your phone (below).</li>
  </ol>

  <h2 class="h4 mt-4">Putting the booking page on the internet</h2>
  <div class="alert alert-danger" role="alert">
    Publish <strong>only port 8899</strong>. Never forward FPP's own web port (80): FPP's pages have no password by default, so anyone who found them could control your show.
  </div>
  <p>The easiest safe way is a free <strong>Cloudflare Tunnel</strong>. It doesn't open any ports on your router.</p>
  <ol>
    <li>In the Cloudflare dashboard (Zero Trust &rsaquo; Networks &rsaquo; Tunnels), create a tunnel and run its connector (<code>cloudflared</code>) on an always-on computer on your network, such as a spare Pi, a NAS, Docker, or Home Assistant's Cloudflared add-on.</li>
    <li>Add a public hostname, for example <code>lights.example.com</code>, pointing to <code>http://<?= htmlspecialchars($_SERVER['SERVER_ADDR'] ?? 'FPP-IP', ENT_QUOTES) ?>:8899</code>.</li>
    <li>Check it on your phone with Wi-Fi off.</li>
  </ol>
  <p>Tailscale Funnel or ngrok work too. Point them at port 8899 only.</p>

  <h2 class="h4 mt-4">Approving requests</h2>
  <ul>
    <li><strong>On the plugin page:</strong> pending requests are listed with Approve and Deny buttons.</li>
    <li><strong>From your phone:</strong> under <em>Alerts for new requests</em>, choose <em>ntfy</em> (install the ntfy app and use a hard-to-guess topic, such as <code>https://ntfy.sh/ourhouse-lights-8f3k2</code>), or a Home Assistant webhook. Each request arrives with Approve and Deny buttons. They open this FPP, so they work on your home Wi-Fi.</li>
    <li><strong>Away from home:</strong> use a private network such as Tailscale or WireGuard to reach FPP. Don't put FPP's own pages on the internet.</li>
  </ul>

  <h2 class="h4 mt-4">Visitor data</h2>
  <p>First names, gift ideas, chosen messages and times are kept on this FPP only, and deleted automatically after the number of days you choose (30 at most). Visitors' IP addresses aren't stored. Nothing is sent anywhere unless you set an alert address. <em>Delete past bookings</em> and <em>Delete all</em> on the plugin page remove them right away.</p>

  <?php if ($sgDocs): ?>
  <p class="mt-4"><a href="<?= htmlspecialchars($sgDocs, ENT_QUOTES) ?>" target="_blank" rel="noopener">Full instructions, Home Assistant examples and troubleshooting</a></p>
  <?php endif; ?>
</div>
