import { useState } from 'react';
import { Badge, Button, Card, DataTable, IconAction, PageHead, Tabs } from '../components/ui.jsx';
import { members, semester } from '../data/sample.js';

const FILTERS = ['All', 'Soprano', 'Alto', 'Tenor', 'Bass', 'Accompanist'];

const statusBadge = (status) => {
  if (status === 'Active') return <Badge tone="success">Active</Badge>;
  if (status === 'Inactive') return <Badge tone="secondary">Inactive</Badge>;
  return <Badge tone="gold">{status}</Badge>;
};

const columns = [
  { key: 'copy', label: 'Copy No.', className: 'code', width: 90 },
  { key: 'name', label: 'Name', className: 'strong' },
  { key: 'voice', label: 'Voice Classification' },
  { key: 'status', label: 'Status', render: (m) => statusBadge(m.status) },
  { key: 'remarks', label: 'Remarks', className: 'soft' },
];

// Mockup screen "04 Member List". Copy numbers: 01 Conductor, 02 Assistant, then Soprano 1 → Bass 2
// (alphabetical within each part), then accompanists, then late joiners at the end.
export default function MemberList() {
  const [filter, setFilter] = useState('All');
  const [approved, setApproved] = useState(false);
  const rows = filter === 'All' ? members : members.filter((m) => m.voice.startsWith(filter));

  return (
    <>
      <PageHead title="Member List" subtitle={`${semester} · copy numbers are assigned by the system`}>
        <Button variant="outline" icon="upload">Upload List</Button>
        <Button variant="outline" icon="user-plus">Type In Member</Button>
        <Button icon="check" onClick={() => setApproved(true)} disabled={approved}>{approved ? 'Approved' : 'Approve List'}</Button>
      </PageHead>

      <section className="card-panel" style={{ padding: 16, display: 'flex', alignItems: 'center', gap: 12 }}>
        {approved ? <Badge tone="success">Approved</Badge> : <Badge tone="warning">Awaiting approval</Badge>}
        <span className="muted-note" style={{ color: 'var(--ink-soft)' }}>
          Prepared by Custodian Name · Dec 26, 2026 · 43 singers, 2 accompanists, 1 late joiner, 1 inactive · only the conductor or assistant can approve
        </span>
      </section>

      <Card>
        <div className="crud-toolbar">
          <Tabs items={FILTERS} value={filter} onChange={setFilter} />
          <span style={{ marginLeft: 'auto' }} />
          <IconAction icon="pen" label="Edit member" />
          <IconAction icon="trash" label="Remove member" danger />
        </div>
        <DataTable columns={columns} rows={rows} rowKey="copy" />
      </Card>
    </>
  );
}
