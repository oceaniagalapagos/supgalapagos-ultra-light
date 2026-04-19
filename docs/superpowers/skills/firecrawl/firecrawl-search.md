---
name: firecrawl-search
description: |
  Search the web and optionally scrape results. Use this skill when the user wants to find websites, news, or articles on a topic without having a specific URL. Triggers on "search for", "look up", "find info about", or general research queries. Returns structured search results or full page content if --scrape is used.
allowed-tools:
  - Bash(firecrawl *)
  - Bash(npx firecrawl *)
---

# firecrawl search

Search the web and optionally scrape content from search results.

## When to use

- You don't have a specific URL and need to find sources
- You want to research a topic or find latest news
- Step 1 in the [workflow escalation pattern](firecrawl-cli): **search** → scrape → map → crawl → interact

## Quick start

```bash
# Basic search
firecrawl search "query" -o .firecrawl/search.json

# Search and scrape top 3 results
firecrawl search "query" --limit 3 --scrape -o .firecrawl/search-scraped.json

# Extract only URLs from search
firecrawl search "query" --json | jq -r '.data.web[].url'
```

## Options

| Option             | Description                                   |
| ------------------ | --------------------------------------------- |
| `--limit <n>`      | Max results (default: 5)                      |
| `--scrape`         | Scrape full content for each result           |
| `--json`           | Output as JSON                                |
| `-o, --output <p>` | Output file path                              |
| `--country <code>` | Country code for search                       |
| `--tbs <value>`    | Time filter (e.g., qdr:d for past day)        |

## Tips

- **`--scrape` fetches full content** — don't re-scrape URLs from search results. This saves credits and avoids redundant fetches.
- Always write results to `.firecrawl/` with `-o` to avoid context window bloat.
- Use `jq` to extract URLs or titles: `jq -r '.data.web[].url' .firecrawl/search.json`
- Naming convention: `.firecrawl/search-{query}.json` or `.firecrawl/search-{query}-scraped.json`

## See also

- [firecrawl-scrape](firecrawl-scrape.md) — scrape a specific URL
- [firecrawl-map](firecrawl-map.md) — discover URLs within a site
- [firecrawl-crawl](firecrawl-crawl.md) — bulk extract from a site
