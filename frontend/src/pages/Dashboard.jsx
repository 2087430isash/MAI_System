import { useNavigate } from 'react-router-dom';
import { ActivityItem, Button, Card, PageHead, QuickAction, StatGrid } from '../components/ui.jsx';
import { approvals, dashboardStats, recentActivity, semester } from '../data/sample.js';

// Mockup screen "02 Dashboard" (legacy admin dashboard layout: stat grid + quick grid).
export default function Dashboard() {
  const navigate = useNavigate();
  return (
    <>
      <PageHead title="Conductor Dashboard" subtitle="Semester overview and archive activity">
        <span className="meta">{semester} · Today: December 27, 2026</span>
      </PageHead>

      <StatGrid items={dashboardStats} />

      <div className="quick-grid">
        <Card title="Recent System Activity" style={{ gap: 0 }}>
          {recentActivity.map((a) => <ActivityItem key={a.title} {...a} />)}
        </Card>

        <div className="stack">
          <Card title="Awaiting Approval" style={{ gap: 0 }}>
            {approvals.map((a) => (
              <div className="approval-row" key={a.title}>
                <div className="grow">
                  <strong>{a.title}</strong>
                  <small>{a.meta}</small>
                </div>
                <Button onClick={() => navigate(a.to)}>Review</Button>
              </div>
            ))}
          </Card>

          <Card title="Quick Actions">
            <div className="quick-actions">
              <QuickAction label="Print Scores" icon="printer" onClick={() => navigate('/print')} />
              <QuickAction label="Upload Scan" icon="upload" onClick={() => navigate('/catalog')} />
              <QuickAction label="Add Member" icon="user-plus" onClick={() => navigate('/members')} />
              <QuickAction label="Record Payment" icon="receipt" onClick={() => navigate('/lost')} />
              <QuickAction label="Export Report" icon="download" onClick={() => navigate('/reports')} />
              <QuickAction label="Update Catalog" icon="folder-plus" onClick={() => navigate('/catalog')} />
            </div>
          </Card>
        </div>
      </div>
    </>
  );
}
