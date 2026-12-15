#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""Petyar planning consistency checker (docs only; no product code required).

Checks:
  1. Task IDs are contiguous per phase (Pxx-T001..Tnnn).
  2. Every dependency referenced in a task document exists.
  3. Every TEST-* id referenced in docs is defined in a phase tests file; no duplicate test ids.
  4. Every FR-001..FR-027 is linked to at least one task and at least one test.
  5. Every phase folder contains the 10 standard phase documents and tasks/tests files.

Exit code 0 = all checks passed.
"""
import re, sys, collections
from pathlib import Path

ROOT = Path(__file__).resolve().parents[2]
PHASES = ROOT / 'docs' / '07-phases'
DOCS = ROOT / 'docs'

errors = []
warnings = []

def read(p): return p.read_text(encoding='utf-8')

# 1. collect tasks
tasks = {}
for ph in sorted(PHASES.glob('P*')):
    td = ph / 'tasks'
    if not td.exists():
        continue
    ids = sorted(f.stem for f in td.glob('*.md'))
    prefix = ph.name.split('-')[0]
    nums = [int(i.split('-T')[1]) for i in ids]
    if nums != list(range(1, len(nums) + 1)):
        errors.append(f'non-contiguous task ids in {ph.name}: {nums}')
    tasks[prefix] = set(ids)

# 2. dependencies
for ph in sorted(PHASES.glob('P*')):
    td = ph / 'tasks'
    if not td.exists():
        continue
    for f in td.glob('*.md'):
        txt = read(f)
        if '## 6. Dependencies' not in txt:
            errors.append(f'{f.name}: missing Dependencies section'); continue
        sec = txt.split('## 6. Dependencies')[1].split('## 7.')[0]
        for dep in re.findall(r'`(P\d+-T\d+)`', sec):
            pref = dep.split('-')[0]
            if dep not in tasks.get(pref, set()):
                errors.append(f'{f.name}: unknown dependency {dep}')

# 3. tests
defined_tests = {}
for f in sorted(PHASES.glob('P*/tests/*-TESTS.md')):
    for m in re.findall(r'^## (TEST-[A-Z0-9-]+)$', read(f), re.M):
        if m in defined_tests:
            errors.append(f'duplicate test id {m}: {defined_tests[m]} and {f.name}')
        defined_tests[m] = f.name

ref_re = re.compile(r'\bTEST-[A-Z]+(?:-[A-Z]+)*-\d+[A-Z]?\b')
for f in DOCS.rglob('*.md'):
    for m in ref_re.findall(read(f)):
        if m not in defined_tests:
            errors.append(f'undefined test reference {m} in {f.relative_to(ROOT)}')

# 4. FR coverage
fr_tasks = collections.defaultdict(set); fr_tests = collections.defaultdict(set)
for ph in sorted(PHASES.glob('P*')):
    td = ph / 'tasks'
    if not td.exists(): continue
    for f in td.glob('*.md'):
        txt = read(f)
        fr_sec = txt.split('## 5. Related Requirements')[1].split('## 6.')[0]
        frs = set(re.findall(r'FR-\d{3}', fr_sec))
        for m in re.finditer(r'FR-(\d{3})(?:\.\.|…)(?:FR-)?(\d{3})', fr_sec):
            for n in range(int(m.group(1)), int(m.group(2)) + 1):
                frs.add(f'FR-{n:03d}')
        tsec = txt.split('## 16. Test Cases')[1].split('## 17.')[0]
        tids = re.findall(r'\| `(TEST-[A-Z0-9-]+)` \|', tsec)
        for fr in frs:
            fr_tasks[fr].add(f.stem); fr_tests[fr].update(tids)
for i in range(1, 28):
    fr = f'FR-{i:03d}'
    if not fr_tasks.get(fr):
        errors.append(f'{fr}: no task linked')
    if not fr_tests.get(fr):
        errors.append(f'{fr}: no test linked')

# 5. phase folder structure
std = ['PHASE_OVERVIEW.md','PHASE_OBJECTIVES.md','PHASE_REQUIREMENTS.md','PHASE_DEPENDENCIES.md','PHASE_TEST_PLAN.md',
       'PHASE_ACCEPTANCE_CRITERIA.md','PHASE_CHECKLIST.md','PHASE_PROGRESS.md','PHASE_REVIEW.md','PHASE_COMPLETION_REPORT.md']
for ph in sorted(PHASES.glob('P*')):
    for name in std:
        if not (ph / name).exists():
            errors.append(f'{ph.name}: missing {name}')
    for tid in tasks.get(ph.name.split('-')[0], set()):
        if not (ph / 'tests' / f'{tid}-TESTS.md').exists():
            errors.append(f'{ph.name}: missing tests doc for {tid}')

print(f'tasks: {sum(len(v) for v in tasks.values())}')
print(f'tests defined: {len(defined_tests)}')
print(f'FRs covered: {sum(1 for i in range(1,28) if fr_tasks.get(f"FR-{i:03d}") and fr_tests.get(f"FR-{i:03d}"))}/27')
print(f'errors: {len(errors)}')
for e in errors[:50]: print('  ERROR:', e)
if warnings:
    for w in warnings[:20]: print('  WARN:', w)
sys.exit(1 if errors else 0)
