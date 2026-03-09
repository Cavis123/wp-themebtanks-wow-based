const BTANKS_ENDPOINT = (window.BTANKS_RANKING_ENDPOINT || "");
const BTANKS_RANKING_THEME = (window.BTANKS_RANKING_THEME || {});

const RANKING_API_URL = (BTANKS_ENDPOINT && BTANKS_ENDPOINT.trim().length)
  ? BTANKS_ENDPOINT
  : "https://battle-tanks-ranking-api.gabriel-f0d.workers.dev/ranking/latest";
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

function normalizeColor(value) {
  const color = (value == null) ? "" : String(value).trim();
  if (!color) return "";
  if (/^#[0-9a-fA-F]{6}$/.test(color) || /^#[0-9a-fA-F]{3}$/.test(color)) {
    return color;
  }
  return "";
}

function normalizeTierConfig(rawConfig) {
  const enabled = rawConfig.enabled !== false;
  const defaultColor = normalizeColor(rawConfig.defaultColor) || "#f2d28d";
  const tiersRaw = Array.isArray(rawConfig.tiers) ? rawConfig.tiers : [];

  const tiers = tiersRaw
    .map((tier, idx) => {
      let min = safeNumber(tier.min, null);
      let max = safeNumber(tier.max, null);
      if (min === null) return null;

      if (max !== null && max < min) {
        const tmp = max;
        max = min;
        min = tmp;
      }

      const label = (tier.label == null || String(tier.label).trim() === "")
        ? `Tier ${idx + 1}`
        : String(tier.label).trim();

      return {
        label: label,
        min: min,
        max: max,
        color: normalizeColor(tier.color) || defaultColor,
        icon: (tier.icon == null) ? "" : String(tier.icon).trim(),
      };
    })
    .filter(Boolean)
    .sort((a, b) => b.min - a.min);

  return {
    enabled: enabled,
    defaultColor: defaultColor,
    tiers: tiers,
  };
}

const BT_TIER_CONFIG = normalizeTierConfig(BTANKS_RANKING_THEME);

function getTierByElo(elo) {
  if (!BT_TIER_CONFIG.enabled) return null;

  const value = safeNumber(elo, null);
  if (value === null) return null;

  for (const tier of BT_TIER_CONFIG.tiers) {
    const matchesMin = value >= tier.min;
    const matchesMax = (tier.max === null) ? true : value <= tier.max;
    if (matchesMin && matchesMax) {
      return tier;
    }
  }

  return null;
}

function getTierColor(tier) {
  if (tier && tier.color) return tier.color;
  return BT_TIER_CONFIG.defaultColor || "";
}

function createTierIcon(tier, className) {
  if (!tier || !tier.icon) return null;

  const img = document.createElement("img");
  img.className = className;
  img.src = tier.icon;
  img.alt = tier.label ? `${tier.label} icon` : "Tier icon";
  img.loading = "lazy";
  img.decoding = "async";
  return img;
}

function appendTextCell(tr, value, className) {
  const td = document.createElement("td");
  if (className) td.className = className;
  td.textContent = (value == null) ? "-" : String(value);
  tr.appendChild(td);
  return td;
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
    const tier = getTierByElo(row.elo);

    appendTextCell(tr, row.rank);

    const playerTd = document.createElement("td");
    playerTd.className = "ranking-player-cell";
    const playerWrap = document.createElement("span");
    playerWrap.className = "ranking-player-wrap";

    const icon = createTierIcon(tier, "ranking-tier-icon");
    if (icon) playerWrap.appendChild(icon);

    const playerName = document.createElement("span");
    playerName.className = "ranking-player-name";
    playerName.textContent = row.player || "-";
    const tierColor = getTierColor(tier);
    if (tierColor) playerName.style.color = tierColor;
    playerWrap.appendChild(playerName);
    if (tier && tier.label) {
      playerTd.title = tier.label;
    }

    playerTd.appendChild(playerWrap);
    tr.appendChild(playerTd);

    const eloTd = appendTextCell(tr, formatNumber(row.elo, 2), "ranking-elo-cell");
    if (tierColor) eloTd.style.color = tierColor;
    if (tier && tier.label) {
      eloTd.title = tier.label;
    }

    appendTextCell(tr, row.winRate);
    appendTextCell(tr, row.wins);
    appendTextCell(tr, row.losses);
    appendTextCell(tr, row.leaves);
    appendTextCell(tr, formatNumber(row.kds, 2));
    appendTextCell(tr, formatNumber(row.killsAvg, 2));
    appendTextCell(tr, formatNumber(row.deathsAvg, 2));
    appendTextCell(tr, formatNumber(row.assistsAvg, 2));
    appendTextCell(tr, formatNumber(row.supportAvg, 2));
    appendTextCell(tr, formatNumber(row.performAvg, 2));

    tbody.appendChild(tr);
  });
}

function renderTop5() {
  const box = document.getElementById("btanks-top5");
  if (!box) return;
  box.innerHTML = "";

  const top = BT_TOP50.slice(0, 5);
  if (!top.length) {
    box.innerHTML = '<div class="top5-item"><span class="top5-rank">-</span><span class="top5-name">No data</span><span class="top5-elo">-</span></div>';
    return;
  }

  top.forEach((row, index) => {
    const tier = getTierByElo(row.elo);
    const tierColor = getTierColor(tier);

    const item = document.createElement("div");
    item.className = "top5-item";
    if (tier && tier.label) {
      item.title = tier.label;
    }

    const rank = document.createElement("span");
    rank.className = "top5-rank";
    rank.textContent = String(index + 1);

    const name = document.createElement("span");
    name.className = "top5-name";

    const nameWrap = document.createElement("span");
    nameWrap.className = "top5-name-wrap";
    const icon = createTierIcon(tier, "top5-tier-icon");
    if (icon) nameWrap.appendChild(icon);

    const nameText = document.createElement("span");
    nameText.className = "top5-name-text";
    nameText.textContent = row.player || "-";
    if (tierColor) nameText.style.color = tierColor;
    nameWrap.appendChild(nameText);
    name.appendChild(nameWrap);

    const elo = document.createElement("span");
    elo.className = "top5-elo";
    elo.textContent = formatNumber(row.elo, 2);
    if (tierColor) elo.style.color = tierColor;

    item.appendChild(rank);
    item.appendChild(name);
    item.appendChild(elo);
    box.appendChild(item);
  });
}

function applySort() {
  if (!currentSort.column) return;

  const column = currentSort.column;

  BT_TOP50.sort((a, b) => {
    const av = a[column];
    const bv = b[column];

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
  renderTop5();
}

function initSorting() {
  const table = document.getElementById("ranking-table");
  if (!table) return;

  const headers = table.querySelectorAll("th");
  const keysByIndex = [
    "rank",
    "player",
    "elo",
    "winRate",
    "wins",
    "losses",
    "leaves",
    "kds",
    "killsAvg",
    "deathsAvg",
    "assistsAvg",
    "supportAvg",
    "performAvg",
  ];

  headers.forEach((th, index) => {
    const key = keysByIndex[index];
    if (!key) return;

    th.style.cursor = "pointer";
    th.addEventListener("click", () => {
      if (currentSort.column === key) {
        currentSort.asc = !currentSort.asc;
      } else {
        currentSort.column = key;
        currentSort.asc = false;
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
        winRate: formatPercent(winRateNumeric, 2),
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
    toggleBtn.setAttribute("aria-expanded", currentSort.expanded ? "true" : "false");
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
