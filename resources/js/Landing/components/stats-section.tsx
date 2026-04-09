"use client"

export function StatsSection() {
  const stats = [
    { label: 'Pelanggan Aktif', value: '1,500+' },
    { label: 'Points of Presence', value: '15+' },
    { label: 'Network Uptime', value: '99.9%' },
    { label: 'Technical Response', value: '< 2 Jam' },
  ]

  return (
    <section className="bg-muted/50 py-16 lg:py-24 border-y border-border/10 transition-colors duration-300">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        <div className="grid grid-cols-2 gap-y-12 gap-x-8 lg:grid-cols-4">
          {stats.map((stat, index) => (
            <div key={index} className="flex flex-col items-center text-center">
              <div className="text-3xl font-extrabold tracking-tight text-foreground sm:text-4xl lg:text-5xl uppercase">
                {stat.value}
              </div>
              <div className="mt-2 text-sm font-bold uppercase tracking-widest text-primary/80">
                {stat.label}
              </div>
            </div>
          ))}
        </div>
      </div>
    </section>
  )
}
