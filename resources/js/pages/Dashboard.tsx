import { ArrowUpRight, Globe2, Server, ShieldCheck } from 'lucide-react';

const stats = [
  { label: 'Domains managed', value: '0', icon: Globe2 },
  { label: 'Hosting services', value: '0', icon: Server },
  { label: 'System status', value: 'Ready to configure', icon: ShieldCheck },
];

export default function Dashboard() {
  return (
    <main className="min-h-screen bg-[#090d18] px-6 py-8 text-slate-100 md:px-10">
      <div className="mx-auto max-w-7xl">
        <header className="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 pb-6">
          <div>
            <p className="text-sm font-semibold tracking-[0.24em] text-cyan-400">HOSTPILOT</p>
            <h1 className="mt-2 text-3xl font-semibold tracking-tight">Control centre</h1>
            <p className="mt-1 text-sm text-slate-400">Hosting automation, domains and billing — in one place.</p>
          </div>
          <span className="rounded-full border border-emerald-400/20 bg-emerald-400/10 px-3 py-1.5 text-xs text-emerald-300">Foundation initialized</span>
        </header>

        <section className="mt-8 grid gap-4 md:grid-cols-3">
          {stats.map(({ label, value, icon: Icon }) => (
            <article key={label} className="rounded-2xl border border-white/10 bg-white/[0.03] p-5">
              <div className="flex items-center justify-between text-slate-400">
                <span className="text-sm">{label}</span>
                <Icon size={19} />
              </div>
              <p className="mt-5 text-2xl font-semibold">{value}</p>
            </article>
          ))}
        </section>

        <section className="mt-8 rounded-2xl border border-cyan-400/20 bg-cyan-400/[0.05] p-6">
          <div className="flex items-start justify-between gap-4">
            <div>
              <p className="text-xs font-semibold uppercase tracking-[0.2em] text-cyan-300">First milestone</p>
              <h2 className="mt-2 text-xl font-semibold">Domain automation</h2>
              <p className="mt-2 max-w-2xl text-sm leading-6 text-slate-400">
                The application foundation is in place. Next: registrar adapters, domain availability,
                registration lifecycle, renewals, nameservers and DNS records.
              </p>
            </div>
            <Globe2 className="shrink-0 text-cyan-300" size={28} />
          </div>
          <div className="mt-5 flex items-center gap-2 text-sm text-cyan-300">
            Module scaffold planned <ArrowUpRight size={16} />
          </div>
        </section>
      </div>
    </main>
  );
}
