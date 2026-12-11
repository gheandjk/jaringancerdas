<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1, viewport-fit=cover"
    />
    <title>Catur</title>

    <style>
      :root {
        --bg: #e9edf2;
        --fg: #17212e;
        --card: #ffffff;
        --light: #dfe6ee;
        --dark: #7a93ad;
        --mute: #566474;
        --accent: #2c4a6b;
        --line: #b9c4d0;
        box-sizing: border-box;
        color-scheme: light;
      }

      * {
        box-sizing: border-box;
      }

      @media (prefers-color-scheme: dark) {
        :root:not([data-theme="light"]) {
          --bg: #141a21;
          --fg: #e6ebf0;
          --card: #1f2832;
          --light: #b7e3d0;
          --dark: #566f89;
          --mute: #9aa8b6;
          --line: #34414f;
          color-scheme: dark;
        }
      }

      :root[data-theme="dark"] {
        --bg: #141a21;
        --fg: #e6ebf0;
        --card: #1f2832;
        --light: #b7e3d0;
        --dark: #566f89;
        --mute: #9aa8b6;
        --line: #34414f;
        color-scheme: dark;
      }

      html {
        scroll-padding-top: env(safe-area-inset-top, 0px);
      }

      body {
        margin: 0;
        padding-top: env(safe-area-inset-top, 0px);
        padding-bottom: env(safe-area-inset-bottom, 0px);
        background: var(--bg);
        color: var(--fg);
        font:
          16px/1.4 Georgia,
          "Times New Roman",
          serif;
      }

      .wrap {
        max-width: 560px;
        margin: 0 auto;
        padding: 12px;
      }

      h1 {
        font-size: 1.5rem;
        margin: 4px 0 10px;
        letter-spacing: 0.01em;
      }

      .bar {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        margin-bottom: 8px;
      }

      select,
      button {
        font: inherit;
        font-size: 0.9rem;
        padding: 6px 10px;
        border-radius: 6px;
        border: 1px solid var(--line);
        background: var(--card);
        color: var(--fg);
      }

      button {
        cursor: pointer;
      }

      button.p {
        background: var(--accent);
        border-color: var(--accent);
        color: #fff;
      }

      :focus-visible {
        outline: 3px solid #e6a800;
        outline-offset: 2px;
      }

      #status {
        font-weight: 700;
        margin: 0 0 8px;
        min-height: 1.4em;
      }

      #board {
        display: grid;
        grid-template-columns: repeat(8, minmax(0, 1fr));
        grid-template-rows: repeat(8, minmax(0, 1fr));
        width: 100%;
        aspect-ratio: 1;
        border-radius: 4px;
        overflow: hidden;
        user-select: none;
        box-shadow: 0 0 0 2px var(--line);
      }

      .sq {
        position: relative;
        min-width: 0;
        min-height: 0;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: min(10.5vw, 56px);
        line-height: 1;
      }

      .sq.l {
        background: var(--light);
      }

      .sq.d {
        background: var(--dark);
      }

      .sq.last::before {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(255, 196, 0, 0.35);
      }

      .sq.sel {
        box-shadow: inset 0 0 0 4px #e6a800;
      }

      .sq.chk {
        box-shadow:
          inset 0 0 0 4px #d32f2f,
          inset 0 0 18px 4px #d32f2f;
      }

      .sq.hint::after {
        content: "";
        position: absolute;
        width: 28%;
        height: 28%;
        border-radius: 50%;
        background: rgba(0, 0, 0, 0.3);
      }

      .sq.hint.cap::after {
        width: 88%;
        height: 88%;
        background: none;
        border: 5px solid rgba(0, 0, 0, 0.3);
      }

      .pe {
        position: relative;
        z-index: 1;
        pointer-events: none;
      }

      .pw {
        color: #fff;
        text-shadow:
          0 0 2px #000,
          0 0 2px #000,
          0 1px 3px #000;
      }

      .pb {
        color: #10151b;
        text-shadow: 0 0 2px rgba(255, 255, 255, 0.45);
      }

      .co {
        position: absolute;
        z-index: 2;
        font-size: 10px;
        font-weight: 700;
        color: #000;
        opacity: 0.55;
        pointer-events: none;
        font-family: system-ui, sans-serif;
      }

      .co.r {
        top: 2px;
        left: 3px;
      }

      .co.f {
        bottom: 1px;
        right: 3px;
      }

      #moves {
        margin-top: 10px;
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 6px;
        padding: 8px 10px;
        font-size: 0.9rem;
        max-height: 110px;
        overflow: auto;
        color: var(--mute);
      }

      .hint-t {
        font-size: 0.85rem;
        color: var(--mute);
        margin-top: 8px;
      }

      .modal {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.55);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 5;
      }

      .modal.on {
        display: flex;
      }

      .modal > div {
        background: var(--card);
        padding: 14px;
        border-radius: 10px;
        display: flex;
        gap: 8px;
        align-items: center;
        flex-wrap: wrap;
        justify-content: center;
        max-width: 90%;
      }

      .modal button {
        font-size: 2.2rem;
        padding: 2px 12px;
        line-height: 1.2;
      }
    </style>
  </head>

  <body>
    <div class="wrap">
      <h1>Catur</h1>

      <div class="bar">
        <select id="mode" aria-label="Mode">
          <option value="w">Kamu Putih, lawan komputer</option>
          <option value="b">Kamu Hitam, komputer jalan duluan</option>
          <option value="2">2 pemain</option>
        </select>

        <select id="lvl" aria-label="Tingkat kesulitan">
          <option value="1">Mudah</option>
          <option value="2" selected>Sedang</option>
          <option value="3">Sulit</option>
        </select>
      </div>

      <div class="bar">
        <button class="p" id="new">Permainan baru</button>
        <button id="undo">Batalkan</button>
        <button id="flip">Putar papan</button>
      </div>

      <div id="status" aria-live="polite"></div>
      <div id="board" aria-label="Papan catur"></div>

      <div class="hint-t">Klik bidak, lalu klik petak tujuan.</div>

      <div id="moves">Langkah: belum ada.</div>
    </div>

    <div class="modal" id="promo">
      <div>
        <span>Promosi menjadi:</span>
        <span id="pbtns"></span>
      </div>
    </div>

    <script>
      const GLYPH = {
        K: "♔",
        Q: "♕",
        R: "♖",
        B: "♗",
        N: "♘",
        P: "♙",
        k: "♚",
        q: "♛",
        r: "♜",
        b: "♝",
        n: "♞",
        p: "♟",
      };

      const VALUE = {
        p: 100,
        n: 320,
        b: 330,
        r: 500,
        q: 900,
        k: 20000,
      };

      const KNIGHT = [
        [1, 2],
        [2, 1],
        [-1, 2],
        [-2, 1],
        [1, -2],
        [2, -1],
        [-1, -2],
        [-2, -1],
      ];

      const ORTH = [
        [1, 0],
        [-1, 0],
        [0, 1],
        [0, -1],
      ];
      const DIAG = [
        [1, 1],
        [1, -1],
        [-1, 1],
        [-1, -1],
      ];
      const KING = ORTH.concat(DIAG);
      const FILES = "abcdefgh";

      const $ = (id) => document.getElementById(id);
      const isWhite = (p) => !!p && p === p.toUpperCase();
      const inside = (r, c) => r >= 0 && r < 8 && c >= 0 && c < 8;
      const squareName = (i) => FILES[i % 8] + (8 - Math.floor(i / 8));

      function init() {
        return {
          b: [
            ..."rnbqkbnr",
            ..."pppppppp",
            ...Array(32).fill(""),
            ..."PPPPPPPP",
            ..."RNBQKBNR",
          ],
          turn: "w",
          castle: { K: true, Q: true, k: true, q: true },
          ep: -1,
          half: 0,
        };
      }

      function attacked(b, sq, byWhite) {
        const r = Math.floor(sq / 8);
        const c = sq % 8;
        const at = (rr, cc) => (inside(rr, cc) ? b[rr * 8 + cc] : "");

        const pawn = byWhite ? "P" : "p";
        const pawnRow = r + (byWhite ? 1 : -1);

        if (at(pawnRow, c - 1) === pawn || at(pawnRow, c + 1) === pawn) {
          return true;
        }

        const knight = byWhite ? "N" : "n";
        for (const [dr, dc] of KNIGHT) {
          if (at(r + dr, c + dc) === knight) return true;
        }

        const king = byWhite ? "K" : "k";
        for (const [dr, dc] of KING) {
          if (at(r + dr, c + dc) === king) return true;
        }

        for (const [dirs, pieces] of [
          [ORTH, byWhite ? ["R", "Q"] : ["r", "q"]],
          [DIAG, byWhite ? ["B", "Q"] : ["b", "q"]],
        ]) {
          for (const [dr, dc] of dirs) {
            let rr = r + dr;
            let cc = c + dc;

            while (inside(rr, cc)) {
              const p = at(rr, cc);

              if (p) {
                if (pieces.includes(p)) return true;
                break;
              }

              rr += dr;
              cc += dc;
            }
          }
        }

        return false;
      }

      function pseudoMoves(s) {
        const b = s.b;
        const white = s.turn === "w";
        const out = [];

        function add(from, to, extra = {}) {
          const piece = b[from];
          const target = b[to];

          if (target && isWhite(target) === white) return;
          if (target && target.toLowerCase() === "k") return;

          out.push({ f: from, t: to, ...extra });
        }

        for (let from = 0; from < 64; from++) {
          const p = b[from];
          if (!p || isWhite(p) !== white) continue;

          const type = p.toLowerCase();
          const r = Math.floor(from / 8);
          const c = from % 8;

          if (type === "p") {
            const d = white ? -1 : 1;
            const start = white ? 6 : 1;
            const promotionRow = white ? 0 : 7;
            const nr = r + d;

            if (inside(nr, c) && !b[nr * 8 + c]) {
              const to = nr * 8 + c;

              if (nr === promotionRow) {
                for (const promo of ["q", "r", "b", "n"]) {
                  add(from, to, { promo });
                }
              } else {
                add(from, to);

                const nr2 = r + d * 2;
                if (r === start && !b[nr2 * 8 + c]) {
                  add(from, nr2 * 8 + c);
                }
              }
            }

            for (const dc of [-1, 1]) {
              const nc = c + dc;
              if (!inside(nr, nc)) continue;

              const to = nr * 8 + nc;
              const target = b[to];

              if (target && isWhite(target) !== white) {
                if (nr === promotionRow) {
                  for (const promo of ["q", "r", "b", "n"]) {
                    add(from, to, { promo });
                  }
                } else {
                  add(from, to);
                }
              } else if (to === s.ep) {
                add(from, to, { ep: true });
              }
            }

            continue;
          }

          if (type === "n" || type === "k") {
            const dirs = type === "n" ? KNIGHT : KING;

            for (const [dr, dc] of dirs) {
              const nr = r + dr;
              const nc = c + dc;

              if (inside(nr, nc)) add(from, nr * 8 + nc);
            }

            if (type === "k" && !attacked(b, from, !white)) {
              const row = white ? 7 : 0;
              const kingSide = white ? "K" : "k";
              const queenSide = white ? "Q" : "q";

              if (
                s.castle[kingSide] &&
                b[row * 8 + 7] === (white ? "R" : "r") &&
                !b[row * 8 + 5] &&
                !b[row * 8 + 6] &&
                !attacked(b, row * 8 + 5, !white) &&
                !attacked(b, row * 8 + 6, !white)
              ) {
                add(from, row * 8 + 6, { castle: true });
              }

              if (
                s.castle[queenSide] &&
                b[row * 8] === (white ? "R" : "r") &&
                !b[row * 8 + 1] &&
                !b[row * 8 + 2] &&
                !b[row * 8 + 3] &&
                !attacked(b, row * 8 + 3, !white) &&
                !attacked(b, row * 8 + 2, !white)
              ) {
                add(from, row * 8 + 2, { castle: true });
              }
            }

            continue;
          }

          const dirs =
            type === "r"
              ? ORTH
              : type === "b"
                ? DIAG
                : type === "q"
                  ? KING
                  : [];

          for (const [dr, dc] of dirs) {
            let nr = r + dr;
            let nc = c + dc;

            while (inside(nr, nc)) {
              const to = nr * 8 + nc;

              if (!b[to]) {
                add(from, to);
              } else {
                if (isWhite(b[to]) !== white) add(from, to);
                break;
              }

              nr += dr;
              nc += dc;
            }
          }
        }

        return out;
      }

      function apply(s, m) {
        const b = s.b.slice();
        const white = s.turn === "w";
        const p = b[m.f];
        const captured = m.ep ? b[m.t + (white ? 8 : -8)] : b[m.t];

        b[m.t] = m.promo ? (white ? m.promo.toUpperCase() : m.promo) : p;

        b[m.f] = "";

        if (m.ep) {
          b[m.t + (white ? 8 : -8)] = "";
        }

        if (m.castle) {
          const row = white ? 7 : 0;

          if (m.t % 8 === 6) {
            b[row * 8 + 5] = b[row * 8 + 7];
            b[row * 8 + 7] = "";
          } else {
            b[row * 8 + 3] = b[row * 8];
            b[row * 8] = "";
          }
        }

        const castle = { ...s.castle };

        if (p === "K") {
          castle.K = false;
          castle.Q = false;
        }
        if (p === "k") {
          castle.k = false;
          castle.q = false;
        }

        const rookRights = {
          0: "q",
          7: "k",
          56: "Q",
          63: "K",
        };

        for (const i of [m.f, m.t]) {
          if (rookRights[i]) castle[rookRights[i]] = false;
        }

        const isPawn = p.toLowerCase() === "p";

        return {
          b,
          turn: white ? "b" : "w",
          castle,
          ep: isPawn && Math.abs(m.t - m.f) === 16 ? (m.t + m.f) / 2 : -1,
          half: captured || isPawn ? 0 : s.half + 1,
        };
      }

      function inCheck(s) {
        const white = s.turn === "w";
        const king = s.b.indexOf(white ? "K" : "k");

        return king < 0 || attacked(s.b, king, !white);
      }

      function legal(s) {
        return pseudoMoves(s).filter((m) => {
          const next = apply(s, m);
          const king = next.b.indexOf(s.turn === "w" ? "K" : "k");

          return king >= 0 && !attacked(next.b, king, s.turn !== "w");
        });
      }

      function evaluate(s) {
        let score = 0;

        for (let i = 0; i < 64; i++) {
          const p = s.b[i];
          if (!p) continue;

          const white = isWhite(p);
          const type = p.toLowerCase();
          const r = Math.floor(i / 8);
          const c = i % 8;
          const center = 7 - Math.abs(2 * r - 7) - Math.abs(2 * c - 7);

          let value = VALUE[type];

          if (type === "p") value += (white ? 6 - r : r - 1) * 8;
          if (type === "n" || type === "b") value += center * 5;

          score += white ? value : -value;
        }

        return s.turn === "w" ? score : -score;
      }

      function moveScore(s, m) {
        const victim = m.ep ? 100 : VALUE[(s.b[m.t] || "").toLowerCase()] || 0;
        const attacker = VALUE[s.b[m.f].toLowerCase()] || 0;

        return victim * 10 - attacker / 10 + (m.promo ? 800 : 0);
      }

      function ordered(s, moves) {
        return moves.sort((a, b) => moveScore(s, b) - moveScore(s, a));
      }

      function search(s, depth, alpha, beta) {
        const moves = legal(s);

        if (!moves.length) return inCheck(s) ? -100000 - depth : 0;
        if (s.half >= 100) return 0;
        if (depth <= 0) return evaluate(s);

        let best = -Infinity;

        for (const m of ordered(s, moves)) {
          const score = -search(apply(s, m), depth - 1, -beta, -alpha);

          best = Math.max(best, score);
          alpha = Math.max(alpha, score);

          if (alpha >= beta) break;
        }

        return best;
      }

      function bestMove(s, depth) {
        const moves = ordered(s, legal(s));
        let best = null;
        let bestValue = -Infinity;

        for (const m of moves) {
          const value =
            -search(apply(s, m), depth - 1, -Infinity, Infinity) +
            Math.random() * (depth === 1 ? 20 : 2);

          if (value > bestValue) {
            bestValue = value;
            best = m;
          }
        }

        return best;
      }

      let history = [];
      let selected = -1;
      let flipped = false;
      let busy = false;
      let gameOver = false;
      let generation = 0;
      let pendingPromotion = null;

      const current = () => history[history.length - 1].s;

      function humanColor() {
        return $("mode").value === "2" ? null : $("mode").value;
      }

      function humanTurn() {
        const color = humanColor();
        return color === null || current().turn === color;
      }

      function render() {
        const s = current();
        const moves = legal(s);
        const checked = inCheck(s);
        const white = s.turn === "w";
        const targets = new Set(
          moves.filter((m) => m.f === selected).map((m) => m.t),
        );

        const last = history[history.length - 1].m;
        const kingSq = checked ? s.b.indexOf(white ? "K" : "k") : -1;

        let html = "";

        for (let k = 0; k < 64; k++) {
          const i = flipped ? 63 - k : k;
          const r = Math.floor(i / 8);
          const c = i % 8;
          const p = s.b[i];

          let cls = "sq " + ((r + c) % 2 === 0 ? "l" : "d");

          if (i === selected) cls += " sel";
          if (last && (i === last.f || i === last.t)) cls += " last";

          if (targets.has(i)) {
            const capture =
              !!s.b[i] ||
              (i === s.ep &&
                s.b[selected] &&
                s.b[selected].toLowerCase() === "p");

            cls += capture ? " hint cap" : " hint";
          }

          if (i === kingSq) cls += " chk";

          html += `<div class="${cls}" data-i="${i}">`;

          if (c === 0) {
            html += `<span class="co r">${8 - r}</span>`;
          }

          if (r === 7) {
            html += `<span class="co f">${FILES[c]}</span>`;
          }

          if (p) {
            html += `<span class="pe ${isWhite(p) ? "pw" : "pb"}">${GLYPH[p]}</span>`;
          }

          html += "</div>";
        }

        $("board").innerHTML = html;

        let status = "";

        if (!moves.length) {
          gameOver = true;
          status = checked
            ? `Skakmat! ${white ? "Hitam" : "Putih"} menang.`
            : "Remis (pat).";
        } else if (s.half >= 100) {
          gameOver = true;
          status = "Remis (aturan 50 langkah).";
        } else {
          gameOver = false;
          status =
            `Giliran ${white ? "Putih" : "Hitam"}` +
            (checked ? " - Skak!" : "") +
            (busy ? " (komputer berpikir...)" : "");
        }

        $("status").textContent = status;

        const notation = history.slice(1).map((h, i) => {
          const number = Math.floor(i / 2) + 1;
          return i % 2 === 0 ? `${number}. ${h.san}` : h.san;
        });

        $("moves").textContent = notation.length
          ? "Langkah: " + notation.join(" ")
          : "Langkah: belum ada.";
      }

      function moveNotation(s, m) {
        if (m.castle) return m.t % 8 === 6 ? "O-O" : "O-O-O";

        const p = s.b[m.f];
        const capture = !!s.b[m.t] || m.ep;

        return (
          (p.toLowerCase() === "p" ? "" : p.toUpperCase()) +
          (capture ? "x" : "-") +
          squareName(m.t) +
          (m.promo ? "=" + m.promo.toUpperCase() : "")
        );
      }

      function doMove(m) {
        if (!m) return;

        const s = current();
        const san = moveNotation(s, m);
        const next = apply(s, m);

        history.push({ s: next, m, san });
        selected = -1;

        render();
        maybeAI();
      }

      function maybeAI() {
        if (gameOver || humanTurn() || busy) return;

        busy = true;
        const token = ++generation;
        render();

        const depth = Number($("lvl").value);

        setTimeout(() => {
          if (token !== generation || gameOver) return;

          const m = bestMove(current(), depth);

          busy = false;
          if (m) {
            doMove(m);
          } else {
            render();
          }
        }, 60);
      }

      function clickSquare(i) {
        if (gameOver || busy || !humanTurn() || pendingPromotion) return;

        const s = current();
        const moves = legal(s);

        if (selected >= 0) {
          const candidates = moves.filter((m) => m.f === selected && m.t === i);

          if (candidates.length) {
            if (candidates.some((m) => m.promo)) {
              pendingPromotion = candidates;
              const white = s.turn === "w";

              $("pbtns").innerHTML = ["q", "r", "b", "n"]
                .map(
                  (q) =>
                    `<button data-q="${q}" aria-label="${q}">${
                      GLYPH[white ? q.toUpperCase() : q]
                    }</button>`,
                )
                .join("");

              $("promo").classList.add("on");
              return;
            }

            doMove(candidates[0]);
            return;
          }
        }

        const p = s.b[i];
        selected = p && isWhite(p) === (s.turn === "w") ? i : -1;
        render();
      }

      function newGame() {
        generation++;
        busy = false;
        gameOver = false;
        selected = -1;
        pendingPromotion = null;
        $("promo").classList.remove("on");

        history = [{ s: init(), m: null, san: "" }];
        flipped = $("mode").value === "b";

        render();
        maybeAI();
      }

      $("board").addEventListener("click", (e) => {
        const square = e.target.closest(".sq");
        if (square) clickSquare(Number(square.dataset.i));
      });

      $("pbtns").addEventListener("click", (e) => {
        const button = e.target.closest("button");
        if (!button || !pendingPromotion) return;

        const move = pendingPromotion.find((m) => m.promo === button.dataset.q);
        pendingPromotion = null;
        $("promo").classList.remove("on");

        if (move) doMove(move);
      });

      $("new").addEventListener("click", newGame);
      $("mode").addEventListener("change", newGame);
      $("lvl").addEventListener("change", () => {
        if (!humanTurn() && !gameOver && !busy) maybeAI();
      });

      $("flip").addEventListener("click", () => {
        flipped = !flipped;
        render();
      });

      $("undo").addEventListener("click", () => {
        if (history.length < 2) return;

        generation++;
        busy = false;
        pendingPromotion = null;
        $("promo").classList.remove("on");

        history.pop();

        if (humanColor() !== null && history.length > 1 && !humanTurn()) {
          history.pop();
        }

        selected = -1;
        render();
        maybeAI();
      });

      newGame();
    </script>
  </body>
</html>