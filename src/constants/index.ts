import { ClaimCategory, PaymentMethod } from '@/types';

export const VILLES = ['Abidjan', 'Bingerville', 'Grand-Bassam', 'Yamoussoukro', 'Bouaké'] as const;

export const COMMUNES_ABIDJAN = [
  'Cocody',
  'Plateau',
  'Marcory',
  'Yopougon',
  'Koumassi',
  'Treichville',
  'Abobo',
  'Adjamé',
  'Port-Bouët',
  'Attécoubé',
  'Bingerville',
  'Songon',
] as const;

export const QUARTIERS_PAR_COMMUNE: Record<string, string[]> = {
  Cocody: ['Riviera 2', 'Riviera 3', 'Riviera Palmeraie', 'Angré 8e Tranche', 'Deux-Plateaux Vallon', 'Ambassades', 'Faya'],
  Plateau: ['Centre Administratif', 'Cité Administrative', 'Indénié'],
  Marcory: ['Zone 4C', 'Biétry', 'Résidentiel', 'Anoumabo'],
  Yopougon: ['Niangon', 'Maroc', 'Selmer', 'Ananeraie', 'Millionnaire'],
  Koumassi: ['Remblais', 'Sicogi', 'Grand Campement', 'Prodomo'],
  Treichville: ['Arras', 'Belleville', 'Avenue 16'],
  Abobo: ['Dokui', 'Avocatier', 'Baoulé', 'Samaké'],
  Adjamé: ['220 Logements', 'Williamsville', 'Liberté'],
  'Port-Bouët': ['Vridi', 'Gonzagueville', 'Aéroport'],
  Attécoubé: ['Santé', 'Sebroko', 'Agban'],
  Bingerville: ['Cité Feh Kessé', 'Marché', 'Nouvelle Gare'],
  Songon: ['Songon Kassemblé', 'Songon Agban'],
};

export const NIVEAUX_SCOLAIRES = [
  'Primaire (CP1 - CM2)',
  'Collège (6ème - 3ème)',
  'Lycée (2nde - Terminale)',
  'Préparation CEPE',
  'Préparation BEPC',
  'Préparation BAC (A, C, D)',
] as const;

export const CLASSES_DETAILLEES = [
  'CP1', 'CP2', 'CE1', 'CE2', 'CM1', 'CM2 (CEPE)',
  '6ème', '5ème', '4ème', '3ème (BEPC)',
  '2nde A', '2nde C', '1ère A', '1ère C', '1ère D',
  'Terminale A', 'Terminale C (BAC)', 'Terminale D (BAC)',
] as const;

export const MATIERES_LISTE = [
  'Mathématiques',
  'Physique-Chimie',
  'SVT',
  'Français',
  'Anglais',
  'Philosophie',
  'Histoire-Géographie',
  'Allemand',
  'Espagnol',
  'Aide aux devoirs (Primaire)',
  'Informatique & Bureautique',
] as const;

export const JOURS_SEMAINE = [
  'Lundi',
  'Mardi',
  'Mercredi',
  'Jeudi',
  'Vendredi',
  'Samedi',
  'Dimanche',
] as const;

export const FREQUENCES_COURS = [
  '2 séances / semaine',
  '3 séances / semaine',
  '4 séances / semaine',
  'Week-end intensif (Samedi & Dimanche)',
  'Stage intensif examens (5 séances / semaine)',
] as const;

export const MOTIFS_RECLAMATION: ClaimCategory[] = [
  'Retard',
  'Absence',
  'Mauvais enseignement',
  'Mauvais comportement',
];

