# wp-themebtanks-wow-based
BattleTanks WoW based Portal Theme for btanks.net comunity This theme has been upgraded to make the site easier to manage from WordPress and more polished visually, while keeping the original BTanks structure and live ranking workflow.
BattleTanks WoW Portal Theme Update Summary
This theme has been upgraded to make the site easier to manage from WordPress and more polished visually, while keeping the original BTanks structure and live ranking workflow.

What was implemented
Full custom WordPress theme structure with reusable template parts.
Responsive multi-level navigation (desktop + mobile), including submenu handling.
Home modules preserved and improved:
Hero
More Info
Seasons
Download
Ranking
Updates
Seasons support with a custom post type and editable season meta fields.
Live ranking integration from API endpoint.
Top 5 hero ladder + full sortable ranking table.
Visual redesign of menu/submenus with better spacing, contrast, and mobile consistency.
New ELO tier system for ranking:
Player name color by ELO range
ELO value color by ELO range
Optional icon per ELO tier
Works in both table and Top 5 panel
What can be edited from WordPress Customizer
BTanks Settings
Ranking API endpoint URL
BTanks Ranking Tiers (new)
Enable/disable ELO tiers
Fallback color when no tier matches
Tier rules via textarea (one line per tier):
Label|MinELO|MaxELO|#Color|IconURL
Example: Titan|2500||#ff4f4f|https://your-site.com/wp-content/uploads/titan.png
BTanks Home (Landing)
Hero background image, title, subtitle
Hero button labels + links (supports URL or #anchor)
Section titles/subtitles (More, Seasons, Download, Ranking, Updates)
Section visibility toggles
Section ordering
Seasons background image
Download banner image + text lines
Buttons alignment
Max container width
Section spacing
Panel style (Glow / Glass / Flat)
Long text fields for More section and Info cards
Slideshow enable + up to 5 images + interval
Download paragraph
Primary button color style
What is editable from WordPress admin (outside Customizer)
Appearance > Menus:
Full primary navigation structure and nesting
Seasons post type:
Season content and custom meta blocks
Pages/Posts:
Standard content updates and shortcode usage ([btanks_ranking])
Technical notes
Ranking script receives live tier config from Customizer and applies styling dynamically.
Icons and color logic are centralized, so no hardcoded JS edits are needed for tier changes.
Theme assets are versioned by file modification time for cache busting.
Latest styling additions
Menu/submenu visual refresh in style.css
Ranking tier logic + rendering in assets/js/ranking.js
Customizer tier controls + sanitization in functions.php
