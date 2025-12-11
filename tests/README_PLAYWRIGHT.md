Playwright smoke tests

Setup

1. Install Playwright (from project root):

```powershell
npm install -D @playwright/test
npx playwright install --with-deps
```

2. Run tests:

```powershell
npm run test:e2e
```

Notes
- These tests assume the app is available at `http://127.0.0.1:8000`. You can override by setting `BASE_URL` env var.
