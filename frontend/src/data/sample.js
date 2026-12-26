// Sample data for the prototype, taken from the Figma mockup.
// Song titles, codes and composers come from Section A of the official Master List.
// Member names, page counts, totals and dates are made up. There is no backend yet.

export const currentUser = { name: 'Conductor Name', role: 'Conductor' };
export const semester = '1st Semester 2026–2027';

export const dashboardStats = [
  { value: '48', label: 'Active Members', icon: 'users' },
  { value: '126', label: 'Song Titles', icon: 'music' },
  { value: '612', label: 'Copies Released This Semester', icon: 'printer' },
  { value: '3', label: 'Open Lost Cases', icon: 'alert' },
];

export const recentActivity = [
  { title: 'Print approved — Lord Have Mercy (48 copies)', meta: 'Conductor Name · Dec 27, 2026 09:14 AM', icon: 'check' },
  { title: 'Member list submitted for approval — 1st Sem 2026–2027', meta: 'Custodian Name · Dec 26, 2026 04:40 PM', icon: 'users' },
  { title: 'Payment recorded — Receipt #0007 (₱40)', meta: 'Custodian Name · Dec 20, 2026 06:02 PM', icon: 'receipt' },
  { title: 'Copy marked lost — A · 1 · 01 · 01 · 14', meta: 'Custodian Name · Dec 19, 2026 07:15 PM', icon: 'alert' },
  { title: 'Scan uploaded — Santos (4 pages)', meta: 'Custodian Name · Dec 18, 2026 10:30 AM', icon: 'upload' },
  { title: 'Box added — Section B · Genre 2 · Box 03', meta: 'Assistant Name · Dec 17, 2026 02:05 PM', icon: 'folder-plus' },
];

export const approvals = [
  { title: 'Print — Santos', meta: '48 copies · 4 pages each · Custodian Name', to: '/print' },
  { title: 'Member List — 1st Sem 2026–2027', meta: '46 members · Custodian Name', to: '/members' },
  { title: 'Reprint — Kordero sa Dios, copy 22', meta: 'Damaged copy · Custodian Name', to: '/lost' },
];

export const sections = [
  { code: 'A', name: 'Sacred' },
  { code: 'B', name: 'Secular' },
  { code: 'C', name: 'Commissioned' },
  { code: 'D', name: 'Theory' },
];

// Section A genres and boxes, as in the Master List.
export const genresA = [
  {
    no: 1, name: 'Mass Songs',
    boxes: ['Kyrie', 'Gloria', 'Alleluia', 'Sanctus', 'Memorial Acclamation', 'Amen', 'Our Father', 'Lamb of God', 'Entrance Hymn', 'Offertory Songs', 'Communion Songs', 'Recessional Hymns', 'Responsorial Psalms', 'Advent Songs', 'Christmas Songs', 'Lent Songs', 'Easter Songs', 'Taize'],
  },
  { no: 2, name: 'Marian Songs', boxes: ['Latin', 'English', 'Filipino', 'Bisaya', 'Other Languages'] },
  { no: 3, name: 'Patron Songs', boxes: ['Songs of Patronage'] },
  { no: 4, name: 'Sacred Music', boxes: ['Latin', 'English', 'Filipino', 'Bisaya', 'Other Languages'] },
  { no: 5, name: 'Church Hymns', boxes: ['Church Hymnals'] },
  { no: 6, name: 'Traditional-Spiritual', boxes: ['English', 'Filipino', 'Other Languages'] },
];

// Songs by box key "genre-box" (Section A). Lyricist, composer and arranger are separate fields.
export const songsByBox = {
  '1-1': [
    { no: '01', title: 'Lord Have Mercy', lyricist: '—', composer: 'Raz, Ronaldo J.', arranger: '—', language: 'English', pages: '3', scan: true },
    { no: '02', title: 'Lord, Have Mercy', lyricist: '—', composer: 'Villanueva, Nikko Oliver', arranger: '—', language: 'English', pages: '2', scan: true },
    { no: '03', title: 'Kyrie- 3rd Mass', lyricist: '—', composer: 'Villanueva, Rudy', arranger: '—', language: 'Bisaya', pages: '2', scan: true },
    { no: '04', title: 'Kyrie- Tilegnet Collegium Vocale', lyricist: '—', composer: 'Caplin, Thomas', arranger: '—', language: 'Latin', pages: '—', scan: false },
  ],
  '1-3': [
    { no: '01', title: 'Alleluia (Mass of St. Therese)', lyricist: '—', composer: 'Raz, Ronaldo J.', arranger: '—', language: 'English', pages: '3', scan: true },
  ],
  '1-4': [
    { no: '01', title: 'Santos', lyricist: '—', composer: 'Zamora, Arnold', arranger: '—', language: 'Bisaya', pages: '4', scan: true },
  ],
  '1-5': [
    { no: '01', title: 'Misteryo sa Pagtoo', lyricist: '—', composer: 'Zamora, Arnold', arranger: '—', language: 'Bisaya', pages: '2', scan: true },
    { no: '02', title: 'Memorial Acclamation', lyricist: '—', composer: 'Raz, Ronaldo J.', arranger: '—', language: 'English', pages: '2', scan: true },
  ],
  '1-6': [
    { no: '01', title: 'Doxology/Amen', lyricist: '—', composer: 'Zamora, Arnold', arranger: '—', language: 'Bisaya', pages: '2', scan: true },
    { no: '02', title: 'Amen', lyricist: '—', composer: 'Raz, Ronaldo J.', arranger: '—', language: 'English', pages: '2', scan: true },
  ],
  '1-8': [
    { no: '01', title: 'Kordero sa Dios', lyricist: '—', composer: 'Zamora, Arnold', arranger: '—', language: 'Bisaya', pages: '2', scan: true },
  ],
};

