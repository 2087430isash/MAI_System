import { useState } from 'react';
import { Badge, Button, Card, Field, IconAction, KeyValue, PageHead, Tabs } from '../components/ui.jsx';
import { printRequest } from '../data/sample.js';

const POSITIONS = ['Left', 'Centre', 'Right'];
const pad = (n) => String(n).padStart(2, '0');

// The archive tag from the "MUSIC ARCHIVES TAGS" design, printed at the top of page 1.
function ArchiveTag({ position, copy }) {
  const { section, genre, box, song } = printRequest.code;
  const posClass = position === 'Left' ? ' pos-left' : position === 'Right' ? ' pos-right' : '';
  const fields = [['Section', section], ['Genre', genre], ['Box', box], ['Song', song], ['Copy', pad(copy)]];
  return (
    <div className={`archive-tag${posClass}`}>
      <div className="tag-fields">
        <div className="tag-logo" title="Logo placeholder">CUGC</div>
        {fields.map(([h, v]) => (
          <div className="tag-col" key={h}>
            <div className="tag-head">{h}</div>
            <div className="tag-value">{v}</div>
          </div>
        ))}
      </div>
      <div className="tag-caption">This is a copy of the Capitol University Glee Club - Music Archives.</div>
    </div>
  );
}

// Mockup screen "05 Print & Release": prepare a print, get approval, preview and place the tag.
export default function PrintRelease() {
  const [position, setPosition] = useState('Centre');
  const [savedPosition, setSavedPosition] = useState('Centre');
  const [status, setStatus] = useState('pending'); // pending | approved | rejected
  const [copy, setCopy] = useState(5);

  return (
    <>
      <PageHead title="Print & Release" subtitle="Prepare a print, get it approved, then print tagged copies">
        <Button variant="outline" icon="tag" onClick={() => setSavedPosition(position)}>Save Tag Position</Button>
        <Button icon="printer" disabled={status !== 'approved'} title={status !== 'approved' ? 'Needs approval first' : undefined}>Print Copies</Button>
      </PageHead>

      <div className="row">
        <Card title="Print Request" style={{ width: 380, flex: 'none' }}>
          <Field label="Song" icon="search" defaultValue={printRequest.song} />
          <Field label="Print type" defaultValue={printRequest.printType} />
          <div>
            {printRequest.breakdown.map((b) => <KeyValue key={b.label} {...b} />)}
          </div>
          <div className="approval-box">
            <div className="status">
              {status === 'pending' && <Badge tone="warning">Awaiting approval</Badge>}
              {status === 'approved' && <Badge tone="success">Approved</Badge>}
              {status === 'rejected' && <Badge tone="danger">Rejected</Badge>}
              <span>Requested by Custodian Name</span>
            </div>
            Copies are numbered from this semester’s approved member list. Each copy gets its own tag.
          </div>
          <div style={{ display: 'flex', gap: 8 }}>
            <Button icon="check" className="grow" onClick={() => setStatus('approved')}>Approve Print</Button>
            <Button variant="outline" icon="x" className="grow" onClick={() => setStatus('rejected')}>Reject</Button>
          </div>
        </Card>

        <Card title="Tag Preview · Page 1" className="grow">
          <div className="crud-toolbar">
            <span className="muted-note" style={{ color: 'var(--ink-soft)', fontWeight: 700 }}>Tag position</span>
            <Tabs items={POSITIONS} value={position} onChange={setPosition} />
            <IconAction icon="move" label="Move tag" />
            <span className="muted-note" style={{ marginLeft: 'auto' }}>
              Previewing copy{' '}
              <select value={copy} onChange={(e) => setCopy(Number(e.target.value))} aria-label="Copy to preview">
                {Array.from({ length: printRequest.copies }, (_, i) => i + 1).map((n) => <option key={n} value={n}>{pad(n)}</option>)}
              </select>{' '}
              of {printRequest.copies}
            </span>
          </div>
          <div className="tag-stage">
            <div className="score-page">
              <ArchiveTag position={position} copy={copy} />
              <div className="score-title">{printRequest.title}</div>
              <div className="score-by">{printRequest.composer}</div>
              {Array.from({ length: 5 }, (_, s) => (
                <div className="staff" key={s}>{Array.from({ length: 5 }, (_, l) => <i key={l} />)}</div>
              ))}
            </div>
          </div>
          <p className="muted-note">
            The tag starts at the top centre. If it covers the title, move it before printing; the position is saved for this song so reprints use the same place.
            {' '}Saved position: <b>{savedPosition}</b>.
          </p>
        </Card>
      </div>
    </>
  );
}
