import { useState } from 'react';
import Icon from '../components/Icon.jsx';
import { Badge, Button, Card, DataTable, IconAction, PageHead, Tabs } from '../components/ui.jsx';
import { genresA, sections, songsByBox } from '../data/sample.js';

const pad = (n) => String(n).padStart(2, '0');

const columns = [
  { key: 'no', label: 'Song No.', className: 'code', width: 66 },
  { key: 'title', label: 'Title', className: 'strong' },
  { key: 'lyricist', label: 'Lyricist' },
  { key: 'composer', label: 'Composer' },
  { key: 'arranger', label: 'Arranger' },
  { key: 'language', label: 'Language' },
  { key: 'pages', label: 'Pages' },
  { key: 'scan', label: 'Scan', render: (s) => (s.scan ? <Badge tone="success">Uploaded</Badge> : <Badge tone="warning">No scan yet</Badge>) },
];

// Mockup screen "03 Music Catalog": Section → Genre → Box → Song, following the Master List.
export default function MusicCatalog() {
  const sectionTabs = sections.map((s) => `${s.code} · ${s.name}`);
  const [section, setSection] = useState(sectionTabs[0]);
  const [open, setOpen] = useState({ 1: true });
  const [selected, setSelected] = useState({ genre: 1, box: 1 });

  const isSectionA = section === sectionTabs[0];
  const genre = genresA.find((g) => g.no === selected.genre);
  const boxName = genre.boxes[selected.box - 1];
  const songs = songsByBox[`${selected.genre}-${selected.box}`] || [];

  return (
    <>
      <PageHead title="Music Catalog" subtitle="Sections, genres, boxes and songs, following the official Master List">
        <Button variant="outline" icon="folder-plus">Add Genre / Box</Button>
        <Button icon="plus">Add Song</Button>
      </PageHead>

      <Tabs items={sectionTabs} value={section} onChange={setSection} />

      {isSectionA ? (
        <div className="row">
          <Card title="Genres & Boxes" style={{ width: 260, flex: 'none', gap: 4 }}>
            <div className="tree">
              {genresA.map((g) => (
                <div key={g.no}>
                  <button type="button" className={`tree-genre${open[g.no] ? ' open' : ''}`} onClick={() => setOpen({ ...open, [g.no]: !open[g.no] })}>
                    <Icon name="chevron-right" size={14} />
                    {g.no}&nbsp;&nbsp;{g.name}
                  </button>
                  {open[g.no] && g.boxes.map((b, i) => {
                    const active = selected.genre === g.no && selected.box === i + 1;
                    return (
                      <button key={b} type="button" className={`tree-box${active ? ' active' : ''}`} onClick={() => setSelected({ genre: g.no, box: i + 1 })} style={{ display: 'block', width: '100%' }}>
                        {pad(i + 1)}&nbsp;&nbsp;{b}
                      </button>
                    );
                  })}
                </div>
              ))}
            </div>
            <p className="muted-note" style={{ fontSize: 10 }}>Only the conductor or assistant can add genres and boxes.</p>
          </Card>

          <Card title={`A · ${genre.no} ${genre.name} · Box ${pad(selected.box)} · ${boxName}`} className="grow">
            <div className="crud-toolbar">
              <span className="selection-count">{songs.length} {songs.length === 1 ? 'song' : 'songs'}</span>
              <IconAction icon="eye" label="View scan" />
              <IconAction icon="upload" label="Upload scan" />
              <IconAction icon="pen" label="Edit song" />
              <IconAction icon="trash" label="Delete song" danger />
            </div>
            {songs.length ? (
              <DataTable columns={columns} rows={songs} rowKey="no" />
            ) : (
              <p className="muted-note">No songs in this box yet. Song numbers start at 01 and continue as songs are added.</p>
            )}
            <p className="muted-note">Page count is recorded when the scan is uploaded. Every song needs a language; in language boxes it is filled in automatically.</p>
          </Card>
        </div>
      ) : (
        <Card title={`Section ${section}`}>
          <p className="muted-note">This section's genres and boxes are set up in the system by the conductor or assistant conductor.</p>
        </Card>
      )}
    </>
  );
}
