import { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import Icon from '../components/Icon.jsx';
import { Button, Field } from '../components/ui.jsx';

// Mockup screen "01 Login". Prototype only: any input signs in; there is no backend yet.
export default function Login() {
  const navigate = useNavigate();
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [agree, setAgree] = useState(false);

  function submit(e) {
    e.preventDefault();
    navigate('/dashboard');
  }

  return (
    <div className="login-page">
      <div className="login-modal">
        <div className="modal-visual">
          <div className="modal-brand-mark"><Icon name="archive" size={22} /></div>
          <h2>MUSIKArch</h2>
          <p className="modal-tagline">The official Music Archive system of Capitol University Glee Club</p>
          <div className="modal-visual-updates">
            <h6>System Updates</h6>
            <ul>
              <li>Scanned scores in one e-library</li>
              <li>Tagged copies printed for each member</li>
              <li>Lost copies, penalties and receipts</li>
            </ul>
          </div>
          <div className="modal-visual-footer">System Version 2.0 · Prototype</div>
        </div>

        <form className="modal-form" onSubmit={submit}>
          <div className="form-head">
            <h3>Welcome Back</h3>
            <p>Sign in to manage the music archive</p>
          </div>
          <Field label="University Email" icon="mail" type="email" placeholder="yourname@university.edu.ph" value={email} onChange={(e) => setEmail(e.target.value)} autoComplete="email" />
          <Field label="Password" icon="lock" type="password" placeholder="••••••••••" value={password} onChange={(e) => setPassword(e.target.value)} autoComplete="current-password" />
          <div className="form-options">
            <label className="check">
              <input type="checkbox" checked={agree} onChange={(e) => setAgree(e.target.checked)} />
              I agree with Terms and Policies
            </label>
            <a className="forgot-link" href="#forgot" onClick={(e) => e.preventDefault()}>Forgot password?</a>
          </div>
          <Button type="submit" variant="burgundy" block large>Proceed to Dashboard</Button>
          <p className="muted-note">Use your university edu.ph email (preferred). Other emails are also allowed.</p>
        </form>
      </div>
    </div>
  );
}
