import React, { useMemo, useState } from 'react';
import { ChevronLeft, ChevronRight, Calendar as CalendarIcon, Clock } from 'lucide-react';
import { CalendarEvent, CalendarEventType } from '@/types';

interface InteractiveCalendarProps {
  events: CalendarEvent[];
  title?: string;
}

const EVENT_STYLES: Record<
  CalendarEventType,
  { label: string; badge: string; border: string }
> = {
  course: {
    label: 'Cours',
    badge: 'bg-brand-soft text-brand border-brand-border',
    border: 'border-brand-border bg-brand-soft text-text-primary',
  },
  availability: {
    label: 'Disponibilité',
    badge: 'bg-success-soft text-green-700 border-green-200',
    border: 'border-green-200 bg-success-soft text-green-900',
  },
  absence: {
    label: 'Absence',
    badge: 'bg-danger-soft text-red-700 border-red-200',
    border: 'border-red-200 bg-danger-soft text-red-900',
  },
  holiday: {
    label: 'Vacances',
    badge: 'bg-amber-50 text-amber-800 border-amber-200',
    border: 'border-amber-200 bg-amber-50/70 text-amber-950',
  },
};

const WEEK_DAYS_SHORT = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];

function toIsoDate(d: Date): string {
  const y = d.getFullYear();
  const m = String(d.getMonth() + 1).padStart(2, '0');
  const day = String(d.getDate()).padStart(2, '0');
  return `${y}-${m}-${day}`;
}