export const members = [
  { copy: '01', name: 'Conductor Name', voice: 'Conductor', status: 'Active', remarks: 'Set separately' },
  { copy: '02', name: 'Assistant Name', voice: 'Assistant Conductor', status: 'Active', remarks: 'Set separately' },
  { copy: '03', name: 'Andrea Bautista', voice: 'Soprano 1', status: 'Active', remarks: '' },
  { copy: '05', name: 'Carla Dizon', voice: 'Soprano 1', status: 'Inactive', remarks: 'Left mid-semester · number stays empty' },
  { copy: '11', name: 'Diane Flores', voice: 'Soprano 2', status: 'Active', remarks: '' },
  { copy: '19', name: 'Erika Garcia', voice: 'Alto 1', status: 'Active', remarks: '' },
  { copy: '27', name: 'Franco Hernandez', voice: 'Tenor 1', status: 'Active', remarks: '' },
  { copy: '37', name: 'Gabriel Ignacio', voice: 'Bass 1', status: 'Active', remarks: '' },
  { copy: '46', name: 'Hannah Javier', voice: 'Accompanist', status: 'Active', remarks: 'Typed in · name suggested from past semesters' },
  { copy: '48', name: 'Ivan Lopez', voice: 'Tenor 2', status: 'Late joiner', remarks: 'Added at the end · number moves with next semester’s list' },
];

export const printRequest = {
  song: 'Santos · A · 1 · 04 · 01',
  composer: 'Arnold Zamora',
  title: 'Santos',
  printType: 'New semester release',
  code: { section: 'A', genre: '1', box: '04', song: '01' },
  breakdown: [
    { label: 'Conductor & Assistant', value: '2' },
    { label: 'Active singers', value: '43' },
    { label: 'Late joiners', value: '1' },
    { label: 'Accompanists', value: '2' },
    { label: 'Copies to print (01–48)', value: '48', accent: true },
    { label: 'Pages per copy', value: '4' },
    { label: 'Total pages', value: '192' },
  ],
  copies: 48,
};

export const lostStats = [
  { value: '3', label: 'Open Cases', icon: 'alert' },
  { value: '₱220', label: 'Unpaid', icon: 'receipt' },
  { value: '₱100', label: 'Paid This Semester', icon: 'check' },
  { value: '1', label: 'Returned Before Payment', icon: 'archive' },
];

export const PENALTY_PER_PAGE = 20;

export const lostCases = [
  { code: 'A · 1 · 01 · 01 · 14', song: 'Lord Have Mercy', member: 'Bea Cruz', pages: 3, status: 'Open' },
  { code: 'A · 1 · 04 · 01 · 19', song: 'Santos', member: 'Erika Garcia', pages: 4, status: 'Open' },
  { code: 'A · 1 · 12 · 02 · 27', song: 'This Day God Gives Me', member: 'Franco Hernandez', pages: 4, status: 'Open' },
  { code: 'A · 1 · 06 · 02 · 37', song: 'Amen', member: 'Gabriel Ignacio', pages: 2, status: 'Paid', receipt: '0007', recordedBy: 'Custodian Name', date: 'Dec 20, 2026 06:02 PM' },
  { code: 'A · 1 · 03 · 01 · 11', song: 'Alleluia (Mass of St. Therese)', member: 'Diane Flores', pages: 3, status: 'Paid', receipt: '0006', recordedBy: 'Custodian Name', date: 'Dec 13, 2026 05:40 PM' },
  { code: 'A · 1 · 08 · 01 · 03', song: 'Kordero sa Dios', member: 'Andrea Bautista', pages: 2, status: 'Returned' },
];

