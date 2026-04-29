# Verification

```bash
git status --short
find public src scripts docs notes examples tests database -maxdepth 3 -type f | sort
git diff --check
```