export const InteractiveCalendar: React.FC<InteractiveCalendarProps> = ({
  events,
  title = 'Planning interactif',
}) => {
  const [view, setView] = useState<'day' | 'week' | 'month'>('month');
  const [anchorDate, setAnchorDate] = useState<Date>(() => new Date(2026, 11, 4)); // 4 Déc 2026
  const [activeFilter, setActiveFilter] = useState<'all' | CalendarEventType>('all');
  const [selectedEvent, setSelectedEvent] = useState<CalendarEvent | null>(events[0] || null);

  const filteredEvents = useMemo(
    () => (activeFilter === 'all' ? events : events.filter((e) => e.type === activeFilter)),
    [events, activeFilter]
  );

  const shiftDate = (delta: number) => {
    const next = new Date(anchorDate);
    if (view === 'day') next.setDate(next.getDate() + delta);
    if (view === 'week') next.setDate(next.getDate() + delta * 7);
    if (view === 'month') next.setMonth(next.getMonth() + delta);
    setAnchorDate(next);
  };

  const monthMatrix = useMemo(() => {
    const year = anchorDate.getFullYear();
    const month = anchorDate.getMonth();
    const first = new Date(year, month, 1);
    const startOffset = (first.getDay() + 6) % 7; // Monday = 0
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    const cells: { date: Date; iso: string; inMonth: boolean }[] = [];

    for (let i = -startOffset; i < 42 - startOffset; i++) {
      const d = new Date(year, month, 1 + i);
      cells.push({
        date: d,
        iso: toIsoDate(d),
        inMonth: d.getMonth() === month && d.getDate() <= daysInMonth,
      });
    }
    return cells;
  }, [anchorDate]);

  const weekDays = useMemo(() => {
    const offset = (anchorDate.getDay() + 6) % 7;
    const monday = new Date(anchorDate);
    monday.setDate(anchorDate.getDate() - offset);
    return Array.from({ length: 7 }, (_, i) => {
      const d = new Date(monday);
      d.setDate(monday.getDate() + i);
      return { date: d, iso: toIsoDate(d) };
    });
  }, [anchorDate]);

  const anchorIso = toIsoDate(anchorDate);
  const monthLabel = anchorDate.toLocaleDateString('fr-FR', {
    month: 'long',
    year: 'numeric',
  });

  return (
    <div className="rounded-xl border border-border bg-surface p-5">
      <div className="flex flex-col gap-4 border-b border-border pb-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
          <h3 className="text-base font-semibold text-text-primary">{title}</h3>
          <p className="mt-0.5 text-xs text-text-muted capitalize">
            {view === 'day'
              ? anchorDate.toLocaleDateString('fr-FR', {
                  weekday: 'long',
                  day: 'numeric',
                  month: 'long',
                  year: 'numeric',
                })
              : monthLabel}
          </p>
        </div>

        <div className="flex flex-wrap items-center gap-2">
          <div className="inline-flex items-center rounded-lg border border-border bg-surface-muted p-0.5">
            {(['day', 'week', 'month'] as const).map((mode) => (
              <button
                key={mode}
                type="button"
                onClick={() => setView(mode)}
                className={`aged-focus rounded-md px-3 py-1.5 text-xs font-semibold transition-colors whitespace-nowrap ${
                  view === mode
                    ? 'bg-surface text-interactive shadow-xs'
                    : 'text-text-secondary hover:text-interactive'
                }`}
              >
                {mode === 'day' ? 'Jour' : mode === 'week' ? 'Semaine' : 'Mois'}
              </button>
            ))}
          </div>

          <div className="inline-flex items-center gap-1">
            <button
              type="button"
              onClick={() => shiftDate(-1)}
              aria-label="Période précédente"
              className="aged-focus btn-secondary rounded-lg p-2"
            >
              <ChevronLeft className="h-4 w-4" />
            </button>
            <button
              type="button"
              onClick={() => setAnchorDate(new Date(2026, 11, 4))}
              className="aged-focus btn-secondary rounded-lg px-3 py-1.5 text-xs font-medium"
            >
              Aujourd’hui
            </button>
            <button
              type="button"
              onClick={() => shiftDate(1)}
              aria-label="Période suivante"
              className="aged-focus btn-secondary rounded-lg p-2"
            >
              <ChevronRight className="h-4 w-4" />
            </button>
          </div>
        </div>
      </div>

      {/* Interactive type filter */}
      <div className="mt-4 flex flex-wrap items-center gap-2">
        <button
          type="button"
          onClick={() => setActiveFilter('all')}
          className={`aged-focus rounded-md border px-2.5 py-1 text-xs font-medium transition-colors ${
            activeFilter === 'all'
              ? 'border-interactive bg-interactive text-white'
              : 'border-border bg-surface text-text-secondary hover:border-brand-border hover:text-interactive'
          }`}
        >
          Tout ({events.length})
        </button>
        {(Object.keys(EVENT_STYLES) as CalendarEventType[]).map((type) => (
          <button
            key={type}
            type="button"
            onClick={() => setActiveFilter(type)}
            className={`rounded-md border px-2.5 py-1 text-xs font-medium transition-colors ${
              activeFilter === type
                ? EVENT_STYLES[type].badge + ' ring-1 ring-current'
                : 'border-border bg-white text-text-secondary hover:bg-surface-muted'
            }`}
          >
            {EVENT_STYLES[type].label}
          </button>
        ))}
      </div>

      {/* Views */}
      <div className="mt-4">
        {view === 'month' && (
          <div className="overflow-x-auto">
            <div className="min-w-[640px]">
              <div className="grid grid-cols-7 border-b border-border pb-2 text-center text-xs font-semibold text-text-muted">
                {WEEK_DAYS_SHORT.map((d) => (
                  <div key={d}>{d}</div>
                ))}
              </div>
              <div className="grid grid-cols-7 divide-x divide-y divide-border border-x border-b border-border">
                {monthMatrix.map((cell) => {
                  const dayEvents = filteredEvents.filter((e) => e.date === cell.iso);
                  const isToday = cell.iso === '2026-12-04';
                  return (
                    <div
                      key={cell.iso}
                      onClick={() => {
                        setAnchorDate(cell.date);
                        if (dayEvents[0]) setSelectedEvent(dayEvents[0]);
                      }}
                      className={`min-h-[88px] cursor-pointer p-1.5 transition-colors hover:bg-surface-muted ${
                        cell.inMonth ? 'bg-white' : 'bg-surface-subtle text-text-muted'
                      }`}
                    >
                      <div className="flex items-center justify-between">
                        <span
                          className={`inline-flex h-6 w-6 items-center justify-center rounded-md text-xs font-semibold tabular-nums ${
                            isToday ? 'bg-interactive text-white' : 'text-text-primary'
                          }`}
                        >
                          {cell.date.getDate()}
                        </span>
                      </div>
                      <div className="mt-1 space-y-1">
                        {dayEvents.slice(0, 2).map((evt) => (
                          <button
                            key={evt.id}
                            type="button"
                            onClick={(e) => {
                              e.stopPropagation();
                              setSelectedEvent(evt);
                            }}
                            className={`block w-full truncate rounded border px-1.5 py-0.5 text-left text-[11px] font-medium ${EVENT_STYLES[evt.type].border}`}
                          >
                            {evt.startTime} {evt.title}
                          </button>
                        ))}
                        {dayEvents.length > 2 && (
                          <p className="text-[10px] font-medium text-text-muted">
                            +{dayEvents.length - 2} autre(s)
                          </p>
                        )}
                      </div>
                    </div>
                  );
                })}
              </div>
            </div>
          </div>
        )}

        {view === 'week' && (
          <div className="grid gap-3 md:grid-cols-7">
            {weekDays.map((day) => {
              const dayEvents = filteredEvents.filter((e) => e.date === day.iso);
              return (
                <div
                  key={day.iso}
                  className="rounded-xl border border-border bg-surface-subtle p-3 min-h-[160px]"
                >
                  <p className="text-xs font-semibold text-text-primary capitalize">
                    {day.date.toLocaleDateString('fr-FR', { weekday: 'short', day: 'numeric' })}
                  </p>
                  <div className="mt-2.5 space-y-2">
                    {dayEvents.length === 0 ? (
                      <p className="text-xs text-text-muted">Aucun événement</p>
                    ) : (
                      dayEvents.map((evt) => (
                        <button
                          key={evt.id}
                          type="button"
                          onClick={() => setSelectedEvent(evt)}
                          className={`w-full rounded-lg border p-2 text-left text-xs ${EVENT_STYLES[evt.type].border}`}
                        >
                          <p className="font-semibold leading-snug">{evt.title}</p>
                          <p className="mt-0.5 text-[11px] opacity-80 tabular-nums">
                            {evt.startTime} – {evt.endTime}
                          </p>
                        </button>
                      ))
                    )}
                  </div>
                </div>
              );
            })}
          </div>
        )}

        {view === 'day' && (
          <div className="space-y-3">
            {filteredEvents.filter((e) => e.date === anchorIso).length === 0 ? (
              <div className="rounded-xl border border-dashed border-border p-8 text-center text-sm text-text-muted">
                Aucun cours ni événement enregistré pour le {anchorIso}.
              </div>
            ) : (
              filteredEvents
                .filter((e) => e.date === anchorIso)
                .map((evt) => (
                  <div
                    key={evt.id}
                    onClick={() => setSelectedEvent(evt)}
                    className={`cursor-pointer rounded-xl border p-4 ${EVENT_STYLES[evt.type].border}`}
                  >
                    <div className="flex flex-wrap items-center justify-between gap-2">
                      <p className="font-semibold text-sm">{evt.title}</p>
                      <span className="text-xs font-medium tabular-nums">
                        {evt.startTime} – {evt.endTime}
                      </span>
                    </div>
                    {evt.note && <p className="mt-1.5 text-xs opacity-90">{evt.note}</p>}
                  </div>
                ))
            )}
          </div>
        )}
      </div>

      {/* Selected Event Inspector */}
      {selectedEvent && (
        <div className="mt-4 flex flex-col justify-between gap-3 rounded-xl border border-border bg-surface-subtle p-4 sm:flex-row sm:items-center">
          <div className="space-y-1">
            <div className="flex flex-wrap items-center gap-2">
              <span className={`rounded border px-2 py-0.5 text-[11px] font-semibold ${EVENT_STYLES[selectedEvent.type].badge}`}>
                {EVENT_STYLES[selectedEvent.type].label}
              </span>
              <span className="text-sm font-semibold text-text-primary">{selectedEvent.title}</span>
            </div>
            <p className="flex flex-wrap items-center gap-3 text-xs text-text-secondary tabular-nums">
              <span className="inline-flex items-center gap-1">
                <CalendarIcon className="h-3.5 w-3.5 text-text-muted" />
                {selectedEvent.date}
              </span>
              <span className="inline-flex items-center gap-1">
                <Clock className="h-3.5 w-3.5 text-text-muted" />
                {selectedEvent.startTime} – {selectedEvent.endTime}
              </span>
              {selectedEvent.tutorName && <span>Répétiteur : {selectedEvent.tutorName}</span>}
            </p>
            {selectedEvent.note && <p className="text-xs text-text-secondary">{selectedEvent.note}</p>}
          </div>
        </div>
      )}
    </div>
  );
};
