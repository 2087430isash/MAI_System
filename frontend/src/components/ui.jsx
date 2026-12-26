// Small building blocks that match the Figma components (Components page) and the
// legacy class names: .btn-gold, .icon-action, .stat-card, .panel-title, .card-panel, …
import Icon from './Icon.jsx';

export function Button({ variant = 'gold', icon, children, block, large, className = '', ...props }) {
  const classes = ['btn', `btn-${variant}`, block && 'btn-block', large && 'btn-lg', className].filter(Boolean).join(' ');
  return (
    <button type="button" className={classes} {...props}>
      {icon && <Icon name={icon} size={16} />}
      {children}
    </button>
  );
}

export function IconAction({ icon, label, danger, ...props }) {
  return (
    <button type="button" className={`icon-action${danger ? ' danger' : ''}`} title={label} aria-label={label} {...props}>
      <Icon name={icon} size={18} />
    </button>
  );
}

export function Badge({ tone = 'success', children }) {
  return <span className={`badge ${tone}`}>{children}</span>;
}

export function StatCard({ value, label, icon }) {
  return (
    <div className="stat-card">
      <div style={{ position: 'relative' }}>
        <h3>{value}</h3>
        <p>{label}</p>
      </div>
      <div className="stat-icon"><Icon name={icon} size={18} /></div>
    </div>
  );
}

export function StatGrid({ items }) {
  return (
    <div className="stat-grid">
      {items.map((s) => <StatCard key={s.label} {...s} />)}
    </div>
  );
}

export function Card({ title, children, className = '', style }) {
  return (
    <section className={`card-panel content-pad ${className}`.trim()} style={style}>
      {title && <div className="panel-title">{title}</div>}
      {children}
    </section>
  );
}

export function PageHead({ title, subtitle, children }) {
  return (
    <div className="page-head">
      <div>
        <h1>{title}</h1>
        {subtitle && <p>{subtitle}</p>}
      </div>
      {children && <div className="actions">{children}</div>}
    </div>
  );
}

export function Tabs({ items, value, onChange }) {
  return (
    <div className="tabs" role="tablist">
      {items.map((item) => (
        <button
          key={item}
          type="button"
          role="tab"
          aria-selected={item === value}
          className={`tab${item === value ? ' active' : ''}`}
          onClick={() => onChange && onChange(item)}
        >
          {item}
        </button>
      ))}
    </div>
  );
}

export function Field({ label, icon, ...inputProps }) {
  return (
    <div className="form-field">
      {label && <label>{label}</label>}
      <div className="input-wrap">
        {icon && <Icon name={icon} size={16} />}
        <input aria-label={label} {...inputProps} />
      </div>
    </div>
  );
}

export function ActivityItem({ title, meta, icon = 'dot' }) {
  return (
    <div className="activity-item">
      <span className="activity-icon"><Icon name={icon} size={14} /></span>
      <div>
        <strong>{title}</strong>
        <small>{meta}</small>
      </div>
    </div>
  );
}

export function QuickAction({ label, icon, onClick }) {
  return (
    <button type="button" className="quick-action-item" onClick={onClick}>
      <span className="quick-action-button"><Icon name={icon} size={20} /></span>
      <span className="quick-action-label">{label}</span>
    </button>
  );
}

export function KeyValue({ label, value, accent }) {
  return (
    <div className="kv-row">
      <span>{label}</span>
      <b className={accent ? 'accent' : undefined}>{value}</b>
    </div>
  );
}

// columns: [{ key, label, width?, className?, render?(row) }]
export function DataTable({ columns, rows, rowKey, rowClassName, onRowClick }) {
  return (
    <div className="table-wrap">
      <table className="table">
        <thead>
          <tr>
            {columns.map((c) => <th key={c.key} style={c.width ? { width: c.width } : undefined}>{c.label}</th>)}
          </tr>
        </thead>
        <tbody>
          {rows.map((row, i) => (
            <tr
              key={rowKey ? row[rowKey] : i}
              className={rowClassName ? rowClassName(row) : undefined}
              onClick={onRowClick ? () => onRowClick(row) : undefined}
              style={onRowClick ? { cursor: 'pointer' } : undefined}
            >
              {columns.map((c) => (
                <td key={c.key} className={c.className}>
                  {c.render ? c.render(row) : row[c.key]}
                </td>
              ))}
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}
