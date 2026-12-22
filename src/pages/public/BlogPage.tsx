import React, { useMemo, useState } from 'react';
import { ArrowLeft, ArrowRight, BookOpen, Clock, User } from 'lucide-react';
import { useAppData } from '@/context/AppDataContext';
import { Article } from '@/types';
import { MaskedTextReveal } from '@/components/MotionPrimitives';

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
          <button
            type="button"
            onClick={() => setActiveArticle(null)}
            className="inline-flex items-center gap-2 text-sm font-semibold text-interactive hover:underline"
          >
            <ArrowLeft className="h-4 w-4" />
            Retour aux articles du blog
          </button>

          <div className="mt-6 rounded-2xl border border-border bg-white p-7 sm:p-10">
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
              className="mt-3 text-balance font-['Poppins'] text-2xl font-extrabold text-text-primary sm:text-3xl"
            >
              {activeArticle.title}
            </MaskedTextReveal>

            <div className="mt-5 flex items-center gap-3 border-y border-border py-4 text-xs text-text-secondary">
              <div className="flex h-9 w-9 items-center justify-center rounded-lg bg-interactive font-semibold text-white">
                <User className="h-4 w-4" />
              </div>
              <div>
                <p className="font-semibold text-text-primary">{activeArticle.author}</p>
                <p className="text-text-muted">{activeArticle.authorRole}</p>
              </div>
            </div>

            <div className="mt-6 space-y-4 text-base leading-relaxed text-text-secondary">
              {activeArticle.content.map((para, index) => (
                <p key={index}>{para}</p>
              ))}
            </div>
          </div>
        </article>
      </div>
    );
  }

  return (
    <div className="bg-surface-muted py-12 sm:py-16">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="max-w-3xl">
          <p className="text-xs font-semibold text-interactive">Blog & Ressources pédagogiques</p>
          <MaskedTextReveal
            as="h1"
            trigger="mount"
            className="mt-2 font-['Poppins'] text-3xl font-extrabold text-text-primary sm:text-4xl"
          >
            Conseils de réussite scolaire &amp; orientation en Côte d’Ivoire
          </MaskedTextReveal>
          <p className="mt-3 text-sm leading-relaxed text-text-secondary">
            Articles rédigés par la direction pédagogique AGED et nos professeurs certifiés pour
            accompagner les parents et les élèves toute l’année.
          </p>
        </div>

        <div className="mt-8 flex flex-wrap items-center gap-1.5 rounded-xl border border-border bg-white p-1.5 w-fit">
          {BLOG_CATEGORIES.map((cat) => (
            <button
              key={cat}
              type="button"
              onClick={() => setCategory(cat)}
              className={`rounded-lg px-3.5 py-2 text-xs font-semibold transition-colors whitespace-nowrap ${
                category === cat
                  ? 'bg-interactive text-white'
                  : 'text-text-secondary hover:bg-surface-muted hover:text-text-primary'
              }`}
            >
              {cat}
            </button>
          ))}
        </div>

        <div className="mt-8 grid gap-6 md:grid-cols-2">
          {filtered.map((article) => (
            <article
              key={article.id}
              className="flex flex-col justify-between rounded-2xl border border-border bg-white p-6 transition-all hover:border-interactive/35 hover:shadow-md"
            >
              <div>
                <div className="flex flex-wrap items-center gap-2 text-xs text-text-muted">
                  <span className="font-semibold text-interactive">{article.category}</span>
                  <span aria-hidden="true">·</span>
                  <span>{article.publishedAt}</span>
                  <span aria-hidden="true">·</span>
                  <span className="inline-flex items-center gap-1">
                    <Clock className="h-3.5 w-3.5" />
                    {article.readTime}
                  </span>
                </div>

                <h2 className="mt-3 font-['Poppins'] text-xl font-bold text-text-primary">
                  {article.title}
                </h2>
                <p className="mt-2.5 text-sm leading-relaxed text-text-secondary">{article.excerpt}</p>
              </div>

              <div className="mt-6 flex items-center justify-between border-t border-border pt-4">
                <span className="text-xs text-text-muted">Par {article.author}</span>
                <button
                  type="button"
                  onClick={() => setActiveArticle(article)}
                  className="inline-flex items-center gap-1.5 text-sm font-semibold text-interactive hover:underline"
                >
                  <BookOpen className="h-4 w-4" />
                  Lire l’article
                  <ArrowRight className="h-4 w-4" />
                </button>
              </div>
            </article>
          ))}
        </div>
      </div>
    </div>
  );
};
