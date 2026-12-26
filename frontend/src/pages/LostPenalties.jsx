import { useState } from 'react';
import { Badge, Button, Card, DataTable, KeyValue, PageHead, StatGrid, Tabs } from '../components/ui.jsx';
import { lostCases, lostStats, PENALTY_PER_PAGE, semester } from '../data/sample.js';

const peso = (n) => `₱${n}`;

const damagedCases = [
  { code: 'A · 1 · 08 · 01 · 22', song: 'Kordero sa Dios', condition: 'Damaged', reprint: 'Awaiting approval' },
  { code: 'A · 1 · 04 · 01 · 30', song: 'Santos', condition: 'Damaged', reprint: 'Reprinted' },
];

// Mockup screen "06 Lost & Penalties". ₱20 per page; a lost copy closes when it is returned
// (no penalty, no reprint) or paid (receipt, then it can be reprinted).
export default function LostPenalties() {
  const [tab, setTab] = useState('Lost');
  const [cases, setCases] = useState(lostCases);
  const [receiptCode, setReceiptCode] = useState(lostCases.find((c) => c.status === 'Paid').code);
  const receipt = cases.find((c) => c.code === receiptCode);

  function markPaid(code) {
    const next = String(Math.max(...cases.filter((c) => c.receipt).map((c) => Number(c.receipt))) + 1).padStart(4, '0');
    setCases(cases.map((c) => (c.code === code ? { ...c, status: 'Paid', receipt: next, recordedBy: 'Custodian Name', date: 'Today' } : c)));
    setReceiptCode(code);
  }
  function markReturned(code) {
    setCases(cases.map((c) => (c.code === code ? { ...c, status: 'Returned' } : c)));
  }

  const columns = [
    { key: 'code', label: 'Code', className: 'code' },
    { key: 'song', label: 'Song', className: 'strong' },
    { key: 'member', label: 'Member' },
    { key: 'amount', label: 'Amount', render: (c) => (c.status === 'Returned' ? '—' : `${peso(c.pages * PENALTY_PER_PAGE)} · ${c.pages} pp`) },
    {
      key: 'status', label: 'Status',
      render: (c) => <Badge tone={c.status === 'Open' ? 'danger' : c.status === 'Paid' ? 'success' : 'secondary'}>{c.status}</Badge>,
    },
    {
      key: 'action', label: 'Action',
      render: (c) => {
        if (c.status === 'Open') {
          return (
            <div className="cell-actions">
              <Button icon="receipt" onClick={(e) => { e.stopPropagation(); markPaid(c.code); }}>Paid</Button>
              <Button variant="outline" onClick={(e) => { e.stopPropagation(); markReturned(c.code); }}>Returned</Button>
            </div>
          );
        }
        if (c.status === 'Paid') return <span className="code">Receipt #{c.receipt}</span>;
        return '—';
      },
    },
  ];

  return (
    <>
      <PageHead title="Lost & Damaged Copies" subtitle="₱20 per page · a case closes when the copy is returned or the penalty is paid">
        <Button variant="outline" icon="alert">Mark Damaged</Button>
        <Button icon="plus">Mark Copy Lost</Button>
      </PageHead>

      <Tabs items={['Lost', 'Damaged']} value={tab} onChange={setTab} />
      <StatGrid items={lostStats} />

      {tab === 'Lost' ? (
        <div className="row">
          <Card title={`Lost Copies · ${semester}`} className="grow">
            <DataTable
              columns={columns}
              rows={cases}
              rowKey="code"
              rowClassName={(c) => (c.code === receiptCode ? 'selected' : undefined)}
              onRowClick={(c) => c.status === 'Paid' && setReceiptCode(c.code)}
            />
            <p className="muted-note">Unpaid cases stay with their semester, and the member can’t be cleared for that semester until paid. A lost copy is reprinted only after payment.</p>
          </Card>

          {receipt && (
            <Card title={`Receipt #${receipt.receipt}`} style={{ width: 300, flex: 'none', gap: 0 }}>
              <div style={{ padding: '14px 0 6px' }}>
                <strong style={{ display: 'block', fontSize: 12 }}>Capitol University Glee Club</strong>
                <span className="muted-note">Music Archives · Penalty Receipt</span>
              </div>
              <KeyValue label="Received from" value={receipt.member} />
              <KeyValue label="Lost copy" value={receipt.code} />
              <KeyValue label="Song" value={receipt.song} />
              <KeyValue label="Pages" value={`${receipt.pages} × ${peso(PENALTY_PER_PAGE)}`} />
              <KeyValue label="Recorded by" value={receipt.recordedBy} />
              <KeyValue label="Date" value={receipt.date} />
              <div className="kv-total"><b>Amount paid</b><strong>{peso(receipt.pages * PENALTY_PER_PAGE)}</strong></div>
              <div className="stack" style={{ gap: 8 }}>
                <Button icon="printer" block>Print Receipt</Button>
                <Button variant="outline" icon="download" block>Download PDF</Button>
              </div>
            </Card>
          )}
        </div>
      ) : (
        <Card title={`Damaged Copies · ${semester}`}>
          <DataTable
            rowKey="code"
            rows={damagedCases}
            columns={[
              { key: 'code', label: 'Code', className: 'code' },
              { key: 'song', label: 'Song', className: 'strong' },
              { key: 'condition', label: 'Condition', render: (d) => <Badge tone="secondary">{d.condition}</Badge> },
              { key: 'reprint', label: 'Reprint', render: (d) => <Badge tone={d.reprint === 'Reprinted' ? 'success' : 'warning'}>{d.reprint}</Badge> },
            ]}
          />
          <p className="muted-note">Damaged copies have no penalty. A reprint needs the conductor’s or assistant’s approval.</p>
        </Card>
      )}
    </>
  );
}
