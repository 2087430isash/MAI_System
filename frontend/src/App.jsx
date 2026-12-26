import { Navigate, Route, Routes } from 'react-router-dom';
import AppLayout from './components/AppLayout.jsx';
import Login from './pages/Login.jsx';
import Dashboard from './pages/Dashboard.jsx';
import MusicCatalog from './pages/MusicCatalog.jsx';
import MemberList from './pages/MemberList.jsx';
import PrintRelease from './pages/PrintRelease.jsx';
import LostPenalties from './pages/LostPenalties.jsx';
import Reports from './pages/Reports.jsx';
import Logs from './pages/Logs.jsx';
import Accounts from './pages/Accounts.jsx';

export default function App() {
  return (
    <Routes>
      <Route path="/" element={<Navigate to="/login" replace />} />
      <Route path="/login" element={<Login />} />
      <Route element={<AppLayout />}>
        <Route path="/dashboard" element={<Dashboard />} />
        <Route path="/catalog" element={<MusicCatalog />} />
        <Route path="/members" element={<MemberList />} />
        <Route path="/print" element={<PrintRelease />} />
        <Route path="/lost" element={<LostPenalties />} />
        <Route path="/reports" element={<Reports />} />
        <Route path="/logs" element={<Logs />} />
        <Route path="/accounts" element={<Accounts />} />
      </Route>
      <Route path="*" element={<Navigate to="/login" replace />} />
    </Routes>
  );
}
