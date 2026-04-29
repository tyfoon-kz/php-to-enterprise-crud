# Homework 14-09 Reference: Deployment Checklist

Scope: deployment and operations checklist only. No Filament/admin code from Module 15 is included.

## Verification

```bash
cat docs/deployment-checklist.md
cat deploy/supervisor-product-nsi-queue.conf
cat deploy/release-commands.sh
grep -n "npm install" docs/deployment-checklist.md deploy/release-commands.sh
grep -n "npm run build" docs/deployment-checklist.md deploy/release-commands.sh
```
