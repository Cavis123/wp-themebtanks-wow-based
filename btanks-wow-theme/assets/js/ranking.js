const BTANKS_ENDPOINT = (window.BTANKS_RANKING_ENDPOINT || "");
const BTANKS_RANKING_THEME = (window.BTANKS_RANKING_THEME || {});

const RANKING_API_URL = (BTANKS_ENDPOINT && BTANKS_ENDPOINT.trim().length)
  ? BTANKS_ENDPOINT
  : "https://firefly-ranking-worker.gabriel-f0d.workers.dev/ranking/latest";
const BT_VISIBLE_ROWS = 15;

let BT_TOP50 = [];
let currentSort = {
  column: "rank",
  asc: true,
  expanded: false,
  query: "",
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

function getFilteredRows() {
  const query = String(currentSort.query || "").trim().toLowerCase();
  if (!query) return BT_TOP50;

  return BT_TOP50.filter((row) =>
    String(row.player || "").toLowerCase().includes(query)
  );
}

function renderRankingTable(limit, rows = BT_TOP50) {
  const tbody = document.querySelector("#ranking-table tbody");
  if (!tbody) return;

  tbody.innerHTML = "";

  if (!rows.length) {
    const tr = document.createElement("tr");
    const td = document.createElement("td");
    td.colSpan = 13;
    td.textContent = currentSort.query ? "No players match your search." : "No ranking data available.";
    tr.appendChild(td);
    tbody.appendChild(tr);
    return;
  }

  rows.slice(0, limit).forEach((row) => {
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

function renderTop5(rows = BT_TOP50) {
  const box = document.getElementById("btanks-top5");
  if (!box) return;
  box.innerHTML = "";

  const top = rows.slice(0, 5);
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

  const filteredRows = getFilteredRows();
  const limit = currentSort.expanded ? filteredRows.length : BT_VISIBLE_ROWS;
  renderRankingTable(limit, filteredRows);
  renderTop5(filteredRows);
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

function averageFromTotals(total, games) {
  const totalNum = safeNumber(total, null);
  const gamesNum = safeNumber(games, null);
  if (totalNum === null || gamesNum === null || gamesNum <= 0) return null;
  return totalNum / gamesNum;
}

function computeWinRatePercent(entryLike) {
  const explicit = safeNumber(entryLike.win_rate, null);
  if (explicit !== null) return explicit;

  const wins = safeNumber(entryLike.wins, safeNumber(entryLike.wins_count, 0));
  const losses = safeNumber(entryLike.losses, safeNumber(entryLike.losses_count, 0));
  const leaves = safeNumber(entryLike.leaves, safeNumber(entryLike.leaves_count, 0));
  const games = safeNumber(entryLike.games_count, null);

  let denominator = wins + losses;
  if (denominator <= 0 && games !== null && games > 0) {
    denominator = games;
  } else if (games !== null && games > denominator) {
    denominator = games;
  } else if (denominator <= 0 && leaves > 0) {
    denominator = wins + losses + leaves;
  }

  if (denominator <= 0) return null;
  return (wins / denominator) * 100;
}

function normalizeEntry(entryLike, fallbackRank) {
  const gamesCount = safeNumber(entryLike.games_count, null);
  const killsAvg = safeNumber(entryLike.kills_avg, averageFromTotals(entryLike.kills_total, gamesCount));
  const deathsAvg = safeNumber(entryLike.deaths_avg, averageFromTotals(entryLike.deaths_total, gamesCount));
  const assistsAvg = safeNumber(entryLike.assists_avg, averageFromTotals(entryLike.assists_total, gamesCount));
  const supportAvg = safeNumber(entryLike.support_avg, averageFromTotals(entryLike.support_total, gamesCount));
  const performAvg = safeNumber(
    entryLike.perform_avg,
    safeNumber(entryLike.performance_avg, averageFromTotals(entryLike.performance_total, gamesCount))
  );

  const kdsFromAvg = (killsAvg !== null && supportAvg !== null && deathsAvg !== null && deathsAvg > 0)
    ? ((killsAvg + supportAvg) / deathsAvg)
    : null;
  let kds = kdsFromAvg;

  if (kds === null) {
    const killsTotal = safeNumber(entryLike.kills_total, null);
    const supportTotal = safeNumber(entryLike.support_total, null);
    const deathsTotal = safeNumber(entryLike.deaths_total, null);
    if (killsTotal !== null && supportTotal !== null && deathsTotal !== null && deathsTotal > 0) {
      kds = (killsTotal + supportTotal) / deathsTotal;
    }
  }

  // Legacy fallback: if totals/avg are missing.
  if (kds === null) {
    kds = safeNumber(entryLike.kds_rate, null);
  }
  if (kds === null) {
    kds = safeNumber(entryLike.kdr, null);
  }

  const winRateNumeric = computeWinRatePercent(entryLike);
  const resolvedRank = safeNumber(entryLike.rank, safeNumber(fallbackRank, null));

  const row = {
    rank: resolvedRank,
    player: entryLike.player || entryLike.battletag || entryLike.name || "-",
    elo: safeNumber(entryLike.elo, safeNumber(entryLike.rating, safeNumber(entryLike.mmr, null))),
    winRate: formatPercent(winRateNumeric, 2),
    wins: safeNumber(entryLike.wins, safeNumber(entryLike.wins_count, 0)),
    losses: safeNumber(entryLike.losses, safeNumber(entryLike.losses_count, 0)),
    leaves: safeNumber(entryLike.leaves, safeNumber(entryLike.leaves_count, safeNumber(entryLike.kicked_count, 0))),
    kds: kds,
    killsAvg: killsAvg,
    deathsAvg: deathsAvg,
    assistsAvg: assistsAvg,
    supportAvg: supportAvg,
    performAvg: performAvg,
    raw: entryLike.raw || "",
  };

  // Optional debug: set window.BTANKS_DEBUG_KDS = true in devtools
  if (typeof window !== "undefined" && window.BTANKS_DEBUG_KDS) {
    console.debug("[BTANKS KDS]", {
      player: row.player,
      api_kdr: entryLike.kdr,
      api_kds_rate: entryLike.kds_rate,
      kills_avg: entryLike.kills_avg,
      deaths_avg: entryLike.deaths_avg,
      support_avg: entryLike.support_avg,
      computed_kills_plus_support_div_deaths_avg: kdsFromAvg,
      rendered_kds: row.kds,
      rendered_kds_2dp: formatNumber(row.kds, 2),
    });
  }

  return row;
}

function normalizeEntries(rawEntries) {
  const source = Array.isArray(rawEntries) ? rawEntries : [];
  const normalized = source
    .map((entry, index) => normalizeEntry(entry || {}, index + 1))
    .filter((row) => row.player && row.player !== "-" && row.elo !== null);

  if (!normalized.length) return [];

  const hasExplicitRank = normalized.some((row) => safeNumber(row.rank, null) !== null);

  if (!hasExplicitRank) {
    normalized.sort((a, b) => {
      const ae = safeNumber(a.elo, -Infinity);
      const be = safeNumber(b.elo, -Infinity);
      return be - ae;
    });
    normalized.forEach((row, index) => {
      row.rank = index + 1;
    });
    return normalized;
  }

  normalized.sort((a, b) => {
    const ar = safeNumber(a.rank, Number.MAX_SAFE_INTEGER);
    const br = safeNumber(b.rank, Number.MAX_SAFE_INTEGER);
    if (ar !== br) return ar - br;
    const ae = safeNumber(a.elo, -Infinity);
    const be = safeNumber(b.elo, -Infinity);
    return be - ae;
  });

  normalized.forEach((row, index) => {
    if (safeNumber(row.rank, null) === null) {
      row.rank = index + 1;
    }
  });

  return normalized;
}

function extractEntriesFromPayload(data) {
  const topEntries = Array.isArray(data?.entries) ? data.entries : [];
  if (topEntries.length) return topEntries;

  const payload = data && typeof data === "object" ? data.payload : null;
  const payloadEntries = Array.isArray(payload?.entries) ? payload.entries : [];
  if (payloadEntries.length) return payloadEntries;

  const seasonStats = Array.isArray(payload?.datasets?.firefly_SeasonUserStats)
    ? payload.datasets.firefly_SeasonUserStats
    : [];
  if (seasonStats.length) return seasonStats;

  return [];
}

function extractUpdatedAt(data) {
  const payload = data && typeof data === "object" ? data.payload : null;
  return (
    data?.updated_at_human ||
    data?.updated_at ||
    payload?.updated_at_human ||
    payload?.updated_at ||
    data?.generated_at ||
    ""
  );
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
    const entries = extractEntriesFromPayload(data);

    if (lastUpdateEl) {
      const updatedAtHuman = extractUpdatedAt(data);
      lastUpdateEl.textContent = updatedAtHuman
        ? `Last update: ${updatedAtHuman}`
        : "Last update: unknown";
    }

    const hasExplicitRank = entries.some((entry) => safeNumber(entry?.rank, null) !== null);
    BT_TOP50 = normalizeEntries(entries);

    currentSort.column = hasExplicitRank ? "rank" : "elo";
    currentSort.asc = hasExplicitRank ? true : false;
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
  renderRankingTable(BT_VISIBLE_ROWS, getFilteredRows());

  toggleBtn.addEventListener("click", () => {
    currentSort.expanded = !currentSort.expanded;
    toggleBtn.setAttribute("aria-expanded", currentSort.expanded ? "true" : "false");
    const filteredRows = getFilteredRows();
    if (currentSort.expanded) {
      renderRankingTable(filteredRows.length, filteredRows);
      toggleBtn.textContent = "See less";
    } else {
      renderRankingTable(BT_VISIBLE_ROWS, filteredRows);
      toggleBtn.textContent = "See more";
    }
  });
}

function initPlayerSearch() {
  const input = document.getElementById("ranking-player-search");
  if (!input) return;

  input.addEventListener("input", () => {
    currentSort.query = input.value || "";
    currentSort.expanded = false;

    const toggleBtn = document.getElementById("ranking-toggle");
    if (toggleBtn) {
      toggleBtn.textContent = "See more";
      toggleBtn.setAttribute("aria-expanded", "false");
    }

    applySort();
  });
}

document.addEventListener("DOMContentLoaded", () => {
  const table = document.getElementById("ranking-table");
  if (!table) return;

  initSorting();
  initRankingToggle();
  initPlayerSearch();
  loadRankingFromApi();
});
