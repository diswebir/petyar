# Dependency Map

P00 discovery → P01 architecture → P02 database and P03 UI/UX (parallel after scope) → P04 foundation/hosting proof → P05 authentication → P06 settings → P07 customers → P08 pets and P09 doctors → P10 schedules/calendar → P11 booking → P12 medical → P13 doctor panel + P14 customer panel → P15 dashboard → P16 monitoring → P17 reporting; P18 backup/restore builds after schema/files stabilize → P19 QA/regression → P20 installer/release.

Security/audit primitives begin with P05/P06, not only P16. Booking requires P10 schedule and P05 authorization. Owner decisions and actual hosting proof gate P04. QA is continuous; P20 cannot mask failures.
