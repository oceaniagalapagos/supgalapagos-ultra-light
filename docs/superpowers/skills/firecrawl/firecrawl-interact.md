---
name: firecrawl-interact
description: |
  Interact with a webpage using AI-powered browser actions. Use this skill when a page requires clicking buttons, filling forms, navigating through tabs, infinite scroll, or when simple scraping fails to capture hidden content. Triggers on "click the button", "fill out the form", "login to", "paginate", "scroll down", or "interact with the page".
allowed-tools:
  - Bash(firecrawl *)
  - Bash(npx firecrawl *)
---

# firecrawl interact

Interact with a webpage using AI-powered browser actions. Requires a scrape ID from a previous `firecrawl scrape` call.

## When to use

- Content is hidden behind clicks, tabs, or modals
- Form submission is required to see data
- Site uses infinite scroll or complex pagination
- You need to login to see content

## Quick start

```bash
# 1. Scrape the page first to start a session
firecrawl scrape "https://example.com" --profile my-session

# 2. Interact with the page
firecrawl interact --prompt "Click on the 'Login' button and wait for the modal"

# 3. Fill in data
firecrawl interact --prompt "Search for 'Firecrawl' in the input box and press Enter"

# 4. Extract data after interaction
firecrawl interact --prompt "Extract all the search results" -o .firecrawl/results.md
```

## Options

| Option             | Description                                     |
| ------------------ | ----------------------------------------------- |
| `--prompt <text>`  | AI prompt describing the interaction to perform |
| `--scrape-id <id>` | Target a specific scrape ID (defaults to last)  |
| `--profile <name>` | Persist browser state across scrapes            |
| `--no-save`        | Don't save browser state changes to profile     |
| `-o, --output <p>` | Output file path                                |

## Tips

- **Always scrape first** — `interact` requires an active browser session from a previous scrape.
- Use `--profile` to maintain authentication states across multiple commands.
- For parallel work, use `--scrape-id` to target specific browser sessions.
- Use `firecrawl interact stop` to close the browser session and free resources.

## See also

- [firecrawl-scrape](firecrawl-scrape.md) — try simple scraping first
- [firecrawl-agent](firecrawl-agent.md) — AI-powered autonomous extraction
