<?php
// Show Greetings - settings and bookings page (Content Setup > Show Greetings).
// Uses FPP's Bootstrap styling; script is js/greetings-admin.js (FPP loads js/ automatically).
?>
<div id="sgApp" class="container-fluid px-0">

  <div class="alert alert-warning d-none" id="sgOffline" role="alert">
    <strong>The Show Greetings service isn't running.</strong>
    It starts each time FPP starts. <button type="button" class="btn btn-sm btn-warning ms-2" id="sgStart">Start it now</button>
  </div>
  <div class="alert alert-info d-none" id="sgNoModel" role="alert">
    <strong>Pick the overlay model to draw on</strong> in <em>Display</em> below, then save. Messages can't show until you do.
  </div>

  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div class="text-body-secondary small" id="sgStatus">Loading…</div>
    <div class="d-flex flex-wrap gap-2 align-items-center">
      <span class="badge text-bg-secondary" id="sgPublicBadge">Booking page off</span>
      <span class="badge text-bg-warning" id="sgPending">0 waiting</span>
    </div>
  </div>

  <div class="row g-3 mb-3">
    <div class="col-12 col-xl-7">
      <div class="card h-100">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
          <strong>Bookings</strong>
          <div class="d-flex flex-wrap gap-2 align-items-center">
            <div class="form-check form-switch m-0">
              <input class="form-check-input" type="checkbox" id="sgPast">
              <label class="form-check-label" for="sgPast">Show past</label>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="sgDeletePast">Delete past bookings</button>
            <button type="button" class="btn btn-sm btn-outline-danger" id="sgDeleteAll">Delete all</button>
          </div>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive" style="max-height: 32rem;">
            <table class="table table-sm align-middle mb-0">
              <thead><tr><th>Name and message</th><th>Time</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
              <tbody id="sgRows"><tr><td colspan="4" class="text-body-secondary p-3">Loading…</td></tr></tbody>
            </table>
          </div>
        </div>
        <div class="card-footer small text-body-secondary" id="sgRetention">Bookings are deleted automatically 30 days after their time.</div>
      </div>
    </div>

    <div class="col-12 col-md-7 col-xl-3">
      <div class="card h-100">
        <div class="card-header"><strong>Try it on the display</strong></div>
        <div class="card-body">
          <div class="row g-2 mb-2">
            <div class="col-6"><label class="form-label small" for="sgTName">Name</label><input class="form-control" id="sgTName" value="Johnny"></div>
            <div class="col-6"><label class="form-label small" for="sgTGift">Gift idea</label><input class="form-control" id="sgTGift" placeholder="a toy truck"></div>
          </div>
          <label class="form-label small" for="sgTPhrase">Message</label>
          <select class="form-select mb-2" id="sgTPhrase"></select>
          <button type="button" class="btn btn-primary" id="sgTest">Show it now</button>
          <div class="small mt-2" id="sgTMsg" aria-live="polite"></div>
          <hr>
          <strong class="d-block mb-2">Add a booking yourself</strong>
          <div class="row g-2 mb-2">
            <div class="col-12 col-sm-5"><label class="form-label small" for="sgAName">Name</label><input class="form-control" id="sgAName"></div>
            <div class="col-12 col-sm-7"><label class="form-label small" for="sgADt">Date and time</label><input class="form-control" type="datetime-local" step="60" id="sgADt"></div>
          </div>
          <button type="button" class="btn btn-outline-primary" id="sgAdd">Add (approved)</button>
          <div class="small mt-2" id="sgAMsg" aria-live="polite"></div>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-5 col-xl-2">
      <div class="card h-100 text-center">
        <div class="card-header"><strong>Yard sign QR code</strong></div>
        <div class="card-body">
          <div id="sgQr" class="mx-auto mb-2" style="max-width: 12rem;"></div>
          <div class="small text-break text-body-secondary" id="sgQrUrl">Set the public booking address in Settings.</div>
        </div>
      </div>
    </div>
  </div>

  <form id="sgForm" class="card" novalidate>
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
      <strong>Settings</strong>
      <div class="d-flex align-items-center gap-2"><span class="small" id="sgSMsg" aria-live="polite"></span><button type="submit" class="btn btn-success">Save settings</button></div>
    </div>
    <div class="card-body">
      <div class="row g-3">

        <div class="col-12 col-md-6 col-xxl-3">
          <fieldset class="border rounded p-3 h-100">
            <legend class="float-none w-auto px-2 fs-6 fw-bold mb-0">Booking page</legend>
            <div class="form-check form-switch mb-2">
              <input class="form-check-input" type="checkbox" name="public_enabled" id="sg_public_enabled">
              <label class="form-check-label" for="sg_public_enabled">Turn on the booking page</label>
            </div>
            <div class="form-text mb-2" id="sgPublicHelp">Opens port <span class="sgPort">8899</span> on this FPP for the visitor booking page. See the plugin's Help page to put it on the internet safely.</div>
            <div class="form-check form-switch mb-2">
              <input class="form-check-input" type="checkbox" name="accept_bookings" id="sg_accept_bookings">
              <label class="form-check-label" for="sg_accept_bookings">Accept new bookings</label>
            </div>
            <div class="form-check form-switch mb-2">
              <input class="form-check-input" type="checkbox" name="approval_required" id="sg_approval_required">
              <label class="form-check-label" for="sg_approval_required">I approve each request first</label>
            </div>
            <div class="form-check form-switch mb-3">
              <input class="form-check-input" type="checkbox" name="display_enabled" id="sg_display_enabled">
              <label class="form-check-label" for="sg_display_enabled">Show booked messages on the display</label>
            </div>
            <label class="form-label small" for="sg_show_title">Show name (shown on the booking page)</label>
            <input class="form-control mb-2" name="show_title" id="sg_show_title">
            <label class="form-label small" for="sg_display_name">What visitors should watch (e.g. "the chimney")</label>
            <input class="form-control mb-2" name="display_name" id="sg_display_name">
            <label class="form-label small" for="sg_public_url">Public booking address (for the QR code)</label>
            <input class="form-control mb-2" name="public_url" id="sg_public_url" placeholder="https://lights.example.com/">
            <div class="row g-2">
              <div class="col-6"><label class="form-label small" for="sg_public_port">Booking page port</label><input class="form-control" type="number" min="1024" max="65535" name="public_port" id="sg_public_port"></div>
              <div class="col-6"><label class="form-label small" for="sg_per_ip_per_hour">Requests per visitor per hour</label><input class="form-control" type="number" min="1" name="per_ip_per_hour" id="sg_per_ip_per_hour"></div>
            </div>
          </fieldset>
        </div>

        <div class="col-12 col-md-6 col-xxl-3">
          <fieldset class="border rounded p-3 h-100">
            <legend class="float-none w-auto px-2 fs-6 fw-bold mb-0">Show schedule</legend>
            <div class="row g-2">
              <div class="col-6"><label class="form-label small" for="sg_first_show">First show of the night starts at</label><input class="form-control" type="time" name="first_show" id="sg_first_show"></div>
              <div class="col-6"><label class="form-label small" for="sg_last_show">Last show of the night starts at</label><input class="form-control" type="time" name="last_show" id="sg_last_show"></div>
              <div class="col-6"><label class="form-label small" for="sg_show_every_minutes">Minutes between show starts</label><input class="form-control" type="number" min="1" name="show_every_minutes" id="sg_show_every_minutes"><div class="form-text">30 = a show every half hour</div></div>
              <div class="col-6"><label class="form-label small" for="sg_show_length">Length of each show (mm:ss)</label><input class="form-control" name="show_length" id="sg_show_length" pattern="\d+:\d\d"><div class="form-text">How long one show runs</div></div>
              <div class="col-12"><label class="form-label small" for="sgTiming">When greetings play</label>
                <select class="form-select" name="message_timing" id="sgTiming">
                  <option value="before_after">Just before and right after each show</option>
                  <option value="between">Anytime between shows</option>
                  <option value="during">During shows</option>
                </select></div>
              <div class="col-6 sgBetween"><label class="form-label small" for="sg_pre_show_minutes">Minutes of greetings before the first show</label><input class="form-control" type="number" min="0" name="pre_show_minutes" id="sg_pre_show_minutes"></div>
              <div class="col-6 sgBetween"><label class="form-label small" for="sg_post_show_minutes">Minutes of greetings after the last show</label><input class="form-control" type="number" min="0" name="post_show_minutes" id="sg_post_show_minutes"></div>
              <div class="col-6"><label class="form-label small" for="sg_max_per_slot">Greetings per time slot</label><input class="form-control" type="number" min="1" name="max_per_slot" id="sg_max_per_slot"><div class="form-text">How many families can book the same time</div></div>
              <div class="col-6"><label class="form-label small" for="sg_repeats_per_slot">Times each greeting scrolls</label><input class="form-control" type="number" min="1" name="repeats_per_slot" id="sg_repeats_per_slot"><div class="form-text">Within its slot</div></div>
              <div class="col-6" id="sgSlotLen"><label class="form-label small" for="sg_slot_minutes">Minutes between bookable times</label><input class="form-control" type="number" min="1" name="slot_minutes" id="sg_slot_minutes"><div class="form-text">e.g. 3 = visitors pick 4:47, 4:50, 4:53…</div></div>
              <div class="col-6"><label class="form-label small" for="sg_slot_tail_seconds">Seconds a greeting needs</label><input class="form-control" type="number" min="0" name="slot_tail_seconds" id="sg_slot_tail_seconds"><div class="form-text">A time is offered only if this much time is left before the next show starts (or the show ends, when greetings play during shows). Set it a bit longer than your longest message.</div></div>
            </div>
            <div class="form-text mt-2" id="sgSlotPreview"></div>
          </fieldset>
        </div>

        <div class="col-12 col-md-6 col-xxl-3">
          <fieldset class="border rounded p-3 h-100">
            <legend class="float-none w-auto px-2 fs-6 fw-bold mb-0">Season and messages</legend>
            <div class="row g-2">
              <div class="col-6"><label class="form-label small" for="sg_season_start">Season starts</label><input class="form-control" type="date" name="season_start" id="sg_season_start"></div>
              <div class="col-6"><label class="form-label small" for="sg_season_end">Season ends</label><input class="form-control" type="date" name="season_end" id="sg_season_end"></div>
              <div class="col-6"><label class="form-label small" for="sg_days_ahead">Visitors can book this many days ahead</label><input class="form-control" type="number" min="0" name="days_ahead" id="sg_days_ahead"></div>
              <div class="col-6"><label class="form-label small" for="sg_keep_days">Delete bookings after (days, up to 30)</label><input class="form-control" type="number" min="1" max="30" name="keep_days" id="sg_keep_days"></div>
              <div class="col-12"><label class="form-label small" for="sg_prefix">Announcement before every message</label><input class="form-control" name="prefix" id="sg_prefix"></div>
              <div class="col-12"><label class="form-label small" for="sg_gift_template">Gift line (use {gift})</label><input class="form-control" name="gift_template" id="sg_gift_template"></div>
              <div class="col-12"><label class="form-label small" for="sg_closing">Closing line</label><input class="form-control" name="closing" id="sg_closing"></div>
              <div class="col-6"><label class="form-label small" for="sg_max_name_length">Longest name (characters)</label><input class="form-control" type="number" min="3" name="max_name_length" id="sg_max_name_length"></div>
              <div class="col-6"><label class="form-label small" for="sg_max_gift_length">Longest gift idea (characters)</label><input class="form-control" type="number" min="5" name="max_gift_length" id="sg_max_gift_length"></div>
              <div class="col-12">
                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="allow_gift" id="sg_allow_gift"><label class="form-check-label" for="sg_allow_gift">Ask visitors for a gift idea</label></div>
                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="require_gift" id="sg_require_gift"><label class="form-check-label" for="sg_require_gift">Gift idea is required</label></div>
              </div>
              <div class="col-12"><label class="form-label small" for="sg_extra_blocked_words">Extra blocked words (comma separated)</label><input class="form-control" name="extra_blocked_words" id="sg_extra_blocked_words"></div>
            </div>
          </fieldset>
        </div>

        <div class="col-12 col-md-6 col-xxl-3">
          <fieldset class="border rounded p-3 h-100">
            <legend class="float-none w-auto px-2 fs-6 fw-bold mb-0">Display</legend>
            <div class="row g-2">
              <div class="col-12"><label class="form-label small" for="sg_model">Overlay model to draw on</label><select class="form-select" name="model" id="sg_model"></select></div>
              <div class="col-7"><label class="form-label small" for="sg_font">Font</label><select class="form-select" name="font" id="sg_font"></select></div>
              <div class="col-5"><label class="form-label small" for="sg_font_size">Font size</label><input class="form-control" type="number" min="6" name="font_size" id="sg_font_size"></div>
              <div class="col-5"><label class="form-label small" for="sg_color">Color</label><input class="form-control form-control-color w-100" type="color" name="color" id="sg_color"></div>
              <div class="col-7"><label class="form-label small" for="sg_pixels_per_second">Speed (pixels per second)</label><input class="form-control" type="number" min="1" name="pixels_per_second" id="sg_pixels_per_second"></div>
              <div class="col-12"><label class="form-label small" for="sg_overlay_state">While a message shows</label>
                <select class="form-select" name="overlay_state" id="sg_overlay_state">
                  <option value="1">Replace the model's lights (most readable)</option>
                  <option value="2">Draw over the show (transparent)</option>
                  <option value="3">Blend with the show</option>
                </select></div>
              <div class="col-12">
                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="all_caps" id="sg_all_caps"><label class="form-check-label" for="sg_all_caps">Show every message in ALL CAPS</label></div>
                <div class="form-text mb-1">Capitals have no tails (g, j, p, q, y), so they can fill a short sign.</div>
                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="antialias" id="sg_antialias"><label class="form-check-label" for="sg_antialias">Smooth letter edges (anti-alias)</label></div>
              </div>
            </div>
            <div class="form-text mt-2" id="sgLongest"></div>
          </fieldset>
        </div>

        <div class="col-12 col-xxl-6">
          <fieldset class="border rounded p-3 h-100">
            <legend class="float-none w-auto px-2 fs-6 fw-bold mb-0">Phrases</legend>
            <label class="form-label small" for="sg_phrases">One per line: <code>Category | text with {name}</code></label>
            <textarea class="form-control font-monospace" rows="8" name="phrases" id="sg_phrases"></textarea>
          </fieldset>
        </div>

        <div class="col-12 col-xxl-6">
          <fieldset class="border rounded p-3 h-100">
            <legend class="float-none w-auto px-2 fs-6 fw-bold mb-0">Alerts for new requests</legend>
            <div class="form-text mb-2">Off until you enter an address. Each new request sends the visitor's first name, gift idea, chosen time and message to the address you enter, with Approve and Deny links that work on your home network.</div>
            <div class="row g-2">
              <div class="col-12 col-sm-4"><label class="form-label small" for="sg_notify_format">Send to</label>
                <select class="form-select" name="notify_format" id="sg_notify_format">
                  <option value="json">Home Assistant / webhook (JSON)</option>
                  <option value="ntfy">ntfy (phone app)</option>
                </select></div>
              <div class="col-12 col-sm-8"><label class="form-label small" for="sg_notify_url">Alert address</label><input class="form-control" name="notify_url" id="sg_notify_url" placeholder="https://ntfy.sh/your-secret-topic"></div>
              <div class="col-12 col-sm-8"><label class="form-label small" for="sg_fpp_url">This FPP's address on your network (for Approve/Deny links)</label><input class="form-control" name="fpp_url" id="sg_fpp_url" placeholder="http://192.168.1.50"></div>
              <div class="col-12 col-sm-4 d-flex align-items-end"><button type="button" class="btn btn-outline-secondary w-100" id="sgNotifyTest">Send a test alert</button></div>
            </div>
            <div class="small mt-2" id="sgNMsg" aria-live="polite"></div>
          </fieldset>
        </div>

      </div>
    </div>
  </form>
</div>
