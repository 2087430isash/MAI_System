import { useState } from 'react';
import { Button, Card, DataTable, Field, PageHead, Tabs } from '../components/ui.jsx';
import { logs } from '../data/sample.js';

const TYPES = ['All', 'Prints', 'Members', 'Penalties', 'Catalog', 'Accounts'];

const columns = [
  { key: 'when', label: 'Date & Time', className: 'soft' },
  { key: 'user', label: 'User', className: 'strong' },
  { key: 'role', label: 'Role', className: 'soft' },
  { key: 'action', label: 'Action', className: 'code' },
  { key: 'details', label: 'Details' },
];

// Mockup screen "08 Logs": who did what, and when.
export default function Logs() {
  const [type, setType] = useState('All');
  const [query, setQuery] = useState('');
  const q = query.trim().toLowerCase();
  const rows = logs
    .filter((l) => type === 'All' || l.type === type)
    .filter((l) => !q || [l.user, l.action, l.details].some((v) => v.toLowerCase().includes(q)));

  return (
    <>
      <PageHead title="Logs" subtitle="Who did what, and when · every action is recorded once">
        <Button variant="outline" icon="download" onClick={() => window.print()}>Export PDF</Button>
      </PageHead>

      <Card>
        <div className="crud-toolbar" style={{ alignItems: 'flex-end' }}>
          <div style={{ width: 320 }}>
            <Field label="Search" icon="search" placeholder="Search by user, action or song" value={query} onChange={(e) => setQuery(e.target.value)} />
          </div>
          <span style={{ marginLeft: 'auto' }} />
          <Tabs items={TYPES} value={type} onChange={setType} />
        </div>
        <DataTable columns={columns} rows={rows} rowKey="when" />
        <div className="table-pagination">
          <span>Showing {rows.length ? `1–${rows.length}` : '0'} of 248 entries (sample)</span>
          <div className="table-pagination-pages">
            {['‹', '1', '2', '3', '…', '25', '›'].map((p) => (
              <button key={p} type="button" className={`table-page-button${p === '1' ? ' is-current' : ''}`}>{p}</button>
            ))}
          </div>
        </div>
      </Card>
    </>
  );
}
