import { useState } from 'react';
import { Outlet } from 'react-router-dom';
import Sidebar from './Sidebar.jsx';
import Icon from './Icon.jsx';

// Shell for every signed-in screen: the burgundy sidebar plus the page content.
// Below 992px the sidebar slides in from a menu button, as in the legacy system.
export default function AppLayout() {
  const [menuOpen, setMenuOpen] = useState(false);
  return (
    <>
      <button type="button" className="mobile-menu" aria-label="Open menu" onClick={() => setMenuOpen(true)}>
        <Icon name="menu" size={18} />
      </button>
      {menuOpen && <div className="sidebar-overlay" onClick={() => setMenuOpen(false)} />}
      <Sidebar open={menuOpen} onNavigate={() => setMenuOpen(false)} />
      <main className="main-content">
        <Outlet />
      </main>
    </>
  );
}
