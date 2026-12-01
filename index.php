<?php
/*
 *  hub.twonum.org
 *  Copyright (C) 2025-2026 Cadence of twonum.org
 *
 *  This program is free software: you can redistribute it and/or modify
 *  it under the terms of the GNU Affero General Public License as
 *  published by the Free Software Foundation, either version 3 of the
 *  License, or (at your option) any later version.
 *
 *  This program is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU Affero General Public License for more details.
 *
 *  You should have received a copy of the GNU Affero General Public License
 *  along with this program.  If not, see <https://www.gnu.org/licenses/>.
 */
// SPDX-License-Identifier: AGPL-3.0-only

const ACCOUNT_REGEX = '/^(?<service>[^:]+):\s*(?:"(?<username>[^"]+)")?\s*(?:<(?<url>[^>]+)>)?$/';

function escape(string $string) : string {
    return htmlspecialchars($string, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

$format =  $_GET['format'] ?: 'html';

$accountsFile = file_get_contents('accounts.txt');
$accountsData = preg_split('/\R/', $accountsFile);

$accounts = [];
$bodyReached = false;
foreach ($accountsData as $i => $line) {
    $line = trim($line);
    if (!$line) {
        continue;
    }

    if ($bodyReached) {

        if (
            !preg_match(ACCOUNT_REGEX, $line, $match)
            || (!$match['service'] || (!$match['username'] && !$match['url']))
        ) {
            echo 'parse error in accounts.txt, line ' . $i;
            die(1);
        }

        $account['service'] = $match['service'];
        $account['username'] = $match['username'] ?: null;
        $account['url'] = $match['url'] ?: null;

        $accounts[] = $account;
    } else if ($line === '---') {
        $bodyReached = true;
    }
}

usort($accounts, fn($a, $b) => strcasecmp($a['service'], $b['service']));

switch ($format) {
    case 'text':
        header('Content-Type: text/plain; charset=utf-8');

        foreach($accounts as $account) {
            echo $account['service'] . ':';

            if (isset($account['username'])) {
                echo ' "' . $account['username'] . '"';
            }

            if (isset($account['url'])) {
                echo ' <' . $account['url'] . '>';
            }

            echo PHP_EOL;
        }

        exit(0);
    case 'json':
        header('Content-Type: application/json; charset=utf-8');

        $jsonData['accounts'] = $accounts;
        echo json_encode($jsonData);

        exit(0);
    default:
        // html handled as follows
        break;
}

?>
<!DOCTYPE html>
<html lang="en-CA">
<head>
  <meta charset="UTF-8">
  <title>link hub &ndash; hub.twonum</title>
  <link rel="stylesheet" href="/base.css">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer">
  <link href="https://twonum.org/_f/Outfit/1.css" rel="stylesheet" integrity="sha512-M+KY+VRjfG2n8vhjZ4Qw+++aELqpDFlevb2c8sfXJwdHuRWDRjGnLFwjjbYdSgc6w6U0RnwS8Lxx6k1SrW8tjg==" crossorigin>
  <link rel="canonical" href="https://hub.twonum.org/">
  <link rel=stylesheet href=https://twonum.org/_hsts integrity="sha512-z4PhNX7vuL3xVChQ1m2AB9Yg5AULVxXcg/SpIdNs6c5H0NE8XYXysP+DGNKHfuwvY7kxvUdBeoGlODJ6+SfaPg==" crossorigin>
  <meta name="robots" content="noindex">
  <link rel="icon" href="favicon.ico" type="image/x-icon">
  <link rel="icon" href="favicon-256.png" sizes="256x256" type="image/png">
  <link rel="icon" href="favicon.svg" type="image/svg+xml">
</head>
<body>
  <header>
    <hgroup>
      <h1>twonum</h1>
      <p>a.k.a. Cadence // she/they</p>
    </hgroup>

    <!-- might bring back
    <img id="gears" src="gears_nobg.png" alt="Pixel art of a gear, a grey box with a purple letter 't,' and a blue mountain layered on top of each other">
    -->
  </header>
  <main>
    <section id="matrix">
      <h2>Contacting me</h2>
      <p>
        If you're contacting me, please see
        <br>
        <a href="https://www.twonum.org/contact/">twonum.org</a>. Thanks!
      </p>
    </section>
    <section id="social">
      <h2>Accounts</h2>
      <!--<div id="social-buttons">
        <a href="https://signal.me/#eu/C3Whz8HZH-9rW2P1Oeon0kdtB1e1AdLxOD-w5KYFvr_451S_lAVGQpGDvS0r3Nyo" title="Signal" rel=me><i class="fa-brands fa-signal-messenger"></i></a>
        <a href="https://steamcommunity.com/id/twonum/" title="Steam: twonum" rel=me><i class="fa-brands fa-steam"></i></a>
        <a href="https://twonum.itch.io" title="itch.io: twonum" rel=me><i class="fa-brands fa-itch-io"></i></a>
        <a href="https://bsky.app/profile/twonum.org" title="Bluesky: twonum.org" rel=me><i class="fa-brands fa-bluesky"></i></a>
      </div>-->
      <details><summary>All accounts</summary>
        <ul>
            <?php foreach ($accounts as $account): ?>
                <li>
                    <?php if ($account['url']): ?>
                    <a href="<?= escape($account['url']) ?>" rel="me">
                    <?php endif; ?>

                    <?= escape($account['service']) ?><?php if ($account['username']): ?>:
                        <?= escape($account['username']) ?><?php endif; if ($account['url']): ?></a><?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <p>A few accounts are <a href="/hidden.php" rel=nofollow>marked as hidden</a>.</p>
      </details>
      <p><a href="/accounts.txt">Source file</a> (<a href="/accounts.asc">signed</a> with <a href="https://twonum.org/canary.asc">OpenPGP key</a>)</p>
      <ul>
        <li><a href="/?format=text">as plain text</a></li>
        <li><a href="/?format=json">as JSON</a></li>
        <li>the <code>Accept</code> header can't be used for now</li>
      </ul>
    </section>
  </main>
  <footer>
    <h2>About</h2>
    © 2025&ndash;<?= date('Y') ?> Cadence (twonum.org). <a href="https://alcremie.twonum.org/twonum/hub.twonum.org">AGPLv3</a>
  </footer>

  <template id="close-button-template">
    <button type="button" class="btn close-button">close</button>
  </template>
  <dialog id="dialog-email">
    <p>Please see <a href="https://www.twonum.org">twonum.org</a> for my email.</p>
  </dialog>
  <script src="/dialogs.js"></script>
</body>
</html>