export const MOYENS_PAIEMENT: {
  id: PaymentMethod;
  label: string;
  shortLabel: string;
  accent: string;
  bgSoft: string;
  prefix: string;
  instructions: string;
}[] = [
  {
    id: 'wave',
    label: 'Wave Côte d’Ivoire',
    shortLabel: 'Wave',
    accent: '#009FE3',
    bgSoft: '#EFF9FF',
    prefix: '+225 07 / 05 / 01',
    instructions: 'Validez le paiement instantané dans votre application Wave. Reçu AGED généré immédiatement.',
  },
  {
    id: 'orange_money',
    label: 'Orange Money',
    shortLabel: 'Orange Money',
    accent: '#FF7900',
    bgSoft: '#FFF5EB',
    prefix: '+225 07 XX XX XX XX',
    instructions: 'Composez #144#82# pour obtenir votre code temporaire ou confirmez la notification push.',
  },
  {
    id: 'mtn_money',
    label: 'MTN MoMo',
    shortLabel: 'MTN Money',
    accent: '#D9A300',
    bgSoft: '#FEFCE8',
    prefix: '+225 05 XX XX XX XX',
    instructions: 'Confirmez la demande de prélèvement sécurisée AGED sur votre mobile MTN MoMo.',
  },
];

export const TARIFS_FORFAITS = [
  {
    id: 'horaire',
    name: 'Formule Horaire',
    audience: 'Pour un besoin ponctuel ou un devoir surveillé',
    priceRange: '3 500 – 5 500 FCFA',
    unit: '/ heure',
    billingNote: 'Minimum 2 heures par déplacement · Sans engagement',
    features: [
      'Répétiteur vérifié (CNI, diplômes et entretien pédagogique)',
      'Aide ciblée sur un chapitre ou préparation d’interrogation',
      'Paiement centralisé sécurisé auprès d’AGED',
      'Compte-rendu de séance envoyé dans votre espace parent',
    ],
    highlighted: false,
  },
  {
    id: 'hebdomadaire',
    name: 'Suivi Hebdomadaire',
    audience: 'Pour une progression régulière toute l’année',
    priceRange: '24 000 – 36 000 FCFA',
    unit: '/ semaine (6h)',
    billingNote: '3 séances de 2h par semaine · Remplacement garanti sous 48h',
    features: [
      'Bilan de niveau initial et plan de progression trimestriel',
      'Même répétiteur certifié dédié tout au long du suivi',
      'Suivi de ponctualité et cahier de liaison numérique',
      'Médiation et support pédagogique AGED 6j/7',
      'Option paiement fractionné validable par AGED',
    ],
    highlighted: true,
  },
  {
    id: 'mensuel',
    name: 'Forfait Mensuel & Examens',
    audience: 'Pour la réussite au CEPE, BEPC ou BAC',
    priceRange: '85 000 – 130 000 FCFA',
    unit: '/ mois (24h)',
    billingNote: '12 séances de 2h + 2 examens blancs corrigés inclus',
    features: [
      'Répétiteur spécialiste des classes d’examen (CM2, 3ème, Tle)',
      'Sujets types ivoiriens et corrections détaillées',
      'Facture officielle AGED et attestation de suivi',
      'Priorité sur les créneaux de week-end et congés scolaires',
      'Garantie satisfaction : changement d’enseignant sans frais',
    ],
    highlighted: false,
  },
];

