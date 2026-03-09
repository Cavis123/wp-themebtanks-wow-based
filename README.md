# wp-themebtanks-wow-based
<img width="1912" height="903" alt="{9659A08B-1021-4358-8013-8A1B38034BF0}" src="https://github.com/user-attachments/assets/09015dc5-3c90-4fbc-8552-a1867ef0d48b" />
<img width="1565" height="902" alt="{8DC40D8E-E200-47A7-B7B7-A177D22BFDF5}" src="https://github.com/user-attachments/assets/e3769029-e04c-475b-907f-7c660addbfe1" />
<img width="1565" height="907" alt="{34CEBFEA-B3AA-41F6-AE78-E10496FEE558}" src="https://github.com/user-attachments/assets/fe1eeb75-b25d-4148-b380-866a6d4ac046" />
<img width="1383" height="895" alt="{4CEBDD00-6DAE-4C41-9E46-7705FE90A5E7}" src="https://github.com/user-attachments/assets/484539c2-d438-4776-96e9-ba218e7602a4" />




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