export const reportStats = [
  { value: '612', label: 'Copies Released', icon: 'printer' },
  { value: '13', label: 'Songs Released', icon: 'music' },
  { value: '6', label: 'Copies Lost', icon: 'alert' },
  { value: '4', label: 'Copies Reprinted', icon: 'copy' },
];

export const releasesBySong = [
  { song: 'Lord Have Mercy', code: 'A · 1 · 01 · 01', released: 48, lost: 1, damaged: 0, reprinted: 0, last: 'Dec 27, 2026' },
  { song: 'Santos', code: 'A · 1 · 04 · 01', released: 48, lost: 1, damaged: 1, reprinted: 1, last: 'Dec 12, 2026' },
  { song: 'Amen', code: 'A · 1 · 06 · 02', released: 48, lost: 1, damaged: 0, reprinted: 1, last: 'Dec 05, 2026' },
  { song: 'Alleluia (Mass of St. Therese)', code: 'A · 1 · 03 · 01', released: 48, lost: 1, damaged: 0, reprinted: 1, last: 'Nov 28, 2026' },
  { song: 'Kordero sa Dios', code: 'A · 1 · 08 · 01', released: 48, lost: 1, damaged: 1, reprinted: 1, last: 'Nov 21, 2026' },
  { song: 'This Day God Gives Me', code: 'A · 1 · 12 · 02', released: 48, lost: 1, damaged: 0, reprinted: 0, last: 'Nov 14, 2026' },
];

export const otherSummaries = [
  { title: 'Music Catalog', lines: ['Section A Sacred · 6 genres · 22 songs', 'Sections B–D set up by the conductor'] },
  { title: 'Member List', lines: ['43 singers · 2 accompanists · 1 late joiner', 'Soprano · Alto · Tenor · Bass (1 & 2)'] },
  { title: 'Penalties', lines: ['3 open · ₱220 unpaid', '2 paid · ₱100 collected'] },
];

export const logs = [
  { when: 'Dec 27, 2026 09:14 AM', user: 'Conductor Name', role: 'Conductor', action: 'Approved print', details: 'Lord Have Mercy · 48 copies', type: 'Prints' },
  { when: 'Dec 27, 2026 08:50 AM', user: 'Custodian Name', role: 'Custodian', action: 'Requested print', details: 'Santos · 48 copies · 4 pages', type: 'Prints' },
  { when: 'Dec 26, 2026 04:40 PM', user: 'Custodian Name', role: 'Custodian', action: 'Submitted member list', details: '1st Sem 2026–2027 · 46 members', type: 'Members' },
  { when: 'Dec 20, 2026 06:02 PM', user: 'Custodian Name', role: 'Custodian', action: 'Recorded payment', details: 'Receipt #0007 · ₱40 · Gabriel Ignacio', type: 'Penalties' },
  { when: 'Dec 19, 2026 07:15 PM', user: 'Custodian Name', role: 'Custodian', action: 'Marked copy lost', details: 'A · 1 · 01 · 01 · 14 · Bea Cruz', type: 'Penalties' },
  { when: 'Dec 18, 2026 10:30 AM', user: 'Custodian Name', role: 'Custodian', action: 'Uploaded scan', details: 'Santos · 4 pages recorded', type: 'Catalog' },
  { when: 'Dec 17, 2026 02:05 PM', user: 'Assistant Name', role: 'Assistant Conductor', action: 'Added box', details: 'Section B · Genre 2 · Box 03', type: 'Catalog' },
  { when: 'Dec 16, 2026 11:20 AM', user: 'Assistant Name', role: 'Assistant Conductor', action: 'Moved tag position', details: 'Santos · top left · saved for reprints', type: 'Prints' },
  { when: 'Dec 15, 2026 03:10 PM', user: 'Conductor Name', role: 'Conductor', action: 'Created account', details: 'Custodian Name · Custodian', type: 'Accounts' },
  { when: 'Dec 15, 2026 03:02 PM', user: 'Conductor Name', role: 'Conductor', action: 'Signed in', details: '—', type: 'Accounts' },
];

export const accounts = [
  { name: 'Conductor Name', email: 'conductor@university.edu.ph', role: 'Conductor', status: 'Active', lastSignIn: 'Dec 27, 2026' },
  { name: 'Assistant Name', email: 'assistant@university.edu.ph', role: 'Assistant Conductor', status: 'Active', lastSignIn: 'Dec 17, 2026' },
  { name: 'Custodian Name', email: 'custodian@university.edu.ph', role: 'Custodian', status: 'Active', lastSignIn: 'Dec 27, 2026' },
  { name: 'Former Custodian', email: 'former.custodian@gmail.com', role: 'Custodian', status: 'Inactive', lastSignIn: 'Jun 02, 2026' },
];