export const SERVICES_AGED = [
  {
    id: 'primaire',
    title: 'Cours Primaire (CP1 – CM2)',
    level: 'Primaire',
    rate: 'Dès 3 000 FCFA/h',
    summary: 'Consolidation de la lecture, du calcul, de l’orthographe et méthode de travail autonome dès le plus jeune âge.',
    points: ['Aide quotidienne aux devoirs', 'Dictées et calcul mental structurés', 'Préparation progressive au CEPE'],
  },
  {
    id: 'college',
    title: 'Cours Collège (6ème – 3ème)',
    level: 'Collège',
    rate: 'Dès 4 000 FCFA/h',
    summary: 'Accompagnement rigoureux dans les matières scientifiques et littéraires pour franchir sereinement le cap du secondaire.',
    points: ['Mathématiques, Physique-Chimie, Français, Anglais', 'Méthodologie des devoirs surveillés', 'Préparation intensive au BEPC'],
  },
  {
    id: 'lycee',
    title: 'Cours Lycée (2nde – Terminale)',
    level: 'Lycée',
    rate: 'Dès 5 000 FCFA/h',
    summary: 'Encadrement par des professeurs certifiés et ingénieurs pour exceller dans les séries A, C et D.',
    points: ['Approfondissement Maths, PC, SVT, Philosophie', 'Entraînement aux dissertations et démonstrations', 'Coaching gestion du temps en examen'],
  },
  {
    id: 'examens',
    title: 'Préparation Examens (CEPE, BEPC, BAC)',
    level: 'Examens',
    rate: 'Forfaits dédiés',
    summary: 'Programmes intensifs sur 3 à 9 mois calés sur les épreuves officielles du Ministère de l’Éducation Nationale.',
    points: ['Annales officielles de Côte d’Ivoire corrigées', 'Examens blancs chronométrés mensuels', 'Bilan détaillé transmis aux parents'],
  },
  {
    id: 'particuliers',
    title: 'Cours Particuliers Sur-Mesure',
    level: 'Individuel',
    rate: 'Tarif adapté',
    summary: 'Un face-à-face pédagogique 100 % personnalisé au rythme exact de votre enfant pour lever ses blocages.',
    points: ['Diagnostic précis des lacunes dès la 1ère séance', 'Exercices adaptés au profil de l’élève', 'Suivi continu des notes scolaires'],
  },
  {
    id: 'domicile',
    title: 'Cours à Domicile à Abidjan',
    level: 'À domicile',
    rate: '12 communes couvertes',
    summary: 'Un répétiteur vérifié se déplace directement chez vous à Cocody, Marcory, Yopougon, Plateau, Bingerville et environs.',
    points: ['Identité (CNI) et casier vérifiés par AGED', 'Aucun déplacement fatigant dans les embouteillages', 'Environnement familial calme et sécurisé'],
  },
  {
    id: 'en-ligne',
    title: 'Cours en Ligne Interactifs',
    level: 'À distance',
    rate: 'Dès 3 500 FCFA/h',
    summary: 'Séances en visioconférence avec tableau blanc partagé, idéal pour les élèves en province ou à l’étranger.',
    points: ['Disponible partout en Côte d’Ivoire et diaspora', 'Fiches de révision numériques partagées', 'Horaires souples en soirée et week-end'],
  },
];

export const EQUIPE_AGED = [
  {
    name: 'Dr. Serge-Alain Brou',
    role: 'Fondateur & Directeur Général',
    bio: 'Ancien professeur agrégé de mathématiques au Lycée Classique d’Abidjan, engagé depuis 14 ans pour la réussite éducative en Côte d’Ivoire.',
    initials: 'SB',
  },
  {
    name: 'Mme Nadège Kassi-Touré',
    role: 'Directrice Pédagogique & Qualité',
    bio: 'Inspectrice pédagogique de formation, elle supervise la sélection, les tests de niveau et le suivi continu de nos répétiteurs certifiés.',
    initials: 'NK',
  },
  {
    name: 'M. Ibrahim Diomandé',
    role: 'Responsable Opérations & Médiation Familles',
    bio: 'Interlocuteur privilégié des parents à Abidjan, il veille à la ponctualité, à la médiation et à la résolution rapide des réclamations.',
    initials: 'ID',
  },
  {
    name: 'Mlle Estelle Aka',
    role: 'Responsable Finance & Paiements Sécurisés',
    bio: 'Garante de la transparence financière entre les familles et les enseignants via Wave, Orange Money et MTN MoMo.',
    initials: 'EA',
  },
];

export function formatFCFA(amount: number): string {
  return `${new Intl.NumberFormat('fr-FR').format(Math.round(amount))} FCFA`;
}
