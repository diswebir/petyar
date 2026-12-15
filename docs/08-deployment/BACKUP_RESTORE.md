# Backup & Restore Runbook (planned)

Specify archive contents/versioned manifest/checksum, encryption, recovery-key custody, retention and local protected destination. Restore only in isolated environment: capture pre-restore state, verify archive/version/checksum, decrypt via separately held key, restore DB/files, verify invariants/counts and record operator/time/result. Production restore requires explicit confirmation and pre-restore backup. Do not claim tested absent evidence.
