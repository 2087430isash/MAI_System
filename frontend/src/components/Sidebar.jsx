import { NavLink, useNavigate } from 'react-router-dom';
import Icon from './Icon.jsx';
import { currentUser } from '../data/sample.js';

export const NAV_ITEMS = [
  { to: '/dashboard', label: 'Dashboard', icon: 'dashboard' },
  { to: '/catalog', label: 'Music Catalog', icon: 'catalog' },
  { to: '/members', label: 'Member List', icon: 'users' },
  { to: '/print', label: 'Print & Release', icon: 'printer' },
  { to: '/lost', label: 'Lost & Penalties', icon: 'alert' },
  { to: '/reports', label: 'Reports', icon: 'chart' },
  { to: '/logs', label: 'Logs', icon: 'clock' },
  { to: '/accounts', label: 'Accounts', icon: 'shield' },
];

export default function Sidebar({ open, onNavigate }) {
  const navigate = useNavigate();
  return (
    <aside className={`sidebar${open ? ' open' : ''}`} aria-label="Main navigation">
      <div className="sidebar-brand">
        <div className="brand-mark"><Icon name="music" size={20} /></div>
        <div>
          <strong>MUSIKArch</strong>
          <small>Music Archive</small>
        </div>
      </div>
      <nav className="sidebar-nav">
        {NAV_ITEMS.map((item) => (
          <NavLink key={item.to} to={item.to} onClick={onNavigate}>
            <Icon name={item.icon} size={18} />
            <span>{item.label}</span>
          </NavLink>
        ))}
      </nav>
      <div className="sidebar-user">
        <div className="avatar">{currentUser.name[0]}</div>
        <div className="user-meta">
          <strong>{currentUser.name}</strong>
          <small>{currentUser.role}</small>
        </div>
        <button type="button" className="logout" title="Logout" aria-label="Logout" onClick={() => navigate('/login')}>
          <Icon name="logout" size={16} />
        </button>
      </div>
    </aside>
  );
}
