
const RANKING_API_URL = "https://battle-tanks-ranking-api.gabriel-f0d.workers.dev/ranking/latest";
const BT_VISIBLE_ROWS = 15;

let BT_TOP50 = [];
let currentSort = {
  column: "rank",
  asc: true,
  expanded: false,
};

function safeNumber(value, fallback = null) {
  if (value === null || value === undefined) return fallback;
  const n = Number(value);
  return Number.isNaN(n) ? fallback : n;
}

function formatNumber(value, decimals = 2) {
  const n = safeNumber(value);
  if (n === null) return "-";
  return n.toFixed(decimals);
}

function formatPercent(value, decimals = 2) {
  const n = safeNumber(value);
  if (n === null) return "-";
  return n.toFixed(decimals) + " %";
}

function renderRankingTable(limit) {
  const tbody = document.querySelector("#ranking-table tbody");
  if (!tbody) return;

  tbody.innerHTML = "";

  if (!BT_TOP50.length) {
    const tr = document.createElement("tr");
    const td = document.createElement("td");
    td.colSpan = 13;
    td.textContent = "No ranking data available.";
    tr.appendChild(td);
    tbody.appendChild(tr);
    return;
  }

  BT_TOP50.slice(0, limit).forEach((row) => {
    const tr = document.createElement("tr");
    tr.innerHTML = `
      <td>${row.rank}</td>
      <td>${row.player}</td>
      <td>${formatNumber(row.elo, 2)}</td>
      <td>${row.winRate}</td>
      <td>${row.wins}</td>
      <td>${row.losses}</td>
      <td>${row.leaves}</td>
      <td>${formatNumber(row.kds, 2)}</td>
      <td>${formatNumber(row.killsAvg, 2)}</td>
      <td>${formatNumber(row.deathsAvg, 2)}</td>
      <td>${formatNumber(row.assistsAvg, 2)}</td>
      <td>${formatNumber(row.supportAvg, 2)}</td>
      <td>${formatNumber(row.performAvg, 2)}</td>
    `;
    tbody.appendChild(tr);
  });
}

function applySort() {
  if (!currentSort.column) return;

  const column = currentSort.column;

  BT_TOP50.sort((a, b) => {
    const av = a[column];
    const bv = b[column];

    // Sort strings alphabetically
    if (typeof av === "string" || typeof bv === "string") {
      const as = av == null ? "" : String(av);
      const bs = bv == null ? "" : String(bv);
      return currentSort.asc ? as.localeCompare(bs) : bs.localeCompare(as);
    }

    const an = safeNumber(av, 0);
    const bn = safeNumber(bv, 0);

    if (an < bn) return currentSort.asc ? -1 : 1;
    if (an > bn) return currentSort.asc ? 1 : -1;
    return 0;
  });

  const limit = currentSort.expanded ? BT_TOP50.length : BT_VISIBLE_ROWS;
  renderRankingTable(limit);
}

function initSorting() {
  const table = document.getElementById("ranking-table");
  if (!table) return;

  const headers = table.querySelectorAll("th");
  const keyMap = {
    "Rank": "rank",
    "Player": "player",
    "ELO": "elo",
    "Win Rate": "winRate",
    "Wins": "wins",
    "Losses": "losses",
    "Leaves": "leaves",
    "KDS": "kds",
    "Kills Ø": "killsAvg",
    "Deaths Ø": "deathsAvg",
    "Assists Ø": "assistsAvg",
    "Support Ø": "supportAvg",
    "Perform Ø": "performAvg",
  };

  headers.forEach((th) => {
    const text = th.textContent.trim();
    const key = keyMap[text];
    if (!key) return;

    th.style.cursor = "pointer";
    th.addEventListener("click", () => {
      if (currentSort.column === key) {
        currentSort.asc = !currentSort.asc;
      } else {
        currentSort.column = key;
        currentSort.asc = false; // default: highest first
      }
      applySort();
    });
  });
}

async function loadRankingFromApi() {
  const lastUpdateEl = document.getElementById("ranking-last-update");

  try {
    if (lastUpdateEl) {
      lastUpdateEl.textContent = "Loading ranking...";
    }

    const res = await fetch(RANKING_API_URL, { method: "GET" });
    if (!res.ok) {
      const msg = `Error loading ranking (${res.status})`;
      console.error(msg);
      if (lastUpdateEl) lastUpdateEl.textContent = msg;
      return;
    }

    const data = await res.json();
    const entries = Array.isArray(data.entries) ? data.entries : [];

    if (lastUpdateEl) {
      const updatedAtHuman = data.updated_at_human || data.updated_at || "";
      lastUpdateEl.textContent = updatedAtHuman
        ? `Last update: ${updatedAtHuman}`
        : "Last update: unknown";
    }

    BT_TOP50 = entries.map((e) => {
      const winRateNumeric = safeNumber(e.win_rate);
      return {
        rank: e.rank,
        player: e.player,
        elo: safeNumber(e.elo),
        winRate: winRateNumeric === null ? "-" : `${winRateNumeric.toFixed(2)} %`,
        wins: e.wins ?? 0,
        losses: e.losses ?? 0,
        leaves: e.leaves ?? 0,
        kds: safeNumber(e.kds_rate),
        killsAvg: safeNumber(e.kills_avg),
        deathsAvg: safeNumber(e.deaths_avg),
        assistsAvg: safeNumber(e.assists_avg),
        supportAvg: safeNumber(e.support_avg),
        performAvg: safeNumber(e.perform_avg),
        raw: e.raw || "",
      };
    });

    // Default: sort by rank ascending
    currentSort.column = "rank";
    currentSort.asc = true;
    applySort();
  } catch (err) {
    console.error("Error loading ranking:", err);
    if (lastUpdateEl) {
      lastUpdateEl.textContent = "Error loading ranking.";
    }
  }
}

function initRankingToggle() {
  const toggleBtn = document.getElementById("ranking-toggle");
  if (!toggleBtn) return;

  currentSort.expanded = false;
  renderRankingTable(BT_VISIBLE_ROWS);

  toggleBtn.addEventListener("click", () => {
    currentSort.expanded = !currentSort.expanded;
    if (currentSort.expanded) {
      renderRankingTable(BT_TOP50.length);
      toggleBtn.textContent = "See less";
    } else {
      renderRankingTable(BT_VISIBLE_ROWS);
      toggleBtn.textContent = "See more";
    }
  });
}

document.addEventListener("DOMContentLoaded", () => {
  const table = document.getElementById("ranking-table");
  if (!table) return;

  initSorting();
  initRankingToggle();
  loadRankingFromApi();
});
