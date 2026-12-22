import React, { useMemo, useState } from 'react';
import { Link } from 'react-router-dom';
import { ChevronDown, Search, MessageCircle } from 'lucide-react';
import { useAppData } from '@/context/AppDataContext';
import { MaskedTextReveal } from '@/components/MotionPrimitives';

const CATEGORIES = ['Toutes', 'Parents', 'Répétiteurs', 'Paiements & Règles AGED'] as const;

export const FaqPage: React.FC = () => {
  const { faqs } = useAppData();
  const [category, setCategory] = useState<(typeof CATEGORIES)[number]>('Toutes');
  const [search, setSearch] = useState('');
  const [openId, setOpenId] = useState<number | null>(faqs[0]?.id ?? null);

  const filtered = useMemo(() => {
    return faqs.filter((item) => {
      const matchCat = category === 'Toutes' || item.category === category;
      const q = search.trim().toLowerCase();
      const matchSearch =
        !q ||
        item.question.toLowerCase().includes(q) ||
        item.answer.toLowerCase().includes(q);
      return matchCat && matchSearch;
    });
  }, [faqs, category, search]);

  return (
    <div className="bg-surface-muted py-12 sm:py-16">
      <div className="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        <p className="text-xs font-semibold text-interactive">Centre d’aide AGED</p>
        <MaskedTextReveal
          as="h1"
          trigger="mount"
          className="mt-2 font-['Poppins'] text-3xl font-extrabold text-text-primary sm:text-4xl"
        >
          Foire aux questions
        </MaskedTextReveal>
        <p className="mt-3 text-sm leading-relaxed text-text-secondary">
          Retrouvez toutes les réponses sur la sélection des répétiteurs, les paiements centralisés
          et le suivi pédagogique.
        </p>

        <div className="mt-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
          <div className="flex flex-wrap items-center gap-1.5 rounded-xl bg-white p-1.5 border border-border">
            {CATEGORIES.map((cat) => (
              <button
                key={cat}
                type="button"
                onClick={() => setCategory(cat)}
                className={`rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors whitespace-nowrap ${
                  category === cat
                    ? 'bg-interactive text-white'
                    : 'text-text-secondary hover:bg-surface-muted hover:text-text-primary'
                }`}
              >
                {cat}
              </button>
            ))}
          </div>

          <div className="relative w-full sm:w-64">
            <Search className="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-text-muted" />
            <input
              type="search"
              value={search}
              onChange={(e) => setSearch(e.target.value)}
              placeholder="Rechercher une question..."
              className="w-full rounded-xl border border-border bg-white py-2 pl-9 pr-3 text-sm"
            />
          </div>
        </div>

        <div className="mt-6 divide-y divide-border rounded-2xl border border-border bg-white">
          {filtered.length === 0 ? (
            <div className="p-10 text-center text-sm text-text-muted">
              Aucune question ne correspond à votre recherche.
            </div>
          ) : (
            filtered.map((item) => {
              const isOpen = openId === item.id;
              return (
                <div key={item.id}>
                  <button
                    type="button"
                    onClick={() => setOpenId(isOpen ? null : item.id)}
                    aria-expanded={isOpen}
                    className="flex w-full items-center justify-between gap-4 px-6 py-4 text-left hover:bg-surface-muted"
                  >
                    <div>
                      <p className="text-[11px] font-medium text-interactive">{item.category}</p>
                      <p className="mt-0.5 text-sm font-semibold text-text-primary">{item.question}</p>
                    </div>
                    <ChevronDown
                      className={`h-4 w-4 shrink-0 text-text-muted transition-transform ${
                        isOpen ? 'rotate-180 text-interactive' : ''
                      }`}
                    />
                  </button>
                  {isOpen && (
                    <div className="px-6 pb-5 text-sm leading-relaxed text-text-secondary">
                      {item.answer}
                    </div>
                  )}
                </div>
              );
            })
          )}
        </div>

        <div className="mt-10 flex flex-col items-start justify-between gap-4 rounded-2xl border border-border bg-white p-6 sm:flex-row sm:items-center">
          <div>
            <h2 className="text-base font-bold text-text-primary">Vous n’avez pas trouvé votre réponse ?</h2>
            <p className="mt-1 text-sm text-text-secondary">
              Notre équipe pédagogique répond rapidement par formulaire, téléphone ou WhatsApp.
            </p>
          </div>
          <Link
            to="/contact"
            className="inline-flex items-center gap-2 rounded-xl bg-interactive px-5 py-2.5 text-sm font-semibold text-white hover:bg-interactive-hover whitespace-nowrap"
          >
            <MessageCircle className="h-4 w-4" />
            Contacter AGED
          </Link>
        </div>
      </div>
    </div>
  );
};
