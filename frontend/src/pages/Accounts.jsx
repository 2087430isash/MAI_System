import { useState } from 'react';
import { Badge, Button, Card, DataTable, Field, PageHead } from '../components/ui.jsx';
import { accounts as initialAccounts } from '../data/sample.js';

const columns = [
  { key: 'name', label: 'Name', className: 'strong' },
  { key: 'email', label: 'Email', className: 'soft' },
  { key: 'role', label: 'Role' },
  { key: 'status', label: 'Status', render: (a) => <Badge tone={a.status === 'Active' ? 'success' : 'secondary'}>{a.status}</Badge> },
  { key: 'lastSignIn', label: 'Last Sign-in', className: 'soft' },
];

// Mockup screen "09 Accounts": only the conductor and assistant create accounts; members have none.
export default function Accounts() {
  const [accounts, setAccounts] = useState(initialAccounts);
  const [name, setName] = useState('');
  const [email, setEmail] = useState('');

  function create(e) {
    e.preventDefault();
    if (!name.trim() || !email.trim()) return;
    setAccounts([...accounts, { name: name.trim(), email: email.trim(), role: 'Custodian', status: 'Active', lastSignIn: '—' }]);
    setName('');
    setEmail('');
  }

  return (
    <>
      <PageHead title="Accounts" subtitle="People who can sign in · only the conductor and assistant can create accounts">
        <Button icon="user-plus" onClick={() => document.getElementById('new-name')?.focus()}>Create Custodian Account</Button>
      </PageHead>

      <div className="row">
        <Card title="System Accounts" className="grow">
          <DataTable columns={columns} rows={accounts} rowKey="email" />
          <p className="muted-note">Members do not have accounts. The custodian is an officer who is also a member and still gets a copy number each semester.</p>
        </Card>

        <Card title="Create Custodian Account" style={{ width: 340, flex: 'none', gap: 14 }}>
          <form className="stack" style={{ gap: 14 }} onSubmit={create}>
            <Field id="new-name" label="Full Name" placeholder="Juan Dela Cruz" value={name} onChange={(e) => setName(e.target.value)} />
            <Field label="Email" icon="mail" type="email" placeholder="name@university.edu.ph" value={email} onChange={(e) => setEmail(e.target.value)} />
            <Field label="Role" icon="shield" value="Custodian" readOnly />
            <p className="muted-note">A university edu.ph email is preferred; other emails are allowed. Forgotten passwords are reset by email.</p>
            <Button type="submit" icon="check" block>Create Account</Button>
            <Button variant="outline" block onClick={() => { setName(''); setEmail(''); }}>Cancel</Button>
          </form>
        </Card>
      </div>
    </>
  );
}
