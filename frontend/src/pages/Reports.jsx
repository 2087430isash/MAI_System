import { useState } from 'react';
import { Button, Card, DataTable, PageHead, StatGrid, Tabs } from '../components/ui.jsx';
import { genresA, lostCases, members, otherSummaries, PENALTY_PER_PAGE, releasesBySong, reportStats, songsByBox } from '../data/sample.js';

const TABS = ['Music Catalog', 'Member List', 'Releases & Copies', 'Penalties'];

const catalogRows = genresA.map((g) => ({
  genre: `${g.no}  ${g.name}`,
  boxes: g.boxes.length,
  songs: Object.entries(songsByBox).filter(([k]) => k.startsWith(`${g.no}-`)).reduce((n, [, s]) => n + s.length, 0),
}));

const voiceRows = Object.entries(
  members.reduce((acc, m) => ({ ...acc, [m.voice]: (acc[m.voice] || 0) + 1 }), {}),
).map(([voice, count]) => ({ voice, count }));

const TABLES = {
  'Music Catalog': {
    title: 'Music Catalog · Section A Sacred',
    columns: [{ key: 'genre', label: 'Genre', className: 'strong' }, { key: 'boxes', label: 'Boxes' }, { key: 'songs', label: 'Songs (sample data)' }],
    rows: catalogRows, rowKey: 'genre',
  },
  'Member List': {
    title: 'Member List · by Voice Classification',
    columns: [{ key: 'voice', label: 'Voice Classification', className: 'strong' }, { key: 'count', label: 'Members (sample data)' }],
    rows: voiceRows, rowKey: 'voice',
  },
  'Releases & Copies': {
    title: 'Releases & Copies · by Song',
    columns: [
      { key: 'song', label: 'Song', className: 'strong' },
      { key: 'code', label: 'Code', className: 'code' },
      { key: 'released', label: 'Released' },
      { key: 'lost', label: 'Lost' },
      { key: 'damaged', label: 'Damaged' },
      { key: 'reprinted', label: 'Reprinted' },
      { key: 'last', label: 'Last Print', className: 'soft' },
    ],
    rows: releasesBySong, rowKey: 'song',
  },
  Penalties: {
    title: 'Penalty List',
    columns: [
      { key: 'code', label: 'Code', className: 'code' },
      { key: 'member', label: 'Member', className: 'strong' },
      { key: 'song', label: 'Song' },
      { key: 'amount', label: 'Amount', render: (c) => (c.status === 'Returned' ? '—' : `₱${c.pages * PENALTY_PER_PAGE}`) },
      { key: 'status', label: 'Status' },
    ],
    rows: lostCases, rowKey: 'code',
  },
};

// Mockup screen "07 Reports & Summaries": list summaries on screen, exported to PDF.
export default function Reports() {
  const [tab, setTab] = useState('Releases & Copies');
  const t = TABLES[tab];
  return (
    <>
      <PageHead title="Reports & Summaries" subtitle="Semester reports and list summaries · shown on screen and exported to PDF">
        <Button variant="outline" icon="calendar">1st Sem 2026–2027</Button>
        <Button icon="download" onClick={() => window.print()}>Export PDF</Button>
      </PageHead>

      <Tabs items={TABS} value={tab} onChange={setTab} />
      <StatGrid items={reportStats} />

      <div className="row">
        <Card title={t.title} className="grow">
          <DataTable columns={t.columns} rows={t.rows} rowKey={t.rowKey} />
        </Card>
        <Card title="Other Summaries" style={{ width: 300, flex: 'none', gap: 0 }}>
          {otherSummaries.map((s) => (
            <div key={s.title} className="kv-row" style={{ flexDirection: 'column', alignItems: 'flex-start', gap: 4, padding: '14px 0' }}>
              <b style={{ fontWeight: 700, fontSize: 12 }}>{s.title}</b>
              {s.lines.map((l, i) => <span key={l} style={i ? { color: 'var(--label)' } : undefined}>{l}</span>)}
            </div>
          ))}
        </Card>
      </div>
    </>
  );
}
