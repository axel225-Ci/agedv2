import React, { useMemo, useState } from 'react';
import { ArrowLeft, ArrowRight, BookOpen, Clock, User } from 'lucide-react';
import { useAppData } from '@/context/AppDataContext';
import { Article } from '@/types';
import {
  MaskedSectionReveal,
  MaskedTextReveal,
  MOTION_STAGGER,
} from '@/components/MotionPrimitives';

const BLOG_CATEGORIES = ['Tous', 'Actualités', 'Conseils', 'Réussite scolaire', 'Orientation'] as const;

export const BlogPage: React.FC = () => {
  const { articles } = useAppData();
  const [category, setCategory] = useState<(typeof BLOG_CATEGORIES)[number]>('Tous');
  const [activeArticle, setActiveArticle] = useState<Article | null>(null);

  const filtered = useMemo(
    () => (category === 'Tous' ? articles : articles.filter((a) => a.category === category)),
    [articles, category]
  );

  if (activeArticle) {
    return (
      <div className="bg-surface-muted py-12 sm:py-16">
        <article className="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
          <MaskedSectionReveal trigger="mount" y={8}>
            <button
              type="button"
              onClick={() => setActiveArticle(null)}
              className="aged-focus inline-flex items-center gap-2 text-sm font-semibold text-interactive hover:underline"
            >
              <ArrowLeft className="h-4 w-4" aria-hidden="true" />
              Retour aux articles du blog
            </button>
          </MaskedSectionReveal>

          <MaskedSectionReveal trigger="mount" delay={0.1} y={14} className="mt-6">
            <div className="rounded-2xl border border-border bg-surface p-7 sm:p-10">
              <p className="text-xs font-medium text-text-muted">
                <span className="font-semibold text-interactive">{activeArticle.category}</span>
                <span className="mx-2">·</span>
                <span>{activeArticle.publishedAt}</span>
                <span className="mx-2">·</span>
                <span>{activeArticle.readTime}</span>
              </p>
              <MaskedTextReveal
                as="h1"
                trigger="mount"
                delay={0.08}
                className="mt-3 text-balance font-serif text-2xl font-medium text-text-primary sm:text-3xl"
              >
                {activeArticle.title}
              </MaskedTextReveal>

              <div className="mt-5 flex items-center gap-3 border-y border-border py-4 text-xs text-text-secondary">
                <div className="flex h-9 w-9 items-center justify-center rounded-lg bg-interactive font-semibold text-white">
                  <User className="h-4 w-4" aria-hidden="true" />
                </div>
                <div>
                  <p className="font-semibold text-text-primary">{activeArticle.author}</p>
                  <p className="text-text-muted">{activeArticle.authorRole}</p>
                </div>
              </div>

              <MaskedSectionReveal trigger="mount" delay={0.22} y={10}>
                <div className="mt-6 space-y-4 text-base leading-relaxed text-text-secondary">
                  {activeArticle.content.map((para, index) => (
                    <p key={index}>{para}</p>
                  ))}
                </div>
              </MaskedSectionReveal>
            </div>
          </MaskedSectionReveal>
        </article>
      </div>
    );
  }

  return (
    <div className="bg-surface-muted py-12 sm:py-16">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="max-w-3xl">
          <MaskedTextReveal
            as="h1"
            trigger="mount"
            lines={['Conseils de réussite scolaire', '& orientation en Côte d’Ivoire']}
            className="text-balance font-serif text-3xl font-medium leading-tight text-text-primary sm:text-4xl lg:text-5xl"
          />
          <MaskedSectionReveal trigger="mount" delay={0.22} y={10}>
            <p className="mt-3 text-sm leading-relaxed text-text-secondary sm:text-base">
              Articles rédigés par la direction pédagogique AGED et nos professeurs certifiés pour
              accompagner les parents et les élèves toute l’année.
            </p>
          </MaskedSectionReveal>
        </div>

        <MaskedSectionReveal trigger="mount" delay={0.3} y={8}>
          <div className="mt-8 flex w-fit flex-wrap items-center gap-1.5 rounded-xl border border-border bg-surface p-1.5">
            {BLOG_CATEGORIES.map((cat) => (
              <button
                key={cat}
                type="button"
                onClick={() => setCategory(cat)}
                className={`aged-focus whitespace-nowrap rounded-lg px-3.5 py-2 text-xs font-semibold transition-colors ${
                  category === cat
                    ? 'bg-interactive text-white'
                    : 'text-text-secondary hover:bg-surface-muted hover:text-text-primary'
                }`}
              >
                {cat}
              </button>
            ))}
          </div>
        </MaskedSectionReveal>

        <div className="mt-8 grid gap-6 md:grid-cols-2">
          {filtered.map((article, idx) => (
            <MaskedSectionReveal
              key={`${category}-${article.id}`}
              trigger="mount"
              delay={0.14 + idx * MOTION_STAGGER.cards}
              y={14}
              className="flex min-w-0"
            >
              <article className="flex w-full min-w-0 flex-col justify-between rounded-2xl border border-border bg-surface p-6 transition-all duration-300 ease-premium hover:-translate-y-0.5 hover:border-interactive/35 hover:shadow-card motion-reduce:transition-none motion-reduce:hover:translate-y-0">
                <div>
                  <div className="flex flex-wrap items-center gap-2 text-xs text-text-muted">
                    <span className="font-semibold text-interactive">{article.category}</span>
                    <span aria-hidden="true">·</span>
                    <span>{article.publishedAt}</span>
                    <span aria-hidden="true">·</span>
                    <span className="inline-flex items-center gap-1">
                      <Clock className="h-3.5 w-3.5" aria-hidden="true" />
                      {article.readTime}
                    </span>
                  </div>

                  <MaskedTextReveal
                    as="h2"
                    trigger="mount"
                    delay={0.2 + idx * MOTION_STAGGER.cards}
                    className="mt-3 font-serif text-xl font-medium text-text-primary"
                  >
                    {article.title}
                  </MaskedTextReveal>
                  <p className="mt-2.5 text-sm leading-relaxed text-text-secondary">{article.excerpt}</p>
                </div>

                <div className="mt-6 flex items-center justify-between border-t border-border pt-4">
                  <span className="text-xs text-text-muted">Par {article.author}</span>
                  <button
                    type="button"
                    onClick={() => setActiveArticle(article)}
                    className="aged-focus inline-flex items-center gap-1.5 text-sm font-semibold text-interactive hover:underline"
                  >
                    <BookOpen className="h-4 w-4" aria-hidden="true" />
                    Lire l’article
                    <ArrowRight className="h-4 w-4" aria-hidden="true" />
                  </button>
                </div>
              </article>
            </MaskedSectionReveal>
          ))}
        </div>
      </div>
    </div>
  );
};
